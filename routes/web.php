
<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Attendance routes
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // User transaction routes
    Route::get('/transactions', [TransactionController::class, 'userIndex'])->name('user.transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'userShow'])->name('user.transactions.show');

    // Admin routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('dashboard');

        Route::get('/attendance', [AttendanceController::class, 'adminIndex'])->name('attendance.index');
        Route::get('/attendance/create', [AttendanceController::class, 'adminCreate'])->name('attendance.create');
        Route::post('/attendance', [AttendanceController::class, 'adminStore'])->name('attendance.store');
        Route::get('/attendance/{attendance}/edit', [AttendanceController::class, 'adminEdit'])->name('attendance.edit');
        Route::put('/attendance/{attendance}', [AttendanceController::class, 'adminUpdate'])->name('attendance.update');
        Route::delete('/attendance/{attendance}', [AttendanceController::class, 'adminDestroy'])->name('attendance.destroy');
        Route::patch('/attendance/{id}/restore', [AttendanceController::class, 'adminRestore'])->name('attendance.restore');
        Route::delete('/attendance/{id}/force-delete', [AttendanceController::class, 'adminForceDelete'])->name('attendance.force-delete');
        Route::get('/attendance/user/{user}', [AttendanceController::class, 'adminShow'])->name('attendance.show');



        Route::get('/attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');



        // Transaction routes
        Route::get('/transactions', [TransactionController::class, 'adminIndex'])->name('transactions.index');
        Route::get('/transactions/create', [TransactionController::class, 'adminCreate'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'adminStore'])->name('transactions.store');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'adminShow'])->name('transactions.show');
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'adminEdit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [TransactionController::class, 'adminUpdate'])->name('transactions.update');
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'adminDestroy'])->name('transactions.destroy');

        Route::get('/transactions/{transaction}/barcode', [TransactionController::class, 'printBarcode'])->name('transactions.barcode');
    });
});

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
})->name('login.post')->middleware('guest');

Route::get('/register', function () {
    return view('auth.register');
})->name('register')->middleware('guest');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    Auth::login($user);

    return redirect(route('dashboard'));
})->name('register.post')->middleware('guest');

// Logout route
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
