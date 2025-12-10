<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CellphonePartController;
use App\Livewire\Report;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('show.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('show.register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/parts', [AuthController::class, 'showIndex'])->name('parts.index');

    Route::resource('parts', CellphonePartController::class);

    Route::get('/parts/{part}/increase', [CellphonePartController::class, 'increase'])->name('parts.increase');
    Route::post('/parts/{part}/increase', [CellphonePartController::class, 'increaseUpdate'])->name('parts.increase.update');

    Route::get('/parts/{part}/dispense', [CellphonePartController::class, 'dispense'])->name('parts.dispense');
    Route::post('/parts/{part}/dispense', [CellphonePartController::class, 'dispenseUpdate'])->name('parts.dispense.update');

    Route::get('/dispense-logs', [CellphonePartController::class, 'dispenseLogs'])->name('dispense.logs');
    Route::get('/reports', Report::class)->name('reports');

});
