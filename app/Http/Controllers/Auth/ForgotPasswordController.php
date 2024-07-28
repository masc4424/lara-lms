<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Password\PasswordBroker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

use App\Mail\ResetPasswordNotification;

use Session;
use Carbon\Carbon;

use App\User;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Forget Password View Page
     */

    public function showLinkRequestForm()
    {
      return view('auth.passwords.email');
    }
    
    public function sendResetLinkEmail(Request $request)
    {
      $this->data = [];
      if($request->isMethod('post')) {
        $user = User::where('email', $request->email)->where('is_deleted', 'n')->first();
        if(!$user) {
          return redirect()->back()->withErrors(['email'=>__('passwords.user')]);
        } else {
          // Create a password reset token for the user
          $token = Password::broker()->createToken($user); 
          $resetUrl = URL::temporarySignedRoute(
            'password.reset',
            Carbon::now()->addMinutes(config('auth.passwords.users.expire')),
            ['token' => $token, 'email' => $user->email]
          );
          $mail_data = [
            'fname' => $user->fname,
            'resetUrl' => $resetUrl
          ];
          try{
            Mail::to($user->email)->send(new ResetPasswordNotification($mail_data));
            Session::flash('status',trans('passwords.sent'));
            return redirect()->route('password.request');
          }
          catch(\Swift_TransportException $e){
            DB::rollback();
            return back()->withInput();
          }
        }
      }
    }
}
