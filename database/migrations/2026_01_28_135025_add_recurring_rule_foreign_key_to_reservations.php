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
        Schema::table('reservations', function (Blueprint $table) {
            if (! $this->foreignKeyExists('reservations', 'reservations_recurring_rule_id_foreign')) {
                $table->foreign('recurring_rule_id')
                    ->references('id')
                    ->on('recurring_rules')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Check if a foreign key constraint exists.
     */
    private function foreignKeyExists(string $table, string $constraint): bool
    {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        // SQLite doesn't support information_schema, so we'll use a try-catch approach
        if ($driver === 'sqlite') {
            try {
                $connection->selectOne(
                    "SELECT sql FROM sqlite_master 
                     WHERE type = 'table' 
                     AND name = ? 
                     AND sql LIKE ?",
                    [$table, "%{$constraint}%"]
                );

                return true;
            } catch (\Exception $e) {
                return false;
            }
        }

        // For PostgreSQL and MySQL, use information_schema
        try {
            $schema = $driver === 'pgsql' ? 'public' : $connection->getDatabaseName();
            $result = $connection->selectOne(
                'SELECT 1 FROM information_schema.table_constraints 
                 WHERE constraint_schema = ? 
                 AND table_name = ? 
                 AND constraint_name = ?',
                [$schema, $table, $constraint]
            );

            return $result !== null;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['recurring_rule_id']);
        });
    }
};
