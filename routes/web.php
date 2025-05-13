<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PharmacyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/sippliers', [sipplierController::class, 'index'])->name('sippliers.index');
});
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store']);


Route::get('/redirect-role', function () {
    $user = auth()->user();

    return $user->role === 'supplier'
        ? redirect()->route('suppliers.index')
        : redirect()->route('pharmacie.index'); // يمكنك لاحقًا تغيير مسار الصيدلية
})->middleware(['auth'])->name('redirect.role');

Route::middleware(['auth'])->group(function () {
    Route::resource('suppliers', SupplierController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('pharmacie', pharmacyController::class);
});
