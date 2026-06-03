<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Services\BookingService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    public function store(StoreBookingRequest $request)
    {
        try {
            $booking = $this->bookingService->processBooking($request->validated());

            return (new BookingResource($booking))
                ->additional([
                    'success' => true,
                    'message' => __('responses.booking_success')
                ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('responses.room_unavailable')
            ], 422);
        }
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $booking->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => __('responses.booking_updated'),
            'data' => new BookingResource($booking)
        ]);
    }

    public function destroy(Booking $booking)
    {
        Gate::authorize('delete', $booking);

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => __('responses.booking_deleted'),
        ]);
    }
}
