<?php

namespace App\Http\Controllers;

use App\Http\Resources\HotelResource;
use App\Http\Resources\RoomResource;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::paginate(10);
        return HotelResource::collection($hotels)->additional([
            'status' => true,
            'message' => __('responses.success')
        ]);
    }

    public function rooms(Hotel $hotel)
    {
        $rooms = $hotel->rooms;
        
        return RoomResource::collection($rooms)->additional([
            'status' => true,
            'message' => __('responses.success')
        ]);
    }
}
