<?php

declare(strict_types=1);

namespace App\Livewire\Client\Reservations;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    public Reservation $reservation;

    protected ReservationService $reservationService;

    public function boot(ReservationService $reservationService): void
    {
        $this->reservationService = $reservationService;
    }

    public function mount(int $id): void
    {
        $this->reservation = Reservation::with(['resource', 'service', 'location', 'user'])
            ->findOrFail($id);
        if (!Auth::check() || Auth::id() !== $this->reservation->user_id) {
            abort(403, 'Unauthorized');
        }
    }

    public function cancel(): void
    {
        try {
            $this->reservationService->cancelReservation($this->reservation, 'Cancelled by client');
            session()->flash('message', 'Reservation cancelled successfully.');
            $this->redirect(route('client.reservations.index'), navigate: true);
        } catch (\Exception $e) {
            $this->addError('cancel', 'Failed to cancel reservation: ' . $e->getMessage());
        }
    }

    public function render(): View|Factory
    {
        return view('livewire.client.reservations.show');
    }
}
