<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReservationStatus;
use Guava\Calendar\Contracts\Eventable;
use Guava\Calendar\ValueObjects\CalendarEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Reservation extends Model implements Eventable
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'location_id',
        'user_id',
        'resource_id',
        'service_id',
        'status',
        'start',
        'end',
        'client_count',
        'recurring_rule_id',
        'parent_reservation_id',
        'timezone',
        'notes',
        'internal_notes',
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
            'status' => ReservationStatus::class,
            'start' => 'datetime',
            'end' => 'datetime',
            'client_count' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * Get the location.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the user who made the reservation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
     * Get the recurring rule.
     */
    public function recurringRule(): BelongsTo
    {
        return $this->belongsTo(RecurringRule::class);
    }

    /**
     * Get the parent reservation (if rescheduled).
     */
    public function parentReservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'parent_reservation_id');
    }

    /**
     * Get child reservations (reschedules).
     */
    public function childReservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'parent_reservation_id');
    }

    /**
     * Calculate end time based on start and service.
     */
    public function calculateEnd(Carbon $start, Service $service): Carbon
    {
        return $start
            ->copy()
            ->addMinutes($service->buffer_before)
            ->addMinutes($service->duration)
            ->addMinutes($service->buffer_after);
    }

    /**
     * Check if reservation is recurring.
     */
    public function isRecurring(): bool
    {
        return $this->recurring_rule_id !== null;
    }

    /**
     * Check if reservation can be rescheduled.
     */
    public function canReschedule(): bool
    {
        return $this->status !== ReservationStatus::CANCELLED
            && $this->status !== ReservationStatus::COMPLETED
            && $this->start->isFuture();
    }

    /**
     * Check if reservation can be cancelled.
     */
    public function canCancel(): bool
    {
        return $this->status !== ReservationStatus::CANCELLED
            && $this->status !== ReservationStatus::COMPLETED;
    }

    /**
     * Convert the reservation to a calendar event.
     */
    public function toCalendarEvent(): CalendarEvent
    {
        return CalendarEvent::make($this)
            ->title($this->service?->name ?? 'Reservación')
            ->start($this->start)
            ->end($this->end)
            ->backgroundColor($this->getStatusColor())
            ->textColor('#ffffff')
            ->extendedProps([
                'user' => $this->user?->name,
                'resource' => $this->resource?->name,
                'status' => $this->status->value,
            ]);
    }

    /**
     * Get the color for the reservation status.
     */
    protected function getStatusColor(): string
    {
        return match ($this->status) {
            ReservationStatus::CONFIRMED => '#10b981', // green
            ReservationStatus::PENDING => '#f59e0b', // amber
            ReservationStatus::CANCELLED => '#ef4444', // red
            ReservationStatus::COMPLETED => '#6b7280', // gray
            default => '#3b82f6', // blue
        };
    }
}
