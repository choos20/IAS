use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\UserController;

// Authentication
Route::get('/', function () { return view('home'); })->name('login'); // Login Page
Route::get('/signup', function () { return view('signup'); })->name('register');
Route::post('/signup', [SignupController::class, 'store'])->name('register.store');
Route::get('/forgot-password', function () { return view('forgot'); })->name('forgot');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Users (Protected)
Route::get('/users', [UserController::class, 'index'])->middleware('auth')->name('users.index');
Route::post('/users', [UserController::class, 'store'])->middleware('auth')->name('users.store');

// Dashboard (Protected by auth)
Route::get('/dashboard', function () { return view('dashboard'); })->middleware('auth')->name('dashboard');

// Your Feature Resources
Route::resource('events', App\Http\Controllers\EventController::class)->middleware('auth');
Route::resource('news', App\Http\Controllers\NewsController::class)->middleware('auth');
Route::resource('members', App\Http\Controllers\MemberController::class)->middleware('auth');
Route::resource('budget', App\Http\Controllers\BudgetController::class)->middleware('auth');

// Simple placeholders for OTP/password reset flows (to avoid 404s)
Route::get('/verify-otp', function () { return view('verify_otp'); })->name('verify.otp');
Route::post('/verify-otp', function () {
    return redirect()->route('verify.otp')->withErrors(['otp' => 'OTP verification not configured.']);
})->name('verify.otp.submit');

Route::get('/reset-password', function () { return view('reset_password'); })->name('reset.password');
Route::post('/reset-password', function () {
    return redirect()->route('reset.password')->withErrors(['password' => 'Password reset not configured.']);
})->name('reset.password.submit');

Route::get('/verify-login-otp', function () { return view('verify_login_otp'); })->name('verify.login.otp');
Route::post('/verify-login-otp', function () {
    return redirect()->route('verify.login.otp')->withErrors(['otp' => 'Login OTP not configured.']);
})->name('verify.login.otp.submit');

Route::post('/forgot-password', function () {
    return redirect()->route('forgot')->withErrors(['email' => 'Password reset not configured.']);
})->name('forgot.submit');
