<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectStaffFromMenu
{
    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->user()?->role, ['admin', 'vendor'], true)) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
