<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('domain_contents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('domain_id')->unsigned();
            $table->bigInteger('language_id')->unsigned();
            $table->foreign('domain_id')->references('id')->on('domains')->onDelete('cascade');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');
            $table->tinyInteger('is_default')->default(0);
            $table->string('dialog_heading');
            $table->text('dialog_body_text');
            $table->string('decline_button_text');
            $table->string('accept_button_text');
            $table->string('ok_button_text');
            $table->string('allow_all_button_text');
            $table->string('allow_selection_button_text');
            $table->string('show_details_button_text');
            $table->string('hide_details_button_text');
            $table->string('customize_button_text');
            $table->text('general_cookie_introduction');
            $table->string('necessary_cookie_category_title');
            $table->text('necessary_cookie_introduction');
            $table->string('statistic_cookie_category_title');
            $table->text('statistics_cookie_introduction');
            $table->string('preference_cookie_category_title');
            $table->text('preference_cookie_introduction');
            $table->string('marketing_cookie_category_title');
            $table->text('marketing_cookie_introduction');
            $table->string('unclassified_cookie_category_title');
            $table->text('unclassified_cookie_introduction');
            $table->string('cookie_settings');
            $table->string('your_current_state');
            $table->timestamp('consent_date')->nullable();
            $table->string('consent_id')->nullable();
            $table->string('change_your_consent');
            $table->string('withdraw_your_consent');
            $table->string('show_details');
            $table->string('hide_details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domain_contents');
    }
};
