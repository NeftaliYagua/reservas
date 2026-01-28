<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            My Reservations Calendar - {{ $this->getViewData()['month'] }}
        </x-slot>
        <div class="grid grid-cols-7 gap-2">
            @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                <div class="text-center font-semibold text-sm text-gray-600">{{ $day }}</div>
            @endforeach
            @foreach($this->getViewData()['calendar'] as $day)
                <div class="border rounded p-2 min-h-[80px] {{ $day['isToday'] ? 'bg-blue-50 border-blue-300' : '' }}">
                    <div class="text-sm font-semibold {{ $day['isToday'] ? 'text-blue-600' : '' }}">
                        {{ $day['day'] }}
                    </div>
                    <div class="mt-1 space-y-1">
                        @foreach($day['reservations']->take(3) as $reservation)
                            <div class="text-xs bg-primary-100 text-primary-800 px-1 py-0.5 rounded truncate" title="{{ $reservation->service->name }} - {{ $reservation->start->format('H:i') }}">
                                {{ $reservation->start->format('H:i') }} - {{ $reservation->service->name }}
                            </div>
                        @endforeach
                        @if($day['reservations']->count() > 3)
                            <div class="text-xs text-gray-500">+{{ $day['reservations']->count() - 3 }} more</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
