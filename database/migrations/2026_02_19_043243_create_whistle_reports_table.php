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
        Schema::create('whistle_reports', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique();

            $table->boolean('is_anonymous')->default(true);

            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->json('violator_types')->nullable();
            $table->string('violator_names')->nullable();

            $table->json('allegation_types')->nullable();

            $table->date('incident_date')->nullable();
            $table->string('how_found')->nullable();

            $table->text('description');
            $table->string('attachment')->nullable();

            $table->enum('status', ['submitted', 'under_review', 'resolved', 'rejected'])
                ->default('submitted');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whistle_reports');
    }
};
