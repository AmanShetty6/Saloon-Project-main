<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['customer_id', 'promo_code_id', 'subtotal', 'tax', 'total'];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

