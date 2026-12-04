<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'card_number',
        'card_expiry',
        'card_cvv',
        'status',
        'amount',
    ];

    // Relationship
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    protected $casts = [
        'amount' => 'decimal:2',
    ];
}

