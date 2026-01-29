<?php

declare(strict_types=1);

namespace App\Livewire\Client\Reservations;

use App\Models\Resource;
use App\Models\Service;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Create extends Component
{
    public ?int $resourceId = null;

    public ?int $serviceId = null;

    public string $selectedDate = '';

    public string $selectedTime = '';

    public ?string $notes = null;

    public array $availableSlots = [];

    public bool $loadingSlots = false;

    protected ReservationService $reservationService;

    protected AvailabilityService $availabilityService;

    public function boot(ReservationService $reservationService, AvailabilityService $availabilityService): void
    {
        $this->reservationService = $reservationService;
        $this->availabilityService = $availabilityService;
    }

    public function mount(): void
    {
        if (! Auth::check() || ! Auth::user()->isClient()) {
            abort(403, 'Unauthorized');
        }
        $this->selectedDate = now()->addDay()->format('Y-m-d');
    }

    public function updatedResourceId(): void
    {
        $this->serviceId = null;
        $this->availableSlots = [];
    }

    public function updatedServiceId(): void
    {
        $this->loadAvailableSlots();
    }

    public function updatedSelectedDate(): void
    {
        $this->loadAvailableSlots();
    }

    public function loadAvailableSlots(): void
    {
        if (! $this->resourceId || ! $this->serviceId || ! $this->selectedDate) {
            $this->availableSlots = [];

            return;
        }
        $this->loadingSlots = true;
        try {
            $resource = Resource::findOrFail($this->resourceId);
            $service = Service::findOrFail($this->serviceId);
            $date = Carbon::parse($this->selectedDate);
            $slots = $this->availabilityService->getAvailableSlots($resource, $date, $service);
            $this->availableSlots = $slots->map(fn ($slot) => $slot->format('H:i'))->toArray();
        } catch (\Exception $e) {
            $this->addError('slots', 'Error loading available slots: '.$e->getMessage());
            $this->availableSlots = [];
        } finally {
            $this->loadingSlots = false;
        }
    }

    public function save(): void
    {
        $this->validate([
            'resourceId' => 'required|exists:resources,id',
            'serviceId' => 'required|exists:services,id',
            'selectedDate' => 'required|date|after_or_equal:today',
            'selectedTime' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $resource = Resource::findOrFail($this->resourceId);
            $service = Service::findOrFail($this->serviceId);
            $start = Carbon::parse($this->selectedDate.' '.$this->selectedTime);

            // Validate that the combined date and time is in the future
            if ($start->lte(now())) {
                $this->addError('selectedDate', 'La fecha y hora de la reserva deben ser en el futuro.');
                $this->addError('selectedTime', 'La fecha y hora de la reserva deben ser en el futuro.');

                return;
            }

            $reservation = $this->reservationService->createReservation([
                'user_id' => Auth::id(),
                'resource_id' => $this->resourceId,
                'service_id' => $this->serviceId,
                'start' => $start->toDateTimeString(),
                'notes' => $this->notes,
            ]);

            session()->flash('message', 'Reservation created successfully!');
            $this->redirect(route('client.reservations.show', $reservation->id), navigate: true);
        } catch (\Exception $e) {
            $this->addError('reservation', 'Failed to create reservation: '.$e->getMessage());
        }
    }

    public function render(): View|Factory
    {
        $resources = Resource::where('is_active', true)
            ->with('resourceType')
            ->orderBy('name')
            ->get();
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.client.reservations.create', [
            'resources' => $resources,
            'services' => $services,
        ]);
    }
}
