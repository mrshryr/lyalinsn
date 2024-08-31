<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserActivity;
use Illuminate\Support\Facades\Auth;

class LogUserActivity
{
    public function handle(Request $request, Closure $next)
    {
        // Skip logging for certain routes like API routes or admin routes, if needed
        if ($request->is('api/*')) {
            return $next($request);
        }

        // Log user activity
        UserActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => 'page_visit',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->url(),
            'method' => $request->method(),
        ]);

        return $next($request);
    }
}
