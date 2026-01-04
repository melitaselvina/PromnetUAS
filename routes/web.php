<?php

use App\Http\Controllers\AdministrasiController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\LaporanAdmController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegistrasiPasienController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Admin;
use App\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Poli;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================
// HALAMAN AWAL (PASEN)
// =====================
Route::get('/', [RegistrasiPasienController::class, 'create']);
Route::resource('registrasipasien', RegistrasiPasienController::class);

// =====================
// AJAX: AMBIL DOKTER & BIAYA DARI POLI
// =====================
Route::get('/get-dokter-by-poli/{id}', function ($id) {
    $poli = Poli::with('dokter')->findOrFail($id);

    return response()->json([
        'dokter' => $poli->dokter ? $poli->dokter->nama_dokter : '',
        'biaya'  => $poli->biaya,
    ]);
});

// =====================
// AREA LOGIN
// =====================
Route::middleware(Authenticate::class)->group(function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
        ->name('home');

    // LAPORAN
    Route::get('dokter/laporan', [DokterController::class, 'laporan'])
        ->name('dokter.laporan');

    Route::get('pasien/laporan', [PasienController::class, 'laporan'])
        ->name('pasien.laporan');

    Route::get('laporan/administrasi', [LaporanAdmController::class, 'index'])
        ->name('laporan.adm');

    // ADMIN ONLY
    Route::resource('user', UserController::class)->middleware(Admin::class);
    Route::resource('poli', PoliController::class)->middleware(Admin::class);
    Route::resource('dokter', DokterController::class)->middleware(Admin::class);
    Route::resource('pasien', PasienController::class)->middleware(Admin::class);

    // UMUM (LOGIN)
    Route::resource('profil', ProfilController::class);
    Route::resource('administrasi', AdministrasiController::class);
});

// =====================
// LOGOUT
// =====================
Route::get('logout', function () {
    Auth::logout();
    return redirect('/login');
});

// =====================
// AUTH
// =====================
Auth::routes([
    'register' => false // nonaktifkan register
]);
