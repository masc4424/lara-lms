<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\TokenStore\TokenCache;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Socialite;
use Auth;
use App\User;
use File;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use Illuminate\Support\Facades\Http;
use DB;

class AuthController extends Controller
{
   /**
     * Redirect the user to the OAuth Provider.
     *
     * @return Response
     */
    

    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from provider.  Check if the user already exists in our
     * database by looking up their provider_id in the database.
     * If the user exists, log them in. Otherwise, create a new user then log them in. After that
     * redirect them to the authenticated users homepage.
     *
     * @return Response
     */
    public function handleProviderCallback($provider, Request $request)
    {
        try{
            $user = Socialite::driver($provider)->user();
        }catch(\Exception $ex){
            if(!$request->has('code') || $request->has('denied')) {
                return redirect('/');
            }
            $user = Socialite::driver($provider)->stateless()->user();
        }

        $authUser = $this->findOrCreateUser($user, $provider);
        Auth::login($authUser, true);
        return redirect()->intended('/');
    }

    /**
     * If a user has registered before using social auth, return the user
     * else, create a new user object.
     * @param  $user Socialite user object
     * @param $provider Social auth provider
     * @return  User
     */
    public function findOrCreateUser($user, $provider)
    {
        if($user->email == Null){
            $user->email = $user->id.'@facebook.com';
        }
        $authUser = User::where('email', $user->email)->first();
        $providerField = "{$provider}_id";
        if($authUser){
            if ($authUser->{$providerField} == $user->id) {
                $authUser->email_verified_at = \Carbon\Carbon::now()->toDateTimeString();
                $authUser->save();
                return $authUser;
            }
            else{
                $authUser->{$providerField} = $user->id;
                $authUser->email_verified_at = \Carbon\Carbon::now()->toDateTimeString();
                $authUser->save();
                return $authUser;
            }
        }

        if($user->avatar != NULL && $user->avatar != ""){
            $fileContents = @file_get_contents($user->getAvatar());
            $user_profile = File::put(public_path() . '/images/user_img/' . $user->getId() . ".jpg", $fileContents);
            $name = $user->getId() . ".jpg";
        }
        else {
            $name = NULL;
        }

        $verified = \Carbon\Carbon::now()->toDateTimeString();

        return User::create([
            'fname'     => $user->name,
            'email'    => $user->email,
            'user_img'    => $name,
            'email_verified_at'  => $verified,
            $providerField => $user->id,
        ]);
    }



