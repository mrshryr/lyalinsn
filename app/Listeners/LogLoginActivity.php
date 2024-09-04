<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\UserActivity;

use Carbon\Carbon;

class LogLoginActivity
{
    public function handle(Login $event)
    {
        
        $exists = UserActivity::where('user_id', $event->user->id)
            ->where('activity_type', 'login')
            ->where('created_at', '>=', Carbon::now()->subMinutes(1))
            ->exists();

        if (!$exists) {
            UserActivity::create([
                'user_id' => $event->user->id,
                'activity_type' => 'login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'url' => request()->url(),
            ]);
        }
    }
}
