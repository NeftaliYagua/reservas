<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reservation Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-2xl font-bold">{{ $reservation->resource->name }}</h3>
                            <p class="text-gray-600">{{ $reservation->service->name }}</p>
                        </div>
                        <span class="px-3 py-1 rounded {{ $reservation->status->getColor() }}">
                            {{ $reservation->status->getLabel() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Date & Time</p>
                            <p class="font-semibold">{{ $reservation->start->format('M d, Y H:i') }} - {{ $reservation->end->format('H:i') }}</p>
                        </div>
                        @if($reservation->location)
                            <div>
                                <p class="text-sm text-gray-500">Location</p>
                                <p class="font-semibold">{{ $reservation->location->name }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm text-gray-500">Client Count</p>
                            <p class="font-semibold">{{ $reservation->client_count }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Created</p>
                            <p class="font-semibold">{{ $reservation->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($reservation->notes)
                        <div>
                            <p class="text-sm text-gray-500">Notes</p>
                            <p class="font-semibold">{{ $reservation->notes }}</p>
                        </div>
                    @endif

                    @if($reservation->canCancel())
                        <div class="flex gap-4">
                            <button wire:click="cancel" wire:confirm="Are you sure you want to cancel this reservation?" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Cancel Reservation
                            </button>
                        </div>
                    @endif

                    @error('cancel') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror

                    <div>
                        <a href="{{ route('client.reservations.index') }}" class="text-blue-500 hover:text-blue-700">
                            ← Back to Reservations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
