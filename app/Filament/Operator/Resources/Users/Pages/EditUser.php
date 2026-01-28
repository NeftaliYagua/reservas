<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users\Pages;

use App\Filament\Operator\Resources\Users\UserResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if (! Auth::user()?->isAdmin() && ! Auth::user()?->isSuperuser()) {
            abort(403, 'No tienes permisos para editar usuarios.');
        }
    }
}
