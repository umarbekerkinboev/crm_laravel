<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TimetableEntryController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\Group;
use App\Models\Payment;
use App\Models\Student;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$dashboardView = function (Request $request) {
    $user = $request->user();

    return view('dashboard', [
        'stats' => [
            'students' => Student::query()->visibleTo($user)->count(),
            'courses' => Course::query()->count(),
            'groups' => Group::query()->count(),
            'pendingPayments' => Payment::query()->where('status', '!=', 'paid')->count(),
            'upcomingSessions' => TimetableEntry::query()
                ->whereDate('entry_date', '>=', now()->toDateString())
                ->count(),
        ],
        'recentGroups' => Group::query()
            ->with('course')
            ->latest()
            ->take(3)
            ->get(),
        'upcomingEntries' => TimetableEntry::query()
            ->with(['course', 'group'])
            ->whereDate('entry_date', '>=', now()->toDateString())
            ->orderBy('entry_date')
            ->orderBy('start_time')
            ->take(3)
            ->get(),
    ]);
};

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', $dashboardView)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('courses', CourseController::class);
    Route::resource('groups', GroupController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('students', StudentController::class);
    Route::resource('timetable_entries', TimetableEntryController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () use ($dashboardView) {
        Route::get('/dashboard', $dashboardView)->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    });

require __DIR__.'/auth.php';
