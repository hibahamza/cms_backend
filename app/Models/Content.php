<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'title',
        'description',
        'content_type',
        'content_data',
        'category',
        'tags',
        'is_active',
        'is_published',
        'scheduled_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'tags' => 'array',
        'scheduled_at' => 'datetime',
    ];

    /**
     * Get the client that owns the content.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
} 