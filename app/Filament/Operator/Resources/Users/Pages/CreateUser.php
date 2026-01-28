<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users\Pages;

use App\Filament\Operator\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function mount(): void
    {
        parent::mount();

        if (! Auth::user()?->isAdmin() && ! Auth::user()?->isSuperuser()) {
            abort(403, 'No tienes permisos para crear usuarios.');
        }
    }
}
