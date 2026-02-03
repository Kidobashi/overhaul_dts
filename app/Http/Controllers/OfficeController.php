<?php

namespace App\Http\Controllers;

use App\Models\Offices;
use App\Models\User;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    /**
     * Display offices for registration form
     */
    public function index()
    {
        // Optimized: Only select necessary columns and filter for active offices
        $offices = Offices::where('status', 1)
            ->select('id', 'officeName')
            ->orderBy('officeName')
            ->get();

        return view('auth.register', ['offices' => $offices]);
    }

    /**
     * Store a new user with assigned office
     */
    public function store(Request $request)
    {
        // Add validation here - this method is missing proper validation
        $validated = $request->validate([
            'assignedOffice' => 'required|exists:offices,id',
            // Add other user fields as needed
        ]);

        User::create($validated);

        return redirect()->back()->with('message', 'Office assigned successfully');
    }
}
