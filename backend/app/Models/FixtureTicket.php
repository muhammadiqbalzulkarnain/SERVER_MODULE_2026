<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixtureTicket extends Model
{
    protected $table = 'fixture_tickets';
    public $timestamps = false;

    public function fixture()
    {
        return $this->belongsTo(Fixture::class, 'fixture_id');
    }

    public function stadiumSection()
    {
        return $this->belongsTo(StadiumSection::class, 'stadium_section_id');
    }
}
