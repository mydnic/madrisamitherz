<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Livewire caps temporary uploads at 12 MB, which silently blocked the stories MP4
        // (the admin field allows 100 MB). The server's PHP upload/post limits must allow it too.
        config([
            'livewire.temporary_file_upload.rules' => ['required', 'file', 'max:102400'],
            'livewire.temporary_file_upload.max_upload_time' => 15,
        ]);
    }
}
