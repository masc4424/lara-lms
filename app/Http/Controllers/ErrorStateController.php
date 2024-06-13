<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ErrorStateController extends Controller
{
    public function featurelaunchsoon()
    {
        return view('errors.featurelaunchsoon');
    }

    public function lmsmaintanance()
    {
        return view('errors.lmsmaintanance');
    }

    public function internetconnectionerror()
    {
        return view('errors.internetconnectionerror');
    }

    public function sessiontimeout()
    {
        return view('errors.sessiontimeout');
    }

    public function loginlimitreached()
    {
        $timeout = 15; 
        return view('errors.loginlimitreached', compact('timeout'));
    }

    public function internalservererror()
    {
        return view('errors.internalservererror');
    }
}
