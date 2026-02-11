<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    private const OTP_MAX_ATTEMPTS = 3;
    private const OTP_LOCK_MINUTES = 15;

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
            $lockUntil = (int) Cache::get($this->otpLockKey($user->id), 0);
            if ($lockUntil > time()) {
                $minutesLeft = (int) ceil(($lockUntil - time()) / 60);
                return back()
                    ->withErrors(['user' => "Too many failed OTP attempts. Try again in {$minutesLeft} minute(s)."])
                    ->onlyInput('user');
            }

            $otp = (string) random_int(100000, 999999);
            $expiresAt = now()->addMinutes(3)->timestamp;
            $request->session()->put([
                'login_otp_user_id' => $user->id,
                'login_otp_code' => $otp,
                'login_otp_expires_at' => $expiresAt,
            ]);

            Mail::raw("Your SK CONNECT login OTP is: {$otp}. It expires in 3 minutes.", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Your SK CONNECT Login OTP');
            });

            return redirect()->route('verify.login.otp');
        }

        return back()->withErrors(['user' => 'Invalid username/email or password.'])->onlyInput('user');
    }

    public function showLoginOtp(Request $request)
    {
        if (!$request->session()->has('login_otp_user_id')) {
            return redirect()->route('login')->withErrors(['user' => 'Please login first.']);
        }

        return view('verify_login_otp');
    }

    public function verifyLoginOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string',
        ]);

        $userId = $request->session()->get('login_otp_user_id');
        $otp = $request->session()->get('login_otp_code');
        $expiresAt = (int) $request->session()->get('login_otp_expires_at', 0);

        if ($userId) {
            $lockUntil = (int) Cache::get($this->otpLockKey($userId), 0);
            if ($lockUntil > time()) {
                $minutesLeft = (int) ceil(($lockUntil - time()) / 60);
                return back()->withErrors(['otp' => "Too many failed attempts. Try again in {$minutesLeft} minute(s)."]);
            }
        }

        if (!$userId || !$otp || time() > $expiresAt) {
            $request->session()->forget(['login_otp_user_id', 'login_otp_code', 'login_otp_expires_at']);
            return redirect()->route('login')->withErrors(['user' => 'OTP expired. Please login again.']);
        }

        if ($request->input('otp') !== $otp) {
            $attempts = (int) Cache::get($this->otpAttemptKey($userId), 0) + 1;
            Cache::put($this->otpAttemptKey($userId), $attempts, now()->addMinutes(self::OTP_LOCK_MINUTES));

            if ($attempts >= self::OTP_MAX_ATTEMPTS) {
                $lockUntil = now()->addMinutes(self::OTP_LOCK_MINUTES)->timestamp;
                Cache::put($this->otpLockKey($userId), $lockUntil, now()->addMinutes(self::OTP_LOCK_MINUTES));
                $request->session()->forget(['login_otp_user_id', 'login_otp_code', 'login_otp_expires_at']);
                Cache::forget($this->otpAttemptKey($userId));
                return redirect()->route('login')
                    ->withErrors(['user' => 'Too many failed OTP attempts. Account is temporarily locked for 15 minutes.']);
            }

            $left = self::OTP_MAX_ATTEMPTS - $attempts;
            return back()->withErrors(['otp' => "Invalid OTP. {$left} attempt(s) remaining."]);
        }

        Cache::forget($this->otpAttemptKey($userId));
        Cache::forget($this->otpLockKey($userId));

        $user = User::find($userId);
        if (!$user) {
            $request->session()->forget(['login_otp_user_id', 'login_otp_code', 'login_otp_expires_at']);
            return redirect()->route('login')->withErrors(['user' => 'Account not found.']);
        }

        $request->session()->forget(['login_otp_user_id', 'login_otp_code', 'login_otp_expires_at']);
        Auth::login($user, true);
        return redirect('/dashboard');
    }

    private function otpAttemptKey(int $userId): string
    {
        return "login_otp_attempts:{$userId}";
    }

    private function otpLockKey(int $userId): string
    {
        return "login_otp_lock_until:{$userId}";
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
