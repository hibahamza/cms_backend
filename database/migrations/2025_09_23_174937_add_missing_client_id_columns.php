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
        // Only add client_id to playlist_groups table (others already have it)
        if (!Schema::hasColumn('playlist_groups', 'client_id')) {
            Schema::table('playlist_groups', function (Blueprint $table) {
                $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
                $table->string('color')->default('#3498db')->after('description');
            });
        }

        // Add missing columns to playlists table
        if (!Schema::hasColumn('playlists', 'description')) {
            Schema::table('playlists', function (Blueprint $table) {
                $table->text('description')->nullable()->after('name');
                $table->foreignId('playlist_group_id')->nullable()->after('client_id')->constrained('playlist_groups')->onDelete('set null');
                $table->boolean('auto_play')->default(false)->after('display_duration');
                $table->boolean('loop_playlist')->default(false)->after('auto_play');
                $table->integer('transition_duration')->default(3)->after('loop_playlist');
            });
        }

        // Add missing columns to messages table
        if (!Schema::hasColumn('messages', 'priority')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->string('priority')->default('medium')->after('content');
                $table->string('status')->default('pending')->after('priority');
            });
        }

        // Add missing columns to tutorials table
        if (!Schema::hasColumn('tutorials', 'category')) {
            Schema::table('tutorials', function (Blueprint $table) {
                $table->string('category')->after('content');
                $table->string('difficulty')->default('beginner')->after('category');
                $table->string('image_path')->nullable()->after('thumbnail');
                $table->string('status')->default('published')->after('difficulty');
            });
        }

        // Add missing columns to locations table
        if (!Schema::hasColumn('locations', 'description')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->text('description')->nullable()->after('address');
                $table->string('contact_person')->nullable()->after('postal_code');
                $table->string('contact_email')->nullable()->after('contact_person');
                $table->string('contact_phone')->nullable()->after('contact_email');
                $table->string('status')->default('active')->after('contact_phone');
            });
        }

        // Add missing columns to layouts table
        if (!Schema::hasColumn('layouts', 'width')) {
            Schema::table('layouts', function (Blueprint $table) {
                $table->integer('width')->default(1920)->after('description');
                $table->integer('height')->default(1080)->after('width');
                $table->string('background_color')->nullable()->after('height');
                $table->json('template_data')->after('background_color');
            });
        }

        // Add missing columns to contents table
        if (!Schema::hasColumn('contents', 'category')) {
            Schema::table('contents', function (Blueprint $table) {
                $table->string('category')->nullable()->after('content_type');
                $table->json('tags')->nullable()->after('category');
                $table->boolean('is_published')->default(false)->after('is_active');
                $table->timestamp('scheduled_at')->nullable()->after('is_published');
            });
        }

        // Add missing columns to data_feeds table
        if (!Schema::hasColumn('data_feeds', 'update_frequency')) {
            Schema::table('data_feeds', function (Blueprint $table) {
                $table->string('update_frequency')->default('hourly')->after('feed_type');
                $table->integer('cache_duration')->default(60)->after('update_frequency');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove columns from playlist_groups table
        if (Schema::hasColumn('playlist_groups', 'client_id')) {
            Schema::table('playlist_groups', function (Blueprint $table) {
                $table->dropForeign(['client_id']);
                $table->dropColumn(['client_id', 'color']);
            });
        }

        // Remove columns from playlists table
        if (Schema::hasColumn('playlists', 'description')) {
            Schema::table('playlists', function (Blueprint $table) {
                $table->dropForeign(['playlist_group_id']);
                $table->dropColumn(['description', 'playlist_group_id', 'auto_play', 'loop_playlist', 'transition_duration']);
            });
        }

        // Remove columns from messages table
        if (Schema::hasColumn('messages', 'priority')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->dropColumn(['priority', 'status']);
            });
        }

        // Remove columns from tutorials table
        if (Schema::hasColumn('tutorials', 'category')) {
            Schema::table('tutorials', function (Blueprint $table) {
                $table->dropColumn(['category', 'difficulty', 'image_path', 'status']);
            });
        }

        // Remove columns from locations table
        if (Schema::hasColumn('locations', 'description')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->dropColumn(['description', 'contact_person', 'contact_email', 'contact_phone', 'status']);
            });
        }

        // Remove columns from layouts table
        if (Schema::hasColumn('layouts', 'width')) {
            Schema::table('layouts', function (Blueprint $table) {
                $table->dropColumn(['width', 'height', 'background_color', 'template_data']);
            });
        }

        // Remove columns from contents table
        if (Schema::hasColumn('contents', 'category')) {
            Schema::table('contents', function (Blueprint $table) {
                $table->dropColumn(['category', 'tags', 'is_published', 'scheduled_at']);
            });
        }

        // Remove columns from data_feeds table
        if (Schema::hasColumn('data_feeds', 'update_frequency')) {
            Schema::table('data_feeds', function (Blueprint $table) {
                $table->dropColumn(['update_frequency', 'cache_duration']);
            });
        }
    }
};