    public function microsoftSignin()
    {

        // Initialize the OAuth client
        $oauthClient = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => config('azure.appId'),
            'clientSecret'            => config('azure.appSecret'),
            'redirectUri'             => config('azure.redirectUri'),
            'urlAuthorize'            => config('azure.authority').config('azure.authorizeEndpoint'),
            'urlAccessToken'          => config('azure.authority').config('azure.tokenEndpoint'),
            'urlResourceOwnerDetails' => '',
            'scopes'                  => config('azure.scopes')
        ]);

        $authUrl = $oauthClient->getAuthorizationUrl();

        // Save client state so we can validate in callback
        session(['oauthState' => $oauthClient->getState()]);

        // Redirect to AAD signin page
        return redirect()->away($authUrl);
    }

    public function callback(Request $request)
    {
        //dd($request->all());
        // Validate state
        $expectedState = session('oauthState');
        $request->session()->forget('oauthState');
        $providedState = $request->query('state');

        if (!isset($expectedState)) {
            // If there is no expected state in the session,
            // do nothing and redirect to the home page.
            return redirect('/');
        }

        if (!isset($providedState) || $expectedState != $providedState) {
            return redirect()->route('login')
                ->with('error', 'Invalid auth state')
                ->with('errorDetail', 'The provided auth state did not match the expected value');
        }

        // Authorization code should be in the "code" query param
        $authCode = $request->query('code');
        if (isset($authCode)) {
            // Initialize the OAuth client
            $oauthClient = new \League\OAuth2\Client\Provider\GenericProvider([
                'clientId'                => config('azure.appId'),
                'clientSecret'            => config('azure.appSecret'),
                'redirectUri'             => config('azure.redirectUri'),
                'urlAuthorize'            => config('azure.authority').config('azure.authorizeEndpoint'),
                'urlAccessToken'          => config('azure.authority').config('azure.tokenEndpoint'),
                'urlResourceOwnerDetails' => '',
                'scopes'                  => config('azure.scopes')
            ]);

            // <StoreTokensSnippet>
            try {
                // Make the token request
                $accessToken = $oauthClient->getAccessToken('authorization_code', [
                'code' => $authCode
                ]);

                $graph = new Graph();
                $graph->setAccessToken($accessToken->getToken());

                $user = $graph->createRequest('GET', '/me?$select=displayName,mail,mailboxSettings,userPrincipalName')
                ->setReturnType(Model\User::class)
                ->execute();
                
                $tokenCache = new TokenCache();
                $tokenCache->storeTokens($accessToken, $user);

                $auth  = User::where([
                        'email' => $user->getmail()
                    ])->first();
               
                if($auth){
                    
                    $getClientDomain = DB::table('adm_mst_client')->where('client_id', $auth->client_id)->first();
                    //dd($getClientDomain);
                    
                    if(isset($getClientDomain) && $getClientDomain->domain != null){
                        $client_domain = $getClientDomain->domain; 

                        $email = $auth->email;
                        $url = $client_domain . '/createUserSecretKey?email=' . urlencode($email);
                        //dd($url);
                        $ch = curl_init();
                        // Set cURL options
                        curl_setopt($ch, CURLOPT_URL, $url);  // Set the URL with query parameters
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            'Accept: application/json',
                        ]);

                        $response = curl_exec($ch);
                        //dd($response);

                        // Check for errors
                        if (curl_errno($ch)) {
                            //echo 'cURL Error: ' . curl_error($ch);dd(1212);
                            return redirect()->route('login')->with('error', 'Invalid domain')
                            ->with('errorDetail', 'Registered domain not found');
                        }
                        // Close cURL session
                        curl_close($ch);

                        $callback_res = json_decode($response, true);

                        //dd($callback_res);
                        if(isset($callback_res['status']) && isset($callback_res['data'])){
                            $secret_key = $callback_res['data'];
                            $redirect_url = $client_domain.'/arivoo-callback?token='.$secret_key.'&email='.$auth->email;
                            return redirect()->away($redirect_url);
                        } else {
                            return redirect()->route('login')->with('error', 'Invalid domain')
                            ->with('errorDetail', 'Registered domain not found');
                        }

                    } else {
                        return redirect()->route('login')->with('error', 'Invalid domain')
                        ->with('errorDetail', 'Registered domain not found');
                    }
                    
                } else {
                    return redirect()->route('login')->with('error', 'Invalid auth state')
                    ->with('errorDetail', 'These credentials do not match our records.');
                    
                }
            }
            // </StoreTokensSnippet>
            catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                return redirect()->route('login')
                ->with('error', 'Error requesting access token')
                ->with('errorDetail', json_encode($e->getResponseBody()));
            }
        }

        return redirect()->route('login')
        ->with('error', $request->query('error'))
        ->with('errorDetail', $request->query('error_description'));
    }

    public function arivooCallback(Request $request)
    {
        
        $token = $request->query('token');
        $email = $request->query('email');
        if (!$token) {
            return redirect()->route('login')->with('error', 'Invalid token')
                                ->with('errorDetail', 'Invalid token');
        }

        $authUser = User::where(['email' => $email, 'secret_key' => $token])->first();
        if ($authUser) {
            Auth::login($authUser);
            //=================================//
            if(Auth::User())
            {
                $result = User::select('users.last_login_role', 'cr.role_name')
                //->join('roles as r', 'r.name', '=', 'users.last_login_role') 
                ->join('roles as r', DB::raw('BINARY r.name'), '=', DB::raw('BINARY users.last_login_role')) // Modified by AMIT
                ->join('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'r.client_role_id')
                ->where('users.id', Auth::User()->id);

                if($result->count() > 0)
                {
                    session(['current_role' => $result->first()->role_name]);
                }
                else
                {
                session(['current_role' => 'Client']); 
                }
            
                if(!Auth::User()->last_login_auth_struct && DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->count() > 0) 
                {
                    $last_account_structure_id = DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->orderBy('academic_struct_id','asc')->first()->academic_struct_id;
                    DB::table('users')->where('id',Auth::User()->id)->update(['last_login_auth_struct'=>$last_account_structure_id]);
                }
                DB::select('call parent_to_child_account_structure('.Auth::User()->id.')');
                $client = DB::table('adm_mst_client')->where('client_id',Auth::User()->client_id)->first();

                if (Auth::User()->status == 1 && $client->is_active=='y')
                {
                    // if user verified or not
                    if (Auth::User()->verified == 1) {
                         $remove_key = User::where('id', Auth::user()->id)->update(['secret_key' => null]);
                        return redirect()->route('admin.index');
                    } else {
                        Auth::logout();
                        return redirect()->route('login')->withErrors(['email' => 'Your Email has not been verified!']);
                    }
                }
                else{
                    Auth::logout();
                    return redirect()->route('login')->withErrors(['email' => 'Your Account has been deactivated !']); 
                }
            }
            else
            {
                Auth::logout();
                return redirect()->route('login');  
            }

            //================================//
        } else {
             return redirect()->route('login')->with('error', 'Invalid authentication token')
            ->with('errorDetail', 'Invalid authentication token');
        }

        
        // $user = User::where(['email' => $email, 'verified' => 0])->first();
        // if ($user) {
        //     // return redirect()->route('login')->with('error', 'Your Email is not verified.');
        //     return redirect()->route('login')->with('error', 'Your Email is not verified.')
        //             ->with('errorDetail', 'Your Email is not verified.');
        // }

        // // Validate the token
        // $authUser = User::where(['email' => $email, 'secret_key' => $token])->first();
        // if ($authUser) {
        //     Auth::login($authUser);
        //     $remove_key = User::where('id', Auth::user()->id)->update(['secret_key' => null]);
        //     return redirect('/dashboard');
        // }
        // return redirect()->route('login')->with('error', 'Invalid authentication token')
        //                     ->with('errorDetail', 'Invalid authentication token');
    }


    public function googleSignin()
    {
        return Socialite::driver('google')->redirect();
    }  


    public function googleCallback()
    {
        try 
        {
            // Get the user information from Google
            $user = Socialite::driver('google')->user(); 
            // Check if the user already exists in the database
            $auth = User::where('email', $user->email)->first();
            if ($auth) {
                // Log the user in if they already exist
                // Auth::login($existingUser);
                // return redirect('/dashboard');                
                    
                $getClientDomain = DB::table('adm_mst_client')->where('client_id', $auth->client_id)->first();
                //dd($getClientDomain);
                
                if(isset($getClientDomain) && $getClientDomain->domain != null){
                    $client_domain = $getClientDomain->domain; 

                    $email = $auth->email;
                    $url = $client_domain . '/createUserSecretKey?email=' . urlencode($email);
                    //dd($url);
                    $ch = curl_init();
                    // Set cURL options
                    curl_setopt($ch, CURLOPT_URL, $url);  // Set the URL with query parameters
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Accept: application/json',
                    ]);

                    $response = curl_exec($ch);
                    //dd($response);

                    // Check for errors
                    if (curl_errno($ch)) {
                        //echo 'cURL Error: ' . curl_error($ch);dd(1212);
                        return redirect()->route('login')->with('error', 'Invalid domain')
                        ->with('errorDetail', 'Registered domain not found');
                    }
                    // Close cURL session
                    curl_close($ch);

                    $callback_res = json_decode($response, true);

                    //dd($callback_res);
                    if($callback_res['status']){
                        $secret_key = $callback_res['data'];
                        $redirect_url = $client_domain.'/arivoo-callback?token='.$secret_key.'&email='.$auth->email;
                        return redirect()->away($redirect_url);
                    } else {
                        return redirect()->route('login')->with('error', 'Invalid domain')
                        ->with('errorDetail', 'Registered domain not found');
                    }

                } else {
                    return redirect()->route('login')->with('error', 'Invalid domain')
                    ->with('errorDetail', 'Registered domain not found');
                }

            } else {
                return redirect()->route('login')->with('error', 'Invalid auth state')
                    ->with('errorDetail', 'Invalid login credentials');
            }
        } catch (Throwable $e) {
            return redirect('/')->with('error', 'Google authentication failed.');
        }
        
    }







}
