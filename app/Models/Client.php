<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'company_address',
        'company_website',
        'status',
        'password',
        'location',
        'qty_of_users',
        'generated_password',
        'expires_at',
        'pendrive_path',
        'pendrive_enabled',
        'pendrive_last_scan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'expires_at' => 'datetime',
        'pendrive_enabled' => 'boolean',
        'pendrive_last_scan' => 'datetime',
    ];

    /**
     * Get the users associated with the client.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the players associated with the client.
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * MAC addresses linked to this client.
     */
    public function macAddresses(): HasMany
    {
        return $this->hasMany(ClientMacAddress::class);
    }

    /**
     * Get the remaining days until expiration.
     */
    public function getRemainingDaysAttribute(): int
    {
        if (!$this->expires_at) {
            return 0;
        }

        $now = now();
        $expiresAt = $this->expires_at;
        
        if ($expiresAt->isPast()) {
            return 0;
        }

        return $now->diffInDays($expiresAt);
    }

    /**
     * Check if the client is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if the client is active (not expired and status is active).
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && !$this->isExpired();
    }

    /**
     * Extend the client's expiration by 365 days.
     */
    public function extendSubscription(int $days = 365): void
    {
        $newExpiry = $this->expires_at ? $this->expires_at->addDays($days) : now()->addDays($days);
        $this->update([
            'expires_at' => $newExpiry,
            'status' => 'active'
        ]);
    }

    /**
     * Set initial expiration date (365 days from now).
     */
    public function setInitialExpiration(): void
    {
        if (!$this->expires_at) {
            $this->update([
                'expires_at' => now()->addDays(365)
            ]);
        }
    }

    /**
     * Check if pendrive is enabled and accessible.
     */
    public function hasPendriveAccess(): bool
    {
        return $this->pendrive_enabled && 
               $this->pendrive_path && 
               is_dir($this->pendrive_path);
    }

    /**
     * Get pendrive media files.
     */
    public function getPendriveMedia(): array
    {
        if (!$this->hasPendriveAccess()) {
            return [];
        }

        $mediaFiles = [];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];

        try {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($this->pendrive_path, \RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $extension = strtolower($file->getExtension());
                    if (in_array($extension, $allowedExtensions)) {
                        $mediaFiles[] = [
                            'id' => 'pendrive_' . md5($file->getPathname()),
                            'title' => $file->getFilename(),
                            'file_type' => $this->getMimeType($file->getExtension()),
                            'file_size' => $file->getSize(),
                            'preview_url' => $this->getPendriveUrl($file->getPathname()),
                            'path' => $file->getPathname(),
                            'relative_path' => str_replace($this->pendrive_path . DIRECTORY_SEPARATOR, '', $file->getPathname()),
                            'updated_at' => date('Y-m-d H:i:s', $file->getMTime())
                        ];
                    }
                }
            }

            // Sort by filename
            usort($mediaFiles, function($a, $b) {
                return strcmp($a['title'], $b['title']);
            });

        } catch (\Exception $e) {
            \Log::error('Error scanning pendrive: ' . $e->getMessage());
        }

        return $mediaFiles;
    }

    /**
     * Get MIME type for file extension.
     */
    private function getMimeType(string $extension): string
    {
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'webm' => 'video/webm'
        ];

        return $mimeTypes[strtolower($extension)] ?? 'application/octet-stream';
    }

    /**
     * Generate URL for pendrive file access.
     */
    private function getPendriveUrl(string $filePath): string
    {
        $relativePath = str_replace($this->pendrive_path . DIRECTORY_SEPARATOR, '', $filePath);
        $encodedPath = urlencode($relativePath);
        return url("/api/pendrive/{$this->id}/{$encodedPath}");
    }

    /**
     * Update pendrive last scan timestamp.
     */
    public function updatePendriveScan(): void
    {
        $this->update(['pendrive_last_scan' => now()]);
    }
} 