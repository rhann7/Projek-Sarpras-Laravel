<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE TRIGGER after_insert_returning
            AFTER INSERT ON returning_details
            FOR EACH ROW
            BEGIN
                DECLARE reusable BOOLEAN;
                DECLARE borrowingId INT;
                DECLARE total_units INT;
                DECLARE total_returned INT;

                SELECT items.reusable INTO reusable
                FROM units
                JOIN items ON units.item_id = items.id
                WHERE units.id = NEW.unit_id;

                SELECT borrowing_id INTO borrowingId
                FROM returnings
                WHERE id = NEW.returning_id;

                IF NEW.status = 'returned' THEN
                    UPDATE units SET status = 'available' WHERE id = NEW.unit_id;

                ELSEIF NEW.status = 'used' THEN
                    INSERT INTO useds (borrowing_id, returning_id, unit_id, used_at, created_at, updated_at)
                    VALUES (borrowingId, NEW.returning_id, NEW.unit_id, NOW(), NOW(), NOW());

                    UPDATE units SET status = 'used' WHERE id = NEW.unit_id;
                END IF;

                SELECT COUNT(*) INTO total_units
                FROM borrowing_details
                WHERE borrowing_id = borrowingId;

                SELECT COUNT(*) INTO total_returned
                FROM returning_details
                WHERE returning_id IN (
                    SELECT id FROM returnings WHERE borrowing_id = borrowingId
                );

                IF total_units = total_returned THEN
                    UPDATE borrowings SET status = 'returned' WHERE id = borrowingId;
                END IF;
            END
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('after_insert_returning');
    }
};
