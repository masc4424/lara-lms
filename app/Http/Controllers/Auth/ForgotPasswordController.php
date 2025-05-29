<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Password\PasswordBroker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

use App\Mail\AccountActivation;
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

    public function testMail(Request $request) {
      // $mail_data = [
      //   'fname'     => 'Avik',
      //   'email'     => 'avik1.basak@adamastech.in',
      //   'user_type' => 'op',
      // ];
      $mail_data = ['avik1.basak@adamastech.in'];
      
      try{
        User::sendBulkOnboardEmail($mail_data);
      }
      catch(\Swift_TransportException $e){
  
      }
    }

    public function getStarted()
    {
      return view('auth.passwords.get_started');
    }

    /**
     * Send Activation Link Via Email
     */
    public function sendActvationLinkEmail(Request $request)
    {
      $this->data = [];
      if($request->isMethod('post')) {
        $user = User::where('email', $request->email)->where('is_deleted', 'n')->first();
        if(!$user) {
          return redirect()->back()->withErrors(['email'=>__('passwords.user')]);
        } else {
          $client = DB::table('adm_mst_client')->where('client_id', $user->client_id)->first();
          // Create a password reset token for the user
          $token = Password::broker()->createToken($user); 
          $resetUrl = URL::temporarySignedRoute(
            'account.activation',
            Carbon::now()->addMinutes(config('auth.passwords.users.activation_expire')),
            ['token' => $token, 'email' => $user->email]
          );
          $mail_data = [
            'fname' => $user->fname,
            'client_name'=> $client->name,
            'resetUrl' => $resetUrl
          ];
          try{
            Mail::to($user->email)->send(new AccountActivation($mail_data));
            Session::flash('status','We have e-mailed your password generation link!');
            return redirect()->back();
          }
          catch(\Swift_TransportException $e){
            DB::rollback();
            return back()->withInput();
          }
        }
      }
    }

    /**
     * Account Activation
     */

    public function showActivationForm(Request $request, $token)
    {
      $data = array('token' => $token, 'email' => $request->email);
      $passwordReset = DB::table('password_resets')->where('email', $request->email)->first();

      if (!$passwordReset) {
        return redirect()->route('new_password.email')->withErrors(['email'=> 'Email id does not exists in the System. Please enter your registered mail and try again']);
      }

      if (!Hash::check($token, $passwordReset->token)) {
        // Handle the case where the token is invalid
        return redirect()->route('new_password.email')->withErrors(['email'=> 'Token is invalid. Please enter your registered mail and try again']);
      }

      if (Carbon::parse($passwordReset->created_at)->addMinutes(config('auth.passwords.users.activation_expire'))->isPast()) {
        // Handle the case where the token has expired
        return redirect()->route('new_password.email')->withErrors(['email'=> 'Token has expired. Please enter your registered mail and try again']);
      }
      User::where('email', $request->email)->update([
        'verified' => 1,
        'email_verified_at' => Carbon::now(), // Sampurna 09/08/2024 to fix email/verify problem
    ]);
      return view('auth.passwords.activation', $data);
    }
    
    /**
     * Reset Password Override
     */
    public function sendResetLinkEmail(Request $request)
    {
      $this->data = [];
      if($request->isMethod('post')) {
        $user = User::where('email', $request->email)->where('is_deleted', 'n')->first();
        if(!$user) {
          return redirect()->back()->withErrors(['email'=>__('passwords.user')]);
        } else {
          if($user->verified == 0) {
            return redirect()->back()->withErrors(['email'=>__('passwords.verify')]);
          } else {
            $client = DB::table('adm_mst_client')->where('client_id', $user->client_id)->first();
            // Create a password reset token for the user
            $token = Password::broker()->createToken($user); 
            $resetUrl = URL::temporarySignedRoute(
              'password.reset',
              Carbon::now()->addMinutes(config('auth.passwords.users.expire')),
              ['token' => $token, 'email' => $user->email]
            );
            $mail_data = [
              'fname' => $user->fname,
              'client_name'=> $client->name,
              'resetUrl' => $resetUrl
            ];
            try{
              Mail::to($user->email)->send(new ResetPasswordNotification($mail_data));
              Session::flash('status',trans('passwords.sent'));
              return redirect()->back();
            }
            catch(\Swift_TransportException $e){
              DB::rollback();
              return back()->withInput();
            }
          }
          
        }
      }
    }
}
