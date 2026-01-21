<?php

namespace App\Listeners;

use App\Events\ReservationCreated;
use App\Jobs\SendReservationConfirmationJob;

class QueueReservationConfirmation
{
    public function handle(ReservationCreated $event): void
    {
        SendReservationConfirmationJob::dispatch($event->reservation->id);
    }
}
