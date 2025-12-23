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
        Schema::create('email_template_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('sender_email')->nullable();
            $table->string('html_template_path')->comment('inside view')->nullable();
            $table->longText('html_source')->comment('html markup')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1 active , 0 inactive');

            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_template_settings');
    }
};
