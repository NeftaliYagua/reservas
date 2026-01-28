<?php

declare(strict_types=1);

namespace App\Livewire\Client\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public string $search = '';

    public function mount(): void
    {
        if (! Auth::check() || ! Auth::user()->isClient()) {
            abort(403, 'Unauthorized');
        }
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View|Factory
    {
        $user = Auth::user();
        $query = Reservation::where('user_id', $user->id)
            ->with(['resource', 'service', 'location']);
        if ($this->statusFilter) {
            $query->where('status', ReservationStatus::from($this->statusFilter));
        }
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('resource', function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%');
                })
                    ->orWhereHas('service', function ($q) {
                        $q->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }
        $reservations = $query->orderBy('start', 'desc')->paginate(15);

        return view('livewire.client.reservations.index', [
            'reservations' => $reservations,
            'statuses' => ReservationStatus::cases(),
        ]);
    }
}
