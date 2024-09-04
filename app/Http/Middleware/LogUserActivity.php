<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\UserActivity;
use Illuminate\Support\Facades\Log;


class LogUserActivity
{
        public function handle($request, Closure $next)
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            // Get the authenticated user's ID
            $userId = Auth::id();

            // Log the user's navigation path (URL)
            UserActivity::create([
                'user_id' => $userId,
                'activity_type' => 'browsing',  // Browsing activity type
                'url' => $request->url(),       // Store only the URL
            ]);

            // Optionally log it for debugging purposes
            Log::info('User visited URL', [
                'user_id' => $userId,
                'url' => $request->url(),
            ]);
        }

        // Continue with the request
        return $next($request);
    }

}