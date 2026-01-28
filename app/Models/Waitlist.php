<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\WaitlistStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Waitlist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'resource_id',
        'service_id',
        'user_id',
        'preferred_start',
        'preferred_end',
        'notify_when_available',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'preferred_start' => 'datetime',
            'preferred_end' => 'datetime',
            'notify_when_available' => 'boolean',
            'status' => WaitlistStatus::class,
        ];
    }

    /**
     * Get the resource.
     */
    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    /**
     * Get the service.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Notify when slot becomes available.
     */
    public function notifyWhenAvailable(): void
    {
        if ($this->notify_when_available) {
            // TODO: Implement notification logic
        }
    }

    /**
     * Book automatically if slot is available.
     */
    public function bookIfAvailable(): bool
    {
        // TODO: Implement auto-booking logic
        return false;
    }
}
