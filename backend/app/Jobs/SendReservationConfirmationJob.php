<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class SendReservationConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    // backoff seconds for retries
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    public function __construct(public int $reservationId) {}

    public function handle(): void
    {
        $reservation = Reservation::with('venue')->findOrFail($this->reservationId);

        // Create log entry (queued -> sent)
        $log = NotificationLog::create([
            'reservation_id' => $reservation->id,
            'channel' => 'log',
            'type' => 'confirmation',
            'status' => 'queued',
            'payload' => json_encode([
                'to' => $reservation->customer_email ?? $reservation->customer_phone,
                'message' => "Reservation confirmed at {$reservation->venue->name} from {$reservation->start_at} to {$reservation->end_at}.",
            ]),
        ]);

        // Simulate sending (for demo)
        // In real life: call Mail/SMS/WhatsApp provider here

        $log->update([
            'status' => 'sent',
            'provider_response' => json_encode(['provider' => 'demo', 'result' => 'ok']),
            'sent_at' => Carbon::now(),
        ]);
    }

    public function failed(\Throwable $e): void
    {
        // If job fails after retries, write a failed log
        NotificationLog::create([
            'reservation_id' => $this->reservationId,
            'channel' => 'log',
            'type' => 'confirmation',
            'status' => 'failed',
            'provider_response' => $e->getMessage(),
        ]);
    }
}
