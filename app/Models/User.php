<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, LogsActivity, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'status' => 'boolean',
        ];
    }

    /**
     * Store the original role before saving.
     */
    protected ?UserRole $originalRole = null;

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (User $user): void {
            if ($user->status === null) {
                $user->status = true;
            }

            if ($user->exists) {
                $originalRoleValue = $user->getOriginal('role');
                if ($originalRoleValue instanceof UserRole) {
                    $user->originalRole = $originalRoleValue;
                } elseif (is_string($originalRoleValue)) {
                    $user->originalRole = UserRole::from($originalRoleValue);
                } else {
                    $user->originalRole = $user->role;
                }
            } else {
                $user->originalRole = null;
            }
        });

        static::saved(function (User $user): void {
            if ($user->role === UserRole::OPERATOR) {
                $user->syncOperatorPermissions();
            } elseif ($user->originalRole === UserRole::OPERATOR && $user->role !== UserRole::OPERATOR) {
                $user->permissions()->delete();
            }
        });
    }

    /**
     * Booted method for model events.
     */
    protected static function booted(): void
    {
        //
    }

    /**
     * Get the resource associated with this user (if staff).
     */
    public function resource(): HasOne
    {
        return $this->hasOne(Resource::class);
    }

    /**
     * Get all reservations made by this user.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get all permissions for this user.
     */
    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }

    /**
     * Get all schedules for this user (if staff).
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Get all activity logs caused by this user.
     */
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'causer');
    }

    /**
     * Check if user has a specific permission action on a resource.
     */
    public function hasPermission(string $resource, string $action): bool
    {
        return $this->permissions()
            ->where('resource', $resource)
            ->where($action, true)
            ->exists();
    }

    /**
     * Get permission for a specific resource.
     */
    public function getPermissionForResource(string $resource): ?Permission
    {
        return $this->permissions()->where('resource', $resource)->first();
    }

    /**
     * Check if user is a client.
     */
    public function isClient(): bool
    {
        return $this->role === UserRole::CLIENT;
    }

    /**
     * Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->role === UserRole::STAFF;
    }

    /**
     * Check if user is an operator.
     */
    public function isOperator(): bool
    {
        return $this->role === UserRole::OPERATOR;
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    /**
     * Check if user is a superuser.
     */
    public function isSuperuser(): bool
    {
        return $this->role === UserRole::SUPERUSER && env('SYSTEM_SUDO', '0') === '1';
    }

    /**
     * Check if user can parameterize (admin or superuser).
     */
    public function canParameterize(): bool
    {
        return $this->isAdmin() || $this->isSuperuser();
    }

    /**
     * Check if user can manage operations (operator, admin, or superuser).
     * Superusers can access admin panel when SYSTEM_SUDO=1.
     */
    public function canManageOperations(): bool
    {
        return $this->isOperator() || $this->isAdmin() || $this->isSuperuser();
    }

    /**
     * Check if user can access a Filament panel.
     * Admin panel: accessible by operators, admins, and superusers (when SYSTEM_SUDO=1).
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->canManageOperations() && ($this->status ?? true),
            'resource' => $this->isStaff() && ($this->status ?? true),
            default => false,
        };
    }

    /**
     * Get default operator resources.
     *
     * @return array<string>
     */
    protected static function getDefaultOperatorResources(): array
    {
        return [
            'Reservaciones',
            'Usuarios',
            'Recursos',
            'Servicios',
        ];
    }

    /**
     * Sync operator permissions for this user.
     * Creates default permissions for each resource with all actions enabled.
     */
    public function syncOperatorPermissions(): void
    {
        $resources = static::getDefaultOperatorResources();

        foreach ($resources as $resource) {
            Permission::updateOrCreate(
                [
                    'user_id' => $this->id,
                    'resource' => $resource,
                ],
                [
                    'lista' => true,
                    'masivo' => true,
                    'crear' => true,
                    'leer' => true,
                    'editar' => true,
                    'eliminar' => true,
                ]
            );
        }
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
     * Get the Filament avatar URL.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        $avatar = $this->avatar;

        return ! $avatar ? null : '/storage/'.$avatar;
    }

    /**
     * Get the string representation of the user.
     */
    public function __toString(): string
    {
        return $this->name;
    }
}
