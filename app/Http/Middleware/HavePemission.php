<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class HavePemission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next,$permission)
    {

      dd($next);

      if(!(Gate::check('All Permission') || Gate::check('client.index')))
      {

        return $next($request);
        
      }
      else
      {
        return back();
      }

        /*
        if (Auth::check()) {
            $auth = Auth::user();
            if ($auth->role == 'teacher') {

                return $next($request);
            } 
            else {
                return back();
            }
        }
        else {
            return redirect('/');
        }
        */


    }

    
}