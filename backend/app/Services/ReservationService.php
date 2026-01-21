<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function create(array $data, User $user): Reservation
    {
        // managers default to their venue
        $venueId = $user->isAdmin()
            ? ($data['venue_id'] ?? $user->venue_id)
            : $user->venue_id;

        if (! $venueId) {
            throw ValidationException::withMessages([
                'venue_id' => ['venue_id is required for admins without a default venue.'],
            ]);
        }

        $start = Carbon::parse($data['start_at']);
        $end   = Carbon::parse($data['end_at']);

        return DB::transaction(function () use ($data, $user, $venueId, $start, $end) {

            // Lock overlapping reservations to prevent race conditions
            $conflict = Reservation::where('venue_id', $venueId)
                ->where('status', '!=', 'cancelled')
                ->where('start_at', '<', $end)
                ->where('end_at', '>', $start)
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_at' => ['Time slot is not available for this venue.'],
                ]);
            }

            

            $reservation = Reservation::create([
                'venue_id' => $venueId,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'start_at' => $start,
                'end_at' => $end,
                'status' => 'confirmed',
                'created_by' => $user->id,
            ]);

            event(new \App\Events\ReservationCreated($reservation));

            return $reservation;
        });
    }

    public function update(Reservation $reservation, array $data): Reservation
    {
        $start = array_key_exists('start_at', $data) ? Carbon::parse($data['start_at']) : $reservation->start_at;
        $end   = array_key_exists('end_at', $data) ? Carbon::parse($data['end_at']) : $reservation->end_at;

        return DB::transaction(function () use ($reservation, $data, $start, $end) {

            // If time changes, re-check conflicts
            if ($start->ne($reservation->start_at) || $end->ne($reservation->end_at)) {
                $conflict = Reservation::where('venue_id', $reservation->venue_id)
                    ->where('id', '!=', $reservation->id)
                    ->where('status', '!=', 'cancelled')
                    ->where('start_at', '<', $end)
                    ->where('end_at', '>', $start)
                    ->lockForUpdate()
                    ->exists();

                if ($conflict) {
                    throw ValidationException::withMessages([
                        'start_at' => ['Time slot is not available for this venue.'],
                    ]);
                }
            }

            $reservation->fill([
                'customer_name' => $data['customer_name'] ?? $reservation->customer_name,
                'customer_email' => array_key_exists('customer_email', $data) ? $data['customer_email'] : $reservation->customer_email,
                'customer_phone' => array_key_exists('customer_phone', $data) ? $data['customer_phone'] : $reservation->customer_phone,
                'start_at' => $start,
                'end_at' => $end,
                'status' => $data['status'] ?? $reservation->status,
            ]);

            $reservation->save();

            return $reservation;
        });
    }

    public function cancel(Reservation $reservation): Reservation
    {
        $reservation->status = 'cancelled';
        $reservation->save();
        return $reservation;
    }
}
