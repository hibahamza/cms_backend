<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'mac_address',
        'player_type',
        'software_version',
        'hardware_model',
        'client_id',
    ];

    protected $casts = [
        'status' => 'string',
    ];
    
    /**
     * Get the client that owns the player.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
} 