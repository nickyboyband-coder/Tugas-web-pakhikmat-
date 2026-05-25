<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // cek sudah login atau belum
        if (!Auth::check()) {
            return redirect('/login');
        }

        // cek role user
        if (Auth::user()->role !== 'admin') {
            return redirect('/home');
        }

        return $next($request);
    }
}