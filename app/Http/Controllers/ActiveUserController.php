<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ActiveUserController extends Controller
{
    public function index()
    {
        $tableName = config('filament-user-activity.table.name');
    
        if ($tableName) {
            // Debug query execution
            $users = DB::table($tableName)
                ->join('users', 'user_activities.user_id', '=', 'users.id')
                ->select('users.name', 'users.email', 'user_activities.created_at')
                ->where('user_activities.created_at', '>=', now()->subMinutes(30))
                ->get();
            
            dd($users);  // Dump the results to check the output
        
            return view('active_users', ['users' => $users]);
        } else {
            return "Table name configuration not set.";
        }
    }
}
