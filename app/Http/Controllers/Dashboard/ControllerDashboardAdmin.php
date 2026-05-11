<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class ControllerDashboardAdmin extends Controller
{
    public function index()
{
    if (!Session::get('login')) {
        return redirect('/loginuser');
    }

    if (Session::get('role') != 'admin') {
        return redirect('/');
    }

    return view('user.dashboard.dashboardadmin');
    
}}
