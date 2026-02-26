<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Avatar;



use App\CourseInclude;
use App\WhatLearn;
use App\CourseChapter;
use App\RelatedCourse;
use App\CourseClass;
use App\Categories;
use App\User;
use App\Wishlist;
use App\ReviewRating;
use App\Question;
use App\Announcement;
use App\Order;
use App\Answer;
use App\Cart;
use App\ReportReview;
use App\SubCategory;
use App\QuizTopic;
use App\Quiz;
use App\BundleCourse;
use App\CourseProgress;
use App\Adsense;
use App\Assignment;
use App\Appointment;
use App\BBL;
use App\Meeting;
use App\Currency;
use App\PlanSubscribe;
use App\Setting;
use App\Googlemeet;
use App\JitsiMeeting;
use App\RefundPolicy;
use App\AcademicStructModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\SectionModel;
use App\CourseUser;
use App\CoursePageModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\Course;
use App\MstCourse;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;

use App\CourseTypeModel;
use App\AwardModel;
use App\ProgramStudentModel;
use App\TempStudentRegistrationModel;
use App\Models\ActivityLog;

class StudentRegistrationController extends Controller
{
    
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        $university_program_id= $request->university_program_id;


        


        $result = UniversityProgramModel::from('adm_mst_university_program as up')
          ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
          ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
          ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
          ->join('adm_trn_term as t', 't.semester_type_id', '=', 'p.semester_type_id')
          ->where('up.university_program_id', $university_program_id)
          ->where('t.is_admission','y')
          ->where('t.is_active','y')
          ->select('up.university_program_id', 'up.name', DB::raw('MAX(t.term_id) as max_term_id'));

          $lest_term_id = $result->first()->max_term_id ? $result->first()->max_term_id : -1;
          
          //dd($lest_term_id);
          

/*
        if(Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->exists())
        {

          $universityProgramId = 24;

          


          $lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id;
        }

        */
        $subQuery = ProgramStudentModel::from('adm_tran_program_student as ps1')->select('user_id', DB::raw('MAX(term_id) as term_id'))->groupBy('user_id');
        $secondMaxterm = ProgramStudentModel::from('adm_tran_program_student as ps2')
        ->joinSub($subQuery, 'ps1_', function($join) {
        $join->on('ps2.user_id', '=', 'ps1_.user_id')
        ->on('ps2.term_id', '<>', 'ps1_.term_id');
        })
        ->select('ps2.user_id', DB::raw('MAX(ps2.term_id) as term_id'))
        ->groupBy('ps2.user_id');

        // Main query
        $student_result = ProgramStudentModel::from('adm_tran_program_student as ps')
        ->joinSub($subQuery, 'ps_', function($join) {
        $join->on('ps_.user_id', '=', 'ps.user_id')
        ->on('ps_.term_id', '=', 'ps.term_id');
        })

        ->leftJoinSub($secondMaxterm, 'ps3_', function($join) {
          $join->on('ps3_.user_id', '=', 'ps_.user_id');
        })
        ->leftJoin('adm_tran_program_student as ps_pre_sem',function($join) use($university_program_id){
          $join->on('ps3_.user_id','ps_pre_sem.user_id')
          ->on('ps3_.term_id','ps_pre_sem.term_id')
          ->where('ps_pre_sem.university_program_id',$university_program_id);
        })
        ->join('users as u', 'u.id', '=', 'ps.user_id')
        ->join('adm_trn_term as t', function($join){
            $join->on('t.term_id','=','ps.term_id')
                  ->where('t.is_active','y');
          })
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
        ->leftJoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
        ->leftJoin('adm_mst_program as p_', 'p_.program_id', '=', 'ps_pre_sem.program_id');
        $student_result = $student_result->where('ps.university_program_id', '=', $request->university_program_id);
        if($request->semester_program_id){
          $student_result = $student_result->where('ps.program_id', '=', $request->semester_program_id);
        }
        $student_result = $student_result->groupBy('ps.user_id')
        ->select('ps.user_id','u.full_name', 'up.name as program_name', 'up.code as program_code','p_.name as pre_semester_name', 'p.name as semester_name', 'u.email', 'ps.program_student_id as ps_program_student_id',DB::raw($lest_term_id.' as lest_term_id'),'ps.term_id');
        //dd($student_result);
        if($request->input('search.value')){
          $student_result = $student_result->get();
        }
        if(permissionCheck(['student_registration','All Permission'])) {
          $student_registration = true;
        } else{
          $student_registration = false;
        }
        return DataTables::of($student_result)
            ->addIndexColumn()
            ->addColumn('program_name', function ($row) {
                return $row->program_name . ' (' . $row->program_code . ')';
            })
            ->addColumn('action', function($row) use($student_registration){
              $btn = '';
                
                if($student_registration) {
                  if($row->lest_term_id != $row->term_id) {
                    $btn.= '<button data-id="'.$row->ps_program_student_id.'" class="btn btn-primary waves-effect waves-light st_register">Register</button>';
                  } else {
                    $btn.= '<button data-id="'.$row->ps_program_student_id.'"  class="st_unregister  btn btn-label-primary waves-effect st_unregister">Unregister</button>';
                  }
                  
                }
              return $btn;
            })

