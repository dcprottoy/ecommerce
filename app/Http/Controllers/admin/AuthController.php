<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin\OrgSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $orgSetup = null;
        try {
            $orgSetup = OrgSetup::first();
        } catch (Throwable $e) {
            // Fallback gracefully
        }

        $mode = 'login';
        return view('admin.auth.login', compact('orgSetup', 'mode'));
    }

    /**
     * Handle an incoming admin login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'অনুগ্রহ করে ইমেইল অ্যাড্রেস দিন।',
            'email.email'       => 'সঠিক ফরম্যাটের ইমেইল দিন।',
            'password.required' => 'অনুগ্রহ করে পাসওয়ার্ড দিন।',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'স্বাগতম! আপনি সফলভাবে লগইন করেছেন।');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়। আবার চেষ্টা করুন।',
            ]);
    }

    /**
     * Show the admin registration form.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $orgSetup = null;
        try {
            $orgSetup = OrgSetup::first();
        } catch (Throwable $e) {
            // Fallback gracefully
        }

        $mode = 'register';
        return view('admin.auth.login', compact('orgSetup', 'mode'));
    }

    /**
     * Handle an incoming admin registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'অনুগ্রহ করে সম্পূর্ণ নাম দিন।',
            'email.required'     => 'অনুগ্রহ করে ইমেইল ঠিকানা দিন।',
            'email.email'        => 'সঠিক ফরম্যাটের ইমেইল দিন।',
            'email.unique'       => 'এই ইমেইলটি ইতিমধ্যে ব্যবহৃত হয়েছে। অন্য একটি ইমেইল দিন।',
            'password.required'  => 'অনুগ্রহ করে পাসওয়ার্ড দিন।',
            'password.min'       => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড নিশ্চিতকরণ মিলছে না।',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'অভিনন্দন! নতুন অ্যাডমিন অ্যাকাউন্ট সফলভাবে তৈরি হয়েছে।');
    }

    /**
     * Log the admin user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'আপনি সফলভাবে লগআউট করেছেন।');
    }
}
