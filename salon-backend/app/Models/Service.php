<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ClearsCache;


class Service extends Model
{
    use HasFactory;
    use ClearsCache;
    protected $cacheKeysToClear = [
        'featured_services',
        'services_index', // or a pattern prefix if you're tagging
    ];
  
    protected $fillable = ['title', 'price', 'description', 'includes', 'duration', 'image','featured'];

    protected $casts = [
        'includes' => 'array', 
        'featured' => 'boolean'
    ];
    public function appointments()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_service');
    }
    

}
