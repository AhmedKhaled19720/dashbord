<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Models\Activity;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('dashboard.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'], // Can be email, code, or phone
            'password' => ['required'],
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        // Try to find user by email, code, or phone
        $user = null;
        
        // First, try email
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $login)->first();
        }
        
        // If not found and it's all numbers, try code first, then phone
        if (!$user && preg_match('/^[0-9]+$/', $login)) {
            // Try code first
            $user = User::where('code', $login)->first();
            
            // If not found, try phone
            if (!$user) {
                $user = User::where('phone', $login)->first();
            }
        } 
        // If not found and not all numbers, try phone
        elseif (!$user) {
            $user = User::where('phone', $login)->first();
        }

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            
            // Log login activity
            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->withProperties([
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ])
                ->log('User logged in');
            
            return redirect()->intended(route('dashboard.home'));
        }

        return back()->withErrors([
            'login' => 'بيانات الدخول غلط!',
        ]);
    }

    public function showRegister()
    {
        return view('dashboard.auth.register');
    }

    public function register(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:3'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard.home');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log logout activity before logout
        if ($user) {
            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->withProperties([
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ])
                ->log('User logged out');
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard.login');
    }
}
