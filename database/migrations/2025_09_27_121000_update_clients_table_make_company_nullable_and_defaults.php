<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Use raw SQL to avoid doctrine/dbal dependency
        try {
            DB::statement("ALTER TABLE clients MODIFY company_name VARCHAR(255) NULL");
        } catch (\Throwable $e) {
            // ignore if already nullable
        }
        try {
            DB::statement("ALTER TABLE clients ALTER qty_of_users SET DEFAULT 1");
        } catch (\Throwable $e) {
            // ignore for engines that don't support this syntax
        }
    }

    public function down(): void
    {
        try {
            DB::statement("ALTER TABLE clients MODIFY company_name VARCHAR(255) NOT NULL");
        } catch (\Throwable $e) {
            // ignore
        }
    }
};


