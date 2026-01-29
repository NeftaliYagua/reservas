<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users\Tables;

use App\Enums\UserRole;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        $canManage = fn () => Auth::user()?->isAdmin() || Auth::user()?->isSuperuser();

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament.name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('filament.email_address'))
                    ->sortable()
                    ->searchable(),
                ToggleColumn::make('status')
                    ->label(__('filament.status'))
                    ->sortable()
                    ->disabled(fn () => ! $canManage()),
                TextColumn::make('role')
                    ->label(__('filament.role'))
                    ->sortable()
                    ->badge()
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
                SelectFilter::make('role')
                    ->label(__('filament.role'))
                    ->options(UserRole::class),
            ])
            ->actions([
                ViewAction::make()->iconButton()->color('info'),
                EditAction::make()
                    ->iconButton()
                    ->visible($canManage),
                DeleteAction::make()
                    ->iconButton()
                    ->visible($canManage),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible($canManage),
                ]),
            ]);
    }
}
