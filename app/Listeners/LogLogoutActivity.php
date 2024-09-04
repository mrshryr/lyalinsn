<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use App\Models\UserActivity;
use Carbon\Carbon;

class LogLogoutActivity
{
    public function handle(Logout $event)
    {
        // Check if a logout activity already exists for the user within the last minute
        $exists = UserActivity::where('user_id', $event->user->id)
            ->where('activity_type', 'logout')
            ->where('created_at', '>=', Carbon::now()->subMinutes(1))
            ->exists();

        // If no recent logout entry exists, create a new one
        if (!$exists) {
            UserActivity::create([
                'user_id' => $event->user->id,
                'activity_type' => 'logout',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'url' => request()->url(),
            ]);
        }
    }
}
