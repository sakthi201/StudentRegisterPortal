
<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\MarkController;

use App\Http\Controllers\EmaillistController;
use Illuminate\Support\Facades\Route;



Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');


Route::get('/', [MarkController::class, 'index'])->name('marks.index');
Route::post('/marks', [MarkController::class, 'store'])->name('marks.store');
Route::delete('/marks/{mark}', [MarkController::class, 'destroy'])->name('marks.destroy');






Route::resource('marks', MarkController::class);

Route::get('marks/download/{id}', [MarkController::class, 'download'])->name('marks.download');


Route::get('/emaillist', [EmaillistController::class, 'index'])->name('emaillist.index');
Route::post('/emaillist/send-email', [EmaillistController::class, 'sendEmail'])
    ->name('emaillist.sendEmail');




Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);




Route::prefix('attendance')->group(function () {
    Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');



Route::get('/students', [StudentController::class, 'index'])->name('students.index');


Route::prefix('students')->group(function() {
    Route::post('/', [StudentController::class, 'store'])->name('students.store');
    Route::get('/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::put('/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
});







});












