<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\ModelUser;

class ControllerAuthUser extends Controller
{
    public function login(Request $request)
    {
       $user = ModelUser::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            Session::put('login', true);
            Session::put('nama', $user->nama);
            Session::put('role', $user->role);

            if ($user->role == 'admin') {
                return redirect('/dashboard/admin');
            }

            return redirect('/dashboard/petugas');
        }

        return back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/loginuser');
    }
}