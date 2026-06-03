<?php

namespace App\Services;

use App\Jobs\SendBookingEmailJob;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Exception;

class BookingService
{
    public function __construct(
        protected BookingRepositoryInterface $bookingRepository
    ) {}

    /**
     * @throws Exception
     */
    public function processBooking(array $data)
    {
        $isAvailable = $this->bookingRepository->isRoomAvailable(
            $data['room_id'],
            $data['check_in_date'],
            $data['check_out_date']
        );

        if (!$isAvailable) {
            throw new Exception(__('responses.room_unavailable'));
        }

        $booking = $this->bookingRepository->createBooking($data);

        SendBookingEmailJob::dispatch($booking);

        return $booking;
    }
}