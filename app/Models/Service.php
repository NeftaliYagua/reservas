<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Service extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'duration',
        'price',
        'buffer_before',
        'buffer_after',
        'capacity',
        'max_advance_days',
        'min_advance_hours',
        'resource_type_id',
        'is_active',
        'metadata',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'price' => 'decimal:2',
            'buffer_before' => 'integer',
            'buffer_after' => 'integer',
            'capacity' => 'integer',
            'max_advance_days' => 'integer',
            'min_advance_hours' => 'integer',
            'is_active' => 'boolean',
            'metadata' => 'array',
        ];
    }

    /**
     * Get the resource type required for this service.
     */
    public function resourceType(): BelongsTo
    {
        return $this->belongsTo(ResourceType::class);
    }

    /**
     * Get all reservations for this service.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get all cancellation policies for this service.
     */
    public function cancellationPolicies(): HasMany
    {
        return $this->hasMany(CancellationPolicy::class);
    }

    /**
     * Get all reminders for this service.
     */
    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    /**
     * Get all waitlist entries for this service.
     */
    public function waitlist(): HasMany
    {
        return $this->hasMany(Waitlist::class);
    }

    /**
     * Get total duration including buffers.
     */
    public function getTotalDuration(): int
    {
        return $this->duration + $this->buffer_before + $this->buffer_after;
    }

    /**
     * Check if service is available for booking.
     */
    public function isAvailableForBooking(): bool
    {
        return $this->is_active;
    }

    /**
     * Get the activity log options.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->logOnly($this->fillable);
    }

    /**
     * Get the string representation of the service.
     */
    public function __toString(): string
    {
        return $this->name;
    }
}
