<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
Route::get('/professeurs/data', function () {
    $professeurs = [
        ['matricule' => 1, 'nom_complet' => 'Jean Dupont', 'department' => 'Mathématiques', 'email' => 'koko@gmail.com', 'numero' => '0707070707'],
        ['matricule' => 2, 'nom_complet' => 'Marie Curie', 'department' => 'Physique', 'email' => 'koko@gmail.com', 'numero' => '0707070707'],
        ['matricule' => 3, 'nom_complet' => 'Albert Einstein', 'department' => 'Science', 'email' => 'koko@gmail.com', 'numero' => '0707070707'],
    ];
    return response()->json(['data' => $professeurs]);
});
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'role:Admin'])->name('dashboard');

Route::middleware('role:Admin','auth')->group(function () {
    Route::get('/', function () {
    return view('dashboard');
    })->name('dashboard');
    Route::get('admin/students/create', [App\Http\Controllers\StudentController::class, 'create'])->name('students.create');
    Route::get('admin/students/index', [App\Http\Controllers\StudentController::class, 'index'])->name('students.index');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
