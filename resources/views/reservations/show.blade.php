@extends('layouts.app')

@section('title', 'Reservation #' . $reservation->id)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Reservation #{{ $reservation->id }}</h1>
    <div>
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reservation Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Guest</th>
                        <td>{{ $reservation->guest->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Room</th>
                        <td>Room {{ $reservation->room->room_number }} ({{ $reservation->room->room_type }})</td>
                    </tr>
                    <tr>
                        <th>Check In</th>
                        <td>{{ $reservation->check_in_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Check Out</th>
                        <td>{{ $reservation->check_out_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Nights</th>
                        <td>{{ $reservation->num_nights }}</td>
                    </tr>
                    <tr>
                        <th>Total Amount</th>
                        <td>${{ number_format($reservation->total_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Amount Paid</th>
                        <td>${{ number_format($reservation->amountPaid(), 2) }}</td>
                    </tr>
                    <tr>
                        <th>Balance Due</th>
                        <td class="{{ $reservation->balanceDue() > 0 ? 'text-danger' : 'text-success' }}">
                            <strong>${{ number_format($reservation->balanceDue(), 2) }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge badge-{{ strtolower(str_replace(' ', '-', $reservation->status)) }}">
                                {{ $reservation->status }}
                            </span>
                        </td>
                    </tr>
                </table>
                @if($reservation->isPaidInFull())
                    <div class="alert alert-success mb-0 mt-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Paid in Full
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Payments</h5>
                <a href="{{ route('payments.create') }}?reservation={{ $reservation->id }}" class="btn btn-sm btn-primary">Add Payment</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservation->payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                    <td>{{ $payment->payment_method }}</td>
                                    <td>${{ number_format($payment->amount_paid, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No payments recorded.</td>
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
