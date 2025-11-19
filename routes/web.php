<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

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
    return view('Guest.Welcome');
})->name('Welcome');

Route::get('/help', function () {
    return view('Guest.Help');
})->name('help');

Route::get('/contact', function () {
    return view('Guest.Contact');
})->name('contact');

Route::get('/signup', function () {
    return redirect()->route('register');
})->name('signup');

Route::get('/signin', function () {
    return redirect()->route('login');
})->name('signin');

Route::get('/test', function () {
    return view('test');
})->name('test');

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('Authentificated.Home');
    })->name('home');

    Route::get('/help-center', function () {
        return view('Authentificated.HelpCenter');
    })->name('help.center');

    Route::get('/contact-us', function () {
        return view('Authentificated.Contact');
    })->name('contact.us');

    Route::get('/find-experts', function () {
        return view('Authentificated.FindExperts');
    })->name('find.experts');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users', [ProfileController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [ProfileController::class, 'showUser'])->name('users.show');

    // Job routes
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::get('/jobs/{job}/applications', [JobController::class, 'applications'])->name('jobs.applications');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/my-jobs', [JobController::class, 'myJobs'])->name('jobs.my');

    // Application routes
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/my-applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
});

require __DIR__.'/auth.php';
