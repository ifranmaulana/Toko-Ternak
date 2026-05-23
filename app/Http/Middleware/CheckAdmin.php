<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('user_role') !== 'ADMIN') {
            return redirect('/')->with('error', 'Akses ditolak! Menu master data hanya untuk Admin.');
        }

        return $next($request);
    }
}
