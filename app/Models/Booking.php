<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Bus;
use App\Models\Passenger;

class Booking extends Model
{
    use HasFactory;
    // protected $primaryKey = 'booking_id';

    protected $fillable = [
        'schedule_id',
        'passenger_id',
        'bus_id',
        'user_id',
        'pickup_location',
        'destination',
        'scheduled_time',
        'status',
        'route_id',
        'seat_number',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, );
    }

    public function bus(): BelongsTo
{
    return $this->belongsTo(Bus::class,);
}
    // public function calculateFare()
    // {
    //     // Retrieve the route assigned to this booking
    //     $route = $this->route;

    //     if (!$route) {
    //         // Handle if route is not found
    //         return 0;
    //     }

    //     // Get the fare of the route
    //     $fare = $route->fare;

    //     return $fare;
    // }
    // public function route()
    // {
    //     return $this->belongsTo(Route::class);
    // }
    public function passenger()
    {
        return $this->belongsTo(Passenger::class, );
    }

    /**
     * Get all of the payments for the Bookings
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class,);
    }

}   
