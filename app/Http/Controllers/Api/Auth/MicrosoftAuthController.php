<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;  
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Client;
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use App\Mail\ForgetPassword;
use App\User;
use App\Setting;
use Validator;
use Hash;
use Socialite;

class MicrosoftAuthController extends Controller
{
    public function redirectToProvider()
    {
        return Socialite::driver('microsoft')->stateless()->redirect();
    }

    public function handleProviderCallback()
    {
        try {
					$microsoftUser = Socialite::driver('microsoft')->stateless()->user();
					$authUser = User::where('email', $microsoftUser->getEmail())->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','email_verified_at']);
					if(isset($authUser) && $authUser->status == 0)
					{
						return $this->sendError('Blocked User', 401);
					}
					else
					{
						if(isset($authUser))
						{
							if($authUser->email_verified_at != NULL)
							{
								$request->request->add(['user' => $authUser->toArray()]);
								Token::where('user_id', $authUser->id)->delete();
								RefreshToken::whereNotIn('access_token_id',function($query) {
										$query->select('id as access_token_id')->from('oauth_access_tokens');
								})->delete();
								$token = $user->createToken('authToken')->plainTextToken;
								//return $this->issueToken($request, 'password');  
							}
							else
							{
								return $this->sendError('Verify your email', 402);
							}
						}
						else
						{
							return $this->sendError('Invalid User login', 401);
						} 
					}
        } catch (Exception $e) {
					return $this->sendError('Authentication failed', 401);
        }

				

        // $user = User::updateOrCreate(
        //     ['email' => $microsoftUser->getEmail()],
        //     [
				// 			'name' => $microsoftUser->getName(),
				// 			'email' => $microsoftUser->getEmail(),
				// 			'provider' => 'microsoft',
				// 			'provider_id' => $microsoftUser->getId(),
				// 			'avatar' => $microsoftUser->getAvatar(),
        //     ]
        // );

        // $token = $user->createToken('authToken')->plainTextToken;

        // return response()->json(['token' => $token, 'user' => $user]);
    }
}
