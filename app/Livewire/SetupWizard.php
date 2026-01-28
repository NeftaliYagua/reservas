<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\LegalSetting;
use App\Models\Location;
use App\Models\User;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class SetupWizard extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    public int $currentStep = 1;
    public const TOTAL_STEPS = 4;

    public function mount(): void
    {
        if (InstallationStatus::isInstalled()) {
            redirect()->route('login');
        }

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        $step = $this->currentStep;

        return $schema
            ->components([
                ...$this->getStepSchema($step),
            ])
            ->statePath('data');
    }

    protected function getStepSchema(int $step): array
    {
        return match ($step) {
            1 => [
                TextInput::make('name')
                    ->label('Nombre completo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email()
                    ->required()
                    ->unique('users', 'email')
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->confirmed(),
                TextInput::make('password_confirmation')
                    ->label('Confirmar contraseña')
                    ->password()
                    ->required(),
            ],
            2 => [
                TextInput::make('business_name')
                    ->label('Nombre comercial')
                    ->required()
                    ->maxLength(255),
                TextInput::make('trade_registry')
                    ->label('Registro de comercio')
                    ->maxLength(255),
                Textarea::make('legal_address')
                    ->label('Dirección legal')
                    ->required()
                    ->rows(3),
                TextInput::make('phone')
                    ->label('Teléfono principal')
                    ->tel()
                    ->required()
                    ->maxLength(50),
                TextInput::make('contact_email')
                    ->label('Email de contacto')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('tax_id')
                    ->label('NIT/RUT')
                    ->maxLength(50),
            ],
            3 => [
                TextInput::make('location_name')
                    ->label('Nombre de la ubicación')
                    ->maxLength(255),
                Textarea::make('location_address')
                    ->label('Dirección')
                    ->rows(3),
                TextInput::make('timezone')
                    ->label('Zona horaria')
                    ->default(config('app.timezone'))
                    ->maxLength(255),
            ],
            4 => [
                // Summary step - handled in view
            ],
            default => [],
        };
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
                'data.name' => 'required|string|max:255',
                'data.email' => 'required|email|unique:users,email|max:255',
                'data.password' => 'required|string|min:8|confirmed',
                'data.password_confirmation' => 'required|string',
            ],
            2 => [
                'data.business_name' => 'required|string|max:255',
                'data.legal_address' => 'required|string',
                'data.phone' => 'required|string|max:50',
                'data.contact_email' => 'required|email|max:255',
                'data.trade_registry' => 'nullable|string|max:255',
                'data.tax_id' => 'nullable|string|max:50',
            ],
            3 => [
                'data.location_name' => 'nullable|string|max:255',
                'data.location_address' => 'nullable|string',
                'data.timezone' => 'nullable|string|max:255',
            ],
            default => [],
        };

        $this->validate($rules);
    }

    public function save(): void
    {
        $this->validateStep(4);
        $data = $this->form->getState();

        DB::transaction(function () use ($data) {
            $superuser = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => UserRole::SUPERUSER,
            ]);

            LegalSetting::getInstance()->updateSettings([
                'business_name' => $data['business_name'],
                'trade_registry' => $data['trade_registry'] ?? null,
                'legal_address' => $data['legal_address'],
                'phone' => $data['phone'],
                'email' => $data['contact_email'],
                'tax_id' => $data['tax_id'] ?? null,
            ]);

            if (! empty($data['location_name'])) {
                Location::create([
                    'name' => $data['location_name'],
                    'address' => $data['location_address'] ?? null,
                    'timezone' => $data['timezone'] ?? config('app.timezone'),
                    'is_active' => true,
                ]);
            }

            InstallationStatus::getInstance()->markAsInstalled($superuser);
        });

        redirect()->route('login');
    }

    public function render(): View|Factory
    {
        return view('livewire.setup-wizard');
    }
}
