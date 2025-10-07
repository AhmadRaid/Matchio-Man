<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckIfBlocked
{
    public function handle($request, Closure $next)
    {
        if (auth('web')->check() && auth('web')->user()->status == 'blocked') {
            Auth::logout();
            return redirect()->route('home')->with(['error' => 'حسابك تم حظره.']);
        }

        return $next($request);
    }
}
