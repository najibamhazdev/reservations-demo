<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->isAdmin() || $reservation->venue_id === $user->venue_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function update(User $user, Reservation $reservation): bool
    {
        return $user->isAdmin() || $reservation->venue_id === $user->venue_id;
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        return $this->update($user, $reservation);
    }
}
