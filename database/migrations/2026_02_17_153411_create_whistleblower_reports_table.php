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
        Schema::create('whistleblower_reports', function (Blueprint $table) {
            $table->id();

            $table->boolean('is_anonymous')->default(true);

            $table->json('alleged_violators')->nullable();
            $table->string('violator_other')->nullable();
            $table->string('violator_names')->nullable();

            $table->json('allegation_types')->nullable();
            $table->string('allegation_other')->nullable();

            $table->date('incident_date')->nullable();
            $table->text('discovery_details');
            $table->longText('description')->nullable();

            $table->string('attachment')->nullable();

            $table->string('tracking_id')->unique();
            $table->string('status')->default('Open');
            $table->timestamp('status_updated_at')->nullable();

            $table->string('ip_address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whistleblower_reports');
    }
};
