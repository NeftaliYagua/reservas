<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users\Pages;

use App\Filament\Operator\Resources\Users\UserResource;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected static ?string $title = 'Ver usuario';
}
