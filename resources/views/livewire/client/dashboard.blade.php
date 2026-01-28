<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-900">Total Reservations</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalReservations }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-900">Pending Reservations</h3>
                            <p class="text-3xl font-bold text-yellow-600">{{ $pendingReservations }}</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4">Upcoming Reservations</h3>
                        @if($upcomingReservations->isEmpty())
                            <p class="text-gray-500">No upcoming reservations.</p>
                        @else
                            <div class="space-y-4">
                                @foreach($upcomingReservations as $reservation)
                                    <div class="border rounded-lg p-4">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-semibold">{{ $reservation->resource->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $reservation->service->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $reservation->start->format('M d, Y H:i') }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs rounded {{ $reservation->status->getColor() }}">
                                                {{ $reservation->status->getLabel() }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-4">Recent Reservations</h3>
                        @if($recentReservations->isEmpty())
                            <p class="text-gray-500">No recent reservations.</p>
                        @else
                            <div class="space-y-4">
                                @foreach($recentReservations as $reservation)
                                    <div class="border rounded-lg p-4">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-semibold">{{ $reservation->resource->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $reservation->service->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $reservation->created_at->format('M d, Y') }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs rounded {{ $reservation->status->getColor() }}">
                                                {{ $reservation->status->getLabel() }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
