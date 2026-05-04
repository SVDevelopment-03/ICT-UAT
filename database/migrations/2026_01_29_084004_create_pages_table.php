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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('template')->default('default');

            $table->enum('status', [
                'draft',
                'pending_review',
                'approved',
                'published'
            ])->default('draft');

            // SEO
            $table->json('meta_title');
            $table->json('meta_description');
            $table->string('meta_keywords')->nullable();

            // Page Content Builder
            $table->json('content')->nullable();

            // Approval
            $table->boolean('is_approved')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
