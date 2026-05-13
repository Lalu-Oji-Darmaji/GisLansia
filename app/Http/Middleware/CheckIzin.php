<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Response;

class CheckIzin
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();

        $action = $route->getActionName();

        // Pisahkan Controller@function
        [$controller, $method] = explode('@', class_basename($action));

        // Cari permission berdasarkan controller + function
        $permission = Permission::where('controller', $controller)->where('action', $method)->first();

        // Jika permission ditemukan
        if ($permission) {

            if (!auth()->user()->can($permission->name)) {
                abort(403, 'Tidak memiliki permission.');
            }
        }

        return $next($request);
    }
}