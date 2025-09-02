<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Event;
use App\Events\SendMails;
class SubscribeController extends Controller
{
    
    public function subscribed(){
        Event::dispatch(new SendMails(1));
        return "subscribed your channel";
    }
}
