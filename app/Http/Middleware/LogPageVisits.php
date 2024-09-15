<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class LogPageVisits
{
    public function handle(Request $request, Closure $next)
    {
        // Debug logging to verify middleware execution
        Log::info('Middleware executed', [
            'url' => $request->fullUrl(),
            'route_name' => $request->route()->getName()
        ]);

        if (Auth::check()) {
            // Define the route names or URLs you want to log
            $logPages = ['product', 'cart', 'opinions'];
                       // Adjust as needed

            // Check if the current route should be logged
            if (in_array($request->route()->getName(), $logPages)) {
                // Ensure you don't log duplicate entries within a short timeframe
                $exists = UserActivity::where('user_id', Auth::id())
                    ->where('activity_type', 'page_visit')
                    ->where('created_at', '>=', Carbon::now()->subMinutes(1))
                    ->where('url', $request->fullUrl())
                    ->exists();

                if (!$exists) {
                    UserActivity::create([
                        'user_id' => Auth::id(),
                        'activity_type' => 'page_visit',
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'url' => $request->fullUrl(),
                        'method' => $request->method(),
                    ]);
                }
            }
        }

        return $next($request);
    }
}
