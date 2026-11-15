
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Dashboard
Route::get('/', function () {
    $totalStudents = \App\Models\Student::count();

    return view('dashboard', compact('totalStudents'));
})->name('dashboard');

// Students
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::post('/students', [StudentController::class, 'store'])
    ->name('students.store');

// Organizations
Route::view('/organizations', 'pages.module', [
    'title' => 'Organization Management'
])->name('organizations.index');

// Events
Route::view('/events', 'pages.module', [
    'title' => 'Event Management'
])->name('events.index');

// Registrations
Route::view('/registrations', 'pages.module', [
    'title' => 'Event Registrations'
])->name('registrations.index');

// Attendance
Route::view('/attendance', 'pages.module', [
    'title' => 'Attendance Management'
])->name('attendance.index');

// Reports
Route::view('/reports', 'pages.module', [
    'title' => 'Reports'
])->name('reports.index');
