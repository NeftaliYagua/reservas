<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\RecurringFrequency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class RecurringRule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reservation_id',
        'frequency',
        'interval',
        'end_date',
        'occurrences',
        'days_of_week',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'frequency' => RecurringFrequency::class,
            'interval' => 'integer',
            'end_date' => 'date',
            'occurrences' => 'integer',
            'days_of_week' => 'array',
        ];
    }

    /**
     * Get the reservation template.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Get all reservations generated from this rule.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Generate occurrences based on the rule.
     */
    public function generateOccurrences(Carbon $startDate): array
    {
        $occurrences = [];
        $current = $startDate->copy();
        $count = 0;

        while (true) {
            if ($this->end_date && $current->gt($this->end_date)) {
                break;
            }

            if ($this->occurrences && $count >= $this->occurrences) {
                break;
            }

            if ($this->frequency === RecurringFrequency::WEEKLY && $this->days_of_week) {
                if (! in_array($current->dayOfWeek, $this->days_of_week)) {
                    $current->addDay();

                    continue;
                }
            }

            $occurrences[] = $current->copy();
            $count++;

            $current = match ($this->frequency) {
                RecurringFrequency::DAILY => $current->addDays($this->interval),
                RecurringFrequency::WEEKLY => $current->addWeeks($this->interval),
                RecurringFrequency::MONTHLY => $current->addMonths($this->interval),
                RecurringFrequency::YEARLY => $current->addYears($this->interval),
            };
        }

        return $occurrences;
    }

    /**
     * Get next occurrence date.
     */
    public function getNextDate(Carbon $fromDate): ?Carbon
    {
        $occurrences = $this->generateOccurrences($fromDate);

        return $occurrences[0] ?? null;
    }
}
