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
            $routeName = $request->route()->getName();
            $activityType = $this->getActivityType($routeName);

            // Log the user's navigation path (URL)
            UserActivity::create([
                'user_id' => $userId,
                'activity_type' => $activityType, // Dynamic activity type
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'url' => request()->url(),
            ]);

            // Optionally log it for debugging purposes
            Log::info('User visited URL', [
                'user_id' => $userId,
                'url' => $request->url(),
                'activity_type' => $activityType,
            ]);
        }

        // Continue with the request
        return $next($request);
    }
    protected function getActivityType(?string $routeName): string
    {
        switch ($routeName) {
            case 'category.products':
                return 'product';
            case 'Category':
                return 'category';
            case 'carrt':
                return 'cart';
                case 'Productmy':
                    return 'Productmy';
            default:
                return 'browsing'; // Default activity type
        }
    }

}