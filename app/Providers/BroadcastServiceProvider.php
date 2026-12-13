<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Chat is the only real-time feature; with CHAT_ENABLED=false nothing is broadcast
        if (!config('chat.enabled')) {
            return;
        }

        // POST /broadcasting/auth — authorises private Pusher channels via the session
        Broadcast::routes(['middleware' => ['web', 'auth']]);

        require base_path('routes/channels.php');
    }
}
