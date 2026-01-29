<?php

namespace App\Filament\Operator\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('name')
                    ->label(__('filament.name'))
                    ->searchable(),
                TextColumn::make('duration')
                    ->label(__('filament.duration'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('price')
                    ->label(__('filament.price'))
                    ->money()
                    ->sortable(),
                TextColumn::make('buffer_before')
                    ->label(__('filament.buffer_before'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('buffer_after')
                    ->label(__('filament.buffer_after'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('capacity')
                    ->label(__('filament.capacity'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('max_advance_days')
                    ->label(__('filament.max_advance_days'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('min_advance_hours')
                    ->label(__('filament.min_advance_hours'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('resourceType.name')
                    ->label(__('filament.Resource Type'))
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label(__('filament.is_active'))
                    ->boolean(),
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
                SelectFilter::make('resource_type_id')
                    ->relationship('resourceType', 'name')
                    ->label(__('filament.Resource Type')),
                SelectFilter::make('is_active')
                    ->options([
                        1 => __('filament.active'),
                        0 => __('filament.inactive'),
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
