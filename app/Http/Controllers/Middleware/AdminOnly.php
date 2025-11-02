<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah session role = admin
        if (session('role') !== 'admin') {
            return redirect('/login')->with('error', 'Anda harus login sebagai admin!');
        }

        return $next($request);
    }
}
