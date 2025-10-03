<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

use App\Models\Login_model;

class Login_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('/auth/login', [
            'title' => 'Login',
            'active' => 'login'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Attempt to log in with username & password
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            // Prevent session fixation
            $request->session()->regenerate();

            return redirect('/admin/dashboard');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $data = Login_model::findOrFail(1);

        return view('/admin/profile', [
            'title'     => 'Account Profile',
            'active'    => 'admin_profile',
            'data'      => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $record = Login_model::findOrFail(1);

        $rules = [
            'username'              => ['required'],
            'first_name'            => ['required'],
            'last_name'             => ['required'],
            'email_address'         => ['required', 'email'],
            'password'              => ['nullable', 'min:10'],
            'password_confirmation' => ['required_with:password', 'same:password'],
        ];

        $validated = $request->validate($rules);

        // Handle password
        if ($request->filled('password')) {
            if ($request->password !== $request->password_confirmation) {
                return back()->withErrors(['password_confirmation' => 'Passwords do not match.']);
            }
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']); // Remove empty password so it doesn't overwrite with null
        }

        $record->update($validated);

        return redirect('/admin/profile')->with('success', 'Profile Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}