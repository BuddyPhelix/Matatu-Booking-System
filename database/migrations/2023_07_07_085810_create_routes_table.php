<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoutesTable extends Migration
{
    public function up()
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')
            ->constrained()
            ->cascadeOnDelete()
            ->cascadeOnUpdate(); 
            $table->string('start_location');
            $table->string('end_location');
            $table->decimal('distance');
            $table->integer('duration');
            $table->decimal('fare');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('routes');
    }
};
