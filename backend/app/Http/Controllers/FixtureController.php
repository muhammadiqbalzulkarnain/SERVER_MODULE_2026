<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    static public function notFound()
    {
        return response([
            'message' => 'Fixture not found'
        ], 404);
    }

    // Fixture (Get All)
    public function getAll(Request $request)
    {
        $fixtures = Fixture::with(['homeTeam', 'awayTeam', 'stadium'])
            ->orderBy('match_datetime', 'asc')
            ->get()
            ->map(function ($fixture) {
                return [
                    'id' => $fixture->id,
                    'stage' => $fixture->stage,
                    'match_datetime' => $fixture->match_datetime,
                    'home_team' => $fixture->homeTeam,
                    'away_team' => $fixture->awayTeam,
                    'stadium' => $fixture->stadium
                ];
            });

        return response([
            'status' => 'success',
            'message' => 'Fixtures retrieved successfully',
            'data' => [
                'fixtures' => $fixtures
            ]
        ], 200);
    }

    // Fixture (Get Details)
    public function getDetails(string $fixtureId)
    {
        $fixtures = Fixture::with(['fixtureTickets.stadiumSection', 'homeTeam', 'awayTeam', 'stadium'])
            ->where('id', $fixtureId)
            ->first();

        return response([
            'status' => 'success',
            'message' => 'Fixture details retrieved successfully',
            'data' => [
                'fixture' => [
                    'id' => $fixtures->id,
                    'stage' => $fixtures->stage,
                    'match_datetime' => $fixtures->match_datetime,
                    'fixture_tickets' => $fixtures->fixtureTickets->map(fn($tickets) => [
                        'id' => $tickets->id,
                        'currency' => $tickets->currency,
                        'price' => $tickets->price,
                        'quota' => $tickets->quota,
                        'remaining_quota' => $tickets->remaining_quota,
                        'stadium_section' => $tickets->stadiumSection
                    ]),
                    'home_team' => $fixtures->homeTeam,
                    'away_team' => $fixtures->awayTeam,
                    'stadium' => $fixtures->stadium
                ]
            ]
        ], 200);
    }
}
