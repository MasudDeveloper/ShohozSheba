<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->isSuperAdmin()) {
            abort(403, 'অননুমোদিত অ্যাক্সেস! শুধুমাত্র সুপার অ্যাডমিন এই পেজটি দেখতে পারেন।');
        }

        return $next($request);
    }
}
