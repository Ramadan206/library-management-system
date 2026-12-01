<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /** Usage: EnsureRole::class.':admin' or EnsureRole::class.':student' */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $current = $request->user()->role ?? 'admin';

        if ($current !== $role) {
            return redirect()->route($current === 'student' ? 'student.dashboard' : 'dashboard');
        }

        return $next($request);
    }
}
