<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'cart_id',
        'customer_id',
        'payment_method',
        'status',
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'zipcode',
        'country',
        'order_notes',
        'sub_total',
        'total',
        'promo_code_id',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];
    
    const STATUS_COLORS = [
        'pending' => 'warning',
        'processing' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function cart()
{
    return $this->belongsTo(Cart::class);
}

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function updateStatusBasedOnItems(): void
    {
        $statuses = $this->orderItems()->pluck('item_status')->unique()->toArray();

        if (in_array('cancelled', $statuses) && count($statuses) === 1) {
            $this->update(['status' => 'cancelled']);
        } elseif (in_array('pending', $statuses) || in_array('processing', $statuses)) {
            $this->update(['status' => 'processing']);
        } elseif (in_array('shipped', $statuses)) {
            $this->update(['status' => 'processing']);
        } elseif (in_array('delivered', $statuses) && count($statuses) === 1) {
            $this->update(['status' => 'completed']);
        }
    }

    
}
