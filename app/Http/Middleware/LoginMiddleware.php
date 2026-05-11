<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginMiddleware
{
    public function handle($request, Closure $next)
{
    if (!session('login')) {
        return redirect('/loginuser');
    }

    return $next($request);
}
}