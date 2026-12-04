<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'customer_id',
        'team_member_id',
        'appointment_date',
        'appointment_time',
        'special_request',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($appointment) {
            $appointment->appointment_id = 'APT-' . strtoupper(Str::random(8));
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function teamMember()
    {
        return $this->belongsTo(Team::class, 'team_member_id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'appointment_service');
    }
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
