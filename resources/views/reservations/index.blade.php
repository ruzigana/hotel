@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Reservations</h1>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Reservation
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Nights</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->guest->full_name }}</td>
                            <td>Room {{ $reservation->room->room_number }}</td>
                            <td>{{ $reservation->check_in_date->format('M d, Y') }}</td>
                            <td>{{ $reservation->check_out_date->format('M d, Y') }}</td>
                            <td>{{ $reservation->num_nights }}</td>
                            <td>${{ number_format($reservation->total_amount, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $reservation->status)) }}">
                                    {{ $reservation->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No reservations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $reservations->links() }}
    </div>
</div>
@endsection
