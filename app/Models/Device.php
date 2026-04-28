<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'device_id',
        'status',
        'ip_address',
        'last_seen',
        'resolution',
        'is_4k_supported'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function playlists()
    {
        return $this->belongsToMany(Playlist::class, 'device_playlist')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}
