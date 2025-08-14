<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE TRIGGER after_insert_returning_cart_cleanup
            AFTER INSERT ON returnings
            FOR EACH ROW
            BEGIN
                DECLARE cartId INT;

                SELECT carts.id INTO cartId
                FROM borrowings
                JOIN carts ON carts.id = borrowings.cart_id
                WHERE borrowings.id = NEW.borrowing_id;

                DELETE FROM cart_items WHERE cart_id = cartId;

                UPDATE carts SET status = 'active' WHERE id = cartId;
            END
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('after_insert_returning_cart_cleanup');
    }
};
