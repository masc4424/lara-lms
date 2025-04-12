<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SsoLoginController extends Controller
{
    // public function lmssos()
    // {
    //     // dd(123);
    //     if (Auth::check()) {
    //         $user = Auth::user();

    //         // Generate new auth key and timestamp
    //         $authKey = Str::random(40);
    //         $authKeyTime = now();

    //         // Save to user
    //         $user->lms_sso_authkey = $authKey;
    //         $user->lms_sso_authkey_created = $authKeyTime;
    //         $user->save();

    //         // Prepare data
    //         $userData = [
    //             'id'    => $user->id,
    //             'name'  => $user->fullname,
    //             'email' => $user->email,
    //             'lms_auth_key' => $user->lms_sso_authkey,
    //             'auth_key_time' => $user->lms_sso_authkey_created,
    //         ];

    //         // Encrypt the data to keep it safe
    //         $encryptedData = Crypt::encrypt($userData);

    //         // Redirect to the second server with encrypted data
    //         $redirectUrl = 'http://127.0.0.1:8001/callbacklms?data=' . urlencode($encryptedData);

    //         return redirect()->away($redirectUrl);
    //     } else {
    //         return response()->json([
    //             'success' => false,
    //             'msg' => 'User not logged in',
    //         ]);
    //     }
    // }

    public function lmssos()
    {
        if (Auth::check()) {
            $user = Auth::user();
    
            // Generate new auth key and timestamp
            $authKey = Str::random(40);
            $authKeyTime = now();
    
            // Save to user
            $user->lms_sso_authkey = $authKey;
            $user->lms_sso_authkey_created = $authKeyTime;
            $user->save();
    
            // Prepare user data for encryption
            $userData = [
                'id'            => $user->id,
                'name'          => $user->fullname,
                'email'         => $user->email,
                'lms_auth_key'  => $user->lms_sso_authkey,
                'auth_key_time' => $user->lms_sso_authkey_created,
            ];
    
            // Encrypt the user data
            $encryptedData = Crypt::encrypt($userData);
    
            // Query the oauth_clients table directly using query builder
            $oauthClient = DB::table('oauth_clients')
                ->where('lms_client_id', $user->client_id)
                ->first();
    
            if (!$oauthClient || empty($oauthClient->redirect)) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Redirect URL not found for the client.',
                ]);
            }
    
            // Build the redirect URL
            $redirectUrl = rtrim($oauthClient->redirect, '/') . '?data=' . urlencode($encryptedData);
    
            return redirect()->away($redirectUrl);
        } else {
            return response()->json([
                'success' => false,
                'msg' => 'User not logged in',
            ]);
        }
    }

    public function callbacklms(Request $request)
    {
        $encryptedData = $request->query('data');
    
        if (!$encryptedData) {
            return response()->json([
                'success' => false,
                'msg' => 'Missing encrypted data.',
            ]);
        }
    
        $userDetails = Crypt::decrypt($encryptedData);
    
        // Get credentials from .env
        $clientId = env('LMS_SSO_CLIENT_ID');
        $clientSecret = env('LMS_SSO_CLIENT_SECRET');

        // Dump everything
        // dd([
        //     'user_details'   => $userDetails,
        //     'client_id'      => $clientId,
        //     'client_secret'  => $clientSecret,
        // ]);
    
        // Validate the request using the sso2ndstepvalidation method
        $validation = SsoLogin::sso2ndstepvalidation($userDetails, $clientSecret, $clientId);
        // dd($validation);
    
        if ($validation['status']) {
            // Log in the user using email instead of ID
            $user = User::where('email', $userDetails['email'])->first();
    
            if ($user) {
                Auth::login($user);
                return redirect('/dashboard'); // Redirect to dashboard
            } else {
                return response()->json([
                    'success' => false,
                    'msg' => 'User not found with email: ' . $userDetails['email'],
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'msg' => $validation['message'],
            ]);
        }
    }
}
