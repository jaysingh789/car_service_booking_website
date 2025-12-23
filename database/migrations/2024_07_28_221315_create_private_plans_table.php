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
        Schema::create('private_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name');
            $table->string('plan_total_price')->default(0);
            $table->string('plan_per_month_price')->default(0);
            $table->string('plan_duration')->default(0)->comment('month');
            $table->string('plan_description')->nullable();
            $table->string('plan_status')->default(1)->comment('1=active, 0=inactive');
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_plans');
    }
};
