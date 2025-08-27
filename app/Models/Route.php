<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Route extends Model
{
    use HasFactory;
    
    // protected $primaryKey = 'route_id';
    
    protected $fillable = [
        'bus_id',
        'start_location',
        'end_location',
        'distance',
        'duration',
        'fare',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
    // public function bus(){
    //     return $this->hasMany(Bus::class,);
    // }
    /**
     * Get the bus that owns the Route
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class,);
    }
    /**
     * Get all of the bookings for the Route
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, );
    }
}
