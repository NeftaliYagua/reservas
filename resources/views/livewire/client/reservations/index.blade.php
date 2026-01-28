<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Reservations') }}
            </h2>
            <a href="{{ route('client.reservations.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                New Reservation
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4 flex gap-4">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search..." class="border rounded px-3 py-2 flex-1">
                        <select wire:model.live="statusFilter" class="border rounded px-3 py-2">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->getLabel() }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($reservations->isEmpty())
                        <p class="text-gray-500 text-center py-8">No reservations found.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($reservations as $reservation)
                                <div class="border rounded-lg p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-4 mb-2">
                                                <p class="font-semibold text-lg">{{ $reservation->resource->name }}</p>
                                                <span class="px-2 py-1 text-xs rounded {{ $reservation->status->getColor() }}">
                                                    {{ $reservation->status->getLabel() }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-600">{{ $reservation->service->name }}</p>
                                            <p class="text-sm text-gray-500">
                                                {{ $reservation->start->format('M d, Y H:i') }} - {{ $reservation->end->format('H:i') }}
                                            </p>
                                            @if($reservation->location)
                                                <p class="text-sm text-gray-500">{{ $reservation->location->name }}</p>
                                            @endif
                                        </div>
                                        <a href="{{ route('client.reservations.show', $reservation->id) }}" class="text-blue-500 hover:text-blue-700">
                                            View
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $reservations->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
