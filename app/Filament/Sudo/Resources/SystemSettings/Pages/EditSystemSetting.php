<?php

namespace App\Filament\Sudo\Resources\SystemSettings\Pages;

use App\Filament\Sudo\Resources\SystemSettings\SystemSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSystemSetting extends EditRecord
{
    protected static string $resource = SystemSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
