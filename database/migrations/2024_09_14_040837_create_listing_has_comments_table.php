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
        Schema::create('listing_has_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listingId');
            $table->foreignId('userId');
            $table->string('comment');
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
        Schema::dropIfExists('listing_has_comments');
    }
};
