<?php

namespace App\Filament\Operator\Resources\ResourceTypes\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ResourceTypeForm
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
                        Textarea::make('description')
                            ->label(__('filament.description'))
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Fieldset::make(__('filament.Options'))
                    ->schema([
                        Toggle::make('is_human')
                            ->label(__('filament.is_human'))
                            ->required(),
                    ])
                    ->columns(1),
            ]);
    }
}
