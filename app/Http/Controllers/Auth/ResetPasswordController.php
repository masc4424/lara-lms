<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use App\User;
use App\ClientSettingsValueModel;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/login';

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
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetPassword($user, $password)
    {
      $this->setUserPassword($user, $password);
      $user->setRememberToken(Str::random(60));
      $user->save();
      // API call to sync user data to central domain start
      $syncSetting = ClientSettingsValueModel::where('client_id', $user->client_id)->where('sync_central_domain_enable', 'y')->first();
      if ($syncSetting) {
        $response = User::syncUser($user->id,$user->client_id);
        if ($response) {
          User::where('id', $user->id)->update(['sync_to_parent' => 'y','is_default_password_update' => 'y']);
        }
      }
      // API call to sync user data to central domain end
      event(new PasswordReset($user));
      $this->guard()->login($user);
    }
}
