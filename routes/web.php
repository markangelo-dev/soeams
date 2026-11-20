
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceQrController;
use App\Http\Controllers\ReportController;

// Welcome Page
Route::view('/', 'welcome')->name('welcome');

// Student Authentication
Route::get('/student/login', [AuthController::class, 'showStudentLogin'])
    ->name('student.login');

Route::post('/student/login', [AuthController::class, 'studentLogin']);

Route::get('/student/register', [AuthController::class, 'showRegister'])
    ->name('student.register');

Route::post('/student/register', [AuthController::class, 'register']);

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Student Dashboard
Route::get('/student/dashboard', function () {

    if (!Auth::check() || Auth::user()->role !== 'student') {
        return redirect('/student/login');
    }

    return view('student.index');

})->name('student.dashboard');

// Student Portal Categories
Route::middleware(['auth'])->group(function () {

    // Organizations
    Route::get('/student/organizations', [StudentController::class, 'organizations'])
        ->name('student.organizations');

    // Events
    Route::get('/student/events', [StudentController::class, 'events'])
        ->name('student.events');

    // My Attendance
    Route::get('/student/attendance', [StudentController::class, 'attendance'])
        ->name('student.attendance');

    // Report / Concerns
    Route::get('/student/reports', [StudentController::class, 'createReport'])
        ->name('student.reports.create');

    // Get ongoing events by organization
    Route::get('/student/reports/events/{organization}', [StudentController::class, 'getOrganizationEvents'])
        ->name('student.reports.events');

    // Submit Report / Concern
    Route::post('/student/reports', [StudentController::class, 'storeReport'])
        ->name('student.reports.store');

    // QR Attendance Scanning
    Route::get('/attendance/scan/{token}', [AttendanceQrController::class, 'scan'])
        ->name('attendance.scan');

});

// Admin Dashboard
Route::get('/admin/dashboard', function () {

    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/admin/login');
    }

    $totalStudents = \App\Models\Student::count();
    $totalOrganizations = \App\Models\Organization::count();

    $totalEvents = \App\Models\Event::where('status', 'upcoming')->count();

    $recentEvents = \App\Models\Event::latest()->get();

    return view('dashboard', compact(
        'totalStudents',
        'totalOrganizations',
        'totalEvents',
        'recentEvents'
    ));

})->name('admin.dashboard');

// Admin Modules
Route::middleware(['admin'])->group(function () {

    // Student Management
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->name('students.destroy');

    // Organization Management
    Route::get('/organizations', [OrganizationController::class, 'index'])
        ->name('organizations.index');

    Route::post('/organizations', [OrganizationController::class, 'store'])
        ->name('organizations.store');

    Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])
        ->name('organizations.update');

    Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])
        ->name('organizations.destroy');

    // Event Management
    Route::get('/events', [EventController::class, 'index'])
        ->name('events.index');

    Route::post('/events', [EventController::class, 'store'])
        ->name('events.store');

    Route::put('/events/{event}', [EventController::class, 'update'])
        ->name('events.update');

    // Cancel Event
    Route::post('/events/{event}/cancel', [EventController::class, 'cancel'])
        ->name('events.cancel');

    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy');

    // Event Registrations
    Route::view('/registrations', 'pages.module', [
        'title' => 'Event Registrations'
    ])->name('registrations.index');

    // Attendance Management
    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('attendance.index');

    Route::get('/attendance/{event}/records', [AttendanceController::class, 'records'])
        ->name('attendance.records');

    // Generate Event QR Code
    Route::get('/attendance/{event}/qr', [AttendanceQrController::class, 'generate'])
        ->name('attendance.qr');

    // Admin Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])
        ->name('reports.status');

});










