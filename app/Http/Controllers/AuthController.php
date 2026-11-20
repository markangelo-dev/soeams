<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Student Registration
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'ends_with:@plmun.edu.ph',
                'exists:students,email',
                'unique:users,email',
            ],

            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.ends_with' => 'Please use your official PLMun school email address.',
            'email.exists' => 'Your school email is not registered in the Student Management system.',
            'email.unique' => 'This email already has an account.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('users')->where('id', $user->id)->update([
            'role' => 'student'
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/student/dashboard');
    }

    // Student Login
    public function showStudentLogin()
    {
        return view('auth.student-login');
    }

    public function studentLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
                'ends_with:@plmun.edu.ph',
            ],
            'password' => 'required|string',
        ], [
            'email.ends_with' => 'Please use your official PLMun school email address.',
        ]);

        if (Auth::attempt($credentials + ['role' => 'student'])) {
            $request->session()->regenerate();

            return redirect('/student/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid student school email or password.',
        ])->onlyInput('email');
    }

    // Admin Login
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials + ['role' => 'admin'])) {
            $request->session()->regenerate();

            return redirect('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid admin email or password.',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}


