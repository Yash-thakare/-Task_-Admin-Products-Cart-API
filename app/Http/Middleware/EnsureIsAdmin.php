<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth('admin')->user()->email !== 'admin@example.com') {
            return redirect('/login');
        }
        return $next($request);
    }
}
