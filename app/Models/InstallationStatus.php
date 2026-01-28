<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstallationStatus extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'installation_status';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_installed',
        'installed_at',
        'installed_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_installed' => 'boolean',
            'installed_at' => 'datetime',
        ];
    }

    /**
     * Get the user who installed the system.
     */
    public function installedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'installed_by');
    }

    /**
     * Get the singleton instance.
     */
    public static function getInstance(): ?self
    {
        try {
            $instance = self::first();
            if (! $instance) {
                $instance = self::create([
                    'is_installed' => false,
                ]);
            }

            return $instance;
        } catch (\Illuminate\Database\QueryException $e) {
            // If table doesn't exist (e.g., during tests), return null
            if (str_contains($e->getMessage(), 'no such table')) {
                return null;
            }
            throw $e;
        }
    }

    /**
     * Check if system is installed.
     * In testing environment, if table doesn't exist, assume installed.
     */
    public static function isInstalled(): bool
    {
        if (app()->environment('testing')) {
            try {
                $instance = self::getInstance();

                return $instance?->is_installed ?? true;
            } catch (\Exception $e) {
                // In testing, if we can't check, assume installed
                // This allows tests to run without the table being created first
                return true;
            }
        }

        $instance = self::getInstance();

        return $instance?->is_installed ?? false;
    }

    /**
     * Mark system as installed.
     */
    public function markAsInstalled(User $user): void
    {
        $this->update([
            'is_installed' => true,
            'installed_at' => now(),
            'installed_by' => $user->id,
        ]);
    }
}
