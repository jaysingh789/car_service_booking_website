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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstName');
            $table->string('lastName');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('gender')->comment('m male, f female, o others')->nullable();
            $table->date('birthDay')->nullable();
            $table->string('companyName')->nullable();
            $table->string('companyLogo')->nullable();
            $table->string('tax')->nullable();
            $table->string('streetName')->nullable();
            $table->string('houseNumber')->nullable();
            $table->string('zipCode')->nullable();
            $table->string('country')->nullable();
            $table->string('phoneNumber1')->nullable();
            $table->string('phoneNumber2')->nullable();
            $table->string('profilePicture')->nullable();
            $table->string('bankReg')->nullable();
            $table->string('bankNo')->nullable();
            $table->integer('starTotal')->nullable();
            $table->integer('starByTotal')->nullable();
            $table->integer('mitidConnection')->nullable();
            $table->integer('mitidToken')->nullable();            
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
