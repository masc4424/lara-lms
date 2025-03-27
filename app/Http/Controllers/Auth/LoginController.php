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
use Illuminate\Http\Request;
use App\ClientModel;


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
            ], 200);
        } else {
            return response()->json([
                'message' => 'Email not found',
                'email_exists' => false
            ], 422);
        }
    }    

    public function custom_login(Request $request)
    {
        $credentials = $request->only('email', 'password');
    
        $auth = User::where('email', $request->input('email'))->first();
    
        if ($auth) {
            $getClientDomain = DB::table('adm_mst_client')->where('client_id', $auth->client_id)->first();
    
            if (isset($getClientDomain) && $getClientDomain->domain != null) {
                $client_domain = $getClientDomain->domain;
                $email = $auth->email;
                $url = $client_domain . '/createUserSecretKey?email=' . urlencode($email);
    
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Accept: application/json',
                ]);
    
                if ($request->getSchemeAndHttpHost() == $getClientDomain->domain) {
                    if (!Auth::attempt($credentials)) {
                        return response()->json(['error' => 'Unauthorized'], 401);
                    } else {
                        
                        return response()->json([
                            'success' => 'Login Successful',
                            'redirect_url' => $getClientDomain->domain . '/dashboard'
                        ], 200);
                    }
                }
    
                $response = curl_exec($ch);
                if (curl_errno($ch)) {
                    return response()->json([
                        'error' => 'Invalid domain',
                        'errorDetail' => 'Registered domain not found'
                    ], 400);
                }
                curl_close($ch);
    
                $callback_res = json_decode($response, true);
    
                if ($callback_res['status']) {
                    $secret_key = $callback_res['data'];
                    $redirect_url = $client_domain . '/arivoo-callback?token=' . $secret_key . '&email=' . $auth->email;
    
                  
                    return response()->json([
                        'success' => 'Login Successful',
                        'redirect_url' => $redirect_url
                    ], 200);
                } else {
                    return response()->json([
                        'error' => 'Invalid domain',
                        'errorDetail' => 'Registered domain not found'
                    ], 400);
                }
            } else {
                return response()->json([
                    'error' => 'Invalid domain',
                    'errorDetail' => 'Registered domain not found'
                ], 400);
            }
        }
    
        return response()->json(['error' => 'User not found'], 404);
    }


}
