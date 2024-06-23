<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ErrorStateController extends Controller
{
    public function featurelaunchsoon()
    {
        // Retrieve currently authenticated user
        $user = Auth::user();

        // Check if user is authenticated and get user type
        if ($user) {
            $userType = $user->user_type; // Assuming user_type is a field in your users table
        } else {
            // Handle case where user is not authenticated
            // You might want to redirect to login or handle it differently
            return redirect()->route('login');
        }

        // Choose view based on user type
        $view = 'errors.featurelaunchsoon'; // Default view

        if ($userType == 's') {
            $view = 'errors.stu_error.featurelaunchsoon';
        } elseif ($userType == 't') {
            $view = 'errors.tech_error.featurelaunchsoon';
        }

        // Return view with appropriate data
        return view($view);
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

    public function error404()
    {
        return view('errors.404error');
    }
}
