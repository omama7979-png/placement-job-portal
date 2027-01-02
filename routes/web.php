<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\OpportunityController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/candidate/profile', [CandidateProfileController::class, 'show'])->name('candidate.profile');
    Route::post('/candidate/profile', [CandidateProfileController::class, 'store'])->name('candidate.profile.store');

    Route::get('/employer/company', [CompanyController::class, 'show'])->name('company.show');
    Route::post('/employer/company', [CompanyController::class, 'store'])->name('company.store');
    Route::delete('/employer/company/{company}', [CompanyController::class, 'destroy'])->name('company.destroy');

    Route::get('/opportunities', [OpportunityController::class, 'index'])->name('opportunities.index');
    Route::get('/employer/opportunities', [OpportunityController::class, 'myOpportunities'])->name('opportunities.mine');
    Route::post('/opportunities', [OpportunityController::class, 'store'])->name('opportunities.store');
    Route::put('/opportunities/{opportunity}', [OpportunityController::class, 'update'])->name('opportunities.update');
    Route::delete('/opportunities/{opportunity}', [OpportunityController::class, 'destroy'])->name('opportunities.destroy');
});

require __DIR__.'/settings.php';
