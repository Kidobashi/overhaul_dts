<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users with pagination
     */
    public function index()
    {
        // Optimized: Use pagination instead of loading all users at once
        // Select only necessary columns to reduce memory usage
        $user = User::select('id', 'name', 'email', 'assignedOffice', 'status', 'created_at')
            ->latest('created_at')
            ->paginate(15);

        return view('laravel-examples.user-management', ['user' => $user]);
    }
}
