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
        Schema::create('listing_has_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listingId');
            $table->string('isThumbnail')->default(0)->comment('0=not thumbnail, 1=thumbnail');
            $table->string('thumbnailImageUrl');
            $table->string('fullImageUrl')->nullable();
            $table->string('imageDescription');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_has_images');
    }
};
