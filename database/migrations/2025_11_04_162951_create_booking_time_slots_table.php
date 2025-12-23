<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      Schema::create('booking_time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_day_id')->constrained('booking_days')->cascadeOnDelete();
            $table->time('time');
            $table->unsignedInteger('capacity')->default(1); // how many bookings per slot
            $table->unsignedInteger('booked')->default(0);  // booked count
            $table->boolean('available')->default(true);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_time_slots');
    }
};
