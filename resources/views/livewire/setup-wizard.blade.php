<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Configuración Inicial del Sistema
            </h2>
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

        <!-- Form Card -->
        <div class="bg-white shadow rounded-lg p-6">
            @if($this->currentStep === 4)
                <!-- Summary Step -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold mb-4">Resumen de la configuración</h3>
                    <div class="space-y-3">
                        <div>
                            <strong>Superusuario:</strong> {{ $this->data['name'] ?? '' }} ({{ $this->data['email'] ?? '' }})
                        </div>
                        <div>
                            <strong>Negocio:</strong> {{ $this->data['business_name'] ?? '' }}
                        </div>
                        @if(!empty($this->data['location_name']))
                        <div>
                            <strong>Ubicación:</strong> {{ $this->data['location_name'] ?? '' }}
                        </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Form Steps -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">
                        @if($this->currentStep === 1)
                            Crea la cuenta del administrador principal del sistema
                        @elseif($this->currentStep === 2)
                            Información legal y de contacto de tu negocio
                        @elseif($this->currentStep === 3)
                            Configura tu primera ubicación o sucursal (opcional)
                        @endif
                    </h3>
                    {{ $this->form }}
                </div>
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
