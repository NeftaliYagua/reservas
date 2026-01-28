<?php

declare(strict_types=1);

namespace App\Livewire\Client\Availability;

use App\Models\Location;
use App\Models\Resource;
use App\Models\Service;
use App\Services\AvailabilityService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Calendar extends Component
{
    public ?int $locationId = null;

    public ?int $resourceId = null;

    public ?int $serviceId = null;

    public string $currentDate = '';

    public array $calendarDays = [];

    public array $timeSlots = [];

    public bool $loading = false;

    protected AvailabilityService $availabilityService;

    public function boot(AvailabilityService $availabilityService): void
    {
        $this->availabilityService = $availabilityService;
    }

    public function mount(): void
    {
        if (! Auth::check() || ! Auth::user()->isClient()) {
            abort(403, 'Unauthorized');
        }
        $this->currentDate = now()->format('Y-m-d');
        $this->generateCalendarDays();
    }

    public function updatedLocationId(): void
    {
        $this->resourceId = null;
        $this->serviceId = null;
        $this->timeSlots = [];
    }

    public function updatedResourceId(): void
    {
        $this->serviceId = null;
        $this->timeSlots = [];
    }

    public function updatedServiceId(): void
    {
        $this->loadTimeSlots();
    }

    public function previousWeek(): void
    {
        $this->currentDate = Carbon::parse($this->currentDate)->subWeek()->format('Y-m-d');
        $this->generateCalendarDays();
        $this->loadTimeSlots();
    }

    public function nextWeek(): void
    {
        $this->currentDate = Carbon::parse($this->currentDate)->addWeek()->format('Y-m-d');
        $this->generateCalendarDays();
        $this->loadTimeSlots();
    }

    public function goToToday(): void
    {
        $this->currentDate = now()->format('Y-m-d');
        $this->generateCalendarDays();
        $this->loadTimeSlots();
    }

    protected function generateCalendarDays(): void
    {
        $start = Carbon::parse($this->currentDate)->startOfWeek();
        $this->calendarDays = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $this->calendarDays[] = [
                'date' => $day->format('Y-m-d'),
                'day' => $day->format('d'),
                'dayName' => $day->format('D'),
                'isToday' => $day->isToday(),
            ];
        }
    }

    public function loadTimeSlots(): void
    {
        if (! $this->resourceId || ! $this->serviceId) {
            $this->timeSlots = [];

            return;
        }
        $this->loading = true;
        try {
            $resource = Resource::findOrFail($this->resourceId);
            $service = Service::findOrFail($this->serviceId);
            $this->timeSlots = [];
            foreach ($this->calendarDays as $day) {
                $date = Carbon::parse($day['date']);
                $slots = $this->availabilityService->getAvailableSlots($resource, $date, $service);
                $this->timeSlots[$day['date']] = $slots->map(fn ($slot) => $slot->format('H:i'))->toArray();
            }
        } catch (\Exception $e) {
            $this->addError('calendar', 'Error loading calendar: '.$e->getMessage());
            $this->timeSlots = [];
        } finally {
            $this->loading = false;
        }
    }

    public function render(): View|Factory
    {
        $locations = Location::where('is_active', true)->orderBy('name')->get();
        $resources = $this->locationId
            ? Resource::where('location_id', $this->locationId)
                ->where('is_active', true)
                ->with('resourceType')
                ->orderBy('name')
                ->get()
            : collect();
        $services = $this->locationId
            ? Service::where('location_id', $this->locationId)
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
            : collect();

        return view('livewire.client.availability.calendar', [
            'locations' => $locations,
            'resources' => $resources,
            'services' => $services,
        ]);
    }
}
