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
        if (Schema::hasColumn('reservations', 'parent_reservation_id')) {
            try {
                Schema::table('reservations', function (Blueprint $table) {
                    // Attempt to drop foreign key if present
                    $table->dropForeign(['parent_reservation_id']);
                    $table->dropColumn('parent_reservation_id');
                });
            } catch (\Throwable $e) {
                // Ignore failures (e.g., FK not present) to keep migration idempotent
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->foreignId('parent_reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
        });
    }
};
