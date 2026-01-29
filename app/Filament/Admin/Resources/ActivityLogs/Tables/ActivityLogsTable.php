<?php

namespace App\Filament\Admin\Resources\ActivityLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('log_name')
                    ->label(__('filament.log_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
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
                    ->searchable()
                    ->wrap()
                    ->limit(100),
                TextColumn::make('subject_type')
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
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('causer.name')
                    ->label(__('filament.user'))
                    ->searchable()
                    ->sortable()
                    ->default('-'),
                TextColumn::make('event')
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
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('filament.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('log_name')
                    ->label(__('filament.log_name'))
                    ->options(fn () => \Spatie\Activitylog\Models\Activity::query()
                        ->distinct()
                        ->pluck('log_name', 'log_name')
                        ->filter()
                        ->toArray()),
                SelectFilter::make('event')
                    ->label(__('filament.event'))
                    ->options(fn () => \Spatie\Activitylog\Models\Activity::query()
                        ->distinct()
                        ->pluck('event', 'event')
                        ->filter()
                        ->toArray()),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultPaginationPageOption(25)
            ->paginated([10, 25, 50, 100]);
    }
}
