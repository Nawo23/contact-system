<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTimeAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
{
    $hour = now()->format('H'); // Gets current hour (00-23)
    
    // If before 08:00 OR after 18:00 (6 PM)
    if (false) {
        return response()->view('errors.restricted'); 
    }
    return $next($request);
}
}
