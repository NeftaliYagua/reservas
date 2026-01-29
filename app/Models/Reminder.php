<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReminderType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Reminder extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'service_id',
        'type',
        'timing',
        'template',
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
            'type' => ReminderType::class,
            'timing' => 'array',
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
     * Check if reminder should be sent.
     */
    public function shouldSend(Reservation $reservation): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $timing = $this->timing;
        $unit = $timing['unit'] ?? 'hours';
        $value = $timing['value'] ?? 0;

        $targetTime = match ($unit) {
            'hours' => $reservation->start->copy()->subHours($value),
            'days' => $reservation->start->copy()->subDays($value),
            'minutes' => $reservation->start->copy()->subMinutes($value),
            default => $reservation->start->copy()->subHours($value),
        };

        return now()->gte($targetTime) && now()->lt($targetTime->copy()->addHour());
    }

    /**
     * Send reminder.
     */
    public function send(Reservation $reservation): void
    {
        // TODO: Implement sending logic based on type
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
     * Get the string representation of the reminder.
     */
    public function __toString(): string
    {
        return $this->service?->name ?? '';
    }
}
