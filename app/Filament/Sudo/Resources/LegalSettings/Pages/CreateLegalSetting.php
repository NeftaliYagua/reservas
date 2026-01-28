<?php

namespace App\Filament\Sudo\Resources\LegalSettings\Pages;

use App\Filament\Sudo\Resources\LegalSettings\LegalSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLegalSetting extends CreateRecord
{
    protected static string $resource = LegalSettingResource::class;
}
