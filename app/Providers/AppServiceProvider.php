<?php

namespace App\Providers;

use App\Filament\Pages\PurchaseHistory;
use App\Filament\Pages\Shop;
use App\Models\Sale;
use App\Observers\SaleObserver;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Spatie\LaravelPackageTools\Package;

class AppServiceProvider extends ServiceProvider
{
    protected array $pages = [
        Shop::class,
        PurchaseHistory::class,
    ];

    public function configurePackage(Package $package): void
    {
        $package->name('filament');
    }

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Sale::observe(SaleObserver::class);

        // Auth check untuk Filament
        Filament::serving(function () {
            // Cek apakah user sudah login dan memiliki role yang sesuai
            if (\Illuminate\Support\Facades\Auth::check()) {
                $user = \Illuminate\Support\Facades\Auth::user();

                // Ganti 'admin' dengan role yang Anda inginkan
                if (!in_array($user->role, ['admin', 'petugas'])) {
                    abort(403, 'Anda tidak memiliki akses ke halaman ini');
                }
            }

            // Hook navbar
            Filament::registerRenderHook(
                'navbar-end',
                fn() => view('navbar'),
            );
        });

        // Route nota
        Route::get('/admin/nota/{sale}/print', function (Sale $sale) {
            return view('components.nota', compact('sale'));
        })->name('filament.admin.nota.print');
    }
}
