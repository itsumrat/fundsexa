<?php

return [

    /*
    | Turn the whole two-way chat on or off with one .env line:
    |   CHAT_ENABLED=true   (default)
    |   CHAT_ENABLED=false  → chat button, Messages pages, badges and Pusher are hidden/disabled
    | After changing it on the server, run: php artisan optimize
    */
    'enabled' => (bool) env('CHAT_ENABLED', true),

];
