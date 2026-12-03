<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\MailController;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/home', [HomePageController::class, 'homepage'])->name('home');

Route::get('/camere', [HomePageController::class, 'rooms'])->name('camere');

Route::get('/contatti', function () {
    return view('contatti');
})->name('contatti');

Route::post('/email', [MailController::class, 'send'])->name('email');
