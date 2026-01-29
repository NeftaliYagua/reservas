<div>
    <x-slot name="header">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('filament.Create Reservation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form wire:submit="save" class="p-6 space-y-6">
                    <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('filament.Select Resource') }}</label>
                            <select wire:model.live="resourceId" class="mt-1 block w-full border rounded-md px-3 py-2">
                            <option value="">{{ __('filament.Select Resource') }}</option>
                            @foreach($resources as $resource)
                                <option value="{{ $resource->id }}">{{ $resource->name }} ({{ $resource->resourceType->name }})</option>
                            @endforeach
                        </select>
                        @error('resourceId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('filament.Select Service') }}</label>
                            <select wire:model.live="serviceId" class="mt-1 block w-full border rounded-md px-3 py-2">
                            <option value="">{{ __('filament.Select Service') }}</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->duration }} min - ${{ number_format($service->price, 2) }})</option>
                            @endforeach
                        </select>
                        @error('serviceId') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    @if($resourceId && $serviceId)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('filament.Select Date') }}</label>
                                <input type="date" wire:model.live="selectedDate" min="{{ now()->format('Y-m-d') }}" class="mt-1 block w-full border rounded-md px-3 py-2">
                                @error('selectedDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            @if($selectedDate)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('filament.Select Time') }}</label>
                                    @if($loadingSlots)
                                        <p class="text-sm text-gray-500">{{ __('filament.Loading available slots...') }}</p>
                                    @elseif(empty($availableSlots))
                                        <p class="text-sm text-red-500">{{ __('filament.No available slots for this date.') }}</p>
                                    @else
                                        <select wire:model="selectedTime" class="mt-1 block w-full border rounded-md px-3 py-2">
                                            <option value="">{{ __('filament.Select Time') }}</option>
                                            @foreach($availableSlots as $slot)
                                                <option value="{{ $slot }}">{{ $slot }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    @error('selectedTime') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('filament.Client count') }}</label>
                                <input type="number" wire:model="clientCount" min="1" class="mt-1 block w-full border rounded-md px-3 py-2">
                                @error('clientCount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">{{ __('filament.notes') }} (Opcional)</label>
                                <textarea wire:model="notes" rows="3" class="mt-1 block w-full border rounded-md px-3 py-2"></textarea>
                                @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    @endif

                    @error('reservation') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror

                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('filament.Create Reservation') }}
                        </button>
                        <a href="{{ route('client.reservations.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('filament.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
