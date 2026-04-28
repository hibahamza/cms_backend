<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'resolution',
        'duration',
        'is_4k',
        'client_id',
        'player_id',
        'folder_path'
    ];

    /**
     * Get the playlists for the media
     */
    public function playlists()
    {
        return $this->belongsToMany(Playlist::class, 'playlist_media')
            ->withPivot('order')
            ->withTimestamps();
    }

    /**
     * Get the client for the media
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the player for the media
     */
    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
