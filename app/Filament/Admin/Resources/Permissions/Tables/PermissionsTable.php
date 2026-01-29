<?php

namespace App\Filament\Admin\Resources\Permissions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PermissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('user_id', 'asc')
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('filament.operator'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('resource')
                    ->label(__('filament.resource'))
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('lista')
                    ->label(__('filament.lista'))
                    ->sortable(),
                ToggleColumn::make('masivo')
                    ->label(__('filament.masivo'))
                    ->sortable(),
                ToggleColumn::make('crear')
                    ->label(__('filament.crear'))
                    ->sortable(),
                ToggleColumn::make('leer')
                    ->label(__('filament.leer'))
                    ->sortable(),
                ToggleColumn::make('editar')
                    ->label(__('filament.editar'))
                    ->sortable(),
                ToggleColumn::make('eliminar')
                    ->label(__('filament.eliminar'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('filament.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label(__('filament.operator'))
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('resource')
                    ->label(__('filament.resource'))
                    ->options(fn () => \App\Models\Permission::query()
                        ->distinct()
                        ->pluck('resource', 'resource')
                        ->filter()
                        ->toArray()),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
