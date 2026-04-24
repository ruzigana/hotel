@extends('layouts.app')

@section('title', 'Payment #' . $payment->id)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Payment #{{ $payment->id }}</h1>
    <div>
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Payment Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Reservation</th>
                        <td>
                            <a href="{{ route('reservations.show', $payment->reservation) }}">#{{ $payment->reservation_id }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th>Guest</th>
                        <td>{{ $payment->reservation->guest->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Room</th>
                        <td>Room {{ $payment->reservation->room->room_number }}</td>
                    </tr>
                    <tr>
                        <th>Amount Paid</th>
                        <td>${{ number_format($payment->amount_paid, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Payment Method</th>
                        <td>{{ $payment->payment_method }}</td>
                    </tr>
                    <tr>
                        <th>Payment Date</th>
                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                    </tr>
                </table>
                @if($payment->reservation->isPaidInFull())
                    <div class="alert alert-success mb-0 mt-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Reservation Paid in Full
                    </div>
                @else
                    <div class="alert alert-warning mb-0 mt-2">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> Balance Due: ${{ number_format($payment->reservation->balanceDue(), 2) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
