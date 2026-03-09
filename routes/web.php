<?php

use App\Models\Sale;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\PetugasPanelProvider;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;


Route::get('/', function () {
    return redirect('/admin/login');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', [AdminPanelProvider::class, 'index']);
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('petugas/dashboard', [PetugasPanelProvider::class, 'index']);
});

Route::get('/admin/nota/{sale}/print', function (Sale $sale) {
    return view('components.nota', compact('sale'));
})->middleware(['auth']) // Tambahkan middleware kalau ingin proteksi login
  ->name('filament.admin.nota.print');


// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('admin', \Filament\Http\Livewire\AdminDashboard::class);
// });

// Route::middleware(['auth', 'role:petugas'])->group(function () {
//     Route::get('petugas', \Filament\Http\Livewire\PetugasTugas::class);
// });


