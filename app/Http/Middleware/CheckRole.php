<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\RedirectResponse; 

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return \Illuminate\Http\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $role): RedirectResponse|Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) { 
            return redirect('/login'); 
        }

        // Cek apakah role user sesuai
        if (Auth::user()->role !== $role) { 
            abort(403, 'Unauthorized'); 
        }

        return $next($request);
    }
}