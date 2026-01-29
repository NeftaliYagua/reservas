<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Permission extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'user_id',
        'resource',
        'lista',
        'masivo',
        'crear',
        'leer',
        'editar',
        'eliminar',
    ];

    protected function casts(): array
    {
        return [
            'lista' => 'boolean',
            'masivo' => 'boolean',
            'crear' => 'boolean',
            'leer' => 'boolean',
            'editar' => 'boolean',
            'eliminar' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
}
