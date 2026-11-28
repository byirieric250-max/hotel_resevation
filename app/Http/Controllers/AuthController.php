<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Display the login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Authenticate the user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            // Regenerate the session after successful login
            $request->session()->regenerate();

            // Get the authenticated user's role
            $role = Auth::user()->role;

            // Redirect administrator to furniture management
            if ($role === 'admin') {
                return redirect()->route('furniture.index')
                    ->with('success', 'Administrator login successful.');
            }

            // Redirect customer to furniture browsing
            if ($role === 'customer') {
                return redirect()->route('furniture.index')
                    ->with('success', 'Customer login successful.');
            }

            // Reject accounts with an unrecognized role
            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Your account has an invalid role.',
                ]);
        }

        // Display an error when login credentials are incorrect
        return back()->withErrors([
            'email' => 'The email or password is incorrect.',
        ])->onlyInput('email');
    }

    // Display the change password form
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    // Update the authenticated user's password
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Verify the current password
        if (!Hash::check(
            $validated['current_password'],
            Auth::user()->password
        )) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        // Save the new hashed password
        $user = Auth::user();

        $user->password = Hash::make($validated['new_password']);

        $user->save();

        return redirect()->route('password.edit')
            ->with('success', 'Your password has been changed successfully.');
    }

    // Logout the authenticated user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have logged out successfully.');
    }
}
