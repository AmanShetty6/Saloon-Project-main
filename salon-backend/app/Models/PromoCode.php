<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'type', 'value', 'active','max_uses','expires_at'];

    public function carts()
{
    return $this->hasMany(Cart::class);
}
}
