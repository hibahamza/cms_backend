<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'latitude',
        'longitude',
        'description',
        'contact_person',
        'contact_email',
        'contact_phone',
        'status',
    ];

    /**
     * Get the client that owns the location.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
} 