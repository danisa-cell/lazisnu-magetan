<?php

use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\FaqQuestionController;
use App\Http\Controllers\FrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::post('/donasi/simpan', [FrontController::class, 'storeDonation'])
    ->middleware('throttle:10,1') // dibatasi karena sekarang bisa upload bukti transfer
    ->name('donation.store');

// Pengunjung mengirim pertanyaan dari form FAQ di website
Route::post('/faq/tanya', [FaqQuestionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('faq.ask');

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
        if ($request->user()->role === 'superadmin') {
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

        // Pengaturan lembaga: teks (rekening, kontak, kalkulator)
        Route::post('/settings', [SuperAdminController::class, 'updateSetting'])->name('settings.update');

        // Pengaturan lembaga: gambar (hero_image, logo_image, qr_image) dengan tombol Upload & Hapus sendiri
        Route::post('/settings/image/{field}', [SuperAdminController::class, 'uploadSettingImage'])
            ->whereIn('field', ['hero_image', 'logo_image', 'qr_image'])
            ->name('settings.image.update');
        Route::delete('/settings/image/{field}', [SuperAdminController::class, 'deleteSettingImage'])
            ->whereIn('field', ['hero_image', 'logo_image', 'qr_image'])
            ->name('settings.image.destroy');

        // Donasi: verifikasi, tolak, batal verifikasi, hapus
        Route::patch('/donations/{donation}/verify', [SuperAdminController::class, 'verifyDonation'])->name('donations.verify');
        Route::patch('/donations/{donation}/reject', [SuperAdminController::class, 'rejectDonation'])->name('donations.reject');
        Route::patch('/donations/{donation}/unverify', [SuperAdminController::class, 'unverifyDonation'])->name('donations.unverify');
        Route::delete('/donations/{donation}', [SuperAdminController::class, 'destroyDonation'])->name('donations.destroy');

       
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
        Route::get('/laporan/{donation}/bukti', [LaporanController::class, 'cetakBukti'])->name('laporan.bukti');
        // Company Profile: profil, pengurus, berita, galeri, testimoni, FAQ
        Route::post('/contents', [ContentController::class, 'store'])->name('contents.store');
        Route::put('/contents/{content}', [ContentController::class, 'update'])->name('contents.update');
        Route::delete('/contents/{content}', [ContentController::class, 'destroy'])->name('contents.destroy');

        // Banner Hero: slide beranda
        Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::put('/hero-slides/{heroSlide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

        // FAQ: pertanyaan masuk dari pengunjung website, dijawab oleh super admin
        Route::post('/faq-questions/{faqQuestion}/answer', [FaqQuestionController::class, 'answer'])->name('faq-questions.answer');
        Route::delete('/faq-questions/{faqQuestion}', [FaqQuestionController::class, 'destroy'])->name('faq-questions.destroy');
    });