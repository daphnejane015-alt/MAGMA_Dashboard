<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\AdminManagementController;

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

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard Route (accessible by admin and leader)
Route::get('/admin/dashboard', [AdminManagementController::class, 'dashboard'])->name('admin.dashboard')->middleware(['auth', 'role:leader']);

// Profile Routes (requires authentication)
Route::get('/profile', function () {
    return view('admin.profile');
})->name('profile')->middleware('auth');

Route::get('/profile/edit', function () {
    return view('admin.profile-edit');
})->name('profile.edit')->middleware('auth');

Route::put('/profile', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . auth()->id()],
        'phone_number' => ['nullable', 'string', 'max:20'],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ]);

    $user = auth()->user();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone_number = $request->phone_number;
    
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }
    
    $user->save();

    $message = $request->filled('password') ? 'Password updated successfully!' : 'Profile updated successfully!';

    return redirect()->route('profile')->with('success', $message);
})->name('profile.update')->middleware('auth');

// Staff Student Registration Form Routes (accessible by admin and leader)
Route::get('/admin/form', [StudentRegistrationController::class, 'create'])->name('admin.form')->middleware(['auth', 'role:leader']);
Route::post('/admin/form', [StudentRegistrationController::class, 'store'])->name('admin.form.store')->middleware(['auth', 'role:leader']);
Route::post('/admin/registration-options', [StudentRegistrationController::class, 'storeOption'])->name('admin.options.store')->middleware(['auth', 'role:leader']);
Route::delete('/admin/registration-options/{id}', [StudentRegistrationController::class, 'destroyOption'])->name('admin.options.destroy')->middleware(['auth', 'role:leader']);
Route::get('/admin/registrations', [StudentRegistrationController::class, 'index'])->name('admin.registrations.index')->middleware(['auth', 'role:leader']);
Route::get('/admin/registrations/export', [StudentRegistrationController::class, 'exportRegistrations'])->name('admin.registrations.export')->middleware(['auth', 'role:leader']);
Route::post('/admin/registrations/import', [StudentRegistrationController::class, 'importRegistrations'])->name('admin.registrations.import')->middleware(['auth', 'role:leader']);
Route::get('/admin/registrations/import-template', [StudentRegistrationController::class, 'downloadImportTemplate'])->name('admin.registrations.import.template')->middleware(['auth', 'role:leader']);
Route::get('/admin/billing', [StudentRegistrationController::class, 'billing'])->name('admin.billing.index')->middleware(['auth', 'role:leader']);
Route::get('/admin/billing/export', [StudentRegistrationController::class, 'exportBilling'])->name('admin.billing.export')->middleware(['auth', 'role:leader']);
Route::put('/admin/billing/{id}', [StudentRegistrationController::class, 'updateBilling'])->name('admin.billing.update')->middleware(['auth', 'role:leader']);
Route::patch('/admin/registrations/{id}/status', [StudentRegistrationController::class, 'updateStatus'])->name('admin.registrations.status')->middleware(['auth', 'role:leader']);
Route::delete('/admin/registrations/bulk-destroy', [StudentRegistrationController::class, 'bulkDestroy'])->name('admin.registrations.bulkDestroy')->middleware(['auth', 'role:leader']);
Route::get('/admin/registrations/{id}', [StudentRegistrationController::class, 'show'])->name('admin.registrations.show')->middleware(['auth', 'role:leader']);
Route::put('/admin/registrations/{id}', [StudentRegistrationController::class, 'update'])->name('admin.registrations.update')->middleware(['auth', 'role:leader']);
Route::delete('/admin/registrations/{id}', [StudentRegistrationController::class, 'destroy'])->name('admin.registrations.destroy')->middleware(['auth', 'role:leader']);

// Management Routes (requires authentication and admin role)
Route::get('/admin/staff', [AdminManagementController::class, 'staff'])->name('admin.staff');
Route::post('/admin/staff', [AdminManagementController::class, 'storeStaff'])->name('admin.staff.store');
Route::put('/admin/staff/{id}', [AdminManagementController::class, 'updateStaff'])->name('admin.staff.update');
Route::patch('/admin/staff/{id}/role', [AdminManagementController::class, 'updateStaffRole'])->name('admin.staff.role');
Route::delete('/admin/staff/{id}', [AdminManagementController::class, 'destroyStaff'])->name('admin.staff.destroy');

Route::get('/admin/analytics', [AdminManagementController::class, 'analytics'])->name('admin.analytics');
Route::get('/admin/analytics/export', [AdminManagementController::class, 'exportAnalytics'])->name('admin.analytics.export');

Auth::routes();

Route::get('/students', [App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
Route::get('/students/create',[App\Http\Controllers\StudentController::class, 'create'])->name('students.create');
Route::post('/students', [App\Http\Controllers\StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [App\Http\Controllers\StudentController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [App\Http\Controllers\StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');


//Route::resource('students', StudentController::class);

Route::get('/home', [HomeController::class, 'index'])->name('home');


