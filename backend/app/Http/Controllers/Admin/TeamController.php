<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TeamController extends Controller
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

    public function teams(Request $request)
    {
        if ($response = $this->checkAdmin($request)) return $response;

        return view('admin.teams', [
            'teams' => DB::table('teams')->orderBy('name', 'asc')->get(),
        ]);
    }
}
