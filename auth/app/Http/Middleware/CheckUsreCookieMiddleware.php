<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUsreCookieMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response  //Closure is a dependency injection for the next middleware or request handler
    {
        //logic
        if(!$request->cookie("user_id")){
            return redirect("/login-page")->with("error","Please login first");
        }
        return $next($request);
    }
}
