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
        Schema::table('properties', function (Blueprint $table) {

            // Make column nullable first
            $table->foreignId('property_category_id')->nullable()->change();

            // Drop existing cascade FK
            $table->dropForeign(['property_category_id']);

            // Add new FK with NULL on delete
            $table->foreign('property_category_id')
                ->references('id')
                ->on('property_categories')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {

            $table->dropForeign(['property_category_id']);

            // revert back if needed
            $table->foreign('property_category_id')
                ->references('id')
                ->on('property_categories')
                ->cascadeOnDelete();
        });
    }
};
