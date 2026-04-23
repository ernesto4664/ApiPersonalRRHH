<?php

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-test-email', function () {
    Mail::to('tu_destinatario@gmail.com')->send(new TestMail());
    return 'Correo enviado correctamente.';
});

