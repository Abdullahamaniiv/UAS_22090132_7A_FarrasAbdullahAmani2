<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('main.home');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('registration');
});


/*
|--------------------------------------------------------------------------
| USER (LOGIN WAJIB)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', fn () => view('users.dashboard'))->name('user.dashboard');

    Route::get('/profile', fn () => view('users.profile'))->name('user.profile');
    Route::get('/subscription', fn () => view('users.subscription'))->name('user.subscription');

    // Tools
    Route::prefix('tools')->group(function () {
        Route::get('/album-ai', fn () => view('tools.album-ai'));
        Route::get('/lyrics-editor', fn () => view('tools.lyrics-editor'));
        Route::get('/lyrics-generator', fn () => view('tools.lyrics-generator'));
        Route::get('/music-generator', fn () => view('tools.music-generator'));
        Route::get('/stem-separator', fn () => view('tools.stem-separator'));
        Route::get('/vocal-remover', fn () => view('tools.vocal-remover'));
        Route::get('/sentiment', fn () => view('tools.sentiment'));
        Route::get('/chatbot', fn () => view('tools.chatbot'));
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/profile', fn () => view('admin.profile'))->name('admin.profile');
    Route::get('/subscriptions', fn () => view('admin.subscriptions'));

});

Route::get('/tools/music', function () {
    return view('creator.music-gen');
})->name('tools.music');

Route::get('/tools/chatbot', function () {
    return view('tools.chatbot');
})->name('tools.chatbot');
