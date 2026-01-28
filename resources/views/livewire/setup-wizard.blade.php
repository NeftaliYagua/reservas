<x-filament-panels::page>
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Configuración Inicial del Sistema
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Completa los siguientes pasos para configurar tu sistema de reservas
            </p>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            {{ $this->form }}
        </div>
    </div>
</x-filament-panels::page>
