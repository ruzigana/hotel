<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Guest;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $totalGuests = Guest::count();
        $activeReservations = Reservation::where('status', 'confirmed')->count();
        $todayCheckIns = Reservation::whereDate('check_in_date', Carbon::today())->count();
        $recentReservations = Reservation::with(['guest', 'room'])
            ->latest()
            ->limit(5)
            ->get();
        return view('dashboard.index', compact(
            'totalRooms',
            'availableRooms',
            'totalGuests',
            'activeReservations',
            'recentReservations',
            'todayCheckIns'
        ));
    }
}
