<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Hash;
use Session;
use Image;
use Auth;
use DB;
use Validator;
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
use App\UniversityProgramModel;
use App\ProgramCourseModel;
use App\ProgramStudentModel;
use App\CourseStudentModel;
use App\RoleModel;
use App\ModelHasRolesModel;
use App\Batch;
use App\BatchAllowedUsers;
use App\StudentSessionModel;
use App\AcademicStructModel;
use App\AcademicGroupModel;
use App\SessionModel;
use Carbon\Carbon;
use App\AcademicStructureUserRoleModel;
use App\GenderModel;
use App\ProgramModel;
use App\Terms;
use DataTables;
use App\CommonModel;
use App\SectionModel;
use App\Models\Api\AiAttendanceModel;

class StudentPasswordChangeController extends Controller
{
    public function aisPasswordChange(Request $request)
    {
      dd('Please do not remove the dd. If you want to replace student password with dob. then remove this dd');
      $list_data = DB::table('users')->where('user_type','s')->get();

      //DB::beginTransaction();
      try {
        $array_data = array();

        foreach($list_data as $key=>$value)
        {

          //$password = str_replace('-','',$request->dob);


          $password =  Hash::make(str_replace('-','',Carbon::createFromFormat('Y-m-d',$value->dob)->format('d-m-Y')));

          //print_r(Carbon::createFromFormat('Y-m-d',$value->dob)->format('d-m-Y'));

          $array_data[$key]['password'] = $password;
          $array_data[$key]['users_id'] = $value->id;
           //DB::table('temp_user_password_change')->insert(['users_id'=>$value->id,'password'=>$password]);


          //print_r($password);
          // echo $value->full_name;
          // echo "<br />";
         // DB::commit();


          //User::where('id',$value->id)->update(['password'=>$password]);
          //dd($value->email);
        }
        DB::table('temp_user_password_change')->insert($array_data);
        DB::statement('update `temp_user_password_change` as upc JOIN users as u on upc.users_id = u.id set u.password = upc.password;');
        DB::commit();

        //dd(123);
        return redirect()->route('admin.index');
      }
      catch(Exception $e) {
        dd($e);
        DB::rollback(); 
        return back();
      }

      //echo "complete";
    }



}