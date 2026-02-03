<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;


class SessionsController extends Controller
{
    public function create()
    {
        return view('session.login-session');
    }

    public function authenticate(Request $request)
    {
        // Attempt to authenticate the user
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = User::find(auth()->id());

            // Check if user status is equal to 1
            if ($user->status == 1) {
                // Authentication successful, redirect to appropriate page
                if ($user->hasRole('Admin')) {
                    return redirect()->intended(route('admin.dashboard'))->with('message', 'Login Success');
                } else {
                    $previousUrl = app('url')->previous();
                    if (Str::contains($previousUrl, '/login')) {
                        return redirect()->route('index')->with('message', 'Login Success');
                    } else {
                        return redirect()->intended($previousUrl)->with('message', 'Login Success');
                    }
                }
            } else {
                // User status is not equal to 1, redirect back to login page with error message
                Auth::logout();
                return redirect()->route('index')->with('error', 'Your account has been disabled. Contact your Administrator');
            }
        } else {
            // Authentication failed, redirect back to login page with error message
            return redirect()->route('index')->with('error', 'Invalid login credentials.');
        }
    }

    // public function authenticate(Request $request)
    // {
    //     // Attempt to authenticate the user
    //     if (Auth::attempt($request->only('email', 'password'))) {
    //         // Authentication successful, redirect to appropriate page
    //         if (User::find(auth()->id())->hasRole('Admin')) {
    //             return redirect()->intended(route('admin.dashboard'))->with('message', 'Login Success');
    //         } else {
    //             $previousUrl = app('url')->previous();
    //             if (Str::contains($previousUrl, '/login')) {
    //                 return redirect()->route('index')->with('message', 'Login Success');
    //             } else {
    //                 return redirect()->intended($previousUrl)->with('message', 'Login Success');
    //             }
    //         }
    //     } else {
    //         // Authentication failed, redirect back to login page with error message
    //         return redirect()->route('index')->with('error', 'Invalid login credentials.');
    //     }
    // }
    // public function authenticate(Request $request)
    // {
    //     // Attempt to authenticate the user
    //     if (Auth::attempt($request->only('email', 'password'))) {
    //         // Authentication successful, redirect to appropriate page
    //         if (User::find(auth()->id())->hasRole('Admin')) {
    //             return redirect()->intended(route('admin.dashboard'))->with('message', 'Login Success');
    //         } else {
    //             return redirect()->intended(route('index'))->with('message', 'Login Success');
    //         }
    //     } else {
    //         // Authentication failed, redirect back to login page with error message
    //         return redirect()->route('index')->with('error', 'Invalid login credentials.');
    //     }
    // }

    // public function authenticate(Request $request)
    // {
    //     // Attempt to authenticate the user
    //     if (Auth::attempt($request->only('email', 'password'))) {
    //         // Authentication successful, redirect to appropriate page
    //         if (User::find(auth()->id())->hasRole('Admin')) {
    //             return redirect()->route('admin.dashboard')->with('message', 'Login Success');
    //         } else {
    //             return redirect()->route('index')->with('message', 'Login Success');
    //         }
    //     } else {
    //         // Authentication failed, redirect back to login page with error message
    //         return redirect()->route('index')->with('error', 'Invalid login credentials.');
    //     }
    // }

    public function destroy()
    {

        Auth::logout();

        return redirect('/')->with(['message'=>'You\'ve been logged out.']);
    }
}
