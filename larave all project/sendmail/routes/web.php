<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\MailController;
use App\Http\Controllers\SubscribeController;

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

// Route::get('/', function () {
//     $data= ['name'=>"the test coder"];
//     Mail::send([], [], function($msg){
//         $msg->to("test@test.com", "Advance laravel")->subject("Advance laravel series")->setBody("");

//     });
//     echo "send mail";
// });
Route::get('/', function(){
    return view('welcome');
});
Route::get('/sendmail', [MailController::class, 'index'])->name('send.mail');
Route::get('/subscribed', [SubscribeController::class, 'subscribed'])->name('subscribed');