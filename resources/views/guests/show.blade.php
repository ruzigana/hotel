@extends('layouts.app')

@section('title', $guest->full_name)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $guest->full_name }}</h1>
    <div>
        <a href="{{ route('guests.edit', $guest) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('guests.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Guest Profile</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">Full Name</th>
                        <td>{{ $guest->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $guest->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{ $guest->phone }}</td>
                    </tr>
                    <tr>
                        <th>ID Number</th>
                        <td>{{ $guest->id_number }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reservations</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Nights</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guest->reservations as $reservation)
                                <tr>
                                    <td>Room {{ $reservation->room->room_number }}</td>
                                    <td>{{ $reservation->check_in_date->format('M d, Y') }}</td>
                                    <td>{{ $reservation->check_out_date->format('M d, Y') }}</td>
                                    <td>{{ $reservation->num_nights }}</td>
                                    <td>
                                        <span class="badge badge-{{ strtolower(str_replace(' ', '-', $reservation->status)) }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </td>
                                    <td>${{ number_format($reservation->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No reservations found.</td>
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
