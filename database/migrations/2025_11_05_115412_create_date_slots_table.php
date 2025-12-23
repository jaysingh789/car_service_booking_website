<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('date_slots', function (Blueprint $table) {
                $table->id();
                $table->date('date');       // 2025-11-01
                $table->string('status');   // many | few | call | none
                $table->integer('available')->nullable(); // e.g., "5 slots"
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('date_slots');
    }
};
