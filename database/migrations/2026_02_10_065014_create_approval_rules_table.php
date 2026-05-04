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
        Schema::create('approval_rules', function (Blueprint $table) {
            $table->id();

            // Module identifier
            // properties | events | news | careers
            $table->string('module')->index();

            // Filament Shield roles
            $table->string('creator_role');
            $table->string('approver_role');

            // Notifications control
            $table->boolean('notify_admin')->default(true);
            $table->boolean('notify_approver')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_rules');
    }
};
