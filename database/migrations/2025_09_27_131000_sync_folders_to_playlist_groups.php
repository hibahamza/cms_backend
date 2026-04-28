<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill: ensure every existing MediaFolder has a matching PlaylistGroup and Playlist (same name) for its client
        try {
            $folders = DB::table('media_folders')->select('id','client_id','name')->get();
            foreach ($folders as $folder) {
                // Create or get Playlist Group by client_id + name
                $pgId = DB::table('playlist_groups')
                    ->where('client_id', $folder->client_id)
                    ->where('name', $folder->name)
                    ->value('id');
                if (!$pgId) {
                    $pgId = DB::table('playlist_groups')->insertGetId([
                        'client_id' => $folder->client_id,
                        'name' => $folder->name,
                        'description' => null,
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Create Playlist if not exists with same name under that group
                $plId = DB::table('playlists')
                    ->where('client_id', $folder->client_id)
                    ->where('name', $folder->name)
                    ->value('id');
                if (!$plId) {
                    DB::table('playlists')->insert([
                        'client_id' => $folder->client_id,
                        'name' => $folder->name,
                        'description' => null,
                        'playlist_group_id' => $pgId,
                        'display_duration' => 0,
                        'auto_play' => 0,
                        'loop_playlist' => 1,
                        'transition_duration' => 0,
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    // Ensure playlist points to the group
                    DB::table('playlists')->where('id', $plId)->update([
                        'playlist_group_id' => $pgId,
                        'updated_at' => now(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Do not fail app on backfill
        }
    }

    public function down(): void
    {
        // no-op backfill migration
    }
};


