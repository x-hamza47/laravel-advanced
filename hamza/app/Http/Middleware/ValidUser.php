<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ValidUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, String $role): Response
    {
        // ! Custom Validation check
        // if(Auth::check() && Auth::user()->role == $role){
        //     return $next($request);
        // }else{ 
        //     return redirect('/')->withErrors(['invalid' => unauthorize_error()]);
        // }

        // Note: Use this with built-in middleware
        if(Auth::user()->role == $role){
            return $next($request);
        }
        elseif(Auth::user()->role == 'guest'){
            return redirect()->route('user')->withErrors(['invalid' => unauthorize_error()]);
        }
        else{ 
            return redirect('/');
        }
    }

    // public function terminate(Request $request, Response $response) : void
    // {
    //     echo "This method will run in the end";
    // }
}
