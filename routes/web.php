<?php

use App\Http\Controllers\Api\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/test-mail', function () {
//     Mail::raw('Hello from Laravel', function ($message) {
//         $message->to('test@example.com')
//                 ->subject('Test Email');
//     });

//     return 'Email sent!';
// });