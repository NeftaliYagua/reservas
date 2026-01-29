<?php

namespace App\Filament\Admin\Resources\Resources;

use App\Filament\Admin\Resources\Resources\Pages\CreateResource;
use App\Filament\Admin\Resources\Resources\Pages\EditResource;
use App\Filament\Admin\Resources\Resources\Pages\ListResources;
use App\Filament\Admin\Resources\Resources\Schemas\ResourceForm;
use App\Filament\Admin\Resources\Resources\Tables\ResourcesTable;
use App\Models\Resource as ResourceModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ResourceResource extends Resource
{
    protected static ?string $model = ResourceModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|UnitEnum|null $navigationGroup = 'Inventario';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('filament.Resources');
    }

    public static function getLabel(): string
    {
        return __('filament.Resource');
    }

    public static function getPluralLabel(): string
    {
        return __('filament.Resources');
    }

    public static function form(Schema $schema): Schema
    {
        return ResourceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResourcesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResources::route('/'),
            'create' => CreateResource::route('/create'),
            'edit' => EditResource::route('/{record}/edit'),
        ];
    }
}
