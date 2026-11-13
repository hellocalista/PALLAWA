
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login/{role?}', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register/{role}', [AuthController::class, 'showRegister'])
        ->whereIn('role', ['worker', 'company'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // WORKER
    Route::prefix('worker')->name('worker.')->middleware('role:worker')->group(function () {

        Route::get('/profile', [WorkerController::class, 'profile'])->name('profile');
        Route::put('/profile', [WorkerController::class, 'updateProfile'])->name('profile.update');

        Route::get('/histories', [WorkerController::class, 'records'])->name('histories.index');
        Route::post('/histories', [WorkerController::class, 'store'])->defaults('kind', 'history')->name('histories.store');
        Route::put('/histories/{id}', [WorkerController::class, 'update'])->defaults('kind', 'history')->name('histories.update');
        Route::delete('/histories/{id}', [WorkerController::class, 'destroy'])->name('histories.destroy');

        Route::get('/skills', [WorkerController::class, 'records'])->name('skills.index');
        Route::post('/skills', [WorkerController::class, 'store'])->defaults('kind', 'skill')->name('skills.store');
        Route::put('/skills/{id}', [WorkerController::class, 'update'])->defaults('kind', 'skill')->name('skills.update');
        Route::delete('/skills/{id}', [WorkerController::class, 'destroy'])->name('skills.destroy');

        // DOKUMEN PEKERJA
        Route::get('/documents', [WorkerController::class, 'documents'])->name('documents.index');
        Route::post('/documents', [WorkerController::class, 'uploadDocument'])->name('documents.store');
        Route::delete('/documents/{id}', [WorkerController::class, 'destroy'])->name('documents.destroy');
        Route::get('/documents/{id}/download', [WorkerController::class, 'downloadDocument'])->name('documents.download');

        Route::get('/savings', [WorkerController::class, 'savings'])->name('savings');
        Route::post('/savings', [WorkerController::class, 'transaction'])->name('savings.transaction');
        Route::put('/savings/target', [WorkerController::class, 'target'])->name('savings.target');

        Route::get('/cv', [WorkerController::class, 'cv'])->name('cv');
        Route::get('/jobs', [WorkerController::class, 'jobs'])->name('jobs');
        Route::get('/jobs/{vacancy}', [WorkerController::class, 'jobDetail'])->name('jobs.show');
        Route::post('/jobs/{vacancy}/apply', [WorkerController::class, 'apply'])->name('jobs.apply');

        Route::get('/learning', [WorkerController::class, 'learning'])->name('learning');

        Route::get('/contracts', [WorkerController::class, 'records'])->name('contracts.index');
        Route::post('/contracts', [WorkerController::class, 'store'])->defaults('kind', 'contract')->name('contracts.store');
        Route::delete('/contracts/{id}', [WorkerController::class, 'destroy'])->name('contracts.destroy');
    });

    // COMPANY
    Route::prefix('company')->name('company.')->middleware('role:company')->group(function () {

        Route::get('/profile', [CompanyController::class, 'profile'])->name('profile');
        Route::put('/profile', [CompanyController::class, 'updateProfile'])->name('profile.update');
        Route::post('/verification', [CompanyController::class, 'requestVerification'])->name('verification');

        Route::resource('vacancies', CompanyController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // LAMARAN PEKERJA
        Route::get('/applications', [CompanyController::class, 'applications'])->name('applications');
        Route::patch('/applications/{application}', [CompanyController::class, 'updateApplication'])->name('applications.update');
        Route::get('/applications/{application}/cv', [CompanyController::class, 'downloadApplicantCv'])->name('applications.cv');

        Route::get('/workers', [CompanyController::class, 'workers'])->name('workers');
        Route::post('/workers', [CompanyController::class, 'storeWorker'])->name('workers.store');
        Route::patch('/histories/{history}/verify', [CompanyController::class, 'verifyHistory'])->name('histories.verify');
    });

    // ADMIN
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::patch('/users/{user}', [AdminController::class, 'toggleUser'])->name('users.toggle');

        Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
        Route::patch('/companies/{company}/verify', [AdminController::class, 'verifyCompany'])->name('companies.verify');

        // LOWONGAN GLOBAL
        Route::get('/vacancies', fn () => view('admin.vacancies', [
            'vacancies' => \App\Models\JobVacancy::latest()->paginate(20)
        ]))->name('vacancies.index');

        Route::post('/vacancies', [AdminController::class, 'store'])
            ->defaults('type', 'vacancy')
            ->name('vacancies.store');

        Route::delete('/vacancies/{vacancy}', [AdminController::class, 'destroy'])
            ->defaults('type', 'vacancy')
            ->name('vacancies.destroy');

        // PROGRAM PELATIHAN
        Route::get('/trainings', fn () => view('admin.trainings', [
            'items' => \App\Models\Training::latest()->get()
        ]))->name('trainings.index');

        Route::post('/trainings', [AdminController::class, 'store'])
            ->defaults('type', 'training')
            ->name('trainings.store');

        Route::delete('/trainings/{training}', [AdminController::class, 'destroy'])
            ->defaults('type', 'training')
            ->name('trainings.destroy');

        // PERLINDUNGAN
        Route::get('/protections', fn () => view('admin.protections', [
            'items' => \App\Models\Protection::latest()->get()
        ]))->name('protections.index');

        Route::post('/protections', [AdminController::class, 'store'])
            ->defaults('type', 'protection')
            ->name('protections.store');

        Route::delete('/protections/{protection}', [AdminController::class, 'destroy'])
            ->defaults('type', 'protection')
            ->name('protections.destroy');
    });
});

// PUBLIC
Route::get('/trainings', [PublicController::class, 'trainings'])->name('trainings');
Route::get('/protections', [PublicController::class, 'protections'])->name('protections');
