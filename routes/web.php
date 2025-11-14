<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('links/reorder', [DashboardLinkController::class, 'reorder'])->name('links.reorder');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔒 Rutas protegidas (solo para usuarios logueados)
// Route::middleware(['auth'])->group(function () {
//     Route::resource('links', LinkController::class);
// });

Route::middleware(['auth'])->group(function () {
    Route::resource('links', LinkController::class);
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

// Route::resource('links', LinkController::class);



Route::patch('/links/{link}/toggle', [LinkController::class, 'toggleActive'])
    ->middleware('auth')
    ->name('links.toggle');



require __DIR__.'/auth.php';


// 🌐 Ruta pública para ver perfil del usuario
Route::get('/{username}', [LinkController::class, 'public'])->name('links.public');