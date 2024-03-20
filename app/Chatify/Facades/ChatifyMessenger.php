<?php

namespace App\Chatify\Facades;

use Illuminate\Support\Facades\Facade;

class ChatifyMessenger extends Facade 
{

    protected static function getFacadeAccessor() 
    { 
       return 'App\Chatify\ChatifyMessenger'; 
    }
}