<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\Service;
use App\Models\User;
use App\Policies\PermissionPolicy;
use App\Policies\ReservationPolicy;
use App\Policies\ResourcePolicy;
use App\Policies\ResourceTypePolicy;
use App\Policies\ServicePolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;

class AppServiceProvider extends AuthServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Reservation::class => ReservationPolicy::class,
        User::class => UserPolicy::class,
        Resource::class => ResourcePolicy::class,
        ResourceType::class => ResourceTypePolicy::class,
        Service::class => ServicePolicy::class,
        Permission::class => PermissionPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
