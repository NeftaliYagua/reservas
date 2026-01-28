<?php

namespace App\Filament\Operator\Resources\ResourceTypes\Pages;

use App\Filament\Operator\Resources\ResourceTypes\ResourceTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResourceType extends CreateRecord
{
    protected static string $resource = ResourceTypeResource::class;
}
