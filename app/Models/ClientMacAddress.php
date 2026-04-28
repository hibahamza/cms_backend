<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientMacAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'mac_address',
        'device_name',
        'location',
        'hardware_model',
        'software_version',
        'playlist_group_id',
    ];

    public function playlistGroup()
    {
        return $this->belongsTo(PlaylistGroup::class, 'playlist_group_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}


