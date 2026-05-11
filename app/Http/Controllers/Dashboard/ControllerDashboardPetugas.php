<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class ControllerDashboardPetugas extends Controller
{
    public function index()
    {
        if (Session::get('role') != 'petugas') {
            return redirect('/');
        }

        return view('user.dashboard.dashboardpetugas');
    }
}