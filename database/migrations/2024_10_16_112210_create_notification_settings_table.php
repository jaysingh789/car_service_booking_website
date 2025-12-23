<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('emails_from_admins')->default(false);
            $table->boolean('message_notification')->default(false);
            $table->boolean('comment_notification')->default(false);
            $table->boolean('offer_accepted')->default(false);
            $table->boolean('offer_rejected')->default(false);
            $table->boolean('feedback_received')->default(false);
            $table->boolean('order_unconfirmed')->default(false);
            $table->boolean('feedback_pending')->default(false);
            $table->boolean('order_completed')->default(false);
            $table->boolean('payment_received')->default(false);
            $table->boolean('new_listing')->default(false);
            $table->boolean('discussion_comment')->default(false);
            $table->boolean('listing_updated')->default(false);
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
