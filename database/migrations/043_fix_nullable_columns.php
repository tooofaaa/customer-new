<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // SQLite doesn't support ALTER COLUMN; recreate tables with correct nullability
        // order_items.variant_id → nullable
        DB::statement('PRAGMA foreign_keys = OFF');
        DB::statement('CREATE TABLE IF NOT EXISTS order_items_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            order_id INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            variant_id INTEGER NULL,
            quantity INTEGER NOT NULL,
            cost_per_item REAL NOT NULL,
            product_name VARCHAR NOT NULL,
            product_sku VARCHAR NOT NULL,
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (order_id) REFERENCES orders(id)
        )');
        DB::statement('INSERT INTO order_items_new SELECT * FROM order_items');
        DB::statement('DROP TABLE order_items');
        DB::statement('ALTER TABLE order_items_new RENAME TO order_items');
        DB::statement('PRAGMA foreign_keys = ON');
    }
    public function down(): void {}
};
