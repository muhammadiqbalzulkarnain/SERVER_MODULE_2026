<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    static public function notFound()
    {
        return response([
            'message' => 'Webhook not found'
        ], 404);
    }

    // Webhook Payment Paid
    public function paymentPaid(Request $request)
    {
        $data = $request->validate([
            'booking_reference' => 'required|string|exists:bookings,booking_reference',
            'payment_method' => 'required|string',
            'payment_paid_at' => 'required|date'
        ]);

        $booking = Booking::where('booking_reference', $data['booking_reference'])->first();

        $booking->update([
            'payment_status' => 'PAID',
            'payment_method' => $data['payment_method'],
            'payment_paid_at' => $data['payment_paid_at']
        ]);

        return response([
            'status' => 'success',
            'message' => 'Webhook triggered successfully',
            'data' => [
                'booking' => $booking->fresh()
            ]
        ], 200);
    }
}
