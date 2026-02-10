<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SignupController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => 'required|string|min:3|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'admin_code' => 'nullable|string',
        ], [
            'username.unique' => 'Username already exists',
            'email.unique' => 'Email already registered',
            'password.confirmed' => 'Passwords do not match',
        ]);

        $adminCode = trim((string) $request->input('admin_code', ''));
        $secret = (string) env('ADMIN_SIGNUP_CODE', '');
        $role = 'user';
        if ($adminCode !== '') {
            if ($secret === '' || !hash_equals($secret, $adminCode)) {
                return back()
                    ->withErrors(['admin_code' => 'Invalid admin code.'])
                    ->withInput();
            }
            $role = 'admin';
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = $role;
        User::create($validated);

        return redirect('/')->with('success', 'Account created successfully! Please login.');
    }
}
