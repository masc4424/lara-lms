<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Hash;
use Session;
use Image;
use Auth;
use App\Wishlist;
use App\Cart;
use App\Order;
use App\ReviewRating;
use App\Question;
use App\Answer;
use App\State;
use App\City;
use App\Country;
use App\Course;
use App\Meeting;
use App\BundleCourse;
use App\BBL;
use App\Instructor;
use App\CourseProgress;
use App\ModelHasRolesModel;

class AdminTeacherController extends Controller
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

    public function index()
    {

      if(!(Gate::check('All Permission') || Gate::check('adminteacher.index')))
      {

        return redirect()->back()->withErrors(trans('flash.NoPermission'));
        
      }

      $users = User::getTeacher(Auth::User()->client_id);
        
      return view('admin.adminteacher.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {

      if(!(Gate::check('All Permission') || Gate::check('adminteacher.create')))
      {

        return redirect()->back()->withErrors(trans('flash.NoPermission'));
        
      }

      $cities = Allcity::all();
      $states = Allstate::all();
      $countries = Country::all();
      return view('admin.adminteacher.adduser')->with(['cities' => $cities, 'states' => $states, 'countries' => $countries]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
      $data = $this->validate($request, [
        'fname' => 'required',
        'lname' => 'required',
        'mobile' => 'required|regex:/[0-9]{9}/',
        'email' => 'required|unique:users,email',
        'password' => 'required|min:6|max:20'
      ]);

      $input = $request->all();

      //dd($request->input());

      $input['password'] = Hash::make($request->password);
      $input['detail'] = $request->detail;
      $input['role'] = 3;
      $input['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString(); 
      $input['client_id'] = Auth::User()->client_id;
      $input['user_type']='t';          
      $data = User::create($input);
      $data->save(); 

      /*Update role*/
      $isRoleInitialize = ModelHasRolesModel::insertGetId(['role_id'=>3,'model_type'=>'App\User','model_id'=>$data->id]);


      Session::flash('success', trans('flash.AddedSuccessfully'));
      return redirect(Route('adminteacher.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

      if(!(Gate::check('All Permission') || Gate::check('adminteacher.edit')))
      {

        return redirect()->back()->withErrors(trans('flash.NoPermission'));
        
      }

      $cities = City::all();
      $states = State::all();
      $countries = Country::all();
      $users = User::findorfail($id);

      //dd($user);
      if(Auth::User()->role == 'admin')
      {
        $user = User::findorfail($id);
      }
      else{
        $user = User::where('id', Auth::User()->id)->first();
      }
      
      return view('admin.adminteacher.edit',compact('cities','states','countries','users'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {

        $this->validate($request,[
            'user_img' => 'mimes:jpg,jpeg,png,bmp,tiff'
        ]);

        $user = User::findorfail($id);


        $request->validate([
              'email' => 'required|email|unique:users,email,'.$user->id,
          ]);


        if(config('app.demolock') == 0){

          $input = $request->all();
          

          if($file = $request->file('user_img')) {

              if($user->user_img != null) {
                  $content = @file_get_contents(public_path().'/images/user_img/'.$user->user_img);
                  if ($content) {
                    unlink(public_path().'/images/user_img/'.$user->user_img);
                  }
              }

              $optimizeImage = Image::make($file);
              $optimizePath = public_path().'/images/user_img/';
              $image = time().$file->getClientOriginalName();
              $optimizeImage->save($optimizePath.$image, 72);
              $input['user_img'] = $image;
            
          }


          $verified = \Carbon\Carbon::now()->toDateTimeString();


          if(isset($request->verified)){
            
            $input['email_verified_at'] = $verified;
          }
          else{

            
            $input['email_verified_at'] = NULL;
          }


          if(isset($request->update_pass)){
            
              $input['password'] = Hash::make($request->password);
          }
          else{
              $input['password'] = $user->password;
          }

          if($request->status == 'on')
          {
              $input['status'] = '1';
          }
          else
          {
              $input['status'] = '0';
          }



          $user->update($input);

          Session::flash('success', trans('flash.UpdatedSuccessfully'));


        }
        else
        {
          return back()->with('delete', trans('flash.DemoCannotupdate'));
        }

        return redirect()->route('adminteacher.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {

      if(!(Gate::check('All Permission') || Gate::check('adminteacher.delete')))
      {

        return redirect()->back()->withErrors(trans('flash.NoPermission'));
        
      }

      $user = User::find($id);

      if(config('app.demolock') == 0){

          if ($user->user_img != null)
          {
                  
              $image_file = @file_get_contents(public_path().'/images/user_img/'.$user->user_img);

              if($image_file)
              {
                  unlink(public_path().'/images/user_img/'.$user->user_img);
              }
          }

          $value = $user->delete();
          Course::where('user_id', $id)->delete();
          Wishlist::where('user_id', $id)->delete();
          Cart::where('user_id', $id)->delete();
          Order::where('user_id', $id)->delete();
          ReviewRating::where('user_id', $id)->delete();
          Question::where('user_id', $id)->delete();
          Answer::where('ans_user_id', $id)->delete();
          Meeting::where('user_id', $id)->delete();
          BundleCourse::where('user_id', $id)->delete();
          BBL::where('instructor_id', $id)->delete();
          Instructor::where('user_id', $id)->delete();
          CourseProgress::where('user_id', $id)->delete();

          if($value)
          {
              session()->flash('delete',trans('flash.DeletedSuccessfully'));
              return redirect('user');
          }
      }
      else
      {
          return back()->with('delete',trans('flash.DemoCannotupdate'));
      }
    }



    
}
