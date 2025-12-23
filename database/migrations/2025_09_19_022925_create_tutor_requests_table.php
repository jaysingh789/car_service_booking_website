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
        Schema::create('tutor_requests', function (Blueprint $table) {
            $table->id();

            // Who submitted
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Student info
            $table->string('student_name');
            $table->integer('student_age')->nullable();

            // Relations
            $table->foreignId('academic_level_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tutor_type_id')->constrained()->cascadeOnDelete();

            // Tuition details
            $table->string('frequency')->nullable(); // e.g. 2 days/week
            $table->decimal('min_budget', 10, 2)->nullable();
            $table->decimal('max_budget', 10, 2)->nullable();
            $table->tinyInteger('tuition_venue')->comment('1=Client\'s home, 2=Tutor\'s home, 3=Online');
            $table->tinyInteger('tuition_type')->comment('1=Long-term, 2=Short-term, 3=Others');
            $table->date('tuition_start_date')->nullable();

            // Tutor preferences
            $table->tinyInteger('tutor_gender')->default(3)->comment('1=Male, 2=Female, 3=Any');
            $table->string('tutor_experience')->nullable(); // e.g. "2 years"
            $table->string('tutor_services')->nullable();   // e.g. "Homework help, Exam prep"

            // Scheduling
            $table->tinyInteger('schedule_type')->default(1)->comment('1=Fixed, 2=Flexible');
            $table->json('preferred_time_slots')->nullable(); // e.g. ["Morning",


            // Extra info
            $table->text('additional_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
    Schema::dropIfExists('tutor_requests');
    Schema::enableForeignKeyConstraints();
    }
};
