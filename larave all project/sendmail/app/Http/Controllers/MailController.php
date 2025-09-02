<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemoMail;
use App\Jobs\SendEmail;
class MailController extends Controller
{
    public function index(){
        $mailData=[
            'title'=>'testing mail for job and queue',
            'body'=>'this is the content of email regarding',
        ];
        dispatch(new SendEmail($mailData));
        
        return "Email send successfully!!";
    }
}
