<?php

namespace App\Observers;

use App\Models\OrderItem;
use App\Models\Product;

class OrderItemObserver
{
    
    public function updated(OrderItem $orderItem)
    {
        $order = $orderItem->order;
        $orderItem->order->updateStatusBasedOnItems();
        if ($order->payment_method === 'cash' && 
        $order->orderItems()->where('item_status', '!=', 'delivered')->doesntExist()) {
        $order->payment()->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
    }
    }

    public function updating(OrderItem $orderItem)
    {
        if ($orderItem->isDirty('item_status')) { // Only if item_status is changed
            if ($orderItem->item_status === 'cancelled') {
                // Restore the stock
                $product = Product::find($orderItem->product_id);
                if ($product) {
                    $product->increment('available_quantity', $orderItem->quantity);
                }
            }
        }
    }
}
