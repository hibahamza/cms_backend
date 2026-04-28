<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
        'client_id',
        'player_id',
        'path',
        'type'
    ];

    // Treat folder as a playlist-like container of media
    public function playlistLikeMedia()
    {
        return $this->hasMany(Media::class, 'folder_path', 'path');
    }

    /**
     * Get the parent folder
     */
    public function parent()
    {
        return $this->belongsTo(MediaFolder::class, 'parent_id');
    }

    /**
     * Get the child folders
     */
    public function children()
    {
        return $this->hasMany(MediaFolder::class, 'parent_id');
    }

    /**
     * Get all media in this folder
     */
    public function media()
    {
        return $this->hasMany(Media::class, 'folder_path', 'path');
    }

    /**
     * Get the client that owns the folder
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the player associated with the folder
     */
    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
