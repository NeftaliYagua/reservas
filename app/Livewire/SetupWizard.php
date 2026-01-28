<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\LegalSetting;
use App\Models\Location;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class SetupWizard extends Component
{
    // Step 1: Superuser
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    // Step 2: Legal
    public string $business_name = '';
    public ?string $trade_registry = null;
    public string $legal_address = '';
    public string $phone = '';
    public string $contact_email = '';
    public ?string $tax_id = null;

    // Step 3: Location
    public ?string $location_name = null;
    public ?string $location_address = null;
    public string $timezone = '';

    public int $currentStep = 1;
    public const TOTAL_STEPS = 4;

    public function mount(): void
    {
        if (InstallationStatus::isInstalled()) {
            redirect()->route('login');
        }

        $this->timezone = config('app.timezone', 'UTC');
    }

    public function nextStep(): void
    {
        if ($this->currentStep < self::TOTAL_STEPS) {
            $this->validateStep($this->currentStep);
            $this->currentStep++;
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    protected function validateStep(int $step): void
    {
        $rules = match ($step) {
            1 => [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email|max:255',
                'password' => 'required|string|min:8|confirmed',
                'password_confirmation' => 'required|string',
            ],
            2 => [
                'business_name' => 'required|string|max:255',
                'legal_address' => 'required|string',
                'phone' => 'required|string|max:50',
                'contact_email' => 'required|email|max:255',
                'trade_registry' => 'nullable|string|max:255',
                'tax_id' => 'nullable|string|max:50',
            ],
            3 => [
                'location_name' => 'nullable|string|max:255',
                'location_address' => 'nullable|string',
                'timezone' => 'nullable|string|max:255',
            ],
            default => [],
        };

        $this->validate($rules);
    }

    public function save(): void
    {
        $this->validateStep(4);

        DB::transaction(function () {
            $superuser = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => UserRole::SUPERUSER,
            ]);

            LegalSetting::getInstance()->updateSettings([
                'business_name' => $this->business_name,
                'trade_registry' => $this->trade_registry,
                'legal_address' => $this->legal_address,
                'phone' => $this->phone,
                'email' => $this->contact_email,
                'tax_id' => $this->tax_id,
            ]);

            if (! empty($this->location_name)) {
                Location::create([
                    'name' => $this->location_name,
                    'address' => $this->location_address,
                    'timezone' => $this->timezone ?: config('app.timezone', 'UTC'),
                    'is_active' => true,
                ]);
            }

            InstallationStatus::getInstance()->markAsInstalled($superuser);
        });

        redirect()->route('login');
    }

    public function render(): View|Factory
    {
        return view('livewire.setup-wizard')
            ->layout('components.layouts.setup');
    }
}
