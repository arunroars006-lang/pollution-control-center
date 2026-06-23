<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Center;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $centers = Center::where('is_active', true)->orderBy('name')->get();

        return view('auth.login', compact('centers'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'     => 'required|email',
            'password'  => 'required|string',
            'center_id' => 'required|exists:centers,id',
        ], [
            'email.required'     => 'Email address is required.',
            'email.email'        => 'Please enter a valid email address.',
            'password.required'  => 'Password is required.',
            'center_id.required' => 'Please select your center.',
            'center_id.exists'   => 'Selected center is not valid.',
        ]);

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password. Please try again.'])
                ->withInput($request->except('password'));
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            return back()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact an administrator.'])
                ->withInput($request->except('password'));
        }

        $center = Center::find($request->center_id);
        session([
            'current_center_id'   => $center->id,
            'current_center_name' => $center->name,
            'current_center_code' => $center->code,
        ]);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
