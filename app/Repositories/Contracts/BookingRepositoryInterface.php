<?php

namespace App\Repositories\Contracts;

interface BookingRepositoryInterface
{
    public function createBooking(array $data);

    public function isRoomAvailable(int $roomId, string $checkIn, string $checkOut): bool;
}