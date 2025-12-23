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
        Schema::create('relation_user_invite', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inviter_user_id');
            $table->unsignedBigInteger('invite_user_id');
            $table->foreign('inviter_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('invite_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relation_user_invite');
    }
};
