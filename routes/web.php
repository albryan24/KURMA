<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\DokumentasiHalaqahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManageUserController;
use App\Http\Controllers\NotulensiController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PertanyaanController;
use App\Http\Controllers\PesananMakanController;
use App\Http\Controllers\UstadzController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root ke halaman beranda atau dashboard admin
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'home');
    }

    return redirect()->route('home');
});

// Halaman publik: dapat dilihat langsung oleh tamu tanpa login (dashboard tetap sama)
Route::get('/beranda', [UserController::class, 'home'])->name('home');
Route::get('/pengumuman', [UserController::class, 'pengumuman'])->name('pengumuman.index');
Route::view('/tata-tertib', 'tata-tertib.index')->name('tata-tertib.index');
Route::get('/jadwal', [UserController::class, 'jadwal'])->name('jadwal.index');
Route::get('/notulensi-kajian', [NotulensiController::class, 'index'])->name('notulensi.index');

// Route untuk tamu yang belum login (Guest)
Route::middleware(['IsGuest'])->group(function () {
    Route::get('/login', [UserController::class, 'index'])->name('login');
    Route::post('/login', [UserController::class, 'authentication'])->middleware('throttle:5,1')->name('login.auth');

    Route::get('/register', [UserController::class, 'register'])->name('register');
    Route::post('/register', [UserController::class, 'store'])->middleware('throttle:5,1')->name('register.store');

});

// Route untuk fitur yang WAJIB LOGIN (Pemesanan Makan, Tanya Ustadz, Profil)
Route::middleware(['IsLoggedIn'])->group(function () {
    // Pemesanan Makan Siswa (Tahap 5) - Wajib Login
    Route::get('/pemesanan-makan', [PesananMakanController::class, 'index'])->name('pesanan-makan.index');
    Route::post('/pemesanan-makan', [PesananMakanController::class, 'store'])->name('pesanan-makan.store');
    Route::put('/pemesanan-makan/{id}', [PesananMakanController::class, 'update'])->name('pesanan-makan.update');
    Route::delete('/pemesanan-makan/{id}', [PesananMakanController::class, 'destroy'])->name('pesanan-makan.destroy');

    // Tanya Ustadz & Aspirasi Santri (Tahap 7) - Wajib Login
    Route::get('/tanya-ustadz', [PertanyaanController::class, 'index'])->name('tanya-ustadz.index');
    Route::post('/tanya-ustadz', [PertanyaanController::class, 'store'])->name('tanya-ustadz.store');
    Route::put('/tanya-ustadz/{id}', [PertanyaanController::class, 'update'])->name('tanya-ustadz.update');
    Route::delete('/tanya-ustadz/{id}', [PertanyaanController::class, 'destroy'])->name('tanya-ustadz.destroy');

    // Profil Santri / Pengguna (Tahap 9) - Wajib Login
    Route::get('/profil', [UserController::class, 'profile'])->name('profile.index');
    Route::put('/profil', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profil/foto', [UserController::class, 'updatePhoto'])->name('profile.photo');

    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});

// Route untuk Admin / Panitia
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['IsLoggedIn', 'isAdmin'])
    ->group(function () {
        Route::get('/dashboard', [UserController::class, 'adminDashboard'])->name('dashboard');

        // Kelola Jadwal Pengajian (CRUD DataTables & Export Excel)
        Route::get('/jadwals/export/excel', [JadwalController::class, 'exportExcel'])->name('jadwals.export.excel');
        Route::post('/gurus', [JadwalController::class, 'storeGuru'])->name('gurus.store');
        Route::put('/jadwal-pengaturan', [JadwalController::class, 'updatePengaturan'])->name('jadwals.pengaturan');
        Route::post('/pembagian-ruangans', [JadwalController::class, 'storePembagianRuangan'])->name('pembagian-ruangans.store');
        Route::put('/pembagian-ruangans/{id}', [JadwalController::class, 'updatePembagianRuangan'])->name('pembagian-ruangans.update');
        Route::delete('/pembagian-ruangans/{id}', [JadwalController::class, 'destroyPembagianRuangan'])->name('pembagian-ruangans.destroy');
        Route::resource('jadwals', JadwalController::class)->except(['show']);

        // Kelola foto dokumentasi Halaqah yang ditampilkan di Beranda
        Route::resource('dokumentasi-halaqah', DokumentasiHalaqahController::class)->except(['show']);

        // Kelola pengumuman yang ditampilkan kepada pengguna
        Route::resource('pengumumans', PengumumanController::class)->except(['show']);

        // Kelola Data Ustadz (CRUD Master)
        Route::resource('ustadzs', UstadzController::class)->except(['show']);

        // Kelola Pemesanan Makan & Periode (Tahap 5)
        Route::get('/pesanan-makans', [PesananMakanController::class, 'adminIndex'])->name('pesanan-makans.index');
        Route::get('/pesanan-makans/export/excel', [PesananMakanController::class, 'exportExcel'])->name('pesanan-makans.export.excel');
        Route::post('/periode-makans', [PesananMakanController::class, 'updatePeriode'])->name('periode-makans.store');

        // Kelola Notulensi & Materi Kajian (Tahap 6)
        Route::get('/notulensis', [NotulensiController::class, 'adminIndex'])->name('notulensis.index');
        Route::get('/notulensis/create', [NotulensiController::class, 'create'])->name('notulensis.create');
        Route::post('/notulensis', [NotulensiController::class, 'store'])->name('notulensis.store');
        Route::get('/notulensis/{id}/edit', [NotulensiController::class, 'edit'])->name('notulensis.edit');
        Route::put('/notulensis/{id}', [NotulensiController::class, 'update'])->name('notulensis.update');
        Route::delete('/notulensis/{id}', [NotulensiController::class, 'destroy'])->name('notulensis.destroy');

        // Kelola Tanya Ustadz & Aspirasi (Tahap 7)
        Route::get('/pertanyaans', [PertanyaanController::class, 'adminIndex'])->name('pertanyaans.index');
        Route::post('/pertanyaans/{id}/jawab', [PertanyaanController::class, 'jawab'])->name('pertanyaans.jawab');
        Route::delete('/pertanyaans/{id}', [PertanyaanController::class, 'adminDestroy'])->name('pertanyaans.destroy');

        // Absensi Pengajian (Tahap 8)
        Route::get('/absensis', [AbsensiController::class, 'index'])->name('absensis.index');
        Route::get('/absensis/export/excel', [AbsensiController::class, 'exportExcel'])->name('absensis.export.excel');
        Route::post('/absensis/manual', [AbsensiController::class, 'updateStatus'])->name('absensis.manual');
        Route::put('/absensis/{jadwal}/pendamping', [AbsensiController::class, 'updatePendamping'])->name('absensis.update-pendamping');
        Route::put('/absensis/{jadwal}/pendamping/kehadiran', [AbsensiController::class, 'updateKehadiranPendamping'])->name('absensis.update-kehadiran-pendamping');
        Route::delete('/absensis/{id}', [AbsensiController::class, 'destroy'])->name('absensis.destroy');

        // Manajemen Data Siswa (Tahap 9)
        Route::get('/users/export/excel', [ManageUserController::class, 'exportExcel'])->name('users.export.excel');
        Route::get('/users/template/download', [ManageUserController::class, 'downloadTemplate'])->name('users.template');
        Route::post('/users/import', [ManageUserController::class, 'import'])->name('users.import');
        Route::resource('users', ManageUserController::class)->except(['create', 'edit']);

        // Laporan Rekap Absensi Pengajian
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
        Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    });
