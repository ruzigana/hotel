@extends('layouts.app')

@section('title', 'Room ' . $room->room_number)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Room {{ $room->room_number }}</h1>
    <div>
        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Room Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Room Number</th>
                        <td>{{ $room->room_number }}</td>
                    </tr>
                    <tr>
                        <th>Room Type</th>
                        <td>{{ $room->room_type }}</td>
                    </tr>
                    <tr>
                        <th>Price per Night</th>
                        <td>${{ number_format($room->price_per_night, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Capacity</th>
                        <td>{{ $room->capacity }} persons</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge badge-{{ strtolower($room->status) }}">
                                {{ $room->status }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reservation History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($room->reservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->guest->full_name }}</td>
                                    <td>{{ $reservation->check_in_date->format('M d, Y') }}</td>
                                    <td>{{ $reservation->check_out_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ strtolower(str_replace(' ', '-', $reservation->status)) }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No reservations for this room.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
