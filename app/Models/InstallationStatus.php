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
            // If table doesn't exist (MySQL: 42S02, SQLite: no such table, PostgreSQL: does not exist)
            $message = $e->getMessage();
            $code = $e->getCode();

            if ($code === '42S02' || // MySQL: Base table or view not found
                str_contains($message, 'no such table') || // SQLite
                str_contains($message, "doesn't exist") || // MySQL/SQLite
                str_contains($message, 'does not exist') || // PostgreSQL
                str_contains($message, 'Base table or view not found')) { // MySQL
                return null;
            }
            throw $e;
        } catch (\Exception $e) {
            // For any other exception (PDOException, etc.), return null to allow setup
            return null;
        }
    }

    /**
     * Check if system is installed.
     * In testing environment, automatically create and mark as installed if needed.
     */
    public static function isInstalled(): bool
    {
        // Allow tests to opt-out of the automatic "installed" behavior.
        if (app()->environment('testing') && config('testing.allow_uninstalled', false)) {
            try {
                $instance = self::getInstance();

                return $instance?->is_installed ?? false;
            } catch (\Exception $e) {
                return false;
            }
        }
        if (app()->environment('testing')) {
            try {
                $instance = self::getInstance();
                if (! $instance) {
                    // In testing, if no instance exists, create one marked as installed
                    try {
                        $instance = self::create([
                            'is_installed' => true,
                            'installed_at' => now(),
                        ]);

                        return true;
                    } catch (\Exception $e) {
                        // If creation fails, assume installed for testing
                        return true;
                    }
                }

                // If instance exists but not installed, mark it as installed in testing
                if (! $instance->is_installed) {
                    try {
                        $instance->update([
                            'is_installed' => true,
                            'installed_at' => $instance->installed_at ?? now(),
                        ]);
                    } catch (\Exception $e) {
                        // If update fails, assume installed for testing
                        return true;
                    }
                }

                return $instance->is_installed;
            } catch (\Exception $e) {
                // If table doesn't exist yet or any error, assume installed for testing
                return true;
            }
        }

        try {
            $instance = self::getInstance();

            return $instance?->is_installed ?? false;
        } catch (\Exception $e) {
            // If any error occurs (table doesn't exist, connection failed, etc.), assume not installed to allow setup
            return false;
        }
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
