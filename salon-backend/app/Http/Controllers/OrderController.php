<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\ProductOrderedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Order::with(['orderItems.product'])
            ->where('customer_id', $user->id) 
            ->when($request->search, function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                    ->orWhereHas('orderItems.product', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%' . $request->search . '%');
                    });
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            });

        $orders = $query->latest()->paginate(10);

        return response()->json($orders);
    }

    public function show($id)
    {
        $order = Order::with(['orderItems.product','payment','promoCode']) // assuming relationships
            ->where('id', $id)
            ->where('customer_id', auth()->id())
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found or unauthorized.'], 404);
        }

        return response()->json([
            'order' => $order
        ]);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'customer_id' => 'nullable|exists:customers,id',
                'promo_code_id' => 'nullable|exists:promo_codes,id',
                'payment_method' => 'required|string|in:card,cod,razorpay',
                'cart_id' => 'required|exists:carts,id',
                'status' => 'required|string',
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'phone' => 'required|string',
                'email' => 'required|email',
                'address' => 'required|string',
                'city' => 'required|string',
                'state' => 'required|string',
                'zipcode' => 'required|string',
                'country' => 'required|string',
                'order_notes' => 'nullable|string',
                'cart_items' => 'required|array',
                'cart_items.*.product_id' => 'required|exists:products,id',
                'cart_items.*.quantity' => 'required|integer',
                'cart_items.*.price' => 'required|numeric',
                'cart_items.*.id' => 'required|numeric',
                'cart_items.*.cart_id' => 'required|numeric',
                'amount' => 'required|numeric',

                // Razorpay fields
                'razorpay_payment_id' => 'required_if:payment_method,razorpay|string|nullable',
                'razorpay_order_id' => 'required_if:payment_method,razorpay|string|nullable',
                'razorpay_signature' => 'required_if:payment_method,razorpay|string|nullable',

                // Card fields
                'card_number' => 'required_if:payment_method,card|string|nullable',
                'card_expiry' => 'required_if:payment_method,card|string|nullable',
                'card_cvv' => 'required_if:payment_method,card|string|nullable',
            ]);
            // dd(true);
            // Calculate subtotal
            $subTotal = collect($validated['cart_items'])->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            // Apply promo code discount if available
            $discountAmount = 0;
            if (!empty($validated['promo_code_id'])) {
                $promo = \App\Models\PromoCode::find($validated['promo_code_id']);
                if ($promo) {
                    if ($promo->type === 'percentage') {
                        $discountAmount = ($subTotal * $promo->value) / 100;
                    } elseif ($promo->type === 'fixed') {
                        $discountAmount = $promo->value;
                    }
                }
            }

            $total = $subTotal - $discountAmount;

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'customer_id' => $validated['customer_id'],
                'payment_method' => $validated['payment_method'],
                'status' => $validated['status'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'cart_id' => $validated['cart_id'], // Added cart_id
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'zipcode' => $validated['zipcode'],
                'country' => $validated['country'],
                'order_notes' => $validated['order_notes'] ?? null,
                'promo_code_id' => $validated['promo_code_id'] ?? null,
                'sub_total' => $subTotal,
                'total' => $total,
            ]);

            foreach ($validated['cart_items'] as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'cart_item_id' => $item['id'] ?? null,
                    'total' => $item['price'] * $item['quantity'],
                    'item_status' => 'pending',
                    'expected_delivery_date' => now()->addDays(7),
                ]);
                $product = \App\Models\Product::find($item['product_id']);
                if ($product) {
                    $product->decrement('available_quantity', $item['quantity']);
                }
    //             $userToNotify = User::where('name', 'admin')->first(); // or whichever logic to get admin

    //             Notification::make()
    // ->title('New Order')
    // ->body("Product '{$orderItem->product->name}' ordered. Quantity: {$item['quantity']}")
    // ->success()
    // ->sendToDatabase($userToNotify);
           
            }

            Payment::create([
                'order_id' => $order->id,
                'razorpay_payment_id' => $validated['razorpay_payment_id'] ?? null,
                'razorpay_order_id' => $validated['razorpay_order_id'] ?? null,
                'razorpay_signature' => $validated['razorpay_signature'] ?? null,
                'card_number' => $validated['card_number'] ?? null,
                'card_expiry' => $validated['card_expiry'] ?? null,
                'card_cvv' => $validated['card_cvv'] ?? null,
                'status' => $validated['payment_method'] === 'cod' ? 'pending' : 'paid',
                'amount' => $total,
            ]);

            DB::commit();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }


    /**
     * Display the specified resource.
     */
   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
