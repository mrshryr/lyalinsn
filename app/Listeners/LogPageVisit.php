<?php

namespace App\Listeners;

use App\Events\UserVisitedPage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\UserActivity;
use Illuminate\Support\Facades\Log;

class LogPageVisit implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserVisitedPage $event)
    {
        Log::info('UserVisitedPage event handled:', [
            'user_id' => $event->userId,
            'url' => $event->url,
        ]);

        UserActivity::create([
            'user_id' => $event->userId,
            'activity_type' => 'browsing',
            'url' => $event->url,
        ]);
    }
}