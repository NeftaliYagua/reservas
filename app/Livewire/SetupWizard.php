<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\LegalSetting;
use App\Models\Location;
use App\Models\User;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class SetupWizard extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        if (InstallationStatus::isInstalled()) {
            redirect()->route('login');
        }

        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    Step::make('superuser')
                        ->label('Superusuario')
                        ->description('Crea la cuenta del administrador principal del sistema')
                        ->icon('heroicon-m-user-circle')
                        ->schema([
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
                        ]),
                    Step::make('legal')
                        ->label('Información Jurídica')
                        ->description('Información legal y de contacto de tu negocio')
                        ->icon('heroicon-m-document-text')
                        ->schema([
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
                        ]),
                    Step::make('location')
                        ->label('Primera Ubicación')
                        ->description('Configura tu primera ubicación o sucursal (opcional)')
                        ->icon('heroicon-m-map-pin')
                        ->schema([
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
                        ]),
                    Step::make('summary')
                        ->label('Resumen')
                        ->description('Revisa la información y finaliza la instalación')
                        ->icon('heroicon-m-check-circle')
                        ->schema([
                            \Filament\Forms\Components\Placeholder::make('summary')
                                ->label('Resumen de la configuración')
                                ->content(fn ($get) => view('livewire.setup-wizard-summary', ['data' => $get])),
                        ]),
                ])
                    ->submitAction(
                        Action::make('submit')
                            ->label('Finalizar Instalación')
                            ->submit('save')
                    ),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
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
