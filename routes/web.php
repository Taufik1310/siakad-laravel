<?php

use App\Http\Controllers\{ProfileController, JurusanController, MahasiswaController, MatakuliahController};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\{Mahasiswa, Jurusan, Matakuliah};

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalMahasiswa' => Mahasiswa::count(),
        'totalJurusan' => Jurusan::count(),
        'totalMatakuliah' => Matakuliah::count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/jurusan/print', [JurusanController::class, 'print'])->name('jurusan.print');
    Route::get('/jurusan/export-csv', [JurusanController::class, 'exportCsv'])->name('jurusan.export-csv');
    Route::get('/jurusan/export-excel', [JurusanController::class, 'exportExcel'])->name('jurusan.export-excel');
    Route::resource('jurusan', JurusanController::class);

    Route::get('/matakuliah/print', [MatakuliahController::class, 'print'])->name('matakuliah.print');
    Route::get('/matakuliah/export-csv', [MatakuliahController::class, 'exportCsv'])->name('matakuliah.export-csv');
    Route::get('/matakuliah/export-excel', [MatakuliahController::class, 'exportExcel'])->name('matakuliah.export-excel');
    Route::resource('matakuliah', MatakuliahController::class);

    Route::resource('mahasiswa', MahasiswaController::class);
});


require __DIR__ . '/auth.php';
