<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'name',
        'description',
        'playlist_group_id',
        'display_duration',
        'auto_play',
        'loop_playlist',
        'transition_duration',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'auto_play' => 'boolean',
        'loop_playlist' => 'boolean',
        'display_duration' => 'integer',
        'transition_duration' => 'integer',
    ];

    /**
     * Get the client that owns the playlist.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the group that owns the playlist.
     */
    public function playlistGroup()
    {
        return $this->belongsTo(PlaylistGroup::class, 'playlist_group_id');
    }

    /**
     * Get the media items for the playlist.
     */
    public function media()
    {
        return $this->belongsToMany(Media::class, 'playlist_media')
            ->withPivot('order')
            ->withTimestamps()
            ->orderBy('playlist_media.order');
    }

    public function devices()
    {
        return $this->belongsToMany(Device::class, 'device_playlist')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}
