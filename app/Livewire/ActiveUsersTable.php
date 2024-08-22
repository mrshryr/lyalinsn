<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;



class ActiveUsersTable extends Component
{
    public $timeframe;

    public function mount()
    {
        $this->timeframe = 60; // Default timeframe (in minutes)
    }

    public function render()
    {
        $timeframe = now()->subMinutes($this->timeframe);
        $activeUsers = DB::table(config('filament-user-activity.table.name'))
            ->where(config('filament-user-activity.table.name').'.created_at', '>=', $timeframe)
            ->join('users', 'user_activities.user_id', '=', 'users.id')
            ->select('users.name', 'users.email', 'user_activities.created_at')
            ->get();
    
        // Log the query results
        Log::info('Active Users Query Results:', ['activeUsers' => $activeUsers]);

        return view('livewire.active-users-table', [
            'activeUsers' => $activeUsers,
        ]);
    }
}
