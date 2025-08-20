<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $feature)
    {
        $userSubscription = Auth::user()->subscription;

        if (!$userSubscription || !$userSubscription->subscription->{$feature}) {
            return response()->json(['error' => 'هذه الميزة غير متاحة في اشتراكك الحالي.'], 403);
        }

        return $next($request);
    }
}
