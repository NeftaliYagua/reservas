<?php

namespace App\Filament\Sudo\Resources\Users\Pages;

use App\Filament\Sudo\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
