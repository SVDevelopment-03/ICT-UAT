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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // Branding
            $table->string('website_name_en');
            $table->string('website_name_ar');
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();

            // Code Injection
            $table->longText('header_code')->nullable();
            $table->longText('body_code')->nullable();
            $table->longText('footer_code')->nullable();

            // Social (dynamic)
            $table->json('social_links')->nullable();

            // Contact Info
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp')->nullable();

            // Email Receipts
            $table->string('event_email')->nullable();
            $table->string('career_email')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('property_email')->nullable();
            $table->string('whistleblower_email')->nullable();

            // Page Banners
            $table->string('event_banner')->nullable();
            $table->string('about_banner')->nullable();
            $table->string('contact_banner')->nullable();
            $table->string('career_banner')->nullable();
            $table->string('news_banner')->nullable();
            $table->string('property_banner')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
