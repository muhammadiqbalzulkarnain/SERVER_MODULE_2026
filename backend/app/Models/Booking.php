<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    const UPDATED_AT = null;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'booking_reference',
        'subtotal_amount',
        'service_fee',
        'total_amount',
        'quantity',
        'fixture_ticket_id',
        'payment_status',
        'payment_expired_at',
        'payment_paid_at',
        'payment_method',
        'created_at',
        'updated_at',
        'id'
    ];

    protected $hidden = [
        'user_id',
        'updated_at'
    ];

    public function fixtureTicket()
    {
        return $this->belongsTo(FixtureTicket::class, 'fixture_ticket_id');
    }
}
