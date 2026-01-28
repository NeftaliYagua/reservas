<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl w-full">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">
                    Configuración Inicial del Sistema
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Completa los siguientes pasos para configurar tu sistema de reservas
                </p>
            </div>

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
                                <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $this->currentStep >= $stepInfo['step'] ? 'bg-blue-600 text-white dark:bg-blue-500' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400' }}">
                                    @if($this->currentStep > $stepInfo['step'])
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <span class="font-semibold">{{ $stepInfo['step'] }}</span>
                                    @endif
                                </div>
                                <span class="mt-2 text-xs font-medium {{ $this->currentStep >= $stepInfo['step'] ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}">
                                    {{ $stepInfo['label'] }}
                                </span>
                            </div>
                            @if(!$loop->last)
                                <div class="flex-1 h-0.5 mx-2 {{ $this->currentStep > $stepInfo['step'] ? 'bg-blue-600 dark:bg-blue-500' : 'bg-gray-200 dark:bg-gray-700' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6 sm:p-8">
                    @if($this->currentStep === 4)
                        <!-- Summary Step -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Resumen de la configuración</h3>
                                <dl class="space-y-4">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Superusuario</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $this->name }} ({{ $this->email }})</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Negocio</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $this->business_name }}</dd>
                                    </div>
                                    @if(!empty($this->location_name))
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Ubicación</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $this->location_name }}</dd>
                                    </div>
                                    @endif
                                </dl>
                            </div>
                        </div>
                    @else
                        <!-- Form Steps -->
                        <form wire:submit.prevent="nextStep">
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        @if($this->currentStep === 1)
                                            @if($this->isEditMode)
                                                Información del Superusuario
                                            @else
                                                Crea la cuenta del administrador principal del sistema
                                            @endif
                                        @elseif($this->currentStep === 2)
                                            Información legal y de contacto de tu negocio
                                        @elseif($this->currentStep === 3)
                                            Configura tu primera ubicación o sucursal (opcional)
                                        @endif
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        @if($this->currentStep === 1)
                                            @if($this->isEditMode)
                                                La información del superusuario no puede modificarse desde aquí. Usa el panel de usuarios para gestionar cuentas.
                                            @else
                                                Esta cuenta tendrá acceso completo al sistema
                                            @endif
                                        @elseif($this->currentStep === 2)
                                            Esta información será utilizada en documentos oficiales
                                        @elseif($this->currentStep === 3)
                                            Puedes agregar más ubicaciones después de la instalación
                                        @endif
                                    </p>
                                </div>

                                <div class="space-y-5">
                                @if($this->currentStep === 1)
                                    @if($this->isEditMode)
                                        <div class="rounded-md bg-blue-50 p-4">
                                            <div class="flex">
                                                <div class="flex-shrink-0">
                                                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm text-blue-700">
                                                        En modo edición, el paso de superusuario está deshabilitado. Puedes editar la información legal y de ubicación.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700">Nombre completo</label>
                                            <input type="text" id="name" wire:model.blur="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                                            <input type="email" id="email" wire:model.blur="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                                            <input type="password" id="password" wire:model.blur="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
                                            <input type="password" id="password_confirmation" wire:model.blur="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('password_confirmation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                    @endif
                                    @elseif($this->currentStep === 2)
                                        <div>
                                            <label for="business_name" class="block text-sm font-medium text-gray-700">Nombre comercial</label>
                                            <input type="text" id="business_name" wire:model.blur="business_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('business_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="trade_registry" class="block text-sm font-medium text-gray-700">Registro de comercio</label>
                                            <input type="text" id="trade_registry" wire:model.blur="trade_registry" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('trade_registry') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="legal_address" class="block text-sm font-medium text-gray-700">Dirección legal</label>
                                            <textarea id="legal_address" wire:model.blur="legal_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                                            @error('legal_address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono principal</label>
                                            <input type="tel" id="phone" wire:model.blur="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="contact_email" class="block text-sm font-medium text-gray-700">Email de contacto</label>
                                            <input type="email" id="contact_email" wire:model.blur="contact_email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('contact_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="tax_id" class="block text-sm font-medium text-gray-700">NIT/RUT</label>
                                            <input type="text" id="tax_id" wire:model.blur="tax_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('tax_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                    @elseif($this->currentStep === 3)
                                        <div>
                                            <label for="location_name" class="block text-sm font-medium text-gray-700">Nombre de la ubicación</label>
                                            <input type="text" id="location_name" wire:model.blur="location_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                            @error('location_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label for="location_address" class="block text-sm font-medium text-gray-700">Dirección</label>
                                            <textarea id="location_address" wire:model.blur="location_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                                            @error('location_address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                    @endif

                    <!-- Navigation Buttons -->
                    <div class="mt-8 flex items-center justify-between border-t border-gray-200 dark:border-gray-700 pt-6">
                        <button
                            wire:click="previousStep"
                            type="button"
                            class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 dark:border-gray-600 rounded-lg shadow-md text-base font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200 {{ $this->currentStep === 1 ? 'invisible' : '' }}"
                            {{ $this->currentStep === 1 ? 'disabled' : '' }}
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Anterior
                        </button>

                        @if($this->currentStep < 4)
                            <button
                                wire:click="nextStep"
                                type="button"
                                class="inline-flex items-center justify-center px-8 py-3 border-2 border-transparent rounded-lg shadow-lg text-base font-semibold text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 transform hover:scale-105"
                            >
                                Siguiente
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        @else
                            <button
                                wire:click="save"
                                type="button"
                                class="inline-flex items-center justify-center px-8 py-3 border-2 border-transparent rounded-lg shadow-lg text-base font-semibold text-white bg-green-600 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200 transform hover:scale-105"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ $this->isEditMode ? 'Guardar Cambios' : 'Finalizar Instalación' }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
