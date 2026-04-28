<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layout extends Model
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
        'content',
        'width',
        'height',
        'background_color',
        'template_data',
        'location_id',
        'location_name',
        'is_active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'template_data' => 'array',
    ];

    /**
     * Get the client that owns the layout.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Location assigned to this layout (optional).
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
} 