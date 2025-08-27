<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Booking;

class Passenger extends Model
{
    use HasFactory;
    // protected $primaryKey = 'passenger_id';
    protected $fillable = ['name', 'email', 'contact_no','user_id'];

    public function bookings()
    {
        return $this->hasMany(Booking::class, );
    }

    public function seatReservations()
    {
        return $this->hasMany(SeatReservation::class, );
    }
    /**
     * Get all of the payments for the Passenger
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, );
    }

}
