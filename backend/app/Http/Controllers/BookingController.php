<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\FixtureTicket;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    static public function notFound()
    {
        return response([
            'message' => 'Booking not found'
        ], 404);
    }

    // Booking (Book A Ticket)
    public function bookTicket(Request $request)
    {
        $data = $request->validate([
            'fixture_ticket_id' => 'required|integer|exists:fixture_tickets,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $ticket = FixtureTicket::where('id', $request->fixture_ticket_id)->first();

        if ($ticket->remaining_quota < $request->quantity) {
            return response([
                'status' => 'error',
                'message' => 'Not enough quota available'
            ], 409);
        }

        $ticket->decrement('remaining_quota', $data['quantity']);

        $subtotal = $ticket->price * $request->quantity;
        $fee = round($subtotal * 0.05);

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'booking_reference' => 'BK-' . date('ymd') . '-' . random_int(1000, 9999),
            'subtotal_amount' => $subtotal,
            'service_fee' => $fee,
            'total_amount' => $subtotal + $fee,
            'quantity' => $data['quantity'],
            'fixture_ticket_id' => $ticket->id,
            'payment_status' => 'PENDING',
            'payment_expired_at' => now()->addMinutes(30),
            'created_at' => now(),
            'id' => random_int(100, 999)
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Booking created successfully',
            'data'    => [
                'booking' => $booking,
            ],
        ], 201);
    }

    // Booking (Get All)
    public function getAll(Request $request)
    {
        $bookings = Booking::with([
            'fixtureTicket.fixture.homeTeam',
            'fixtureTicket.fixture.awayTeam',
            'fixtureTicket.fixture.stadium',
            'fixtureTicket.stadiumSection'
        ])->where('user_id', $request->user()->id)->latest()->get();

        return response([
            'status' => 'success',
            'message' => 'Bookings retrieved successfully',
            'data' => [
                'bookings' => $bookings
            ]
        ], 200);
    }

    // Booking (Get Details)
    Public function getDetails(Request $request)
    {
        $bookings = Booking::with([
            'fixtureTicket.fixture.homeTeam',
            'fixtureTicket.fixture.awayTeam',
            'fixtureTicket.fixture.stadium',
            'fixtureTicket.stadiumSection'
        ])->where('user_id', $request->user()->id)->latest()->get();

        return response([
            'status' => 'success',
            'message' => 'Bookings details retrieved successfully',
            'data' => [
                'bookings' => $bookings
            ]
        ], 200);
    }
}
