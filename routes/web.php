<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\StudentController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/add-student', [StudentController::class, 'create'])->name('students.create');
Route::post('/add-student', [StudentController::class, 'store'])->name('students.store');





// Route::get('/add-student', function () {
//     return view('add-student');
// })->name('students.create'); // GET route to show form

// Route::post('/add-student', function (Request $request) {
//     $validated = $request->validate([
//         'name' => 'required|string|max:255',
//         'email' => 'required|email',
//         'age' => 'required|integer|min:1',
//     ]);

//     // For testing, you can just return the validated data
//     return back()->with('success', 'Student added successfully!')->withInput();
// })->name('students.store'); // POST route to handle form


