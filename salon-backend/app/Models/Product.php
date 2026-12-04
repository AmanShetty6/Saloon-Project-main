<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ClearsCache;

class Product extends Model
{
    use HasFactory;
    use ClearsCache;
    protected $cacheKeysToClear = ['featured_products'];

    protected $fillable = [
        'product_category_id',
        'name',
        'images',
        'actual_price',
        'discounted_price',
        'discount_percent',
        'description',
        'features',
        'available_quantity',
        'is_featured',
    ];

    protected $casts = [
        'images' => 'array',
        'features' => 'array',
        'is_featured' => 'boolean',
    ];

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }
}
