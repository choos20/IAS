<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'user' => 'required|string',
            'password' => 'required|string',
        ], [
            'user.required' => 'Username or email is required',
            'password.required' => 'Password is required',
        ]);

        $user = User::where('username', $credentials['user'])
            ->orWhere('email', $credentials['user'])
            ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, true);
            return redirect('/dashboard');
        }

        return back()->withErrors(['user' => 'Invalid username/email or password.'])->onlyInput('user');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
