<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatMusikController;
use App\Models\AlatMusik;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $alatMusiks = AlatMusik::latest()->get();

    $totalAlat = AlatMusik::count();

    $kondisiBaik = AlatMusik::where('kondisi', 'Baik')
        ->count();

    $kondisiRusak = AlatMusik::whereIn('kondisi', [
        'Rusak Ringan',
        'Rusak Berat'
    ])->count();

    $totalTersedia = AlatMusik::where('status', 'Tersedia')
        ->count();

    $kategoriAlat = AlatMusik::select('jenis')
        ->selectRaw('COUNT(*) as jumlah')
        ->groupBy('jenis')
        ->orderBy('jenis')
        ->get();

    return view('welcome', compact(
        'alatMusiks',
        'totalAlat',
        'kondisiBaik',
        'kondisiRusak',
        'totalTersedia',
        'kategoriAlat'
    ));

})->name('home');


/*
|--------------------------------------------------------------------------
| AUTENTIKASI ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN - WAJIB LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {

            $totalAlat = AlatMusik::count();

            $kondisiBaik = AlatMusik::where('kondisi', 'Baik')
                ->count();

            $kondisiRusak = AlatMusik::whereIn('kondisi', [
                'Rusak Ringan',
                'Rusak Berat'
            ])->count();

            $totalTersedia = AlatMusik::where('status', 'Tersedia')
                ->count();

            return view('admin.dashboard', compact(
                'totalAlat',
                'kondisiBaik',
                'kondisiRusak',
                'totalTersedia'
            ));

        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | EXPORT LAPORAN INVENTARIS PDF
        |--------------------------------------------------------------------------
        */

        Route::get('/alat-musik/export-pdf', [
            AlatMusikController::class,
            'exportPdf'
        ])->name('alat-musik.export-pdf');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN DATA ALAT MUSIK (CRUD)
        |--------------------------------------------------------------------------
        */

        Route::resource('alat-musik', AlatMusikController::class);

    });
