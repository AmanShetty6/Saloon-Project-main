<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number', 'appointment_id', 'payment_date',
        'payment_mode', 'transaction_id', 'total_amount',
        'tax_amount', 'discount', 'subtotal'
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($invoice) {
            $invoice->invoice_number = 'INV-' . str_pad(self::max('id') + 1, 6, '0', STR_PAD_LEFT);
        });
    }

    // Relationship with Appointment
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    // Fetch Services via Appointment
    public function getServicesAttribute()
    {
        return $this->appointment ? $this->appointment->services : collect([]);
    }

}
