@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title">Total Rooms</h6>
                <h2 class="mb-0">{{ $totalRooms }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Available Rooms</h6>
                <h2 class="mb-0">{{ $availableRooms }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <h6 class="card-title">Total Guests</h6>
                <h2 class="mb-0">{{ $totalGuests }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title">Active Reservations</h6>
                <h2 class="mb-0">{{ $activeReservations }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-secondary text-white">
            <div class="card-body">
                <h6 class="card-title">Today's Check-ins</h6>
                <h2 class="mb-0">{{ $todayCheckIns }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h5 class="mb-0">Recent Reservations</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                    <th>Total (RWF)</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentReservations as $reservation)
                    <tr>
                        <td>{{ $reservation->guest->full_name }}</td>
                        <td>{{ $reservation->room->room_number }}</td>
                        <td>{{ $reservation->check_in_date->format('Y-m-d') }}</td>
                        <td>{{ $reservation->check_out_date->format('Y-m-d') }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($reservation->status) }}">
                                {{ ucfirst($reservation->status) }}
                            </span>
                        </td>
                        <td>{{ number_format($reservation->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No reservations found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
