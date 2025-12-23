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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userId');
            $table->foreignId('categoryId');
            $table->foreignId('subcategoryId')->nullable();
            $table->string('title');
            $table->string('description');
            $table->string('price');
            $table->string('email')->nullable();
            $table->string('phoneNumber1')->nullable();
            $table->string('phoneNumber2')->nullable(); 
            $table->string('streetName')->nullable();
            $table->string('houseNumber')->nullable();
            $table->string('zipCode')->nullable(); 
            $table->string('country')->nullable();
            $table->tinyInteger('isBusiness')->default(0)->comment('0=not business, 1=business');
            $table->json('socialMediaLinks')->nullable();
            $table->tinyInteger('isFreeDelivery')->default(0)->comment('0=not free delivery, 1=free delivery');
            $table->tinyInteger('isSecurePayment')->default(0)->comment('0=not secure payment, 1=secure payment');
            $table->longText('map')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
