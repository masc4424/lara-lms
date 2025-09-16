<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Query\Builder;

use DB;
use DataTables;
use Auth;
use Carbon\Carbon;

use App\Course;
use App\CoursePageModel;
use Avatar;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Models\UniversityProgramCourseModel;
use App\Models\CourseSurveyHeaderModel;
use App\Models\SurveyExam;
use App\CourseStudentModel;

use App\Helpers\ImageHelper;


class CourseController extends Controller
{
    
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request)
  {
    

    //dd(Auth::User()->id);


    if ($request->ajax()) {     
      //dd($request->course_code);
     /* $courses = Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
                  ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                  ->leftJoin('users as u','cu.user_id','u.id')
                  ->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                  ->groupBy('courses.id');
                  $courses->where('courses.client_id', '=' , Auth::User()->client_id);
                  $courses->where('cs.user_id', '=' , Auth::User()->id);

                  if(isset($request->course_code) && !empty($request->course_code)) {
                    $courses->where('courses.course_code', '=', $request->course_code);
                  } 
                  if(isset($request->course_name) && !empty($request->course_name)) {
                    $courses->where('courses.title', 'like', $request->course_name.'%');
                  }
                  
                  $courses->get();*/




    $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

    /*$courses = DB::table('adm_tran_course_student as course_students')->select(

        'adm_trn_term.term_name','p.name as semester_name','up.name as program_name',
        
        'courses.*',
      
        \DB::raw('COUNT(course_contents.course_content_id) AS total_content'),
        \DB::raw('COUNT(course_contents.course_content_id) * 100 AS total_percentage'),
        \DB::raw('COUNT(course_student_performances.course_student_performance_id) AS contain_read_count'),
        \DB::raw('SUM(course_student_performances.performance_percentage) AS total_red_performance'),
        \DB::raw('(SUM(course_student_performances.performance_percentage) / COUNT(course_contents.course_content_id)) AS total_red_performance_percentage'),
        \DB::raw("group_concat(DISTINCT CONCAT(u.id,'-',u.full_name,'-',if(u.user_img,u.user_img,'df.png'))) as instructors")
    )
    ->join('users','course_students.user_id','users.id')
    ->join('courses', 'course_students.course_id', '=', 'courses.id')
    ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
    ->leftJoin('adm_tran_course_structure_content_session as course_structure_content_sessions', function ($join) {
        $join->on('course_structure_content_sessions.course_structure_id', '=', 'course_structures.course_structure_id')
          ->where('course_structure_content_sessions.is_active','y')

            ->whereNotNull('course_structure_content_sessions.course_content_id');
    })
    ->leftJoin('adm_tran_course_content as course_contents',function($join){
    $join->on('course_contents.course_content_id', '=', 'course_structure_content_sessions.course_content_id')
    ->whereNotIn('course_contents.media_type_id',[6,7,8]);
  })
    ->leftJoin('adm_tran_course_student_performance as course_student_performances', function ($join) use ($userId) {
        $join->on('course_student_performances.course_structure_content_session_id', '=', 'course_structure_content_sessions.course_structure_content_session_id')
            ->where('course_students.user_id', '=', $userId)
            ->on('course_student_performances.student_id', '=', 'course_students.user_id');
    })
    // -----For instructor----- // 
    ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
    ->leftJoin('users as u','cu.user_id','u.id')
    // -----For instructor----- // 

    // ----- For Term,Program,Semester
    ->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
    ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
    ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
    ->join('adm_tran_program_student as ps',function($join){
      $join->on('ps.user_id','course_students.user_id')
      ->on('up.university_program_id','ps.university_program_id');
    })
    ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')



    ->whereNotNull('course_contents.course_content_id')


    ->where('courses.is_active', '=', 'y')
    ->where('course_students.user_id', '=', $userId);


       $courses->where('courses.client_id', '=' , Auth::User()->client_id);
                 
                  if(isset($request->course_code) && !empty($request->course_code)) {
                    $courses->where('courses.course_code', '=', $request->course_code);
                  } 
                  if(isset($request->course_name) && !empty($request->course_name)) {
                    $courses->where('courses.title', 'like', $request->course_name.'%');
                  }
                  
    $courses->orderBy('adm_trn_term.is_active', 'DESC');
    $courses->orderBy('p.program_id', 'DESC');
    $courses->orderBy('up.name', 'ASC');
   



    $courses = $courses->groupBy('course_students.course_student_id')
    ->get();*/











    $courses = CourseStudentModel::from('adm_tran_course_student as course_students')
    ->join('users', 'course_students.user_id', '=', 'users.id')
    ->join('courses', 'course_students.course_id', '=', 'courses.id')
    // ->join('adm_trn_term', 'adm_trn_term.term_id', '=', 'courses.term_id')
    ->join('adm_trn_term', function($join){
      $join->on('adm_trn_term.term_id','=','courses.term_id')
            ->where('adm_trn_term.is_active','y');
      })
    ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
    ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')

    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
    ->join('adm_tran_program_student as ps', function($join) {
        $join->on('ps.user_id', '=', 'course_students.user_id')
             ->on('up.university_program_id', '=', 'ps.university_program_id')
             ->on('courses.term_id', '=', 'ps.term_id')
             //->on('upcs.program_id','ps.program_id')
             ->where('ps.user_id', '=', Auth::User()->id);
    })
    
    ->Join('adm_trn_course_user as cu', function($join) {
        $join->on('cu.course_id', '=', 'courses.id')
             ->on('course_students.section_id', '=', 'cu.section_id');
    })
    ->leftJoin('adm_tran_course_survey_header as chs', 'chs.course_id','courses.id')
    ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id','chs.course_survey_header_id')
    ->leftJoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')

    ->leftJoin('users as u', 'cu.user_id', '=', 'u.id')
    ->where('courses.is_active', '=', 'y')
    ->where('course_students.user_id', '=', Auth::User()->id)
    ->where('courses.client_id', '=', Auth::User()->client_id)
    ->select(
        'courses.*',
        'adm_trn_term.term_name',
        'p.name as semester_name',
        'up.name as program_name',
        'elps.start_time',
        'elps.end_time',
        DB::raw("GROUP_CONCAT(DISTINCT CONCAT(u.id, '-', u.full_name, '-', IF(u.user_img, u.user_img, 'df.png'))) AS instructors"),
       
        
    );

    if($request->university_program_id)
    {
      $courses = $courses->where('up.university_program_id',$request->university_program_id);
    }
    
    if($request->program_id)
    {
      $courses = $courses->where('p.program_id',$request->program_id);
    }

    if($request->course_id)
    {
      $courses = $courses->where('courses.mst_courses_id',$request->course_id);
    }



    $courses = $courses->groupBy('course_students.course_id')
    ->orderBy('adm_trn_term.is_active', 'DESC')
    ->orderBy('p.program_id', 'DESC')
    ->orderBy('up.name', 'ASC');

    if($request->input('search.value')){
      $courses = $courses->get();
    }

    
   // dd($request->programs_id);




      return DataTables::of($courses)
            ->addIndexColumn()
            ->addColumn('instructors', function($row) {
    

                if($row->instructors) {
                  $instructors = explode(',',$row->instructors);
                  $btn = '<div class="d-flex align-items-center avatar-group gap-1">';
                  foreach($instructors as $value)
                  {
                    $instructor = explode('-',$value);

                    if(!empty($instructor[2]) && ImageHelper::file_exists_check('profile_img/'.$instructor[2]))
                    {
                      $image_path = ImageHelper::file_get_path('profile_img/'.$instructor[2]);
                       $btn .= '<div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="'.$instructor[1].'" data-bs-original-title="'.$instructor[1].'"><img src="'.$image_path.'" alt="Avatar" class="rounded-circle pull-up"></div>';
                    }
                    else
                    {
                      $shortname = strtoupper(substr($instructor[1], 0, 1));
                      //$image_path = Avatar::create($shortname)->toBase64();
                      $image_path = default_user_profile_image($shortname,"rounded-circle pull-up");

                       $btn .= '<div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="'.$instructor[1].'" data-bs-original-title="'.$instructor[1].'">'.$image_path.'</div>';
                    }
                   
                  }
                  $btn .= '</div>';
                } else {
                  $btn = '';
                }
                return $btn;
            })
            ->addColumn('progress',function($row){

              $per_formance = DB::select('call test_student_course_performance_course_id('.$row->id.','.Auth::User()->id.')');



              $per = round($per_formance[0]->total_red_performance_percentage);
              //$per = 100;
              if($per == 0)
              {
                $progress_bar_class = '';
              }
              elseif(($per >= 1) && ($per <= 25))
              {
                $progress_bar_class = 'progress-bar  bg-danger';
              }
              elseif(($per >= 25) && ($per <= 75))
              {
                $progress_bar_class = 'progress-bar  bg-warning';
              }
              elseif(($per >= 75) && ($per <= 100))
              {
                $progress_bar_class = 'progress-bar  bg-success';
              }
              // elseif(($per > 75))
              // {
              //   $progress_bar_class = 'progress-bar  bg-success';
              // }
              else
              {
                $progress_bar_class = 'progress-bar';
              }

                $progress ='<div class="d-flex flex-row"><div class="progress col-8 nopadding-md">
                <div class="'.$progress_bar_class.' prog-class '.$row->id.'" role="progressbar" style="width: '.$per_formance[0]->total_red_performance_percentage.'%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">                
                </div></div>';

                $progress .= '<div class="col-4 mt-n1 pl-1">'.round($per_formance[0]->total_red_performance_percentage).'%</div>';
                $progress .= '</div>';
                return $progress;

            })
            ->addColumn('action', function($row){
              $btn = '';
              if (permissionCheck(['student_course_content_action_button','All Permission'])) {
                $btn = '<a href="'.route("student.course.content",$row->id).'" class="btn btn-sm btn-primary btn-icon item-edit"><i class="ti ti-chevron-right"></i></a>';
              }
             
              if (permissionCheck(['student_exit_survey','All Permission'])) {
                $cours_survey_header = CourseSurveyHeaderModel::where('course_id', $row->id)->first();
                
                if ($cours_survey_header) {
                    $survey_exam = SurveyExam::where('course_survey_id', $cours_survey_header->course_survey_id)->first();
                    
                    if ($survey_exam) {
                        $now = Carbon::now();
                        $startTime = !empty($row->start_time) ? Carbon::parse($row->start_time) : null;
                        $endTime = !empty($row->end_time) ? Carbon::parse($row->end_time) : null;
                      
                        if ($startTime && $now->gte($startTime) ) {
                            $btn .= ' <a href="'.route("student.course.survey_exam",$row->id).'" class="btn btn-sm btn-icon bg-label-danger"> 
                            <img src="' . asset('images/discussion/course_survey.svg') . '" alt="survey" class="img-fluid" style="width: 100px;">
                            </a>';
                        }
                    }
                }
            }
                return $btn;
            })
            ->addColumn('title_link', function($row){
              $btn = '';
                if (permissionCheck(['student_course_content_action_button','All Permission'])) {
                $btn= '<a href="'.route("student.course.content",$row->id).'"> '.$row->title.' </a>';
                  }
          
                return $btn;
            })
            ->rawColumns(['instructors','action','progress','title_link'])
            ->make(true);
    } else {

    $this->data['programs'] = UniversityProgramModel::getStudentPrograms();
    $this->data['semester'] = ProgramModel::getClientProgram();
    //$this->data['courses'] = Course::getClientCourse();

    $this->data['courses'] =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                          ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                          ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                          //->leftJoin('users as u','cu.user_id','u.id')
                          ->where('courses.client_id', '=' , Auth::User()->client_id)
                          ->where('adm_trn_term.is_active','y')->select(['courses.id','course_code', 'title'])->groupBy('courses.id')->get();

    // echo "<pre>";
    // print_r($courses);
    // echo "</pre>";
    // dd();

    return view(view_student.'.course.index', $this->data);
    }
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function page(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = CoursePageModel::from('adm_trn_course_page as cp')
                      ->join('users as u','u.id','cp.created_by')
                      ->where('cp.client_id', Auth::User()->client_id)
                      ->where('cp.course_id', $id)
                      ->where('cp.is_active', 'y')

                      ->where('cp.publish_on', '<=', now())

                      ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active','publish_on'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }
      $pages = $pages->get();
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('publish_on', function($row){
              return date('d-M-Y',strtotime($row->publish_on));
            })
            ->addColumn('action', function($row){
              //  $btn = '<div class="d-inline-block"><a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a><div class="dropdown-menu dropdown-menu-end m-0">';

                            //$btn .='<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a><div class="dropdown-divider"></div>';

                            
                            
                       //     $btn .= '<form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->course_page_id).'" method="post">'.csrf_field().'<button type="submit" class="dropdown-item text-danger">Delete</button></form>';
               // $btn .= '</div></div>';

                $btn = '<a href="'.route('student.pages.viewpage', ['id' => $row->course_page_id, 'course_id' => $row->course_id]).'" class="btn btn-label-primary">'.__('adminstaticword.view_full_page').' </a>';

              //  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                return $btn;
            })
            ->rawColumns(['publish_on','action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Pages');
      $this->data['custom_js'] = 'course_pages.js';
      $this->data['tab_content'] = view(view_student.'.course.tabs.pages', $this->data)->render();
      return view(view_student.'.course.form', $this->data);
    }
  }

  public function viewpage(Request $request, $id)
  {
    $this->data['id'] = $id;
    $this->data['row'] = CoursePageModel::findOrFail($id);
    $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Pages');
    $this->data['parent_title'] = __('adminstaticword.Pages');
    $this->data['route_list'] = route('student.course.page',$request->course_id);
    return view(view_student.'.course.viewpage', $this->data);
  }

  public function getsemesterbyprogram(Request $request)
  {
    $programName = UniversityProgramCourseModel::join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','adm_mst_university_program_course.university_program_course_id')
    ->join('adm_mst_program as amp', 'amp.program_id', '=', 'upcs.program_id')
    ->join('adm_mst_university_program as amup', 'amup.university_program_id', '=', 'adm_mst_university_program_course.university_program_id')
    ->join('adm_tran_program_student as aps', function($join) {
      $join->on('aps.university_program_id', '=','amup.university_program_id')
           ->on('aps.program_id', '=', 'amp.program_id')
           ->where('aps.user_id', '=', Auth::User()->id);
  })
    ->select('amup.name as program_name', 'amp.name as title', 'amp.program_id')
    ->where('adm_mst_university_program_course.university_program_id', $request->university_program_id)
    ->groupBy('amp.program_id')
    ->get();
    return response()->json($programName);
  }

  public function getcoursebysemester(Request $request)
  {
    $courses = UniversityProgramCourseModel::join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','adm_mst_university_program_course.university_program_course_id')
    ->join('adm_mst_courses as amc', 'amc.mst_courses_id', '=', 'adm_mst_university_program_course.mst_courses_id')
    ->select('amc.mst_courses_id as course_id', 'amc.name as course_name')
    ->where('upcs.program_id', $request->program_id)
    ->where('adm_mst_university_program_course.university_program_id', $request->university_program_id)
    ->groupBy('amc.mst_courses_id')
    ->get();
    return response()->json($courses);
  }

  /**
     * Get Semester by program for examination advance search
     * return array using pluck function
     * @return array                                                                                        
     */
  public function get_semester_by_program(Request $request)
  {
    $programName = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc')
    ->join('adm_mst_university_program_course_semester as upcs','upc.university_program_course_id','upcs.university_program_course_id')
    ->join('adm_mst_program as amp', 'amp.program_id', '=', 'upcs.program_id')
    ->join('adm_mst_university_program as amup', 'amup.university_program_id', '=', 'upc.university_program_id')    
    ->where('upc.university_program_id', $request->university_program_id)
    ->groupBy('amp.program_id')
    ->pluck('amp.name as title', 'amp.program_id')->all();
    return response()->json($programName);
  }

  /**
     * Get Course by Semester for examination advance search
     * return array using pluck function
     * @return array                                                                                        
     */
  public function get_course_by_semester(Request $request)
  {
    $courses = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc')
    ->join('adm_mst_university_program_course_semester as upcs','upc.university_program_course_id','upcs.university_program_course_id')
    ->join('adm_mst_courses as amc', 'amc.mst_courses_id', '=', 'upc.mst_courses_id')    
    ->where('upcs.program_id', $request->program_id)
    ->where('upc.university_program_id', $request->university_program_id)
    ->groupBy('amc.mst_courses_id')
    ->pluck('amc.name as course_name','amc.mst_courses_id as course_id')
    ->all();
    return response()->json($courses);
  }

}