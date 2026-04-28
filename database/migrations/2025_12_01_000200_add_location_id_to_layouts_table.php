<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layouts', function (Blueprint $table) {
            if (!Schema::hasColumn('layouts', 'location_id')) {
                $table->unsignedBigInteger('location_id')->nullable()->after('template_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('layouts', function (Blueprint $table) {
            if (Schema::hasColumn('layouts', 'location_id')) {
                $table->dropColumn('location_id');
            }
        });
    }
};


