use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\UserController;

// Authentication
Route::get('/', function () { return view('home'); })->name('login'); // Login Page
Route::get('/signup', function () { return view('signup'); })->name('register');
Route::post('/signup', [SignupController::class, 'store'])->name('register');
Route::get('/forgot-password', function () { return view('forgot'); })->name('forgot');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Users (Protected)
Route::get('/users', [UserController::class, 'index'])->middleware('auth')->name('users.index');
Route::post('/users', [UserController::class, 'store'])->middleware('auth')->name('users.store');

// Dashboard (Protected by auth)
Route::get('/dashboard', function () { return view('dashboard'); })->middleware('auth')->name('dashboard');

// Your Feature Resources
Route::resource('events', App\Http\Controllers\EventController::class);
Route::resource('news', App\Http\Controllers\NewsController::class);
Route::resource('members', App\Http\Controllers\MemberController::class);
Route::resource('budget', App\Http\Controllers\BudgetController::class);
