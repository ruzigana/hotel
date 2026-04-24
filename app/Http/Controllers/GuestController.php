<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestRequest;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(): View
    {
        $guests = Guest::paginate(15);
        return view('guests.index', compact('guests'));
    }

    public function create(): View
    {
        return view('guests.create');
    }

    public function store(StoreGuestRequest $request): RedirectResponse
    {
        Guest::create($request->validated());
        return redirect()->route('guests.index')->with('success', 'Guest registered successfully.');
    }

    public function show(Guest $guest): View
    {
        $guest->load('reservations.room');
        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest): View
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(StoreGuestRequest $request, Guest $guest): RedirectResponse
    {
        $guest->update($request->validated());
        return redirect()->route('guests.index')->with('success', 'Guest updated successfully.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Guest deleted successfully.');
    }
}
