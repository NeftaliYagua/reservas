<?php

namespace App\Filament\Resource\Resources\Reservations\Tables;

use App\Enums\ReservationStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('filament.Client'))
                    ->searchable(),
                TextColumn::make('resource.name')
                    ->label(__('filament.Resource'))
                    ->searchable(),
                TextColumn::make('service.name')
                    ->label(__('filament.Service'))
                    ->searchable(),
                TextColumn::make('status')
                    ->label(__('filament.Status'))
                    ->badge()
                    ->searchable(),
                TextColumn::make('start')
                    ->label(__('filament.Start'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('end')
                    ->label(__('filament.End'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('timezone')
                    ->label(__('filament.Timezone'))
                    ->searchable(),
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
                SelectFilter::make('status')
                    ->label(__('filament.Status'))
                    ->options(ReservationStatus::class),
                SelectFilter::make('resource_id')
                    ->label(__('filament.Resource'))
                    ->relationship('resource', 'name'),
                SelectFilter::make('service_id')
                    ->label(__('filament.Service'))
                    ->relationship('service', 'name'),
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
