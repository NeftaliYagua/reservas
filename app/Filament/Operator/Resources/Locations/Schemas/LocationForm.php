<?php

namespace App\Filament\Operator\Resources\Locations\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Details'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('filament.name'))
                            ->required(),
                        Textarea::make('address')
                            ->label(__('filament.address'))
                            ->columnSpanFull(),
                        TextInput::make('timezone')
                            ->label(__('filament.Timezone'))
                            ->required()
                            ->default('UTC'),
                    ])
                    ->columns(1),

                Fieldset::make(__('filament.Options'))
                    ->schema([
                        Toggle::make('is_active')
                            ->label(__('filament.is_active'))
                            ->required(),
                    ])
                    ->columns(1),
            ]);
    }
}
