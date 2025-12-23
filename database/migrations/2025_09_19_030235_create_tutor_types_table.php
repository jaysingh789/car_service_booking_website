<?php

// database/migrations/2025_09_19_000004_create_tutor_types_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tutor_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Example: Online, In-Person
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_types');
    }
};
