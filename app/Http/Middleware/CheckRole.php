<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user login
        if (!$request->user()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        // Cek apakah user memiliki salah satu role
        if (!$request->user()->hasAnyRole($roles)) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        return $next($request);
    }
}