<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. GUEST ROUTES (Hanya bisa diakses kalau belum login)
Route::middleware(['guest'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// 2. AUTH ROUTES (Hanya bisa diakses kalau SUDAH login)
Route::middleware(['auth'])->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- FITUR DATA TAMU ---
    Route::get('/admin/data-tamu', [TamuController::class, 'index'])->name('tamu.index');
    Route::post('/admin/tamu/store', [TamuController::class, 'store'])->name('tamu.store');
    Route::put('/tamu/update/{id}', [TamuController::class, 'update'])->name('tamu.update');
    Route::delete('/tamu/delete/{id}', [TamuController::class, 'destroy'])->name('tamu.destroy');
    Route::get('/admin/tamu/download-qr/{id}', [TamuController::class, 'downloadQrCode'])->name('tamu.download-qr');
    Route::get('/admin/export-tamu', [TamuController::class, 'exportExcel'])->name('tamu.export');

    // --- FITUR EVENT / ACARA ---
    Route::get('/admin/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/admin/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/admin/events/store', [EventController::class, 'store'])->name('events.store');
    Route::post('/admin/events/pilih/{id}', [EventController::class, 'pilihAcara'])->name('events.pilih');
    Route::get('/admin/events/purge/{id}', [EventController::class, 'purge'])->name('events.purge');
    Route::delete('/admin/event/hapus/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    Route::get('/admin/foto-kehadiran', [TamuController::class, 'fotoKehadiran'])->name('tamu.foto');
    Route::get('/admin/foto-kehadiran/download-all', [TamuController::class, 'downloadAllFoto'])->name('tamu.foto.download');

    Route::get('/admin/scanner-utama', [TamuController::class, 'scannerUtama'])->name('tamu.scanner_utama');
    Route::post('/admin/scanner-proses', [TamuController::class, 'scannerProses'])->name('tamu.scanner_proses');

    Route::get('/admin/kios-checkin', function () {
    // Kita panggil view absen dengan mengirim object Kosong/Dummy biar gak eror variable $tamu-nya
    return view('tamu.absen', ['tamu' => new \App\Models\Tamu()]);
})->name('admin.kios_checkin');
});

// 3. PUBLIC ROUTES (Bisa diakses siapapun - Biasanya untuk scan QR dari HP tamu/admin)
Route::get('/admin/tamu/checkin/{token}', [TamuController::class, 'checkin'])->name('tamu.checkin');
Route::get('/checkin/{token}', [TamuController::class, 'showCheckin'])->name('tamu.checkin.form');

Route::get('/admin/dashboard', [TamuController::class, 'dashboard'])->name('admin.dashboard');

// routes/web.php

// Route ini harus bebas hambatan (tanpa login)
Route::get('/absen/{token}', [App\Http\Controllers\TamuController::class, 'halamanAbsen'])->name('tamu.absen');
Route::post('/absen/simpan/{token}', [App\Http\Controllers\TamuController::class, 'simpanAbsen'])->name('tamu.simpan_absen');

Route::get('/rsvp/{event_id}', [TamuController::class, 'formRsvp'])->name('rsvp.form');
Route::post('/rsvp/simpan/{event_id}', [TamuController::class, 'simpanRsvp'])->name('rsvp.simpan');

// Rute untuk cek token QR Code secara background AJAX
Route::get('/absen/cek-token/{token}', [App\Http\Controllers\TamuController::class, 'cekToken'])->name('absen.cek_token');

// Rute universal untuk buka halaman Kios Scanner Laptop Admin (tanpa lempar token di URL)
Route::get('/admin/kios-absen', function() {
    $eventAktif = \App\Models\Event::latest()->first(); 

    $tamuDummy = new \App\Models\Tamu();
    if ($eventAktif) {
        $tamuDummy->setRelation('event', $eventAktif);
    }

    return view('tamu.absen', ['tamu' => $tamuDummy]);
})->name('admin.kios_absen');

// Kita tambahkan parameter {event} di URL-nya
Route::get('/admin/kios-absen/{event}', function(\App\Models\Event $event) {
    $tamuDummy = new \App\Models\Tamu();
    $tamuDummy->setRelation('event', $event);

    return view('tamu.absen', ['tamu' => $tamuDummy]);
})->name('admin.kios_absen');

Route::post('/tamu/simpan-absen/{token}', [App\Http\Controllers\TamuController::class, 'simpanAbsen'])->name('tamu.simpan_absen');

// Pastikan ->name() nya sama persis ya bro!
Route::get('/absen/cek-token/{token}', [App\Http\Controllers\TamuController::class, 'cekToken'])->name('absen.cek_token');

Route::post('/tamu/simpan-absen/{token}', [App\Http\Controllers\TamuController::class, 'simpanAbsen'])->name('tamu.simpan_absen');