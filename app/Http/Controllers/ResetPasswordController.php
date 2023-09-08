<?php

namespace App\Http\Controllers;

use App\admin;
use Illuminate\Http\Request;
use Hash;
use Auth;
use Validator;
use DB;
use App\Charts\VisitorsChart;
use App\Order;
use App\Charts\UserChart;
use App\User;
use App\Charts\UserDistributionChart;
use App\CompletedPayout;
use Illuminate\Support\Facades\Http;
use Session;



class ResetPasswordController extends Controller
{
    public function __construct()
    {
        return $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {



        if($request->input('submit'))
        {
           $valid_arr = [
               
                'password'          => 'required|confirmed',
               
            ];
            $msg_arr = [
                
            ];

            $validator = Validator::make(\Request::all(), $valid_arr, $msg_arr);

            if($validator->fails()) {

                 return back()
                ->withErrors($validator)
                ->withInput();

               
            }
            DB::beginTransaction();
            try 
            {

                $insertData['password'] = Hash::make($request->password);
                $insertData['first_login'] = 'n';
                $insertData['updated_by'] =Auth::user()->id;

                $is_update = User::where('id',Auth::user()->id)->update($insertData);

                if($is_update)
                {
                    DB::commit();
                    Session::flash('success', trans('flash.PasswordUpdate'));
                    return redirect('login');
                }
                else
                {
                    DB::rollback();
                    return back()
                    ->withErrors(['delete' => 'Some problem please contact the administrator.']);
                }


            }
            catch(Exception $e) {
                dd($e);
                DB::rollback();
                return back()
                        ->withErrors(['delete' => 'Some problem please contact the administrator.']);
            }



        }

       
        return view('admin.reset_password');

       
        
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login'); 
    }
    

   
}
