<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users;

use App\Filament\Operator\Resources\Users\Pages\CreateUser;
use App\Filament\Operator\Resources\Users\Pages\EditUser;
use App\Filament\Operator\Resources\Users\Pages\ListUsers;
use App\Filament\Operator\Resources\Users\Pages\ViewUser;
use App\Filament\Operator\Resources\Users\Schemas\UserForm;
use App\Filament\Operator\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Seguridad';

    protected static ?int $navigationSort = 21;

    protected static ?string $modelLabel = 'usuario';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewUser::class,
            EditUser::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
