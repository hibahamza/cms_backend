<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('players', 'mac_id') && !Schema::hasColumn('players', 'mac_address')) {
            // Add the new column
            Schema::table('players', function (Blueprint $table) {
                $table->string('mac_address')->nullable()->after('client_id');
            });
            
            // Copy data from mac_id to mac_address
            DB::statement('UPDATE players SET mac_address = mac_id WHERE mac_id IS NOT NULL');
            
            // Drop the old column
            Schema::table('players', function (Blueprint $table) {
                $table->dropColumn('mac_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('players', 'mac_address') && !Schema::hasColumn('players', 'mac_id')) {
            // Add the old column back
            Schema::table('players', function (Blueprint $table) {
                $table->string('mac_id')->nullable()->after('client_id');
            });
            
            // Copy data back
            DB::statement('UPDATE players SET mac_id = mac_address WHERE mac_address IS NOT NULL');
            
            // Drop the new column
            Schema::table('players', function (Blueprint $table) {
                $table->dropColumn('mac_address');
            });
        }
    }
};