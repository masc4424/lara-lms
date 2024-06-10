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
use App\AcademicGroupModel;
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
        sleep(1);
        $students =  ProgramStudentModel::join('adm_mst_program','adm_mst_program.program_id','adm_tran_program_student.program_id')                          
                ->join('adm_mst_university_program as up','up.university_program_id','adm_tran_program_student.university_program_id')
                ->join('adm_trn_term as t','t.term_id','adm_tran_program_student.term_id')                          
                ->Join('users as u','adm_tran_program_student.user_id','u.id')
                ->where('adm_tran_program_student.client_id', '=' , Auth::User()->client_id)
                ->where('adm_tran_program_student.is_active','y');
        

        if($request->term_id)
        {
          $students =$students->where('adm_tran_program_student.term_id',$request->term_id);
        }

        if($request->university_program_id)
        {
          $students =$students->where('adm_tran_program_student.university_program_id',$request->university_program_id);
        }

        if($request->program_id)
        {
          $students =$students->where('adm_tran_program_student.program_id',$request->program_id);
        }
        
        $students = $students->select(['u.id as user_id','adm_tran_program_student.program_student_id', 'up.name as program_name','adm_mst_program.name as semester_name', 't.term_name', 'u.full_name','u.email']);

        //dd($students);

        if($request->input('search.value')){
          $students = $students->get();
        }
       

        return DataTables::of($students)
            ->addIndexColumn()
            
            ->addColumn('action', function($row){
              $btn = '';
                
                if(permissionCheck(['student_registration','All Permission'])) {
                  $btn.= '<button data-id="'.$row->user_id.'" class="btn btn-primary waves-effect waves-light st_register">Register</button>';
                }
              return $btn;
            })
            
            ->rawColumns(['action'])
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
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get(['term_id','term_name','is_admission']);  
      return view(view_admin.'.student_registration.index',$this->data);
    }
  }


  


  public function registerStudent(Request $request)
  { 
    if ($request->ajax()) {
      try
      {
        sleep(1);
        $courses =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                          ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                          ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                          ->leftJoin('users as u','cu.user_id','u.id')
                          ->where('courses.client_id', '=' , Auth::User()->client_id)
                          ->where('adm_trn_term.is_active','y');
        if($request->name)
        {
          $courses =$courses->where('courses.title','like','%'.$request->name.'%');
        }

        if($request->code)
        {
          $courses =$courses->where('courses.course_code','like','%'.$request->code.'%');
        }

        if($request->term_id)
        {
          $courses =$courses->where('courses.term_id',$request->term_id);
        }

        if($request->university_program_id)
        {
          $courses =$courses->where('up.university_program_id',$request->university_program_id);
        }

        if($request->program_id)
        {
          $courses =$courses->where('courses.program_id',$request->program_id);
        }
        if($request->course_type)
        {
          $courses =$courses->where('is_elective_course','like','%'.$request->course_type.'%');
        }
        $courses = $courses->select(['courses.id', 'p.name','course_code', 'title', 'term_name', 'courses.is_active', DB::raw("group_concat(DISTINCT CONCAT(u.id,'-',u.full_name,'-',if(u.user_img,u.user_img,'df.png'))) as instructors")])
        ->groupBy('courses.id');

        if($request->input('search.value')){
          $courses = $courses->get();
        }
       

        return DataTables::of($courses)
            ->addIndexColumn()
            ->addColumn('instructors', function($row){
              if($row->instructors) {
                $instructors = explode(',',$row->instructors);
                $btn = '<div class="d-flex align-items-center avatar-group gap-1">';
                foreach($instructors as $value)
                {
                  $instructor = explode('-',$value);
                  if(!empty($instructor[2]) && file_exists(AWS_PATH.'/profile_img/'.$instructor[2]))
                  {
                    $image_path = AWS_PATH_SHOW.'/profile_img/'.$instructor[2];
                  }
                  else
                  {
                    $shortname = strtoupper(substr($instructor[1], 0, 1));
                    $image_path = Avatar::create($shortname)->toBase64();
                  }
                  $btn .= '<div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="'.$instructor[1].'" data-bs-original-title="'.$instructor[1].'"><img src="'.$image_path.'" alt="Avatar" class="rounded-circle pull-up"></div>';
                }
                $btn .= '</div>';
              } else {
                $btn = '<a href="'.route('course.section',$row->id).'" class="btn btn-primary btn-sm waves-effect waves-light">Assign</a>';
              }
              return $btn;
            })
            ->addColumn('action', function($row){
              $btn = '';
              if(permissionCheck(['active_course_update','active_course_delete','All Permission'])) {
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                          if(permissionCheck(['active_course_update','All Permission'])) {
                            $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Published" : "Unpublished").'</a>';
                          }
                          $btn.= '<div class="dropdown-divider"></div><a href="'.route('teacher_student_view.course.content',$row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">Student View</a>';
                          if(permissionCheck(['active_course_delete','All Permission'])) {
                            $btn.= '<div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>';
                          }
                        $btn.= '</div>
                        </div>';
                if(permissionCheck(['active_course_update','All Permission'])) {
                  $btn.= '<a href="'.route("course.edit",$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                }
              }
              return $btn;
            })

            ->addColumn('title_link', function($row){
                
                $btn= '<a href="'.route("course.content",$row->id).'"> '.$row->title.' </a>';
                return $btn;
            })
            ->rawColumns(['instructors','action','programs','title_link'])
            ->make(true);


      }
    catch(Exception $e)
    {
      return null;
    }        
    } else {
      if(!permissionCheck(['active_course_list','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram();
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get(['term_id','term_name','is_admission']);  
      return view(view_admin.'.student_registration.register_student',$this->data);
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
              'user_id' => $student_id,
              'created_by' => Auth::user()->id,
              'university_program_id' => $data['university_program_id'],
              'program_id' => $data['program_id'],
              'term_id' => $data['term_id'],
            );
          }
          $insert = TempStudentRegistrationModel::insert($insert_data);
          if($insert){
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
        $formHtml = view(view_admin.'.course.choose_term', $this->data)->render();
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
    $course_sections = DB::table('adm_trn_course_user as cu')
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
    $this->data['tab_content'] = view(view_admin.'.course.tabs.students', $this->data)->render();
    return view(view_admin.'.course.form', $this->data);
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
      $course_sections = DB::table('adm_trn_course_user as cu')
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
        $this->data['tab_content'] = view(view_admin.'.course.tabs.form_student', $this->data)->render();
        return view(view_admin.'.course.form', $this->data);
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
        $students = DB::table('adm_tran_course_student as cs')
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
      $course_sections = DB::table('adm_trn_course_user as cu')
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

      
      $this->data['tab_content'] = view(view_admin.'.course.tabs.students', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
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
      $course_sections = DB::table('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$courseId)
                                    ->pluck('sec.name','cu.section_id')->all();
      return response()->json($course_sections);
    }
}
