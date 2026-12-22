<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DemoController::class, 'components'])->name('demo.components');
Route::get('/components/{page}', [DemoController::class, 'component'])->name('demo.component');
Route::post('/form', [DemoController::class, 'submit'])->name('demo.submit');
Route::delete('/employees/{employee}', [DemoController::class, 'destroy'])->name('demo.destroy');
Route::get('/table', [DemoController::class, 'table'])->name('demo.table');
Route::get('/blade-table', [DemoController::class, 'bladeTable'])->name('demo.blade-table');
Route::get('/livewire', [DemoController::class, 'livewire'])->name('demo.livewire');
Route::view('/navigation', 'demo.navigation')->name('demo.navigation');

Route::prefix('api')->group(function () {
    Route::get('/employees', [DemoController::class, 'employees'])->name('api.employees');
    Route::get('/employees/select', [DemoController::class, 'employeeOptions'])->name('api.employees.select');
    Route::get('/positions/select', [DemoController::class, 'positionOptions'])->name('api.positions.select');
});
