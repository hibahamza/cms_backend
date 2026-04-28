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
        Schema::table('players', function (Blueprint $table) {
            if (!Schema::hasColumn('players', 'location')) {
                $table->string('location')->nullable()->after('mac_address');
            }
            if (!Schema::hasColumn('players', 'player_type')) {
                $table->string('player_type')->nullable()->after('location');
            }
            if (!Schema::hasColumn('players', 'software_version')) {
                $table->string('software_version')->nullable()->after('player_type');
            }
            if (!Schema::hasColumn('players', 'hardware_model')) {
                $table->string('hardware_model')->nullable()->after('software_version');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            if (Schema::hasColumn('players', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('players', 'player_type')) {
                $table->dropColumn('player_type');
            }
            if (Schema::hasColumn('players', 'software_version')) {
                $table->dropColumn('software_version');
            }
            if (Schema::hasColumn('players', 'hardware_model')) {
                $table->dropColumn('hardware_model');
            }
        });
    }
};