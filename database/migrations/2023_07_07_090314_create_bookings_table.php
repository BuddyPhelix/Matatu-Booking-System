<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('passenger_id')
            ->references('id')
            ->on('passengers')
            ->onDelete('cascade');
            $table->foreignId('schedule_id')
            ->references('id')
            ->on('schedules')
            ->onDelete('cascade');
            // $table->foreignId('passanger_id')
            // ->constrained()
            // ->cascadeOnDelete()
            // ->cascadeOnUpdate(); 
           
            $table->foreignId('bus_id')
            ->references('id')
            ->on('buses')
            ->onDelete('cascade');
            // $table->foreignId('passanger_id')->constrained()->onDelete('cascade');
            // $table->foreignId('bus_id')->constrained()->onDelete('cascade');
            $table->string('pickup_location');
            $table->string('destination');
            $table->dateTime('scheduled_time');
            $table->string('status');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            // $table->foreign('passenger_id')->references('passenger_id')->on('passengers');
            // $table->foreign('bus_id')->references('bus_id')->on('buses');
            
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
