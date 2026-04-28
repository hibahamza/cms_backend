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
        Schema::table('layouts', function (Blueprint $table) {
            if (!Schema::hasColumn('layouts', 'client_id')) {
                $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            }
            if (!Schema::hasColumn('layouts', 'width')) {
                $table->integer('width')->default(1920)->after('description');
            }
            if (!Schema::hasColumn('layouts', 'height')) {
                $table->integer('height')->default(1080)->after('width');
            }
            if (!Schema::hasColumn('layouts', 'background_color')) {
                $table->string('background_color')->nullable()->after('height');
            }
            if (!Schema::hasColumn('layouts', 'template_data')) {
                $table->json('template_data')->nullable()->after('background_color');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layouts', function (Blueprint $table) {
            if (Schema::hasColumn('layouts', 'client_id')) {
                $table->dropForeign(['client_id']);
                $table->dropColumn('client_id');
            }
            if (Schema::hasColumn('layouts', 'width')) {
                $table->dropColumn('width');
            }
            if (Schema::hasColumn('layouts', 'height')) {
                $table->dropColumn('height');
            }
            if (Schema::hasColumn('layouts', 'background_color')) {
                $table->dropColumn('background_color');
            }
            if (Schema::hasColumn('layouts', 'template_data')) {
                $table->dropColumn('template_data');
            }
        });
    }
};