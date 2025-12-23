<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tutor_request_has_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['tutor_request_id', 'subject_id']); // prevent duplicates
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_request_has_subjects');
    }
};