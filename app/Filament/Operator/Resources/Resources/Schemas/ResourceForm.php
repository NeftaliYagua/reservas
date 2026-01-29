<?php

namespace App\Filament\Operator\Resources\Resources\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Details'))
                    ->schema([
                        Select::make('resource_type_id')
                            ->label(__('filament.Resource Type'))
                            ->relationship('resourceType', 'name')
                            ->required(),
                        TextInput::make('name')
                            ->label(__('filament.name'))
                            ->required(),
                        Textarea::make('description')
                            ->label(__('filament.description'))
                            ->columnSpanFull(),
                        Select::make('user_id')
                            ->label(__('filament.User'))
                            ->relationship('user', 'name'),
                    ])
                    ->columns(1),

                Fieldset::make(__('filament.Options'))
                    ->schema([
                        TextInput::make('capacity')
                            ->label(__('filament.capacity'))
                            ->required()
                            ->numeric()
                            ->default(1),
                        Toggle::make('is_active')
                            ->label(__('filament.is_active'))
                            ->required(),
                    ])
                    ->columns(2),

                Fieldset::make(__('filament.Metadata'))
                    ->schema([
                        KeyValue::make('metadata')
                            ->label(__('filament.metadata'))
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }
}
