<?php

namespace App\Filament\Admin\Resources\ResourceTypes;

use App\Filament\Admin\Resources\ResourceTypes\Pages\CreateResourceType;
use App\Filament\Admin\Resources\ResourceTypes\Pages\EditResourceType;
use App\Filament\Admin\Resources\ResourceTypes\Pages\ListResourceTypes;
use App\Filament\Admin\Resources\ResourceTypes\Schemas\ResourceTypeForm;
use App\Filament\Admin\Resources\ResourceTypes\Tables\ResourceTypesTable;
use App\Models\ResourceType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ResourceTypeResource extends Resource
{
    protected static ?string $model = ResourceType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('filament.Resource Types');
    }

    public static function getLabel(): string
    {
        return __('filament.Resource Type');
    }

    public static function getPluralLabel(): string
    {
        return __('filament.Resource Types');
    }

    public static function form(Schema $schema): Schema
    {
        return ResourceTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResourceTypesTable::configure($table);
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
            'index' => ListResourceTypes::route('/'),
            'create' => CreateResourceType::route('/create'),
            'edit' => EditResourceType::route('/{record}/edit'),
        ];
    }
}
