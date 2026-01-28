<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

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
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (User $user): void {
            if ($user->status === null) {
                $user->status = true;
            }
        });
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
        return $this->role === UserRole::SUPERUSER;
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
     */
    public function canManageOperations(): bool
    {
        return $this->isOperator() || $this->isAdmin() || $this->isSuperuser();
    }

    /**
     * Check if user can access a Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'operator' => $this->canManageOperations() && ($this->status ?? true),
            'resource' => $this->isStaff() && ($this->status ?? true),
            'sudo' => $this->isSuperuser() && ($this->status ?? true),
            default => false,
        };
    }
}
