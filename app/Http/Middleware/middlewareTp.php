<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class middlewareTp
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->input('email') !== 'jamal@gmail.com' || $request->input('password') !== '12345') {
            return redirect('login');
        }
        return $next($request);
    }
}
