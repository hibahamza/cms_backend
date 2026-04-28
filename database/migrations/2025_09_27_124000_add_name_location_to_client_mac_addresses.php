<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_mac_addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('client_mac_addresses', 'device_name')) {
                $table->string('device_name')->nullable()->after('mac_address');
            }
            if (!Schema::hasColumn('client_mac_addresses', 'location')) {
                $table->string('location')->nullable()->after('device_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_mac_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('client_mac_addresses', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('client_mac_addresses', 'device_name')) {
                $table->dropColumn('device_name');
            }
        });
    }
};


