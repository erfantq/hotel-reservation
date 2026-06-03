<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HotelController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/hotels', [HotelController::class, 'index']);
Route::get('/hotels/{hotel}/rooms', [HotelController::class, 'rooms']);

Route::post('/bookings', [BookingController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/bookings/{booking}', [BookingController::class, 'update']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);
});

Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();
    if ($user && Hash::check($request->password, $user->password)) {
        return response()->json(['token' => $user->createToken('API Token')->plainTextToken]);
    }
    return response()->json(['message' => __('responses.login_failed')], 401);
});
