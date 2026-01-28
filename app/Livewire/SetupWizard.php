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
use Illuminate\Support\Facades\Auth;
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

    // Timezone (not used in form, but may be set by Livewire from session)
    public ?string $timezone = null;

    public int $currentStep = 1;

    public const TOTAL_STEPS = 4;

    public bool $isEditMode = false;

    public function mount(): void
    {
        $isInstalled = InstallationStatus::isInstalled();
        $user = Auth::user();

        if ($isInstalled) {
            if (! $user || ! $user->isSuperuser()) {
                redirect()->route('login');

                return;
            }
            $this->isEditMode = true;
            $this->loadExistingData();
        }

        // Timezone is fixed to Colombia in app config
    }

    protected function loadExistingData(): void
    {
        $legal = LegalSetting::getInstance();
        $this->business_name = $legal->business_name ?? '';
        $this->trade_registry = $legal->trade_registry;
        $this->legal_address = $legal->legal_address ?? '';
        $this->phone = $legal->phone ?? '';
        $this->contact_email = $legal->email ?? '';
        $this->tax_id = $legal->tax_id;

        $firstLocation = Location::first();
        if ($firstLocation) {
            $this->location_name = $firstLocation->name;
            $this->location_address = $firstLocation->address;
        }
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

    public function rules(): array
    {
        $step = $this->currentStep ?? 1;

        return match ($step) {
            1 => $this->isEditMode ? [] : [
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
            ],
            4 => [
                'name' => $this->isEditMode ? 'nullable' : 'required|string|max:255',
                'email' => $this->isEditMode ? 'nullable' : 'required|email|unique:users,email|max:255',
                'password' => $this->isEditMode ? 'nullable' : 'required|string|min:8|confirmed',
                'business_name' => 'required|string|max:255',
                'legal_address' => 'required|string',
                'phone' => 'required|string|max:50',
                'contact_email' => 'required|email|max:255',
            ],
            default => [],
        };
    }

    protected function validateStep(int $step): void
    {
        $rules = match ($step) {
            1 => $this->isEditMode ? [] : [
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
            ],
            4 => [
                'name' => $this->isEditMode ? 'nullable' : 'required|string|max:255',
                'email' => $this->isEditMode ? 'nullable' : 'required|email|unique:users,email|max:255',
                'password' => $this->isEditMode ? 'nullable' : 'required|string|min:8|confirmed',
                'business_name' => 'required|string|max:255',
                'legal_address' => 'required|string',
                'phone' => 'required|string|max:50',
                'contact_email' => 'required|email|max:255',
            ],
            default => [],
        };

        $this->validate($rules);
    }

    public function save(): void
    {
        $this->validateStep(4);

        DB::transaction(function () {
            if (! $this->isEditMode) {
                $superuser = User::create([
                    'name' => $this->name,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'role' => UserRole::SUPERUSER,
                ]);

                InstallationStatus::getInstance()->markAsInstalled($superuser);
            }

            LegalSetting::getInstance()->updateSettings([
                'business_name' => $this->business_name,
                'trade_registry' => $this->trade_registry,
                'legal_address' => $this->legal_address,
                'phone' => $this->phone,
                'email' => $this->contact_email,
                'tax_id' => $this->tax_id,
            ]);

            $firstLocation = Location::first();
            if (! empty($this->location_name)) {
                if ($firstLocation) {
                    $firstLocation->update([
                        'name' => $this->location_name,
                        'address' => $this->location_address,
                        'timezone' => config('app.timezone', 'America/Bogota'),
                    ]);
                } else {
                    Location::create([
                        'name' => $this->location_name,
                        'address' => $this->location_address,
                        'timezone' => config('app.timezone', 'America/Bogota'),
                        'is_active' => true,
                    ]);
                }
            }
        });

        if ($this->isEditMode) {
            session()->flash('message', 'Configuración actualizada correctamente.');
            redirect()->route('filament.sudo.pages.dashboard');
        } else {
            redirect()->route('filament.sudo.auth.login');
        }
    }

    public function render(): View|Factory
    {
        return view('livewire.setup-wizard')
            ->layout('components.layouts.setup');
    }
}