            ->addColumn('status', function($row){
              $btn = '';
                
                if($row->lest_term_id != $row->term_id) {
                  $btn.= '<span class="badge  bg-label-warning">Pending</span>';
                } else {
                  $btn.= '<span class="badge  bg-label-success">Registered</span>';
                }
              return $btn;
            })

            ->addColumn('promoted_to', function($row){
                if($row->lest_term_id != $row->term_id) 
                {
                   $btn = '-';                
                
                }
                else
                {
                  if($row->pre_semester_name)
                  {
                    $btn = '';
                    $btn.= $row->semester_name;   
                  }
                  else
                  {

                   $btn = '--'; 
                                 
                  }
                  
                }
               
              return $btn;
            })

            ->addColumn('full_name', function($row){
                if($row->pre_semester_name) {
                $btn = '';                
                $btn.= '<div>'.$row->full_name.'</div>';
                $btn.= '<small class="text-muted">'.$row->pre_semester_name.'</small>';
                return $btn;
                }
                else
                {
                $btn = '';                
                $btn.= '<div>'.$row->full_name.'</div>';
                $btn.= '<small class="text-muted">'.$row->semester_name.'</small>';
                return $btn;
                }
            })
           
            
            ->rawColumns(['action','status','promoted_to','full_name'])
            ->make(true);


      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['student_registration','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram();
      //$this->data['programs'] = ProgramModel::getClientProgram();
      //$this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get(['term_id','term_name','is_admission']);
        
      $this->data['active_term'] = Terms::getActiveTerms();
      return view(theme_admin.'.student_registration.index',$this->data);
    }
  }


  


  public function registerStudent(Request $request)
  { 


    if ($request->post()) {
      try
      {


         



        //$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id;
        
        $student_registration_data = $request->input('student_registration_data');
        
        if(!empty($student_registration_data['temp_id'])){
          foreach($student_registration_data['temp_id'] as $key => $value){

            $student_program_data = TempStudentRegistrationModel::where('adm_trn_temp_student_registrations.temp_student_registration_id', $value)
                                    ->join('adm_tran_program_student as ps', function($join) {
                                      $join->on('ps.program_student_id', '=', 'adm_trn_temp_student_registrations.program_student_id');
                                      //$join->on('ps.university_program_id', '=', 'adm_trn_temp_student_registrations.university_program_id');
                                      //$join->on('ps.term_id', '=', 'adm_trn_temp_student_registrations.term_id');
                                      //$join->on('ps.user_id', '=', 'adm_trn_temp_student_registrations.user_id');
                                    })
                                    ->select(['ps.program_id','ps.university_program_id','ps.term_id','ps.user_id','ps.academic_struct_id','ps.roll_no','ps.program_student_id','ps.client_id'])
                                    ->first();
            //dd($student_program_data);



            $result = UniversityProgramModel::from('adm_mst_university_program as up')
            ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
            ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
            ->join('adm_trn_term as t', 't.semester_type_id', '=', 'p.semester_type_id')
            ->where('up.university_program_id', $student_program_data->university_program_id)
            ->where('t.is_admission','y')
            ->where('t.is_active','y')
            ->select('up.university_program_id', 'up.name', DB::raw('MAX(t.term_id) as max_term_id'));

            $lest_term_id = $result->first()->max_term_id ? $result->first()->max_term_id : -1;                        


            
            if(isset($student_registration_data['program_id'][$key]) && !empty($student_registration_data['program_id'][$key])){

              $insert_data['university_program_id'] = $student_program_data->university_program_id;
              $insert_data['program_id'] = $student_registration_data['program_id'][$key]; // Semester ID
              $insert_data['term_id'] = $lest_term_id;
              $insert_data['user_id'] = $student_program_data->user_id;
              $insert_data['academic_struct_id'] = $student_program_data->academic_struct_id;
              $insert_data['roll_no'] = $student_program_data->roll_no;
              $insert_data['client_id'] = $student_program_data->client_id;
              $insert_data['created_at'] = date('Y-m-d H:i:s');
              $insert_data['created_by'] = Auth::user()->id;

             



              $promoted = ProgramStudentModel::insertGetId($insert_data);
              ActivityLog::create_activity_log('create', 'Program Student', $promoted);

              if($promoted){
                TempStudentRegistrationModel::where('temp_student_registration_id', $value)->delete();
                ProgramStudentModel::where('program_student_id', $student_program_data->program_student_id)->update(['is_active' => 'n']);
              }


            }

          }

          return redirect()->route('student-registration.index')->with('success', 'Student registered successfully.');

        } else {

          return redirect()->back()->with('error', 'Please select atleast one student.');
        }       
      }
      catch(Exception $e)
      {  
      //dd($e);      
        return null;
      }        
      } else {
        if(!permissionCheck(['student_registration','All Permission']))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        //dd($request->input());


        $temp_student_registration = TempStudentRegistrationModel::getTempStudentRegistration();

        //dd($temp_student_registration);

        $student_list_arr = array();


        foreach($temp_student_registration as $key => $value){

          $student_list_arr[$value->university_program_id][$value->program_id][] = $value;

        }
      $this->data['student_list_arr']=$student_list_arr;



  
      //dd($this->data['student_list_arr']);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram();

      $university_program_id = array_key_first($this->data['student_list_arr']);

    $result = UniversityProgramModel::from('adm_mst_university_program as up')
    ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'up.university_program_id')
    ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
    ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
    ->join('adm_trn_term as t', 't.semester_type_id', '=', 'p.semester_type_id')
    ->where('up.university_program_id', $university_program_id)
    ->where('t.is_admission','y')
    ->where('t.is_active','y')
    ->select('up.university_program_id', 'up.name', DB::raw('MAX(t.term_id) as max_term_id'));

    $lest_term_id = $result->first()->max_term_id ? $result->first()->max_term_id : -1;




      //$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id;    


      $this->data['programs'] = ProgramModel::getClientProgramWithTermProgramReg($lest_term_id,$university_program_id);

      //dd($this->data['programs']);
      //$this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get(['term_id','term_name','is_admission']); 

      return view(theme_admin.'.student_registration.register_student',$this->data);
    }
  }


  public function tempStudentRegistration(Request $request){
    $data = $request->all();
    //dd($data['student_id']);
    try
      {
        $delete_data = TempStudentRegistrationModel::where('created_by', Auth::user()->id)->delete();
        $insert_data = array();
        if(!empty($data['student_id'])){
          foreach($data['student_id'] as $student_id){
            $insert_data[] = array(
              'program_student_id' => $student_id,
              'created_by' => Auth::user()->id,
              'university_program_id' => $data['university_program_id'],
             
            );
          }
          $insert = TempStudentRegistrationModel::insert($insert_data);
          if($insert){
            ActivityLog::create_activity_log('create', 'Temp Student Registration', '-100');
            return \Response::json(['status'=>true, 'message'=>"Successfully Registered", 'action'=>route('student-registration.register_student')]);
          } else {
            return \Response::json(['status'=>false, 'message'=>'Something went wrong']);
          }
        }
      } catch(Exception $e){
        return null;
      }
  }




    public function chooseTerm(Request $request)
    {
      if($request->isMethod('post')) {
        $rule  =  array(
          'term' => 'required',
     
        );
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
     
            $this->data['term']= $term_id = $request->input('term');

            return redirect()->route('course.create_active_course', $term_id);
        
          
        }
      } else {
        
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
        $formHtml = view(theme_admin.'.course.choose_term', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.choose_term')]);
      }
      
    }


    

    /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
	
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = Course::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Course', $request->id);
              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Course'),'title'=>$data->title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusPublished', $status_change) : trans('flash.StatusUnpublished', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }




  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function student(Request $request, $id)
  {
    $this->data['row'] = Course::find($id);
    $course_sections = CourseUser::from('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->join('users','users.id','cu.user_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$id)
                                    ->groupBy('cu.section_id')
                                    ->select(['cu.course_user_id','cu.section_id','sec.name','users.role'])
                                    ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");
    $section_count = $course_sections->count();
    $this->data['course_sections'] = $course_sections->get();
    $this->data['active_section'] = [];
    if($section_count) {
      $this->data['active_section'] = $course_sections->first();
    }
    $this->data['title'] = __('adminstaticword.Students');
    $this->data['custom_js'] = 'course_students.js';
    $this->data['tab_content'] = view(theme_admin.'.course.tabs.students', $this->data)->render();
    return view(theme_admin.'.course.form', $this->data);
  }

  public function assign_students_by_section(Request $request, $id, $sid)
  {



    if($request->isMethod('post')) {
      $rule  =  array(
        'course_student_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $term_id = 1;
          foreach($request->course_student_id as $user_id)
          {
            $input = array(
              'course_id' => $id,
              'section_id' => $sid,
              'user_id' => $user_id,
              'term_id' => $term_id,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );
            $data = CourseStudentModel::create($input);
            $data->save();
            $courseStudentId = $data->course_student_id;
            ActivityLog::create_activity_log('create', 'Course Student', $courseStudentId);
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Assigned',['module'=>__('adminstaticword.Student')]), 'success_details'=> trans('flash.AssignedSuccessfully',['nos'=>count($request->course_student_id)])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {

        
      $this->data['row'] = Course::find($id);
      $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
        ->join('users','users.id','cu.user_id')
        ->where('cu.client_id',Auth::user()->client_id)
        ->where('cu.course_id',$id)
        
        ->groupBy('cu.section_id')
        ->select(['cu.course_user_id','cu.section_id','sec.name'])
        ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");

        $this->data['course_sections'] = $course_sections->get();

        $this->data['active_section'] = $course_sections->where('cu.section_id',$sid)->first();

        $this->data['program_list'] = UniversityProgramModel::getClientProgram();
        $this->data['section_list'] = SectionModel::getClientSection();




        $this->data['sid'] = $sid;
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        $this->data['custom_js'] = 'course_assign_students.js';
        $this->data['tab_content'] = view(theme_admin.'.course.tabs.form_student', $this->data)->render();
        return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function remove_students_by_section(Request $request, $id, $sid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'course_student_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = CourseStudentModel::where('course_id', $id)->where('section_id', $sid)->where('client_id', Auth::User()->client_id)
                                    ->whereIn('course_student_id', $request->course_student_id);
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Course Student', '-100');
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> count($request->course_student_id). ' students has been removed.']);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
  }

  public function section_student(Request $request, $id, $sid)
  {

    if ($request->ajax()) {
      if($request->assigned=='true')
      {
        $students = CourseStudentModel::from('adm_tran_course_student as cs')
                      ->join('users as u','u.id','cs.user_id')
                      ->Join('adm_mst_section as s','s.section_id','cs.section_id')
                      ->leftJoin('adm_tran_program_student as ps','ps.user_id','cs.user_id')

                      ->where('cs.client_id', Auth::User()->client_id)
                      ->where('cs.course_id', $id)
                      ->where('cs.section_id', $sid)
                      ->select(['course_student_id','email','roll_no'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS student_name")->get();


          return DataTables::of($students)
          ->addIndexColumn()
          ->addColumn('action', function($row){
            $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                        <form class="form-delete" id="form_delete_'.$row->course_student_id.'" data-title="'.$row->student_name.'" action="'.route("course.destroy",$row->course_student_id).'" method="post">
                        '.csrf_field().'
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                    </div>
                    </div>';
            return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);
      } else {

        $course_details= Course::find($id);
        $students = User::join('adm_student','adm_student.user_id','users.id')
                      ->join('adm_tran_program_student as ps','ps.user_id','adm_student.user_id')
                      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                      ->join('adm_mst_university_program_course as upc','upc.university_program_id','up.university_program_id')
                      ->join('courses as c','c.mst_courses_id','upc.mst_courses_id')
                      ->leftJoin('adm_tran_course_student as cs',function($join) use($id){
                        $join->on('adm_student.user_id','cs.user_id')
                        ->where('cs.course_id',$id);
                      })
                      ->leftJoin('adm_mst_section as s','s.section_id','ps.section_id')
                      ->whereNull('cs.user_id')
                      ->where('c.id',$id)
                      ->where('users.client_id', Auth::User()->client_id)
                      ->where('users.status','1')
                      ->where('users.verified','1')
                    
                      ->where('users.is_deleted','n')
                      ->where(['ps.term_id' => $course_details->term_id]);

                      if($request->input('section_id'))
                      {
                        $students = $students->where('ps.section_id',$request->input('section_id'));
                      }

                      if($request->input('university_program_id'))
                      {
                        $students = $students->where('ps.university_program_id',$request->input('university_program_id'));
                      }



                      

                      $students = $students->select(['users.id as student_id','email','adm_student.system_generte_id as roll_no','up.name as program_name','s.name as section'])
                      ->selectRaw("CONCAT(users.fname, ' ', users.lname) AS student_name");
                      if($request->input('search.value'))
                      {
                        $students = $students->get();
                      }
                      
        return DataTables::of($students)
              ->addIndexColumn()
              ->make(true);


      }
    } else {
      $this->data['row'] = Course::find($id);
      $course_sections = CourseUser::from('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->join('users','users.id','cu.user_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$id)
                                    ->groupBy('cu.section_id')
                                    ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                    ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");
      $this->data['course_sections'] = $course_sections->get();
      $this->data['active_section'] = $course_sections->where('cu.section_id',$sid)->first();
      $this->data['sid'] = $sid;
      $this->data['title'] = __('adminstaticword.Students');
      $this->data['custom_js'] = 'course_students.js';

      
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.students', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }


    public function upload_info(Request $request) 
    {

        $id = $request['catId'];
        $category = Categories::findOrFail($id);
        $upload = $category->subcategory->where('category_id',$id)->pluck('title','id')->all();

        return response()->json($upload);
    }


    public function gcato(Request $request) 
    {

      $id = $request['catId'];

      $subcategory = SubCategory::findOrFail($id);
      $upload = $subcategory->childcategory->where('subcategory_id',$id)->pluck('title','id')->all();

      return response()->json($upload);
    }

    public function showCourse($id)
    { 

  
        $course = Course::all();
        
        $cor = Course::findOrFail($id);
       
        $courseinclude = CourseInclude::where('course_id','=',$id)->get();
        $coursechapter = CourseChapter::where('course_id','=',$id)->orderBy('id','ASC')->get();
        $whatlearns = WhatLearn::where('course_id','=',$id)->get();
        $coursechapters = CourseChapter::where('course_id','=',$id)->orderBy('id','ASC')->get();
        $relatedcourse = RelatedCourse::where('main_course_id','=',$id)->get();
        $courseclass = CourseClass::where('course_id','=',$id)->orderBy('position','ASC')->get();
        $announsments = Announcement::where('course_id','=',$id)->get();
        $reports = ReportReview::where('course_id','=',$id)->get();
        $questions = Question::where('course_id','=',$id)->get();
        $answers = Answer::where('course_id','=',$id)->get();
        $quizes = Quiz::where('course_id','=',$id)->get();
        $topics = QuizTopic::where('course_id','=',$id)->get();
        $appointment = Appointment::where('course_id','=',$id)->get();
        return view('admin.course.show',compact('cor','course','courseinclude','whatlearns','coursechapters','coursechapter','relatedcourse','courseclass', 'announsments', 'answers', 'reports', 'questions', 'quizes', 'topics', 'appointment' ));
    }



    

    public function getcoursesbyterm(Request $request, $term_id)
    {
        $courses = Course::where('status', 1)->selectRaw('id, title as text')->get();
        return response()->json($courses);
    }


    public function getCoursesByAcademicStructure(Request $request)
    {
      $academic_struct_id = $request['structId'];
      $courses =  Course::where('courses.client_id', '=' , Auth::User()->client_id)
                        ->where('is_active', 'y')
                        ->where('academic_struct_id', $academic_struct_id)
                        ->pluck('title','id')->all();
      return response()->json($courses);
    }  

    public function getSectionsByCourse(Request $request)
    {
      $courseId = $request['courseId'];
      $course_sections = CourseUser::from('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$courseId)
                                    ->pluck('sec.name','cu.section_id')->all();
      return response()->json($course_sections);
    }


    public function studentUnRegistration(Request $request){
      $student_id = $request->student_id;
      //dd($student_id);
      $result = ProgramStudentModel::studentUnRegistration($student_id);
      if($result){
        return \Response::json(['status' => 'true', 'message'=> 'Student has been unregistered.']);
      } else {
        return \Response::json(['status' => 'false', 'message'=> 'Student has not been unregistered.']);
      }

    }
}
