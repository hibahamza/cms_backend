<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_mac_addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('client_mac_addresses', 'playlist_group_id')) {
                $table->unsignedBigInteger('playlist_group_id')->nullable()->after('software_version');
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_mac_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('client_mac_addresses', 'playlist_group_id')) {
                $table->dropColumn('playlist_group_id');
            }
        });
    }
};


