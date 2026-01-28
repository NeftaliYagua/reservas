<?php

namespace App\Filament\Sudo\Resources\SystemSettings\Pages;

use App\Filament\Sudo\Resources\SystemSettings\SystemSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSystemSetting extends CreateRecord
{
    protected static string $resource = SystemSettingResource::class;
}
