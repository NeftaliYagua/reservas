<?php

declare(strict_types=1);

namespace App\Livewire\Client;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function mount(): void
    {
        if (! Auth::check() || ! Auth::user()->isClient()) {
            abort(403, 'Unauthorized');
        }
    }

    public function render(): View|Factory
    {
        $user = Auth::user();
        $upcomingReservations = Reservation::where('user_id', $user->id)
            ->where('start', '>=', now())
            ->where('status', '!=', ReservationStatus::CANCELLED)
            ->with(['resource', 'service', 'location'])
            ->orderBy('start', 'asc')
            ->limit(5)
            ->get();
        $recentReservations = Reservation::where('user_id', $user->id)
            ->with(['resource', 'service', 'location'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $totalReservations = Reservation::where('user_id', $user->id)->count();
        $pendingReservations = Reservation::where('user_id', $user->id)
            ->where('status', ReservationStatus::PENDING)
            ->count();

        return view('livewire.client.dashboard', [
            'upcomingReservations' => $upcomingReservations,
            'recentReservations' => $recentReservations,
            'totalReservations' => $totalReservations,
            'pendingReservations' => $pendingReservations,
        ]);
    }
}
