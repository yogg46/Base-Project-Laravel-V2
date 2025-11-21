<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

/* --- Start Fungsi Global --- */
use App\Livewire\FileDisplay\FileDisplay;
/* --- End Fungsi Global --- */

/* --- Start Login With --- */
// use App\Http\Controllers\Socialite\SocialiteController;
// use App\Http\Controllers\Socialite\FormDataController;
// use App\Http\Controllers\Socialite\VerificationController;

// Route::get('/auth/{provider}', [SocialiteController::class, 'redirectToProvider'])->name('auth-google');
// Route::get('/auth/{provider}/callback', [SocialiteController::class, 'handleProvideCallback']);
// Route::middleware(['auth', 'verified'])->group(function() {
//     Route::get('/form-data/{email}', [FormDataController::class, 'showFormData'])->name('form-data')->middleware(['roles:4']);
//     Route::post('/form-data-post', [FormDataController::class, 'submitFormData'])->name('form-data.post')->middleware(['roles:4']);
//     Route::get('/form-verifikasi/{email}', [VerificationController::class, 'showFormVerifikasi'])->name('form-verifikasi')->middleware(['roles:4']);
// });
/* --- End Login With --- */

/* --- Start Auth  --- */
use App\Http\Controllers\Auth\AuthController;

Route::get('/loginpage', [AuthController::class, 'index'])->name('login');
Route::post('/loginpage', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/batal', [AuthController::class, 'batal'])->name('batal');
/* --- End Auth  --- */

Route::get('/errors', function () {
    abort(503);
});

/* --- Start Lupa Password --- */

use App\Http\Controllers\LupaPassword\LupaPasswordController;

Route::get('/lupa-password', [LupaPasswordController::class, 'showLupaPasswordForm'])->name('lupa.password.get');
Route::post('/lupa-password', [LupaPasswordController::class, 'submitLupaPasswordForm'])->name('lupa.password.post');
Route::get('/reset-password/{token}', [LupaPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('/reset-password', [LupaPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
/* --- End Lupa Password --- */

/* --- Start Not Found --- */

use App\Livewire\NotFound\NotFound;

Route::get('/not-found', NotFound::class)->name('not-found');
/* --- End Not Found --- */

/* --- Start Interface --- */


use App\Livewire\Interface\Home\Home;

// Route::get('/', function () {
//     return redirect()->route('login');
// });
Route::get('/', Home::class)->name('home');
Route::get('/displayFileFe/{path?}/{namafile}', [FileDisplay::class, 'displayFileFe'])->name('displayFileFe');

/* --- End Interface --- */


/* --- Start Services --- */

use App\Livewire\Services\Dashboard\Dashboard;
use App\Livewire\Services\GantiPassword\GantiPassword;
use App\Livewire\Services\Profile\Profile;
use App\Livewire\Services\Setting\Setting;
use App\Livewire\Services\Instansi\KategoriInstansi;
use App\Livewire\Services\Instansi\Instansi;
use App\Livewire\Services\Akun\AkunInternal;
use App\Livewire\Services\Akun\AkunEksternal;
use App\Livewire\Services\LogActivity\LogActivity;
use App\Livewire\Services\GolonganPangkat\GolonganPangkat;
use App\Livewire\Services\GolonganPangkat\CreateGolonganPangkat;
use App\Livewire\Services\GolonganPangkat\UpdateGolonganPangkat;






Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard')->middleware(['roles:1,2,3,7']);
    Route::get('/profile', Profile::class)->name('profile')->middleware(['roles:1,2,3,7']);
    Route::get('/ganti-password', GantiPassword::class)->name('ganti-password')->middleware(['roles:1,2,3,7']);
    Route::get('/displayFileBe/{path?}/{namafile}', [FileDisplay::class, 'displayFileBe'])->name('displayFileBe')->middleware(['roles:1,2,3,7']);
    Route::get('/setting', Setting::class)->name('setting')->middleware(['roles:1']);



    Route::group(['middleware' => ['roles:1,2']], function () {
        Route::get('/kategori-instansi', KategoriInstansi::class)->name('kategori-instansi');
        Route::get('/perangkat-daerah', Instansi::class)->name('perangkat-daerah');
        Route::get('/akun-internal', AkunInternal::class)->name('akun-internal');
        Route::get('/akun-eksternal', AkunEksternal::class)->name('akun-eksternal');
        Route::get('/golongan-pangkat', GolonganPangkat::class)->name('golongan-pangkat');
        Route::get('/create-golongan-pangkat', CreateGolonganPangkat::class)->name('create-golongan-pangkat');
        Route::get('/update-golongan-pangkat/{id}', UpdateGolonganPangkat::class)->name('update-golongan-pangkat');
        Route::get('/logactivity', LogActivity::class)->name('logactivity');
    });
});
/* --- End Services --- */

/* --- Start Route Support --- */
Route::get('/optimize', function () {
    Artisan::call('optimize:clear');
    return redirect('/');
});
Route::get('/cache', function () {
    Artisan::call('view:cache');
    Artisan::call('config:cache');
    Artisan::call('route:cache');
    return redirect('/');
});
Route::get('/clear', function () {
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    return redirect('/');
});
Route::get('/dest', function (Request $req) {
    $req->session()->invalidate();
    $req->session()->regenerateToken();

    return redirect('/');
})->name('dest');

// Route::get('/storagelink', function () {
//     Artisan::call('storage:link');
//     return redirect('/');
// });
/* --- End Route Support --- */

// Route::get('/', function () {
//     return view('welcome');
// });
