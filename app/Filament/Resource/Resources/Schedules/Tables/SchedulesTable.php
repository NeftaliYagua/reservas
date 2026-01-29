<?php

namespace App\Filament\Resource\Resources\Schedules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        $user = Auth::user();
        $hasResource = $user && $user->resource;

        return $table
            ->columns([
                TextColumn::make('resource.name')
                    ->label(__('filament.Resource'))
                    ->searchable()
                    ->hidden($hasResource),
                TextColumn::make('user.name')
                    ->label(__('filament.User'))
                    ->searchable()
                    ->hidden($hasResource),
                TextColumn::make('day_of_week')
                    ->label(__('filament.day_of_week'))
                    ->formatStateUsing(fn (int $state): string => match ($state) {
                        0 => __('filament.Sunday'),
                        1 => __('filament.Monday'),
                        2 => __('filament.Tuesday'),
                        3 => __('filament.Wednesday'),
                        4 => __('filament.Thursday'),
                        5 => __('filament.Friday'),
                        6 => __('filament.Saturday'),
                        default => (string) $state,
                    })
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label(__('filament.start_time'))
                    ->time()
                    ->sortable(),
                TextColumn::make('end_time')
                    ->label(__('filament.end_time'))
                    ->time()
                    ->sortable(),
                IconColumn::make('is_available')
                    ->label(__('filament.is_available'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('filament.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('filament.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_available')
                    ->label(__('filament.is_available'))
                    ->options([
                        1 => __('filament.Available'),
                        0 => __('filament.Unavailable'),
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
