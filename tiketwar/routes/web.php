<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\TiketElektronikController;
use App\Http\Controllers\KonserController;
use App\Http\Controllers\PromotorController;
use App\Http\Controllers\AdminUlasanController;
use App\Models\Konser;
use App\Models\Promotor;
use Illuminate\Support\Facades\Route;

$daftarKonser = [
    1 => ['nama' => 'Coldplay - Music of the Spheres', 'kota' => 'Jakarta', 'harga' => 1500000, 'sisa' => 25, 'tanggal' => '2027-01-15'],
    2 => ['nama' => 'NCT Dream - The Dream Show', 'kota' => 'Jakarta', 'harga' => 1200000, 'sisa' => 0, 'tanggal' => '2027-03-15'],
    3 => ['nama' => 'Dewa 19 - Pesta Rakyat', 'kota' => 'Yogyakarta', 'harga' => 450000, 'sisa' => 120, 'tanggal' => '2029-05-10'],
    4 => ['nama' => 'Bruno Mars - In Bandung', 'kota' => 'Bandung', 'harga' => 500000, 'sisa' => 9, 'tanggal' => '2027-12-10'],
    5 => ['nama' => 'Lany - Soft', 'kota' => 'Semarang', 'harga' => 300000, 'sisa' => 100, 'tanggal' => '2030-11-10'],
];

Route::get('/', function () {
    $jumlahKonser = Konser::count();
    $jumlahPromotor = Promotor::count();
    $totalSisa = Konser::sum('sisa');

    return view('home', compact('jumlahKonser', 'jumlahPromotor', 'totalSisa'));
})->name('home');

Route::view('/tentang', 'about')->name('tentang');

Route::get('/konser', [KonserController::class, 'index'])
    ->name('konser.index');

Route::get('/konser/{id}', [KonserController::class, 'show'])
    ->whereNumber('id')
    ->name('konser.detail');

Route::get('/konser/{konser}/pesan', [PesananController::class, 'create'])
    ->whereNumber('konser')
    ->name('pesanan.create');

Route::post('/konser/{konser}/pesan', [PesananController::class, 'store'])
    ->whereNumber('konser')
    ->name('pesanan.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:login'])
    ->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    // CRUD Konser
    Route::get('/konser/create', [KonserController::class, 'create'])
        ->name('konser.create');

    Route::post('/konser', [KonserController::class, 'store'])
        ->name('konser.store');

    Route::get('/konser/{id}/edit', [KonserController::class, 'edit'])
        ->whereNumber('id')
        ->name('konser.edit');

    Route::put('/konser/{id}', [KonserController::class, 'update'])
        ->whereNumber('id')
        ->name('konser.update');

    Route::delete('/konser/{id}', [KonserController::class, 'destroy'])
        ->whereNumber('id')
        ->name('konser.destroy');

    // Pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::patch('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])
        ->whereNumber('pesanan')
        ->name('pesanan.bayar');

    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])
        ->whereNumber('pesanan')
        ->name('pesanan.batal');
    
    // Tiket Elektronik
    Route::get(
        '/pesanan/{pesanan}/tiket',
        [TiketElektronikController::class, 'show']
    )   
        ->whereNumber('pesanan')
        ->name('tiket.show');

    // Halaman Check-in
    Route::get(
        '/check-in',
        [TiketElektronikController::class, 'checkin']
    )
        ->name('tiket.checkin');

    // Proses Check-in
    Route::post(
        '/check-in',
        [TiketElektronikController::class, 'prosesCheckin']
    )
        ->name('tiket.prosesCheckin');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
        ->name('laporan.pdf');

    // Kelola Ulasan Konser
    Route::get('/admin/ulasan', [AdminUlasanController::class, 'index'])
        ->name('admin.ulasan.index');

    Route::delete('/admin/ulasan/{ulasan}', [AdminUlasanController::class, 'destroy'])
        ->name('admin.ulasan.destroy');

    // Promotor
    Route::get('/promotor', [PromotorController::class, 'index'])
        ->name('promotor.index');

    Route::get('/promotor/create', [PromotorController::class, 'create'])
        ->name('promotor.create');

    Route::post('/promotor', [PromotorController::class, 'store'])
        ->name('promotor.store');

    Route::get('/promotor/{id}', [PromotorController::class, 'show'])
        ->whereNumber('id')
        ->name('promotor.detail');

    Route::get('/promotor/{id}/edit', [PromotorController::class, 'edit'])
        ->whereNumber('id')
        ->name('promotor.edit');

    Route::put('/promotor/{id}', [PromotorController::class, 'update'])
        ->whereNumber('id')
        ->name('promotor.update');

    Route::delete('/promotor/{id}', [PromotorController::class, 'destroy'])
        ->whereNumber('id')
        ->name('promotor.destroy');
});

Route::get('/konser/kota/{kota}', function ($kota) use ($daftarKonser) {

    $hasil = collect($daftarKonser)->where('kota', ucfirst($kota));

    return view('konser', [
        'daftarKonser' => $hasil,
        'judul' => 'Konser di ' . ucfirst($kota),
    ]);

})->whereAlpha('kota')->name('konser.kota');

Route::view('/kontak', 'kontak')
    ->name('kontak');

Route::get('/log-aktivitas-admin', [
    \App\Http\Controllers\LogAktivitasAdminController::class,
    'index'
])->middleware('auth')->name('log-aktivitas-admin.index');

