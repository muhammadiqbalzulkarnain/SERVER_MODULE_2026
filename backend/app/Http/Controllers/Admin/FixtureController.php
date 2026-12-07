<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    private function checkAdmin(Request $request)
    {
        if (!Auth::check() || Auth::user()->is_admin != 1) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login');
        }
    }

    public function fixtures(Request $request)
    {
        if ($res = $this->checkAdmin($request)) return $res;

        $teams    = DB::table('teams')->pluck('name', 'id');
        $stadiums = DB::table('stadiums')->pluck('name', 'id');
        $tickets  = DB::table('fixture_tickets')->get()->groupBy('fixture_id');
        $now      = now('Asia/Jakarta');

        $fixtures = DB::table('fixtures')->orderBy('match_datetime', 'asc')->get();

        foreach ($fixtures as $fixture) {
            $start = Carbon::parse($fixture->match_datetime, 'Asia/Jakarta');
            $rows  = $tickets[$fixture->id] ?? collect();

            $fixture->match_label     = ($teams[$fixture->home_team_id] ?? '-') . ' vs ' . ($teams[$fixture->away_team_id] ?? '-');
            $fixture->stadium_name    = $stadiums[$fixture->stadium_id] ?? '-';
            $fixture->status_label    = $now->lt($start) ? 'Upcoming' : ($now->lte($start->copy()->addHours(2)) ? 'Ongoing' : 'Finished');
            $fixture->remaining_quota = $rows->sum('remaining_quota');
            $fixture->total_quota     = $rows->sum('quota');
        }

        return view('admin.fixtures', compact('fixtures'));
    }
}
