<?php

namespace App\Filament\Operator\Resources\ResourceTypes\Pages;

use App\Filament\Operator\Resources\ResourceTypes\ResourceTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResourceTypes extends ListRecords
{
    protected static string $resource = ResourceTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
