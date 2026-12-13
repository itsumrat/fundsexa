<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Chat routes answer "not found" while CHAT_ENABLED=false
class EnsureChatEnabled
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(config('chat.enabled'), 404);
        return $next($request);
    }
}
