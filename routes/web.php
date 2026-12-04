<?php

use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\FrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::post('/donasi/simpan', [FrontController::class, 'storeDonation'])->name('donation.store');

// Halaman Login Super Admin
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        if (auth()->user()->role === 'superadmin') {
            return redirect()->route('admin.dashboard');
        }
        Auth::logout();
        return back()->withErrors(['email' => 'Akun ini bukan Super Admin.']);
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
})->name('admin.login.submit');

Route::post('/admin/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('admin.logout');

// Route Khusus Role Super Admin
Route::middleware(['auth', 'superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'index'])->name('dashboard');
        Route::post('/programs', [SuperAdminController::class, 'storeProgram'])->name('programs.store');
        Route::put('/programs/{program}', [SuperAdminController::class, 'updateProgram'])->name('programs.update');
        Route::delete('/programs/{program}', [SuperAdminController::class, 'destroyProgram'])->name('programs.destroy');
        Route::post('/settings', [SuperAdminController::class, 'updateSetting'])->name('settings.update');
        Route::patch('/donations/{donation}/verify', [SuperAdminController::class, 'verifyDonation'])->name('donations.verify');
    });