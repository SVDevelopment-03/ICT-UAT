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
        Schema::table('approvals', function (Blueprint $table) {
            // Who currently owns this approval
            $table->foreignId('current_approver_id')
                ->nullable()
                ->after('approved_by')
                ->constrained('users')
                ->nullOnDelete();

            // Who delegated it
            $table->foreignId('delegated_by')
                ->nullable()
                ->after('current_approver_id')
                ->constrained('users')
                ->nullOnDelete();

            // Reason for delegation
            $table->text('delegation_reason')
                ->nullable()
                ->after('delegated_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approvals', function (Blueprint $table) {
            $table->dropColumn([
                'current_approver_id',
                'delegated_by',
                'delegation_reason',
            ]);
        });
    }
};
