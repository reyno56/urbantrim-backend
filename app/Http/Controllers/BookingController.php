<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::latest()->get();

        $topStylist = Booking::selectRaw(
            'stylist, COUNT(*) as total'
        )
        ->groupBy('stylist')
        ->orderByDesc('total')
        ->first();

        $stylistStats = Booking::selectRaw(
            'stylist, COUNT(*) as total'
        )
        ->groupBy('stylist')
        ->orderByDesc('total')
        ->get();

        $bookingPerDay = Booking::selectRaw(
            'DATE(created_at) as tanggal,
             COUNT(*) as total'
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal')
        ->get();

        return response()->json([
            'bookings' => $bookings,
            'topStylist' => $topStylist,
            'stylistStats' => $stylistStats,
            'bookingPerDay' => $bookingPerDay
        ]);
    }

    public function store(Request $request)
    {
$booking = Booking::create([
    'user_id' => $request->user_id,
    'barber_id' => 1,

    'service' => $request->service,

    'stylist' => $request->stylist,
    'booking_date' => $request->booking_date,
    'booking_time' => $request->booking_time,
    'total_price' => $request->total,
    'payment_method' => $request->payment_method,
    'status' => 'pending',
]);        return response()->json([
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = $request->status;

        $booking->save();

        return response()->json([
            'message' => 'Status berhasil diubah'
        ]);
    }
}