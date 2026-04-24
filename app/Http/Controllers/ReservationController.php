<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $reservations = Reservation::with(['guest', 'room'])->latest()->paginate(15);
        return view('reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $guests = Guest::all();
        $rooms = Room::where('status', '!=', 'maintenance')->get();
        return view('reservations.create', compact('guests', 'rooms'));
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $room = Room::findOrFail($data['room_id']);

        $checkIn = Carbon::parse($data['check_in_date']);
        $checkOut = Carbon::parse($data['check_out_date']);
        $numNights = $checkIn->diffInDays($checkOut);

        $data['num_nights'] = $numNights;
        $data['total_amount'] = $numNights * $room->price_per_night;

        Reservation::create($data);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load(['guest', 'room', 'payments']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation): View
    {
        $guests = Guest::all();
        $rooms = Room::where('status', '!=', 'maintenance')->get();
        return view('reservations.edit', compact('reservation', 'guests', 'rooms'));
    }

    public function update(StoreReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validated();
        $allowedTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        if ($data['status'] !== $reservation->status
            && !in_array($data['status'], $allowedTransitions[$reservation->status] ?? [], true)
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['status' => 'Invalid reservation status transition.']);
        }

        $room = Room::findOrFail($data['room_id']);

        $checkIn = Carbon::parse($data['check_in_date']);
        $checkOut = Carbon::parse($data['check_out_date']);
        $numNights = $checkIn->diffInDays($checkOut);

        $data['num_nights'] = $numNights;
        $data['total_amount'] = $numNights * $room->price_per_night;

        $reservation->update($data);

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservation cancelled successfully.');
    }
}
