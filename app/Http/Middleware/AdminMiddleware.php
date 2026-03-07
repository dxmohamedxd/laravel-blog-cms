<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $userRole= auth()->user()->role;
        if (!in_array($userRole,$roles)) {

             return redirect('/');

        }
          return $next($request);

        // if (auth()->user()->role === 'editor' || auth()->user()->role ==='admin' ) {
        //          return $next($request);
        // }

        // abort(403,'User Not Authorized');
    //    redirect()->route('login');
    }
}
