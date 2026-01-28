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
    public static function getInstance(): self
    {
        $instance = self::first();
        if (!$instance) {
            $instance = self::create([
                'is_installed' => false,
            ]);
        }
        return $instance;
    }

    /**
     * Check if system is installed.
     */
    public static function isInstalled(): bool
    {
        return self::getInstance()->is_installed;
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
