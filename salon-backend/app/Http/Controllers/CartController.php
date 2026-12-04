<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1'
    ]);

    $user = Auth::user();

    // Get latest cart
    $existingCart = Cart::where('customer_id', $user->id)->latest()->first();

    $useNewCart = false;

    // If existing cart is already used in an order, create a new one
    if ($existingCart && Order::where('cart_id', $existingCart->id)->exists()) {
        $useNewCart = true;
    }

    // Create new cart or use existing one
    if ($useNewCart || !$existingCart) {
        $cart = Cart::create([
            'customer_id' => $user->id,
            'subtotal' => 0,
            'total' => 0
        ]);
    } else {
        $cart = $existingCart;
    }

    // Get the product and price
    $product = Product::findOrFail($request->product_id);
    $price = $product->discounted_price > 0 ? $product->discounted_price : $product->actual_price;

    // Check if product already exists in this cart
    $item = CartItem::where('cart_id', $cart->id)
        ->where('product_id', $product->id)
        ->first();

    if ($item) {
        $item->quantity += $request->quantity;
        $item->price = $price;
        $item->save();
    } else {
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price' => $price
        ]);
    }

    // Recalculate subtotal and total
    $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);

    $cart->update([
        'subtotal' => $subtotal,
        'total' => $subtotal
    ]);

    $this->updateCartTotals($cart);

    return response()->json([
        'message' => 'Product added to cart',
        'cart' => $cart->load('items.product')
    ]);
}
public function cartItemCount()
{
    $userId = auth()->id();

    // Find existing cart for the user
    $cart = Cart::where('customer_id', $userId)
        ->latest()
        ->first();

    // Check if the cart was already used in an order
    if ($cart && \App\Models\Order::where('cart_id', $cart->id)->exists()) {
        // Create a new fresh cart
        $cart = Cart::create([
            'customer_id' => $userId,
            'subtotal' => 0,
            'discount' => 0,
            'total' => 0,
            'promo_code' => null,
        ]);
    } elseif (!$cart) {
        // If no cart exists, create a new one
        $cart = Cart::create([
            'customer_id' => $userId,
            'subtotal' => 0,
            'discount' => 0,
            'total' => 0,
            'promo_code' => null,
        ]);
    }

    // Return the count of items
    return response()->json([
        'count' => $cart->items()->count(),
    ]);
}


public function getCart()
{
    $userId = auth()->id();

    // Find existing cart for the user
    $cart = Cart::with(['items.product', 'promoCode'])
        ->where('customer_id', $userId)
        ->latest()
        ->first();

    // Check if this cart was already used in an order
    if ($cart && \App\Models\Order::where('cart_id', $cart->id)->exists()) {
        // Create a new fresh cart
        $cart = Cart::create([
            'customer_id' => $userId,
            'subtotal' => 0,
            'discount' => 0,
            'total' => 0,
            'promo_code' => null,
        ]);
    } elseif (!$cart) {
        // If no cart exists, create a new one
        $cart = Cart::create([
            'customer_id' => $userId,
            'subtotal' => 0,
            'discount' => 0,
            'total' => 0,
            'promo_code' => null,
        ]);
    }

    return response()->json([
        'cartItems' => $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $item->product->name,
                'description' => $item->product->description,
                'image' => $item->product->images,
                'actual_price' => $item->product->actual_price,
                'price' => ($item->product->discounted_price > 0
                    ? $item->product->discounted_price
                    : $item->product->actual_price),
                'discounted_price' => $item->product->discounted_price,
                'quantity' => $item->quantity,
                'total' => $item->quantity * ($item->product->discounted_price > 0
                    ? $item->product->discounted_price
                    : $item->product->actual_price),
            ];
        }),
        'subtotal' => $cart->subtotal,
        'discount' => $cart->discount,
        'total' => $cart->total,
        'promo_code' => $cart->promoCode->code ?? null,
        'cart_id' => $cart->id,
            'promocode_discount' => $cart->promoCode
                ? ($cart->promoCode->type === 'percentage'
                    ? round(($cart->total * $cart->promoCode->value) / 100, 2)
                    : $cart->promoCode->value)
                : null,

        ]);
}

    public function removePromoCode($cartId)
    {
        $cart = Cart::where('id', $cartId)->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        // Remove promo code and reset discount
        $cart->promo_code_id = null;
        // $cart->discount = 0;
        $cart->total = $cart->subtotal; 
        $cart->save();
        $this->updateCartTotals($cart);

        return response()->json([
            'message' => 'Promo code removed successfully',
            'promo_code' => null,
            'discount' => $cart->discount,
            'total' => $cart->total
        ]);
    }

    protected function updateCartTotals(Cart $cart)
    {
        $subtotal = $cart->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        // dd($subtotal);

        $discount = $cart->promoCode ? $this->calculateDiscount($cart->promoCode, $subtotal) : 0;
        // dd($discount);
        $total = $subtotal - $discount;
        // dd($total);

        $cart->update(compact('subtotal', 'total'));
    }

    protected function calculateDiscount(PromoCode $promoCode, $subtotal)
    {
        if ($promoCode->type === 'fixed') {
            return min($promoCode->value, $subtotal);
        } elseif ($promoCode->type === 'percentage') {
            return ($promoCode->value / 100) * $subtotal;
        }
        return 0;
    }

    public function applyPromoCode(Request $request)
    {
        $request->validate([
            'code' => 'required|exists:promo_codes,code',
            'cart_id' => 'required|exists:carts,id',
        ]);

        $userId = auth()->id();

        // Get the cart by ID and ensure it belongs to the current user
        $cart = Cart::where('id', $request->cart_id)
            ->where('customer_id', $userId)
            ->firstOrFail();

        $promoCode = PromoCode::where('code', $request->code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$promoCode || $promoCode->max_uses <= $promoCode->carts()->count()) {
            return response()->json(['message' => 'Invalid or expired promo code.'], 400);
        }

        $userUsedPromo = Cart::where('customer_id', $userId)
            ->where('promo_code_id', $promoCode->id)
            ->exists();

        if ($userUsedPromo) {
            return response()->json(['message' => 'You have already used this promo code.'], 400);
        }

        // Apply the promo code to the specific cart
        $cart->promo_code_id = $promoCode->id;
        $cart->save();

        $this->updateCartTotals($cart);

        return response()->json($cart->load('items.product'));
    }

    public function updateItemQuantity(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::with('product')->findOrFail($itemId);

        // Check if requested quantity exceeds available stock
        if ($request->quantity > $cartItem->product->available_quantity) {
            return response()->json([
                'message' => 'Requested quantity exceeds available stock.',
                'available_stock' => $cartItem->product->stock
            ], 422); // 422 Unprocessable Entity
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $this->updateCartTotals($cartItem->cart);

        return response()->json($cartItem->cart->load('items.product'));
    }

    public function removeItem($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cart = $cartItem->cart;
        $cartItem->delete();

        $this->updateCartTotals($cart);

        return response()->json($cart->load('items.product'));
    }

    public function show($cart_id)
    {
        $userId = auth()->id();

        $cart = Cart::with('items.product','promoCode')
            ->where('id', $cart_id)
            ->where('customer_id', $userId)
            ->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart not found or unauthorized'], 404);
        }

        return response()->json([
            'message' => 'Cart fetched successfully',
            'data' => $cart
        ]);
    }

}
