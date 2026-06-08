<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check() || Auth::user()->role !== $role) {
            Auth::logout();
            $request->session()->flash('error', 'No authorized. Silakan login terlebih dahulu.');
            return redirect()->route('login');
        }

        return $next($request);
    }
}
