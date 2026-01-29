<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->where('role', '!=', UserRole::SUPERUSER->value);
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn () => Auth::user()?->isAdmin() || Auth::user()?->isSuperuser()),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Todos')
                ->badge(User::where('role', '!=', UserRole::SUPERUSER->value)->count())
                ->icon('heroicon-o-users')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('role', '!=', UserRole::SUPERUSER->value)),
            'staff' => Tab::make('Recursos')
                ->badge(User::where('role', UserRole::STAFF)->count())
                ->icon(UserRole::STAFF->getIcon())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('role', UserRole::STAFF)),
            'operator' => Tab::make('Operadores')
                ->badge(User::where('role', UserRole::OPERATOR)->count())
                ->icon(UserRole::OPERATOR->getIcon())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('role', UserRole::OPERATOR)),
            'admin' => Tab::make('Administradores')
                ->badge(User::where('role', UserRole::ADMIN)->count())
                ->icon(UserRole::ADMIN->getIcon())
                ->modifyQueryUsing(fn (Builder $query) => $query->where('role', UserRole::ADMIN)),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'all';
    }
}
