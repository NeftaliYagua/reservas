<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class CancellationPolicy extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'service_id',
        'notice',
        'refund_percentage',
        'fee_amount',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'notice' => 'integer',
            'refund_percentage' => 'decimal:2',
            'fee_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the service.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Check if reservation can be cancelled.
     */
    public function canCancel(Reservation $reservation): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $hoursUntilStart = now()->diffInHours($reservation->start, false);

        return $hoursUntilStart >= $this->notice;
    }

    /**
     * Calculate refund amount.
     */
    public function calculateRefund(Reservation $reservation): float
    {
        $servicePrice = $reservation->service->price;

        return ($servicePrice * $this->refund_percentage) / 100;
    }

    /**
     * Calculate cancellation fee.
     */
    public function calculateFee(Reservation $reservation): float
    {
        return $this->fee_amount ?? 0;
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
     * Get the string representation of the cancellation policy.
     */
    public function __toString(): string
    {
        return $this->service?->name ?? '';
    }
}
