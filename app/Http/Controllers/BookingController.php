<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate incoming request payload
        $request->validate([
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $roomId = $request->room_id;
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        // 2. Prevent Double-Booking (Check for date overlaps)
        $isBooked = Booking::where('room_id', $roomId)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '>=', $checkIn)
                      ->where('check_in', '<', $checkOut);
                })
                ->orWhere(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_out', '>', $checkIn)
                      ->where('check_out', '<=', $checkOut);
                })
                ->orWhere(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '<=', $checkIn)
                      ->where('check_out', '>=', $checkOut);
                });
            })
            ->exists();

        if ($isBooked) {
            return response()->json(['message' => 'This room is already booked for the selected dates.'], 422);
        }

        // 3. Fetch Room and Calculate pricing
        $room = Room::findOrFail($roomId);
        $days = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
        
        // Edge case: Ensure at least 1 day is charged for same-day/overnight stays if calculated as 0
        $days = $days === 0 ? 1 : $days; 
        $total = $days * $room->price;

        // 4. Create and return the booking
        $booking = Booking::create([
            'user_id'     => auth()->id() ?? 1, // Fallback to ID 1 if testing without auth middleware
            'room_id'     => $room->id,
            'check_in'    => $checkIn,
            'check_out'   => $checkOut,
            'total_price' => $total,
            'status'      => 'confirmed'
        ]);

        return response()->json([
            'message' => 'Booking created successfully!',
            'booking' => $booking
        ], 21);
    }
}