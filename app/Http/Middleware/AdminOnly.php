<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->role !== 'admin') {
            if (view()->exists('khusus-admin')) {
                return response()->view('khusus-admin', [], 403);
            }
            abort(403, 'Fitur ini khusus admin.');
        }

        return $next($request);
    }
}
