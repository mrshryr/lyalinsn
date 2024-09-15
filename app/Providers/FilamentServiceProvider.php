<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\UserActivity;



class FilamentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    
        //try {
           // UserActivity::create([
              //  'user_id' => 47, // This should not be hardcoded
             //   'url' => 'Test URL' // This should not be hardcoded
           // ]);
       // } catch (\Exception $e) {
           // \Log::error('Data insertion failed: ' . $e->getMessage());
      //  }
    }
}
