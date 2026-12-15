<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatMusikController;
use App\Models\AlatMusik;

/*
|--------------------------------------------------------------------------
| ROUTE GAMBAR INVENTARIS
|--------------------------------------------------------------------------
*/

Route::get('/gambar-alat/{alatMusik}', function (AlatMusik $alatMusik) {

    abort_if(empty($alatMusik->gambar), 404);

    $disk = Storage::disk('public');

    abort_unless($disk->exists($alatMusik->gambar), 404);

    $path = $disk->path($alatMusik->gambar);

    abort_unless(is_file($path) && is_readable($path), 404);

    return response()->file($path, [
        'Content-Type' => $disk->mimeType($alatMusik->gambar),
        'Cache-Control' => 'public, max-age=86400',
    ]);

})->name('gambar.alat');


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $alatMusiks = AlatMusik::latest()->get();

    $totalAlat = AlatMusik::count();

    $kondisiBaik = AlatMusik::where('kondisi', 'Baik')->count();

    $kondisiRusak = AlatMusik::whereIn('kondisi', [
        'Rusak Ringan',
        'Rusak Berat'
    ])->count();

    $totalTersedia = AlatMusik::where('status', 'Tersedia')->count();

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

        Route::get('/dashboard', function () {

            $totalAlat = AlatMusik::count();

            $kondisiBaik = AlatMusik::where('kondisi', 'Baik')->count();

            $kondisiRusak = AlatMusik::whereIn('kondisi', [
                'Rusak Ringan',
                'Rusak Berat'
            ])->count();

            $totalTersedia = AlatMusik::where('status', 'Tersedia')->count();

            return view('admin.dashboard', compact(
                'totalAlat',
                'kondisiBaik',
                'kondisiRusak',
                'totalTersedia'
            ));

        })->name('dashboard');


        Route::get('/alat-musik/export-pdf', [
            AlatMusikController::class,
            'exportPdf'
        ])->name('alat-musik.export-pdf');


        Route::resource('alat-musik', AlatMusikController::class);

    });
