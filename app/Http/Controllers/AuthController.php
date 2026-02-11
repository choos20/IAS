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
// New Plain Text Version:if ($user && $credentials['password'] === $user->password) {
    // ... the rest of your lockout logic ...}
    
        if ($user && Hash::check($credentials['password'], $user->password)) {
            $lockUntil = (int) Cache::get($this->otpLockKey($user->id), 0);
            if ($lockUntil > time()) {
                $minutesLeft = (int) ceil(($lockUntil - time()) / 60);
                return back()
                    ->withErrors(['user' => "Too many failed OTP attempts. Try again in {$minutesLeft} minute(s)."])
                    ->onlyInput('user');
            }
// Generate and send OTP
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

    public function showForgot()
    {
        return view('forgot');
    }

    public function sendForgotOtp(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            return back()->withErrors(['email' => 'No account found for this email address.'])->onlyInput('email');
        }

        $this->issueForgotPasswordOtp($request, $user);

        return redirect()
            ->route('verify.otp')
            ->with('status', 'OTP sent to your email. Enter it below to continue.');
    }

    public function resendForgotOtp(Request $request)
    {
        $userId = $request->session()->get('forgot_password_user_id');
        if (!$userId) {
            return redirect()->route('forgot')->withErrors(['email' => 'Start password reset first.']);
        }

        $lastSentAt = (int) $request->session()->get('forgot_password_otp_last_sent_at', 0);
        $secondsSinceLast = time() - $lastSentAt;
        if ($lastSentAt > 0 && $secondsSinceLast < 60) {
            $wait = 60 - $secondsSinceLast;
            return back()->withErrors(['otp' => "Please wait {$wait} second(s) before resending OTP."]);
        }

        $user = User::find($userId);
        if (!$user) {
            $request->session()->forget([
                'forgot_password_user_id',
                'forgot_password_otp',
                'forgot_password_otp_expires_at',
                'forgot_password_otp_last_sent_at',
                'forgot_password_verified',
            ]);
            return redirect()->route('forgot')->withErrors(['email' => 'Account not found.']);
        }

        $this->issueForgotPasswordOtp($request, $user);

        return back()->with('status', 'A new OTP has been sent to your email.');
    }

    public function showForgotOtp(Request $request)
    {
        if (!$request->session()->has('forgot_password_user_id')) {
            return redirect()->route('forgot')->withErrors(['email' => 'Request a password reset first.']);
        }

        return view('verify_otp');
    }

    public function verifyForgotOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = $request->session()->get('forgot_password_user_id');
        $otp = (string) $request->session()->get('forgot_password_otp');
        $expiresAt = (int) $request->session()->get('forgot_password_otp_expires_at', 0);

        if (!$userId || !$otp || time() > $expiresAt) {
            $request->session()->forget([
                'forgot_password_user_id',
                'forgot_password_otp',
                'forgot_password_otp_expires_at',
                'forgot_password_otp_last_sent_at',
                'forgot_password_verified',
            ]);
            return redirect()->route('forgot')->withErrors(['email' => 'OTP expired. Please request a new one.']);
        }

        if ($request->input('otp') !== $otp) {
            return back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        $request->session()->put('forgot_password_verified', true);
        $request->session()->forget(['forgot_password_otp', 'forgot_password_otp_expires_at', 'forgot_password_otp_last_sent_at']);

        return redirect()
            ->route('reset.password')
            ->with('status', 'OTP verified. You can now set a new password.');
    }

    public function showResetPassword(Request $request)
    {
        if (!$request->session()->get('forgot_password_verified') || !$request->session()->has('forgot_password_user_id')) {
            return redirect()->route('forgot')->withErrors(['email' => 'Complete OTP verification first.']);
        }

        return view('reset_password');
    }

    public function resetForgotPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $userId = $request->session()->get('forgot_password_user_id');
        $verified = (bool) $request->session()->get('forgot_password_verified', false);
        if (!$userId || !$verified) {
            return redirect()->route('forgot')->withErrors(['email' => 'Reset session expired. Please start again.']);
        }

        $user = User::find($userId);
        if (!$user) {
            $request->session()->forget([
                'forgot_password_user_id',
                'forgot_password_otp',
                'forgot_password_otp_expires_at',
                'forgot_password_otp_last_sent_at',
                'forgot_password_verified',
            ]);
            return redirect()->route('forgot')->withErrors(['email' => 'Account not found.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        $request->session()->forget([
            'forgot_password_user_id',
            'forgot_password_otp',
            'forgot_password_otp_expires_at',
            'forgot_password_otp_last_sent_at',
            'forgot_password_verified',
        ]);

        return redirect()->route('login')->with('status', 'Password reset successful. You can now log in.');
    }

    private function issueForgotPasswordOtp(Request $request, User $user): void
    {
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(5)->timestamp;
        $request->session()->put([
            'forgot_password_user_id' => $user->id,
            'forgot_password_otp' => $otp,
            'forgot_password_otp_expires_at' => $expiresAt,
            'forgot_password_otp_last_sent_at' => time(),
            'forgot_password_verified' => false,
        ]);
//2 step 
        Mail::raw("Your SK CONNECT password reset OTP is: {$otp}. It expires in 5 minutes.", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Your SK CONNECT Password Reset OTP');
        });
    }
//nag prevent para dili maka back sa feature
// 1. Tells Laravel "this user is gone"
// 2. Destroys the session ID and data
// 3. Resets the security token
// 4. Sends them to the home page

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

//$otp = (string) random_int(100000, 999999);
//$expiresAt = now()->addMinutes(3)->timestamp; // <--- CHANGE THIS

