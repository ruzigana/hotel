<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with('reservation.guest')->latest()->paginate(15);
        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        $reservations = Reservation::with(['guest', 'room', 'payments'])->latest()->get();
        return view('payments.create', compact('reservations'));
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        Payment::create($request->validated());
        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load('reservation');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $reservations = Reservation::with('guest')->get();
        return view('payments.edit', compact('payment', 'reservations'));
    }

    public function update(StorePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $payment->update($request->validated());
        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }
}
