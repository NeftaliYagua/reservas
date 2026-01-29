<?php

namespace App\Filament\Operator\Resources\Reservations\Tables;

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
                    ->label(__('filament.User'))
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
                TextColumn::make('client_count')
                    ->label(__('filament.Client count'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('recurringRule.id')
                    ->label(__('filament.Recurring rule'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ReservationStatus::class),
                SelectFilter::make('resource_id')
                    ->relationship('resource', 'name')
                    ->label(__('filament.Resource')),
                SelectFilter::make('service_id')
                    ->relationship('service', 'name')
                    ->label(__('filament.Service')),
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
