<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class StadiumController extends Controller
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

    public function stadiums(Request $request)
    {
        if ($response = $this->checkAdmin($request)) return $response;

        return view('admin.id', [
            'stadiums' => DB::table('stadiums')->orderBy('name', 'asc')->get(),
            'sections' => DB::table('stadium_sections')->get()->groupBy('stadium_id')
        ]);
    }
}
