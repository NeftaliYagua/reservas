<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Availability Calendar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <select wire:model.live="locationId" class="mt-1 block w-full border rounded-md px-3 py-2">
                                <option value="">Select Location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if($locationId)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Resource</label>
                                <select wire:model.live="resourceId" class="mt-1 block w-full border rounded-md px-3 py-2">
                                    <option value="">Select Resource</option>
                                    @foreach($resources as $resource)
                                        <option value="{{ $resource->id }}">{{ $resource->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Service</label>
                                <select wire:model.live="serviceId" class="mt-1 block w-full border rounded-md px-3 py-2">
                                    <option value="">Select Service</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    @if($resourceId && $serviceId)
                        <div class="flex justify-between items-center">
                            <button wire:click="previousWeek" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                ← Previous
                            </button>
                            <button wire:click="goToToday" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Today
                            </button>
                            <button wire:click="nextWeek" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Next →
                            </button>
                        </div>

                        @if($loading)
                            <p class="text-center text-gray-500">Loading calendar...</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full border-collapse">
                                    <thead>
                                        <tr>
                                            @foreach($calendarDays as $day)
                                                <th class="border p-2 {{ $day['isToday'] ? 'bg-blue-100' : '' }}">
                                                    <div class="text-sm font-semibold">{{ $day['dayName'] }}</div>
                                                    <div class="text-xs text-gray-500">{{ $day['day'] }}</div>
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            @foreach($calendarDays as $day)
                                                <td class="border p-2 {{ $day['isToday'] ? 'bg-blue-50' : '' }}">
                                                    @if(isset($timeSlots[$day['date']]) && !empty($timeSlots[$day['date']]))
                                                        <div class="space-y-1">
                                                            @foreach(array_slice($timeSlots[$day['date']], 0, 5) as $slot)
                                                                <div class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                                                    {{ $slot }}
                                                                </div>
                                                            @endforeach
                                                            @if(count($timeSlots[$day['date']]) > 5)
                                                                <div class="text-xs text-gray-500">
                                                                    +{{ count($timeSlots[$day['date']]) - 5 }} more
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <p class="text-xs text-gray-400">No slots</p>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @else
                        <p class="text-center text-gray-500">Please select a location, resource, and service to view availability.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
