
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\CateringController;
use App\Models\Menu;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MultipleuploadsController;

// ROUTE UMUM

Route::get('/', function () {
    $pesanans = \App\Models\Pesanan::with('pelanggan')->get();

   $menus = Menu::with('multipleuploads')->get();

    $detailPesanans = \Illuminate\Support\Facades\DB::table('detail_pesanans')
        ->join('pesanans', 'detail_pesanans.pesanan_id', '=', 'pesanans.id')
        ->join('menus', 'detail_pesanans.menu_id', '=', 'menus.id')
        ->select(
            'detail_pesanans.*',
            'pesanans.id as nomor_pesanan',
            'menus.nama_menu'
        )
        ->get();

    return view('guest', compact('pesanans', 'detailPesanans', 'menus'));
});

Route::get('/guest', function () {
    $pesanans = \App\Models\Pesanan::with('pelanggan')->get();

$menus = Menu::with('multipleuploads')->get();

    $detailPesanans = \Illuminate\Support\Facades\DB::table('detail_pesanans')
        ->join('pesanans', 'detail_pesanans.pesanan_id', '=', 'pesanans.id')
        ->join('menus', 'detail_pesanans.menu_id', '=', 'menus.id')
        ->select(
            'detail_pesanans.*',
            'pesanans.id as nomor_pesanan',
            'menus.nama_menu'
        )
        ->get();

    return view('guest', compact('pesanans', 'detailPesanans', 'menus'));
});

// LOGIN, REGISTER DAN LOGOUT

Route::get('/auth', function () {
    return view('login');
})->name('login');

Route::post('/auth', [AuthController::class, 'login']);

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);

// GOOGLE LOGIN
Route::get('/google/redirect', [AuthController::class, 'redirectToGoogle'])
    ->name('google.redirect');

Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->name('google.callback');

// FORGOT PASSWORD
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

// RESET PASSWORD
Route::get('/reset-password/{token}', function (
    Request $request,
    string $token
) {
    return view('reset-password', [
        'token' => $token,
        'email' => $request->email,
    ]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ROUTE PROFILE USER

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ROUTE KHUSUS ADMIN

Route::middleware(['auth', 'checkrole:admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin');
    });

    Route::get('/dashboard', function () {
        return view('admin');
    })->name('dashboard');

    Route::resource('menus', MenuController::class);

    Route::resource('kategoris', KategoriController::class);

    Route::resource('pelanggans', PelangganController::class);

    Route::resource('users', UserController::class);

    Route::resource('pesanans', PesananController::class);

    Route::resource('detail-pesanans', DetailPesananController::class);

      // MULTIPLE FILE UPLOAD
    Route::get('/multipleuploads', [MultipleuploadsController::class, 'index'])
        ->name('uploads');

    Route::post('/save', [MultipleuploadsController::class, 'store'])
        ->name('uploads.store');
});

 Route::post('/catering', [CateringController::class, 'store'])
    ->name('catering.store');


