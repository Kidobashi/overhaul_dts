<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Offices;
use App\Models\Role;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function create()
    {
        $offices = Offices::where('status', 1)->get();

        return view('layouts.navbars.auth.nav')->with(['offices' => $offices]);
    }

    public function store(Request $request)
    {
        try {
            $attributes = $request->validate([
                // 'assignedOffice' => ['required'],
                'name' => ['required', 'max:50'],
                'email' => ['required', 'email', 'max:50', Rule::unique('users', 'email')],
                'password' => ['required', 'min:5', 'max:20'],
                'agreement' => ['accepted']
            ], [
                'name.required' => 'Please enter your name.',
                'name.max' => 'The name must not exceed 50 characters.',
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'email.max' => 'The email address must not exceed 50 characters.',
                'email.unique' => 'This email address is already registered.',
                'password.required' => 'Please enter a password.',
                'password.min' => 'The password must be at least 5 characters.',
                'password.max' => 'The password must not exceed 20 characters.',
                'agreement.accepted' => 'Please accept the terms and conditions.',
            ]);

            $attributes['password'] = bcrypt($attributes['password']);

            // Create the user
            $user = User::create($attributes);

            // Assign a role to the user
            $role = Role::where('name', 'User')->first();
            $user->roles()->attach($role->id);

            event(new Registered($user));

            // Log in the user and redirect to the dashboard
            Auth::login($user);

            return redirect('/')->with('message', 'Your account has been created.');

        } catch (ValidationException $exception) {
            return redirect()->back()->withErrors($exception->errors())->withInput();
        }
    }


    // public function store(Request $request)
    // {
    //     try {
    //         $attributes = $request->validate([
    //             // 'assignedOffice' => ['required'],
    //             'name' => ['required', 'max:50'],
    //             'email' => ['required', 'email', 'max:50', Rule::unique('users', 'email')],
    //             'password' => ['required', 'min:5', 'max:20'],
    //             'agreement' => ['accepted']
    //         ], [
    //             'name.required' => 'Please enter your name.',
    //             'name.max' => 'The name must not exceed 50 characters.',
    //             'email.required' => 'Please enter your email address.',
    //             'email.email' => 'Please enter a valid email address.',
    //             'email.max' => 'The email address must not exceed 50 characters.',
    //             'email.unique' => 'This email address is already registered.',
    //             'password.required' => 'Please enter a password.',
    //             'password.min' => 'The password must be at least 5 characters.',
    //             'password.max' => 'The password must not exceed 20 characters.',
    //             'agreement.accepted' => 'Please accept the terms and conditions.',
    //         ]);

    //         $attributes['password'] = bcrypt($attributes['password']);

    //         // Create the user
    //         $user = User::create($attributes);

    //         // Assign a role to the user
    //         $role = Role::where('name', 'User')->first();
    //         $user->roles()->sync([$role->id]);

    //         event(new Registered($user));

    //         // Log in the user and redirect to the dashboard
    //         Auth::login($user);

    //         return redirect('/')->with('message', 'Your account has been created.');

    //     } catch (ValidationException $exception) {
    //         return redirect()->back()->withErrors($exception->errors())->withInput();
    //     }
    // }
    // public function store()
    // {
    //     $attributes = request()->validate([
    //         // 'assignedOffice' => ['required'],
    //         'name' => ['required', 'max:50'],
    //         'email' => ['required', 'email', 'max:50', Rule::unique('users', 'email')],
    //         'password' => ['required', 'min:5', 'max:20'],
    //         'agreement' => ['accepted']
    //     ], [
    //         'name.required' => 'Please enter your name.',
    //         'name.max' => 'The name must not exceed 50 characters.',
    //         'email.required' => 'Please enter your email address.',
    //         'email.email' => 'Please enter a valid email address.',
    //         'email.max' => 'The email address must not exceed 50 characters.',
    //         'email.unique' => 'This email address is already registered.',
    //         'password.required' => 'Please enter a password.',
    //         'password.min' => 'The password must be at least 5 characters.',
    //         'password.max' => 'The password must not exceed 20 characters.',
    //         'agreement.accepted' => 'Please accept the terms and conditions.',
    //     ]);

    //     $attributes['password'] = bcrypt($attributes['password']);

    //     // Create the user
    //     $user = User::create($attributes);

    //     // Assign a role to the user
    //     $role = Role::where('name', 'User')->first();
    //     $user->roles()->sync([$role->id]);

    //     event(new Registered($user));

    //     // Log in the user and redirect to the dashboard
    //     Auth::login($user);

    //     return redirect('/')->with('message', 'Your account has been created.');
    // }

    // public function store()
    // {
    //     $attributes = request()->validate([
    //         // 'assignedOffice' => ['required'],
    //         'name' => ['required', 'max:50'],
    //         'email' => ['required', 'email', 'max:50', Rule::unique('users', 'email')],
    //         'password' => ['required', 'min:5', 'max:20'],
    //         'agreement' => ['accepted']
    //     ]);

    //     $attributes['password'] = bcrypt($attributes['password']);

    //     // Create the user
    //     $user = User::create($attributes);

    //     // Assign a role to the user
    //     $role = Role::where('name', 'User')->first();
    //     $user->roles()->sync([$role->id]);

    //     event(new Registered($user));

    //     // Log in the user and redirect to the dashboard
    //     Auth::login($user);

    //     return redirect('/')->with('message', 'Your account has been created.');
    // }
}
