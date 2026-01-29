<?php

namespace App\Filament\Admin\Resources\ResourceTypes\Pages;

use App\Filament\Admin\Resources\ResourceTypes\ResourceTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResourceType extends CreateRecord
{
    protected static string $resource = ResourceTypeResource::class;
}
