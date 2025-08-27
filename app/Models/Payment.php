<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;




class Payment extends Model
{
    use HasFactory;

    // protected $primaryKey = 'payment_id'; // Assuming payment_id is the primary key

    protected $fillable = [
        'booking_id', // Add 'booking_id' here
        'passenger_id',
        'amount',
        'payment_method',
        'status',
        'payment_date',
    ];


    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, );
    }

    public function passenger(): BelongsTo
    {
        return $this->belongsTo(Passenger::class, );
    }

}
