<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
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

    public function dashboard(Request $request)
    {
        if ($response = $this->checkAdmin($request)) return $response;

        $paid = DB::table('bookings')->where('payment_status', 'PAID');

        return view('admin.dashboard', [
            'totalPaidTickets'    => (clone $paid)->sum('quantity'),
            'totalRemainingQuota' => DB::table('fixture_tickets')->sum('remaining_quota'),
            'totalRevenue'        => (clone $paid)->sum('total_amount'),
        ]);
    }
}
