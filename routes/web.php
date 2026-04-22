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
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
});


require __DIR__ . '/auth.php';
