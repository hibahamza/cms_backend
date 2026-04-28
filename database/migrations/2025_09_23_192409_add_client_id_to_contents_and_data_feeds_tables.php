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
        // Add client_id to contents table
        if (!Schema::hasColumn('contents', 'client_id')) {
            Schema::table('contents', function (Blueprint $table) {
                $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            });
        }

        // Add client_id to data_feeds table
        if (!Schema::hasColumn('data_feeds', 'client_id')) {
            Schema::table('data_feeds', function (Blueprint $table) {
                $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove client_id from contents table
        if (Schema::hasColumn('contents', 'client_id')) {
            Schema::table('contents', function (Blueprint $table) {
                $table->dropForeign(['client_id']);
                $table->dropColumn('client_id');
            });
        }

        // Remove client_id from data_feeds table
        if (Schema::hasColumn('data_feeds', 'client_id')) {
            Schema::table('data_feeds', function (Blueprint $table) {
                $table->dropForeign(['client_id']);
                $table->dropColumn('client_id');
            });
        }
    }
};