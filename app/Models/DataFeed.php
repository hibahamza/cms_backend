<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataFeed extends Model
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
        'feed_url',
        'feed_type',
        'update_frequency',
        'cache_duration',
        'is_active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'cache_duration' => 'integer'
    ];

    /**
     * Get the client that owns the data feed.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
} 