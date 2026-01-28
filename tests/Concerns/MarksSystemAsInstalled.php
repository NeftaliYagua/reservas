<?php

namespace Tests\Concerns;

use App\Models\InstallationStatus;
use Illuminate\Support\Facades\Schema;

trait MarksSystemAsInstalled
{
    /**
     * Mark the system as installed for testing purposes.
     * This should be called after migrations have run.
     */
    protected function markSystemAsInstalled(): void
    {
        if (Schema::hasTable('installation_status')) {
            $status = InstallationStatus::first();
            if (! $status) {
                InstallationStatus::create([
                    'is_installed' => true,
                    'installed_at' => now(),
                ]);
            } else {
                $status->update([
                    'is_installed' => true,
                    'installed_at' => $status->installed_at ?? now(),
                ]);
            }
        }
    }
}
