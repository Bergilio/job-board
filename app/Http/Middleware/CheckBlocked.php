<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CheckBlocked{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isBlocked()) {

            // ROUTES ALLOWED FOR BLOCKED USERS
            if (
                $request->routeIs('unblock.*') ||
                $request->routeIs('logout') ||
                $request->is('logout')
            ) {
                return $next($request);
            }

            return redirect()
                ->route('unblock.create')
                ->with('error', 'Your account is blocked. You can submit an appeal request below.');
        }

        return $next($request);
    }
}