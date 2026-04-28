<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_mac_addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('client_mac_addresses', 'hardware_model')) {
                $table->string('hardware_model')->nullable()->after('location');
            }
            if (!Schema::hasColumn('client_mac_addresses', 'software_version')) {
                $table->string('software_version')->nullable()->after('hardware_model');
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_mac_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('client_mac_addresses', 'software_version')) {
                $table->dropColumn('software_version');
            }
            if (Schema::hasColumn('client_mac_addresses', 'hardware_model')) {
                $table->dropColumn('hardware_model');
            }
        });
    }
};


