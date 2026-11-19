<?php

use App\Http\Controllers\NevController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/nevek');

Route::get('/nevek', [NevController::class, 'index'])->name('names.index');

// A felső keresőmező a név részletes adatlapjára irányít.
Route::get('/nev', function (\Illuminate\Http\Request $request) {
    $nev = trim((string) $request->query('name', ''));
    if ($nev === '') {
        return redirect()->route('names.index');
    }
    return redirect()->route('names.detail', ['name' => $nev]);
})->name('names.direct');
Route::get('/kereses', [NevController::class, 'kereses'])->name('names.search');
Route::get('/statisztika', [NevController::class, 'statisztika'])->name('names.stats');
Route::get('/nevek/{name}', [NevController::class, 'reszletek'])->name('names.detail');
