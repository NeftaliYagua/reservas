<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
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

    public int $currentStep = 1;

    public const TOTAL_STEPS = 3;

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
        $this->business_name = env('COMPANY_NAME', '');
        $this->trade_registry = env('COMPANY_TRADE_REGISTRY');
        $this->legal_address = env('COMPANY_ADDRESS', '');
        $this->phone = env('COMPANY_PHONE', '');
        $this->contact_email = env('COMPANY_EMAIL', '');
        $this->tax_id = env('COMPANY_NIF');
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
            default => [],
        };

        $this->validate($rules);
    }

    public function save(): void
    {
        $this->validateStep(2);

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

            $envFile = base_path('.env');
            if (file_exists($envFile)) {
                $envContent = file_get_contents($envFile);
                $envContent = preg_replace('/^COMPANY_NAME=.*$/m', "COMPANY_NAME={$this->business_name}", $envContent);
                $envContent = preg_replace('/^COMPANY_TRADE_REGISTRY=.*$/m', "COMPANY_TRADE_REGISTRY={$this->trade_registry}", $envContent);
                $envContent = preg_replace('/^COMPANY_ADDRESS=.*$/m', "COMPANY_ADDRESS={$this->legal_address}", $envContent);
                $envContent = preg_replace('/^COMPANY_PHONE=.*$/m', "COMPANY_PHONE={$this->phone}", $envContent);
                $envContent = preg_replace('/^COMPANY_EMAIL=.*$/m', "COMPANY_EMAIL={$this->contact_email}", $envContent);
                $envContent = preg_replace('/^COMPANY_NIF=.*$/m', "COMPANY_NIF={$this->tax_id}", $envContent);

                if (! str_contains($envContent, 'COMPANY_NAME=')) {
                    $envContent .= "\nCOMPANY_NAME={$this->business_name}\n";
                }
                if (! str_contains($envContent, 'COMPANY_TRADE_REGISTRY=')) {
                    $envContent .= "COMPANY_TRADE_REGISTRY={$this->trade_registry}\n";
                }
                if (! str_contains($envContent, 'COMPANY_ADDRESS=')) {
                    $envContent .= "COMPANY_ADDRESS={$this->legal_address}\n";
                }
                if (! str_contains($envContent, 'COMPANY_PHONE=')) {
                    $envContent .= "COMPANY_PHONE={$this->phone}\n";
                }
                if (! str_contains($envContent, 'COMPANY_EMAIL=')) {
                    $envContent .= "COMPANY_EMAIL={$this->contact_email}\n";
                }
                if (! str_contains($envContent, 'COMPANY_NIF=')) {
                    $envContent .= "COMPANY_NIF={$this->tax_id}\n";
                }

                file_put_contents($envFile, $envContent);
            }
        });

        if ($this->isEditMode) {
            session()->flash('message', 'Configuración actualizada correctamente.');
            redirect()->route('filament.admin.pages.dashboard');
        } else {
            redirect()->route('filament.admin.auth.login');
        }
    }

    public function render(): View|Factory
    {
        return view('livewire.setup-wizard')
            ->layout('components.layouts.setup');
    }
}
