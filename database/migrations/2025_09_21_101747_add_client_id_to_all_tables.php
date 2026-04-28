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
        // Add client_id to messages table
        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->string('priority')->default('medium')->after('content'); // low, medium, high
            $table->string('status')->default('pending')->after('priority'); // pending, sent, delivered
        });

        // Add client_id to tutorials table
        Schema::table('tutorials', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->string('category')->after('content'); // Tutorial category
            $table->string('difficulty')->default('beginner')->after('category'); // beginner, intermediate, advanced
            $table->string('image_path')->nullable()->after('thumbnail'); // For storing tutorial images
            $table->string('status')->default('published')->after('difficulty'); // draft, published, archived
        });

        // Add client_id to locations table
        Schema::table('locations', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->text('description')->nullable()->after('address');
            $table->string('contact_person')->nullable()->after('postal_code');
            $table->string('contact_email')->nullable()->after('contact_person');
            $table->string('contact_phone')->nullable()->after('contact_email');
            $table->string('status')->default('active')->after('contact_phone'); // active, inactive
        });

        // Add client_id to layouts table
        Schema::table('layouts', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->integer('width')->default(1920)->after('description');
            $table->integer('height')->default(1080)->after('width');
            $table->string('background_color')->nullable()->after('height');
            $table->json('template_data')->after('background_color');
        });

        // Add client_id to contents table
        Schema::table('contents', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->string('content_type')->change(); // text, image, video, html, json
            $table->text('content_data')->change(); // Changed from 'content' to 'content_data'
            $table->string('category')->nullable()->after('content_type');
            $table->json('tags')->nullable()->after('category');
            $table->boolean('is_published')->default(false)->after('is_active');
            $table->timestamp('scheduled_at')->nullable()->after('is_published');
        });

        // Add client_id to data_feeds table
        Schema::table('data_feeds', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->string('feed_url')->change(); // Changed from 'url' to 'feed_url'
            $table->string('feed_type')->change(); // Changed from 'type' to 'feed_type'
            $table->string('update_frequency')->default('hourly')->after('feed_type'); // realtime, hourly, daily, weekly
            $table->integer('cache_duration')->default(60)->after('update_frequency'); // in minutes
        });

        // Add client_id to playlist_groups table
        Schema::table('playlist_groups', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->string('color')->default('#3498db')->after('description'); // Hex color for the group
        });

        // Add client_id to playlists table
        Schema::table('playlists', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('playlist_group_id')->nullable()->after('client_id')->constrained('playlist_groups')->onDelete('set null');
            $table->text('description')->nullable()->after('name');
            $table->integer('display_duration')->default(10)->change(); // in seconds
            $table->boolean('auto_play')->default(false)->after('display_duration');
            $table->boolean('loop_playlist')->default(false)->after('auto_play');
            $table->integer('transition_duration')->default(3)->after('loop_playlist'); // in seconds
        });

        // Media table already has client_id from previous migration
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove client_id from messages table
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'priority', 'status']);
        });

        // Remove client_id from tutorials table
        Schema::table('tutorials', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'category', 'difficulty', 'image_path', 'status']);
        });

        // Remove client_id from locations table
        Schema::table('locations', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'description', 'contact_person', 'contact_email', 'contact_phone', 'status']);
        });

        // Remove client_id from layouts table
        Schema::table('layouts', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'width', 'height', 'background_color', 'template_data']);
        });

        // Remove client_id from contents table
        Schema::table('contents', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'category', 'tags', 'is_published', 'scheduled_at']);
        });

        // Remove client_id from data_feeds table
        Schema::table('data_feeds', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'update_frequency', 'cache_duration']);
        });

        // Remove client_id from playlist_groups table
        Schema::table('playlist_groups', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropColumn(['client_id', 'color']);
        });

        // Remove client_id from playlists table
        Schema::table('playlists', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropForeign(['playlist_group_id']);
            $table->dropColumn(['client_id', 'playlist_group_id', 'description', 'auto_play', 'loop_playlist', 'transition_duration']);
        });

        // Media table client_id should not be removed as it was added in a previous migration
    }
};