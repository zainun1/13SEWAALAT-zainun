<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class ControllerDashboardPenyewa extends Controller
{
    public function index()
    {
        if (Session::get('role') != 'penyewa') {
            return redirect('/');
        }

        return view('penyewa.dashboard');
    }
}