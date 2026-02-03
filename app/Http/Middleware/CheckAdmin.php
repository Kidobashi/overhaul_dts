<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     if(auth()->user() && auth()->user()->roles->first()->name == 'Admin') {
    //         return redirect('admin/dashboard'); // or any other page you want to redirect the admin to
    //     }

    //     return $next($request);
    // }
    public function handle(Request $request, Closure $next)
    {
        try {
            $user = auth()->user();
            $userRole = $user->roles->first()->name;

            if($user && $userRole == 'Admin') {
                return redirect('admin/dashboard');
            }
        } catch (\Exception $e) {
            return redirect('/')
                ->with('norole', 'Something went wrong');
        }

        return $next($request);
    }
}
