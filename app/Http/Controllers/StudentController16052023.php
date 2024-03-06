<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use Illuminate\Http\Request;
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
use App\ProgramModel;
use App\ProgramCourseModel;
use App\ProgramStudentModel;
use App\CourseStudentModel;

class StudentController extends Controller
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

   
      $users = User::getStudent(Auth::User()->client_id);

        
      return view('admin.student.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
      $cities = City::all();
      $states = State::all();
      $countries = Country::all();
      $programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      return view('admin.student.adduser')->with(['cities' => $cities, 'states' => $states, 'countries' => $countries, 'programs' => $programs]);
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
      $input['password'] = Hash::make($request->password);
      $input['detail'] = $request->detail;
      $input['role'] = 2;
      $input['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString(); 
      $input['client_id'] = Auth::User()->client_id;
      $input['user_type']='s';              
      $data = User::create($input);
      if(isset($request->program_id) && $request->program_id)
      {
        foreach($request->program_id as $program_id)
        {
          $subinput = array(
            'program_id'  => $program_id,
            'user_id'     => $data->id,
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'created_by'  => Auth::User()->id
          );
          ProgramStudentModel::insert($subinput);
        }
      }
      $data->save(); 
      Session::flash('success', trans('flash.AddedSuccessfully'));
      return redirect(Route('student.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */

    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $cities = City::all();
        $states = State::all();
        $countries = Country::all();
        $users = User::findorfail($id);
        $programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
        $program_students = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
        //dd($user);
        if(Auth::User()->role == 'admin')
        {
          $user = User::findorfail($id);
        }
        else{
          $user = User::where('id', Auth::User()->id)->first();
        }
        $user_programs = [];
        foreach($program_students as $ps) {
          $user_programs[] = $ps->program_id;
        }
        return view('admin.student.edit',compact('cities','states','countries','users','programs','user_programs'));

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

          $program_students = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
          $user_programs = [];
          foreach($program_students as $ps) {
            if(isset($request->program_id) && $request->program_id && !in_array($ps->program_id,$request->program_id)) {
              ProgramStudentModel::where('program_student_id', '=' , $ps->program_student_id)->delete();
            } else {
              $user_programs[] = $ps->program_id;
            }
          }

          if(isset($request->program_id) && $request->program_id)
          {
            foreach($request->program_id as $program_id)
            {
              if(!in_array($program_id,$user_programs)) {
                $subinput = array(
                  'program_id'  => $program_id,
                  'user_id'     => $id,
                  'client_id'   => Auth::User()->client_id,
                  'is_active'   => 'y',
                  'created_by'  => Auth::User()->id
                );
                ProgramStudentModel::insert($subinput);
              }
            }
          }

          Session::flash('success', trans('flash.UpdatedSuccessfully'));


        }
        else
        {
          return back()->with('delete', trans('flash.DemoCannotupdate'));
        }

        return redirect()->route('student.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {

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

    /**
     * Program and Courses for the User.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */

    public function assignedProgram($id)
    {
      $users = User::findorfail($id);
      $student_programs = ProgramStudentModel::join('adm_mst_program','adm_mst_program.program_id','=','adm_mst_program_student.program_id')
                          ->where('adm_mst_program_student.client_id', '=' , Auth::User()->client_id)
                          ->where('adm_mst_program_student.user_id', '=' , $id)
                          ->get(['adm_mst_program_student.program_id','adm_mst_program.name']);
      $program_array = [];
      foreach($student_programs as $ps) {
        $program_array[] = $ps->program_id;
      }
      $program_courses = Course::join('adm_mst_program_course','courses.id','=','adm_mst_program_course.course_id')
                         ->whereIn('adm_mst_program_course.program_id', $program_array)
                         ->get(['adm_mst_program_course.program_id','adm_mst_program_course.course_id','courses.title']);

      $student_courses = CourseStudentModel::where('client_id', '=' , Auth::User()->client_id)
                         ->where('user_id', '=' , $id)
                         ->get();
      $course_array = [];
      foreach($student_courses as $sc) {
        $course_array[] = $sc->course_id;
      }
      return view('admin.student.assigncourse',compact('users','student_programs','program_courses', 'course_array'));
    }

    public function assignCourse(Request $request,$id)
    {

      $course_student = CourseStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
      $user_courses = [];
      foreach($course_student as $cs) {
        if(isset($request->course_id) && $request->course_id && !in_array($cs->course_id,$request->course_id)) {
          CourseStudentModel::where('course_student_id', '=' , $cs->course_student_id)->delete();
        } else {
          $user_courses[] = $cs->course_id;
        }
      }

      if(isset($request->course_id) && count($request->course_id)>0)
      {
        $course_ids = array_unique($request->course_id);
        foreach($course_ids as $course_id)
        {
          if(!in_array($course_id,$user_courses)) {
            $subinput = array(
              'course_id'   => $course_id,
              'user_id'     => $id,
              'client_id'   => Auth::User()->client_id,
              'is_active'   => 'y',
              'created_by'  => Auth::User()->id
            );
            CourseStudentModel::insert($subinput);
          }
        }
      }
      Session::flash('success', trans('flash.UpdatedSuccessfully'));
      return redirect()->route('student.assigned_program',$id);
    }
}
