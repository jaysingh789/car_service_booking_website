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
    Schema::create('queries', function (Blueprint $table) {
        $table->id();

        // Define the columns first
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('tutor_request_id');

        $table->text('query_type');
        $table->text('query');
        $table->tinyInteger('status')->default(0)->comment('0 = pending, 1 = accepted, 2 = rejected');
        $table->timestamps();

        // Add foreign keys after defining the columns
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('tutor_request_id')->references('id')->on('tutor_requests')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queries');
    }
};
