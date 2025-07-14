<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Auth;
use Socialite;
use Artisan;
use App\User;
use Illuminate\Support\MessageBag;
use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Validation\ValidationException;
use App\Setting;
use DB;
use File;
use Illuminate\Http\Request;
use App\ClientModel;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // public function authenticated(Request $request)
    // {


    //     Artisan::call('cache:clear');

    //     $gsetting = Setting::first();

    //     if(Auth::User())
    //     {
    //         $result = User::select('users.last_login_role', 'cr.role_name')
    //         //->join('roles as r', 'r.name', '=', 'users.last_login_role') 
    //         ->join('roles as r', DB::raw('BINARY r.name'), '=', DB::raw('BINARY users.last_login_role')) // Modified by AMIT
    //         ->join('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'r.client_role_id')
    //         ->where('users.id', Auth::User()->id);

    //         if($result->count() > 0)
    //         {
    //             session(['current_role' => $result->first()->role_name]);
    //         }
    //         else
    //         {
    //            session(['current_role' => 'Client']); 
    //         }
    //     } 

    //     if(Auth::User())
    //     {
    //         if(!Auth::User()->last_login_auth_struct && DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->count() > 0) 
    //         {
    //             $last_account_structure_id = DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->orderBy('academic_struct_id','asc')->first()->academic_struct_id;
    //             DB::table('users')->where('id',Auth::User()->id)->update(['last_login_auth_struct'=>$last_account_structure_id]);
    //         }
    //         DB::select('call parent_to_child_account_structure('.Auth::User()->id.')');
    //         $client = DB::table('adm_mst_client')->where('client_id',Auth::User()->client_id)->first();

    //         if (Auth::User()->status == 1 && $client->is_active=='y')
    //         {
    //             // return redirect()->route('admin.index');
    //             // if(Auth::User()->first_login == 'n')
    //             // {
    //             //    return redirect()->route('admin.index'); 
    //             // }
    //             // else
    //             // {
    //             //     return redirect('password/reset');
    //             // }

    //             // if user verified or not
    //             if (Auth::User()->verified == 1) {
    //               if(Auth::User()->suppot_user_type == 'c') {
    //                 return redirect()->route('admin.index');
    //               } else if ($request->has('webcam_image') && $request->input('webcam_image')) {
    //                 $webcam_image = $request->input('webcam_image');
    //                 $compareWebcamImageWithProfileImage = User::compareWebcamImageWithProfileImage($webcam_image);
    //                 if($compareWebcamImageWithProfileImage == '1') {
    //                   return redirect()->route('admin.index');
    //                 } else {
    //                   Auth::logout();
    //                   return redirect()->route('login')->withErrors(['email' => 'Your Profile image does not matched with your image!']);
    //                 }
    //               } else {
    //                 Auth::logout();
    //                 return redirect()->route('login')->withErrors(['email' => 'Unable to access your camera!']);
    //               }
    //             } else {
    //                 Auth::logout();
    //                 return redirect()->route('login')->withErrors(['email' => 'Your Email has not been verified!']);
    //             }
    //         }
    //         else{
    //             Auth::logout();
    //             return redirect()->route('login')->withErrors(['email' => 'Your Account has been deactivated !']); 
    //         }
    //     }
    //     else
    //     {
    //         Auth::logout();
    //         return redirect()->route('login');  
    //     }
    // }

    public function authenticated()
    {


        Artisan::call('cache:clear');

        $gsetting = Setting::first();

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
        } 

        if(Auth::User())
        {
            if(!Auth::User()->last_login_auth_struct && DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->count() > 0) 
            {
                $last_account_structure_id = DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->orderBy('academic_struct_id','asc')->first()->academic_struct_id;
                DB::table('users')->where('id',Auth::User()->id)->update(['last_login_auth_struct'=>$last_account_structure_id]);
            }
            DB::select('call parent_to_child_account_structure('.Auth::User()->id.')');
            $client = DB::table('adm_mst_client')->where('client_id',Auth::User()->client_id)->first();

            if (Auth::User()->status == 1 && $client->is_active=='y')
            {
                // return redirect()->route('admin.index');
                // if(Auth::User()->first_login == 'n')
                // {
                //    return redirect()->route('admin.index'); 
                // }
                // else
                // {
                //     return redirect('password/reset');
                // }

                // if user verified or not
                if (Auth::User()->verified == 1) {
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
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

        $this->middleware('guest')->except('logout');
    }

    public function socialLogin($social)
    {
        return Socialite::driver($social)->redirect();
    }

    public function handleProviderCallback($social)
    {

        $userSocial = Socialite::driver($social)->user();
        $user = User::where(['email' => $userSocial->getEmail()])->first();

        // set the remember me cookie if the user check the box
        $remember = (Input::has('remember')) ? true : false;

        // attempt to do the login
       

        if(Auth::attempt(['email' => $request->get('email') , 'password' => $request->get('password') ,
        'status' => 1], $request->remember)){
        
                return redirect()->route('admin.index');
        }
        else
        {
            $errors = new MessageBag(['email' => ['Email or password is invalid.']]);
            return Redirect::back()->withErrors($errors)->withInput($request->except('password'));
        }



        if ($user) {
            Auth::login($user);
            return redirect()->route('admin.index');
        }
        else {
            return view('auth.register', ['name'=> $userSocial->getName(), 
                                            'email' => $userSocial->getEmail()]);
        }
    }

    public function user_details(Request $request)
    {
        // Validate email input
        $request->validate([
            'email' => 'required|email',
        ]);
    
        // Check if the email exists
        $userExists = User::join('adm_mst_client as c', 'c.client_id', 'users.client_id')
            ->where('users.email', $request->email)
            ->exists();
    
        if ($userExists) {
            $user = User::join('adm_mst_client as c', 'c.client_id', 'users.client_id')
                ->where('users.email', $request->email)
                ->first();
    
            return response()->json([
                'message' => 'Email exists',
                'email_exists' => true,
                'email' => $user->email,
                'name' => $user->full_name,
                'client_domain' => $user->domain,
                'client_image' => $user->logo_2,
                'user_type' => $user->user_type,
            ], 200);
        } else {
            return response()->json([
                'message' => 'Email not found',
                'email_exists' => false
            ], 422);
        }
    }    

    public function getCsrfToken(Request $request)
    {
        $callback = $request->query('callback', 'csrfCallback'); // JSONP callback
    
        return response()->json([
            'csrf_token' => csrf_token(),
        ])->setCallback($callback);
    }

    private function generateToken($user, $password)
    {
        $payload = [
            'id' => $user->id,
            'email' => $user->email,
            'password_hash' => hash('sha256', $password), // Store password hash, not the actual password
            'timestamp' => now()->timestamp,
        ];
        
        return Crypt::encryptString(json_encode($payload));
    }
    
    public function custom_login(Request $request)
    {
        $credentials = $request->only('email', 'password');
    
        // ✅ Ensure both email and password are provided
        if (!isset($credentials['email']) || !isset($credentials['password'])) {
            return response()->json(['error' => 'Email and password are required'], 400);
        }
    
        $auth = User::where('email', $request->input('email'))->first();
    
        // ✅ User must exist and password must be valid
        if (!$auth || !Hash::check($request->input('password'), $auth->password)) {
            return response()->json(['error' => 'Incorrect password. Please try again.'], 401);
        }

        if ($auth->user_type === 'c') {
            Auth::login($auth);
            return response()->json([
                'success' => 'Login Successful',
                'redirect_url' => $request->getSchemeAndHttpHost() . '/dashboard'
            ], 200);
        }
    
        // ✅ Fetch client domain only after authentication
        $getClientDomain = DB::table('adm_mst_client')->where('client_id', $auth->client_id)->first();
    
        if (!$getClientDomain || $getClientDomain->domain == null) {
            return response()->json([
                'error' => 'Invalid domain',
                'errorDetail' => 'Registered domain not found'
            ], 400);
        }
    
        $client_domain = $getClientDomain->domain;
        
        // ✅ If the domain matches, redirect to the dashboard
        if ($request->getSchemeAndHttpHost() == $client_domain) {
            Auth::login($auth);
            return response()->json([
                'success' => 'Login Successful',
                'redirect_url' => $client_domain . '/dashboard'
            ], 200);
        }
    
        // ✅ If domain doesn't match, proceed with secret key generation
        $email = $auth->email;
        $url = $client_domain . '/createUserSecretKey?email=' . urlencode($email);
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    
        $response = curl_exec($ch);
        curl_close($ch);
    
        if ($response === false) {
            return response()->json([
                'error' => 'Invalid domain',
                'errorDetail' => 'Registered domain not found'
            ], 400);
        }
    
        $callback_res = json_decode($response, true);
    
        if (isset($callback_res['status']) && $callback_res['status']) {
            $secret_key = $callback_res['data'];
            $redirect_url = $client_domain . '/arivoo-callback?token=' . $secret_key . '&email=' . $auth->email;
    
            return response()->json([
                'success' => 'Login Successful',
                'redirect_url' => $redirect_url
            ], 200);
        }
    
        return response()->json([
            'error' => 'Invalid domain',
            'errorDetail' => 'Registered domain not found'
        ], 400);
    }    

    // public function arivooCallback(Request $request)
    // {
    //     $token = $request->query('token');
    //     $email = $request->query('email');
    //     if (!$token) {
    //         return redirect()->route('login')->with('error', 'Invalid token');
    //     }
    //     // Validate the token
    //     $authUser = User::where(['email' => $email, 'secret_key' => $token])->first();
    //     if ($authUser) {
    //         Auth::login($authUser);
    //         $remove_key = User::where('id', Auth::user()->id)->update(['secret_key' => null]);
    //         return redirect('/dashboard');
    //     }
    //     return redirect()->route('login')->with('error', 'Invalid authentication token');
    // }

    public function arivooCallback(Request $request)
    {
        // dd(123);
        $token = $request->query('token');
        $email = $request->query('email');
        
        if (!$token) {
            return redirect()->route('login')->with('error', 'Invalid token');
        }
        
        // First, check if user exists with the token and email (regardless of verification status)
        $user = User::where(['email' => $email, 'secret_key' => $token])->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid authentication token');
        }
        
        // Now check if the user is verified
        if ($user->verified == 0 || $user->verified === '0') {
            return redirect()->route('login')->with('error', 'Your account is not verified. Please verify your account first.');
        }
        
        // User exists, token is valid, and account is verified
        Auth::login($user);
        
        // Remove the secret key after successful login
        User::where('id', $user->id)->update(['secret_key' => null]);
        
        return redirect('/dashboard');
    }

    public function verify_login(Request $request)
    {
        $callback = $request->query('callback'); // JSONP callback (optional)
        $token = $request->query('token');
        $password = $request->query('password'); // Get password from query (or you could use a form)
        
        if (!$token) {
            return response()->json(['error' => 'Token missing'], 400);
        }
        
        try {
            // Decrypt the token using Laravel's Crypt
            $decoded = json_decode(Crypt::decryptString($token), true);
            
            // Verify the password hash if password is provided
            if ($password && hash('sha256', $password) !== $decoded['password_hash']) {
                return response()->json(['error' => 'Invalid password'], 401);
            }
            
            // Find the user
            $user = User::where('email', $decoded['email'])->first();
            
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }
            
            // Log the user in
            Auth::login($user);
            
            // If callback exists, return JSONP response
            if ($callback) {
                $response = [
                    'message' => 'Login verified',
                    'user' => [
                        'name' => $user->full_name,
                        'email' => $user->email
                    ]
                ];
                return response($callback . '(' . json_encode($response) . ')')->header('Content-Type', 'application/javascript');
            }
            
            // If it's a normal browser request, redirect to dashboard
            return redirect('/dashboard');
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid token'], 400);
        }
    }
}
