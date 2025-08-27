<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

Schema::create('seat_reservations', function (Blueprint $table) {
    $table->id();
    
   
    // Add any other columns you may need for seat reservations

    $table->foreignId('user_id')
            ->constrained()
            ->cascadeOnDelete()
            ->cascadeOnUpdate(); 
    $table->foreignId('passenger_id')
            ->constrained()
            ->cascadeOnDelete()
            ->cascadeOnUpdate(); 
    $table->foreignId('booking_id')
            ->constrained()
            ->cascadeOnDelete()
            ->cascadeOnUpdate(); 
    $table->foreignId('bus_id')
            ->constrained()
            ->cascadeOnDelete()
            ->cascadeOnUpdate(); 
            $table->integer('seat_number');
    
    $table->timestamps();      
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seat_reservations');
    }
};
