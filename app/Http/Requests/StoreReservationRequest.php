<?php

namespace App\Http\Requests;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reservationId = $this->reservation ? $this->reservation->id : null;

        return [
            'guest_id' => ['required', 'exists:guests,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'status' => ['required', Rule::in(['pending', 'confirmed', 'cancelled', 'completed'])],
            'special_requests' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $roomId = $this->input('room_id');
            $checkIn = $this->input('check_in_date');
            $checkOut = $this->input('check_out_date');
            $reservationId = $this->reservation ? $this->reservation->id : null;

            if (!$roomId || !$checkIn || !$checkOut) {
                return;
            }

            $room = Room::find($roomId);
            if (!$room) {
                return;
            }

            $overlapExists = \App\Models\Reservation::where('room_id', $roomId)
                ->whereIn('status', ['pending', 'confirmed', 'completed'])
                ->when($reservationId, function ($query) use ($reservationId) {
                    $query->where('id', '!=', $reservationId);
                })
                ->where(function ($query) use ($checkIn, $checkOut) {
                    $query->where('check_in_date', '<', $checkOut)
                        ->where('check_out_date', '>', $checkIn);
                })
                ->exists();

            if ($overlapExists) {
                $validator->errors()->add('room_id', 'The selected room is already booked for the given date range.');
            }
        });
    }
}
