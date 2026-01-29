<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates triggers to prevent overlapping reservations at database level.
     * This ensures data integrity even with concurrent operations.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver !== 'mysql') {
            return;
        }

        $cancelledStatus = \App\Enums\ReservationStatus::CANCELLED->value;

        DB::unprepared('
            DROP TRIGGER IF EXISTS check_reservation_overlap_before_insert;
        ');

        DB::unprepared("
            CREATE TRIGGER check_reservation_overlap_before_insert
            BEFORE INSERT ON reservations
            FOR EACH ROW
            BEGIN
                IF NEW.start IS NOT NULL AND NEW.end IS NOT NULL THEN
                    IF NEW.start >= NEW.end THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'La fecha de inicio debe ser anterior a la fecha de fin';
                    END IF;
                    
                    IF EXISTS (
                        SELECT 1 FROM reservations
                        WHERE resource_id = NEW.resource_id
                          AND start IS NOT NULL
                          AND end IS NOT NULL
                          AND status != '{$cancelledStatus}'
                          AND start < NEW.end
                          AND end > NEW.start
                    ) THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = CONCAT(
                            'El recurso ya está reservado en el rango de tiempo especificado (',
                            NEW.start, ' - ', NEW.end, ')'
                        );
                    END IF;
                    
                    IF EXISTS (
                        SELECT 1 FROM reservations
                        WHERE user_id = NEW.user_id
                          AND start IS NOT NULL
                          AND end IS NOT NULL
                          AND status != '{$cancelledStatus}'
                          AND start < NEW.end
                          AND end > NEW.start
                    ) THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = CONCAT(
                            'El usuario ya tiene una reserva en el rango de tiempo especificado (',
                            NEW.start, ' - ', NEW.end, ')'
                        );
                    END IF;
                END IF;
            END
        ");

        DB::unprepared('
            DROP TRIGGER IF EXISTS check_reservation_overlap_before_update;
        ');

        DB::unprepared("
            CREATE TRIGGER check_reservation_overlap_before_update
            BEFORE UPDATE ON reservations
            FOR EACH ROW
            BEGIN
                IF NEW.start IS NOT NULL AND NEW.end IS NOT NULL THEN
                    IF NEW.start >= NEW.end THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'La fecha de inicio debe ser anterior a la fecha de fin';
                    END IF;
                    
                    IF EXISTS (
                        SELECT 1 FROM reservations
                        WHERE resource_id = NEW.resource_id
                          AND id != NEW.id
                          AND start IS NOT NULL
                          AND end IS NOT NULL
                          AND status != '{$cancelledStatus}'
                          AND start < NEW.end
                          AND end > NEW.start
                    ) THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = CONCAT(
                            'El recurso ya está reservado en el rango de tiempo especificado (',
                            NEW.start, ' - ', NEW.end, ')'
                        );
                    END IF;
                    
                    IF EXISTS (
                        SELECT 1 FROM reservations
                        WHERE user_id = NEW.user_id
                          AND id != NEW.id
                          AND start IS NOT NULL
                          AND end IS NOT NULL
                          AND status != '{$cancelledStatus}'
                          AND start < NEW.end
                          AND end > NEW.start
                    ) THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = CONCAT(
                            'El usuario ya tiene una reserva en el rango de tiempo especificado (',
                            NEW.start, ' - ', NEW.end, ')'
                        );
                    END IF;
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS check_reservation_overlap_before_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS check_reservation_overlap_before_update;');
    }
};
