<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Reservation::class);

        $user = $request->user();

        $q = Reservation::query()->with(['venue:id,name', 'creator:id,name,email']);

        // Managers only their venue
        if (! $user->isAdmin()) {
            $q->where('venue_id', $user->venue_id);
        } else {
            if ($request->filled('venue_id')) $q->where('venue_id', $request->integer('venue_id'));
        }

        if ($request->filled('status')) $q->where('status', $request->string('status'));
        if ($request->filled('from')) $q->where('start_at', '>=', $request->date('from'));
        if ($request->filled('to')) $q->where('start_at', '<=', $request->date('to'));

        if ($request->filled('search')) {
            $s = $request->string('search');
            $q->where(function ($w) use ($s) {
                $w->where('customer_name', 'like', "%$s%")
                  ->orWhere('customer_email', 'like', "%$s%")
                  ->orWhere('customer_phone', 'like', "%$s%");
            });
        }

        return $q->orderBy('start_at', 'desc')->paginate(20);
    }

    public function store(CreateReservationRequest $request)
    {
        $this->authorize('create', Reservation::class);
        $reservation = $this->service->create($request->validated(), $request->user());
        return response()->json($reservation->load(['venue:id,name']), 201);
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);
        return $reservation->load(['venue:id,name', 'creator:id,name,email']);
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);
        $reservation = $this->service->update($reservation, $request->validated());
        return $reservation->load(['venue:id,name', 'creator:id,name,email']);
    }

    public function cancel(Reservation $reservation)
    {
        $this->authorize('cancel', $reservation);
        $reservation = $this->service->cancel($reservation);
        return $reservation->fresh();
    }
}
