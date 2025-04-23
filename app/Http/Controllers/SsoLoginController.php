<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\SsoLogin;
use App\Models\User;

class SsoLoginController extends Controller
{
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

            // Get domain from adm_mst_client table
            $clientDomain = DB::table('adm_mst_client')
            ->where('client_id', $user->client_id)
            ->value('domain');
    
            // Prepare user data for encryption
            $userData = [
                'id'            => $user->id,
                'name'          => $user->fullname,
                'email'         => $user->email,
                'lms_auth_key'  => $user->lms_sso_authkey,
                'auth_key_time' => $user->lms_sso_authkey_created,
                'client_id'     => $user->client_id,
                'domain'        => $clientDomain,
            ];
    
            // Encrypt the user data
            $encryptedData = Crypt::encrypt($userData);
    
                // Query the oauth_clients table directly using query builder
                $oauthClient = DB::table('oauth_clients')
                    ->where('lms_client_id', $user->client_id)
                    ->where('type', 's')
                    ->where('app_type', 'sso')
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
    
        // Get client_id from userDetails
        $clientId = $userDetails['client_id'] ?? null;
        $domain = $userDetails['domain'] ?? null;

        // Fetch client secret from the database using client_id
        $client = DB::table('oauth_clients')
            ->where('lms_client_id', $clientId)
            ->where('type', 'r')
            ->where('app_type', 'sso')
            ->first();

        if (!$client) {
            return response()->json([
                'success' => false,
                'msg' => 'OAuth client not found for client_id: ' . $clientId,
            ]);
        }

        $clientSecret = $client->reciver_secret;

        // Dump everything
        // dd([
        //     'user_details'   => $userDetails,
        //     'client_id'      => $clientId,
        //     'client_secret'  => $clientSecret,
        // ]);
    
        // Validate the request using the sso2ndstepvalidation method
        $validation = SsoLogin::sso2ndstepvalidation($userDetails, $clientSecret, $clientId, $domain);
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
