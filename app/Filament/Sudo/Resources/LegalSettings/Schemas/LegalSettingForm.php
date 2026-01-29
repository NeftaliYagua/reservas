<?php

namespace App\Filament\Sudo\Resources\LegalSettings\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class LegalSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Business'))
                    ->schema([
                        TextInput::make('business_name')
                            ->required(),
                        TextInput::make('trade_registry'),
                        Textarea::make('legal_address')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->tel()
                            ->required(),
                        TextInput::make('email')
                            ->label(__('filament.email_address'))
                            ->email()
                            ->required(),
                        TextInput::make('tax_id'),
                    ])
                    ->columns(1),

                Fieldset::make(__('filament.Additional'))
                    ->schema([
                        Textarea::make('additional_info')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }
}
