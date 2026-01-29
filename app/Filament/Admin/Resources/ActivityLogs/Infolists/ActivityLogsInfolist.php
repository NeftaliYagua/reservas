<?php

namespace App\Filament\Admin\Resources\ActivityLogs\Infolists;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ActivityLogsInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Activity'))
                    ->schema([
                        TextEntry::make('log_name')
                            ->label(__('filament.log_name')),
                        TextEntry::make('description')
                            ->label(__('filament.description'))
                            ->formatStateUsing(function (?string $state, $record): string {
                                if (! $state) {
                                    return '-';
                                }

                                $modelName = $record?->subject_type ? class_basename($record->subject_type) : null;
                                if ($modelName) {
                                    $modelKey = strtolower($modelName);
                                    $actionKey = strtolower($state);
                                    $translationKey = "filament.activity_log.{$modelKey}_{$actionKey}";
                                    $translated = __($translationKey);

                                    if ($translated !== $translationKey) {
                                        return $translated;
                                    }
                                }

                                $translationKey = 'filament.activity_log.'.strtolower($state);
                                $translated = __($translationKey);

                                if ($translated !== $translationKey) {
                                    return $translated;
                                }

                                return $state;
                            })
                            ->columnSpanFull(),
                        TextEntry::make('event')
                            ->label(__('filament.event'))
                            ->formatStateUsing(function (?string $state): string {
                                if (! $state) {
                                    return '-';
                                }

                                $translationKey = 'filament.event_types.'.strtolower($state);
                                $translated = __($translationKey);

                                if ($translated !== $translationKey) {
                                    return $translated;
                                }

                                return $state;
                            })
                            ->badge(),
                    ])
                    ->columns(2),
                Fieldset::make(__('filament.Subject'))
                    ->schema([
                        TextEntry::make('subject_type')
                            ->label(__('filament.subject_type'))
                            ->formatStateUsing(function (?string $state): string {
                                if (! $state) {
                                    return '-';
                                }

                                $modelName = class_basename($state);
                                $translationKey = 'filament.model.'.strtolower($modelName);
                                $translated = __($translationKey);

                                if ($translated !== $translationKey) {
                                    return $translated;
                                }

                                return $modelName;
                            }),
                        TextEntry::make('subject_id')
                            ->label(__('filament.subject_id')),
                        TextEntry::make('causer.name')
                            ->label(__('filament.User'))
                            ->default('-'),
                    ])
                    ->columns(3),
                Fieldset::make(__('filament.Properties'))
                    ->schema([
                        TextEntry::make('properties')
                            ->label(__('filament.properties'))
                            ->formatStateUsing(function ($state): string {
                                if (! $state) {
                                    return '-';
                                }

                                return json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                            })
                            ->columnSpanFull()
                            ->copyable()
                            ->copyMessage(__('filament.properties_copied')),
                    ]),
                Fieldset::make(__('filament.created_at'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('filament.created_at'))
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label(__('filament.updated_at'))
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }
}
