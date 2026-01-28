<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Configuración Inicial del Sistema
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Progress Steps -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between">
                            @foreach([
                                ['step' => 1, 'label' => 'Superusuario', 'icon' => 'heroicon-m-user-circle'],
                                ['step' => 2, 'label' => 'Información Jurídica', 'icon' => 'heroicon-m-document-text'],
                                ['step' => 3, 'label' => 'Primera Ubicación', 'icon' => 'heroicon-m-map-pin'],
                                ['step' => 4, 'label' => 'Resumen', 'icon' => 'heroicon-m-check-circle'],
                            ] as $stepInfo)
                                <div class="flex items-center flex-1">
                                    <div class="flex flex-col items-center flex-1">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $this->currentStep >= $stepInfo['step'] ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600' }}">
                                            @if($this->currentStep > $stepInfo['step'])
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            @else
                                                <span class="font-semibold">{{ $stepInfo['step'] }}</span>
                                            @endif
                                        </div>
                                        <span class="mt-2 text-xs font-medium {{ $this->currentStep >= $stepInfo['step'] ? 'text-blue-600' : 'text-gray-500' }}">
                                            {{ $stepInfo['label'] }}
                                        </span>
                                    </div>
                                    @if(!$loop->last)
                                        <div class="flex-1 h-0.5 mx-2 {{ $this->currentStep > $stepInfo['step'] ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if($this->currentStep === 4)
                        <!-- Summary Step -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold mb-4">Resumen de la configuración</h3>
                            <div class="space-y-3">
                                <div>
                                    <strong>Superusuario:</strong> {{ $this->name }} ({{ $this->email }})
                                </div>
                                <div>
                                    <strong>Negocio:</strong> {{ $this->business_name }}
                                </div>
                                @if(!empty($this->location_name))
                                <div>
                                    <strong>Ubicación:</strong> {{ $this->location_name }}
                                </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <!-- Form Steps -->
                        <form wire:submit.prevent="nextStep">
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold">
                                    @if($this->currentStep === 1)
                                        Crea la cuenta del administrador principal del sistema
                                    @elseif($this->currentStep === 2)
                                        Información legal y de contacto de tu negocio
                                    @elseif($this->currentStep === 3)
                                        Configura tu primera ubicación o sucursal (opcional)
                                    @endif
                                </h3>

                                @if($this->currentStep === 1)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nombre completo</label>
                                        <input type="text" wire:model="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                                        <input type="email" wire:model="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Contraseña</label>
                                        <input type="password" wire:model="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
                                        <input type="password" wire:model="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($this->currentStep === 2)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nombre comercial</label>
                                        <input type="text" wire:model="business_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('business_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Registro de comercio</label>
                                        <input type="text" wire:model="trade_registry" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('trade_registry') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Dirección legal</label>
                                        <textarea wire:model="legal_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                                        @error('legal_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Teléfono principal</label>
                                        <input type="tel" wire:model="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email de contacto</label>
                                        <input type="email" wire:model="contact_email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('contact_email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">NIT/RUT</label>
                                        <input type="text" wire:model="tax_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('tax_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                @elseif($this->currentStep === 3)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nombre de la ubicación</label>
                                        <input type="text" wire:model="location_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('location_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Dirección</label>
                                        <textarea wire:model="location_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                                        @error('location_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Zona horaria</label>
                                        <input type="text" wire:model="timezone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        @error('timezone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        </form>
                    @endif

                    <!-- Navigation Buttons -->
                    <div class="mt-6 flex justify-between">
                        <button
                            wire:click="previousStep"
                            type="button"
                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 {{ $this->currentStep === 1 ? 'invisible' : '' }}"
                            {{ $this->currentStep === 1 ? 'disabled' : '' }}
                        >
                            Anterior
                        </button>

                        @if($this->currentStep < 4)
                            <button
                                wire:click="nextStep"
                                type="button"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700"
                            >
                                Siguiente
                            </button>
                        @else
                            <button
                                wire:click="save"
                                type="button"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700"
                            >
                                Finalizar Instalación
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
