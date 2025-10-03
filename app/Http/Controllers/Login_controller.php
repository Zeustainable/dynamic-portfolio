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
        // Get logged in user
        $record = Auth::user();

        // Validation
        $rules = [
            'username'      => ['required'],
            'first_name'    => ['required'],
            'last_name'     => ['required'],
            'email_address' => ['required', 'email'],
            'password'      => ['nullable', 'confirmed', 'min:14'],
        ];

        $validateData = $request->validate($rules);

        // Hash password if provided
        if (!empty($validateData['password'])) {
            $validateData['password'] = Hash::make($validateData['password']);
        } else {
            unset($validateData['password']); // don't overwrite password with blank
        }

        // Update database row
        $record->update($validateData);

        // Refresh session with updated values
        Auth::login($record);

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
