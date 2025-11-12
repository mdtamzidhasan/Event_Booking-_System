<?php


namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingsController extends Controller
{
    public function getAllBookings()
    {
        $booking = Booking::with('user', 'event')->get();
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }
        return response()->json(['message' => 'data Found', 'data' => $booking], 200);
    }
}