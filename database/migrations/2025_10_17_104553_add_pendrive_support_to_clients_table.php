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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('pendrive_path')->nullable()->after('expires_at');
            $table->boolean('pendrive_enabled')->default(false)->after('pendrive_path');
            $table->timestamp('pendrive_last_scan')->nullable()->after('pendrive_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['pendrive_path', 'pendrive_enabled', 'pendrive_last_scan']);
        });
    }
};