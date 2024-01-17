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

use Cookie;
use Validator;
use App\Setting;

use App\common\Utils;

use DB;







class DataInformationController extends Controller
{

  public function __construct()
  {
    return $this->middleware('auth');
  }
  



  public function index(Request $request)
  {

    $this->data[]=[];



    // if(!(Gate::check('All Permission') || Gate::check('client.index')))
    // {

    //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      
    // }
    
    $this->data['examination_name'] = DB::table('adm_mst_examination_name')->where('client_id',Auth::User()->client_id)->count();

    $this->data['question_difficulty'] = DB::table('adm_mst_question_difficulty')->where('client_id',Auth::User()->client_id)->count();

    $this->data['question_categories'] = DB::table('adm_mst_question_categories')->where('client_id',Auth::User()->client_id)->count();

    $this->data['question_gender'] = DB::table('adm_mst_gender')->where('client_id',Auth::User()->client_id)->count();

    $this->data['section'] = DB::table('adm_mst_section')->where('client_id',Auth::User()->client_id)->count();

    $this->data['academic_structure'] = DB::table('adm_tran_academic_struct')->where('client_id',Auth::User()->client_id)->count();

    $this->data['program'] = DB::table('adm_mst_program')->where('client_id',Auth::User()->client_id)->count();

    $this->data['terms'] = DB::table('adm_trn_term')->where('client_id',Auth::User()->client_id)->count();

    $this->data['course_template'] = DB::table('adm_tran_course_template_header')->where('client_id',Auth::User()->client_id)->count();

    $this->data['course_master'] = DB::table('adm_mst_courses')->where('client_id',Auth::User()->client_id)->count();

    $this->data['courses'] = DB::table('courses')->where('client_id',Auth::User()->client_id)->count();

    $this->data['teacher'] = count(User::getTeacher(Auth::User()->client_id));

    $this->data['student'] = count(User::getStudent(Auth::User()->client_id));


    $this->data['omp'] =DB::table('adm_tran_omp_details as od')
                     
                      ->where('od.client_id', Auth::User()->client_id)
                      ->count();

    $this->data['routine_shedule'] = DB::table('adm_tran_routine_header')->where('client_id',Auth::User()->client_id)->count();




    $this->data['question_back'] =DB::table('adm_tran_question')->where('client_id',Auth::User()->client_id)->count();

    $this->data['libraries'] = DB::table('adm_mst_library')->where('client_id',Auth::User()->client_id)->count();

    $this->data['exam_template'] = DB::table('adm_mst_examination_configuration')->where('is_template','y')->where('client_id',Auth::User()->client_id)->count();

    $this->data['exam_center'] =  DB::table('adm_tran_examination')->where('client_id',Auth::User()->client_id)->count();








    


    

    return view('admin_new.data_information.index',$this->data);      
  }

    
}
