<?php

namespace App\Http\Controllers;

use DB;

use App\admin;
use Illuminate\Http\Request;
use Auth;
use App\Charts\VisitorsChart;
use App\Order;
use App\Charts\UserChart;
use App\User;
use App\Charts\UserDistributionChart;
use App\CompletedPayout;
use Illuminate\Support\Facades\Http;
use Session;
use Illuminate\Support\Facades\Gate;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\Course;
use App\CourseUser;
use App\Terms;
use App\RoutineModel;
use App\RoutineHeaderModel;
use App\ExaminationModel;
use App\AccountWiseDataFetchModel;
use App\AnnouncementModel;
use App\Models\ActivityLog;
use App\Models\RoutineLessonPlanSession;
use App\Models\StudentCertification;
use App\AcademicStructModel;
use App\ClientSettingsValueModel;


use Carbon\Carbon;
use App\CommonModel;



class AdminController extends Controller
{
    public function __construct()
    {


        return $this->middleware('auth');
       
    }
    //  For showing error for new features 
    // public function __construct()
    // {
    //     // Apply the middleware to all methods in this controller
    //     $this->middleware('launch.page');
    // }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

   
    public function index(Request $request,$city_id=null,$state_id=null,$country_id=null)
    {


        //permissionCheck(['user_management']);

        $user = Auth::user();
        $term_id = (int)($request->get('term_id') ? $request->get('term_id') : (!empty(Terms::getActiveTerms()) ? Terms::getActiveTerms()->term_id : 0));
        //$term_id = $request->get('term_id') ? (int)$request->get('term_id') : null;
        // dd($term_id);

        if(Auth::user()->is_default_password_update == 'n')
        {
            User::where('id',Auth::user()->id)->update(['is_default_password_update'=>'y']);
        }


        if(Auth::user()->forcefully_logout == 'y')
        {
            return redirect()->route('logout');
        }


        //dd(Auth::User()->email);

        if( Auth::User()->user_type == 't' && Auth::User()->is_student_view == 'n')
        {
            

            
            $start_date = date('Y-m-d');
            $end_date = Carbon::createFromFormat('Y-m-d', $start_date)->subMonth(1)->format('Y-m-d');
            $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);



            /*Teacher Attendence percentage*/
            $total_class = $totalPresent = RoutineHeaderModel::join('adm_tran_routine as r', 'adm_tran_routine_header.routine_header_id', '=', 'r.routine_header_id')
            ->where('adm_tran_routine_header.user_id', '=', Auth::user()->id)
            ->whereBetween('r.date', [$end_date,$start_date])
            ->where('r.is_active', '=', 'y')
            ->where('adm_tran_routine_header.is_active', '=', 'y')
            ->count();

            $totalPresent = RoutineHeaderModel::join('adm_tran_routine as r', 'adm_tran_routine_header.routine_header_id', '=', 'r.routine_header_id')
            ->join('adm_trn_student_attendence as sa', 'sa.routine_id', '=', 'r.routine_id')
            ->where('adm_tran_routine_header.user_id', '=', Auth::user()->id)
            ->whereBetween('r.date',[$end_date,$start_date])
            ->where('r.is_active', '=', 'y')
            ->where('adm_tran_routine_header.is_active', '=', 'y')
            ->count(\DB::raw('DISTINCT sa.routine_id'));
            $attendence_persentage = 0;
            if($total_class)
            {
                $attendence_persentage = $totalPresent * 100/$total_class;
            }

            $this->data['teacher_attendence'] = round($attendence_persentage,2);

            $teacher_course = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                    ->join('users as u','cu.user_id','u.id')
                    ->where('cu.user_id',Auth::User()->id)
                    ->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                    ->groupBy('courses.id')->get();


            // Deleted Code //
            // $teacher_course = Course::join('adm_trn_term as t', 't.term_id', 'courses.term_id')
            //     ->join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
            //     ->where('courses.is_active', 'y')
            //     ->where('t.is_active', 'y')  // Check if term is active
            //     ->where('cu.user_id', Auth::User()->id);              
                
            //     $teacher_course = $teacher_course->groupBy('cu.course_id');
            // Deleted Code //


            $this->data['acive_course_count'] = count($teacher_course);

            $this->data['teacher_course'] = $teacher_course;


            $todayDate = date("Y-m-d");
            $this->data['today_class'] = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
            ->join('adm_trn_course_user as cu',function($join){
            $join->on('cu.course_id','adm_tran_routine.course_id');
            $join->where('cu.user_id','=', Auth::User()->id);
            })
            ->join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
            ->join('adm_mst_program as p','p.program_id','c.program_id')
            ->join('adm_trn_term as t','t.term_id','c.term_id')
            //->join('adm_mst_section as se','se.section_id','adm_tran_routine.section_id')


            ->leftjoin('adm_tran_venue as atv','atv.venue_id','adm_tran_routine.location')

            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','adm_tran_routine.routine_header_id')

            ->join('adm_mst_section as se', function($join){ // Updated (AMIT)
                $join->on('se.section_id','rhs.section_id');
                $join->on('cu.section_id', 'se.section_id');
            })
            ->leftJoin('adm_trn_student_attendence as sa',function($join){
                $join->on('sa.routine_id','adm_tran_routine.routine_id');
            })
            ->where('adm_tran_routine.date',$todayDate)
            ->where('adm_tran_routine.user_id',Auth::User()->id) // Updated (AVIK)
            ->select('adm_tran_routine.*','c.title','c.course_code','p.name as p_name','t.term_name as t_name',DB::raw('GROUP_CONCAT( DISTINCT se.name) as se_name'),'sa.student_attendence_id','atv.name as location')

            ->where('rh.is_deleted','n')

            //   ->where('adm_tran_routine.user_id',Auth::User()->id)

            //    ->where('adm_tran_routine.date',date('Y-m-d'))
            ->groupBy('adm_tran_routine.routine_id')
            ->get()
            ->map(function($row) {
                $row->hasLessonPlan = RoutineLessonPlanSession::where('routine_id', $row->routine_id)->exists();
                return $row;
            });

            //dd($this->data['today_class']);


            $upcoming_task_count = ExaminationModel::from('adm_tran_examination as e')
            ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
            ->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id')
            ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
            ->join('courses as c','c.id','ecd.course_id');

            $upcoming_task_count = $upcoming_task_count->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
                $join->on('elps.examination_id', '=', 'aet.examination_id')
                     ->orOn('elps.course_structure_content_session_id', '=', 'aet.course_structure_content_session_id')
                     ->orOn('elps.routine_lesson_plan_session_id', '=', 'aet.routine_lesson_plan_session_id');
                   
            });

            $upcoming_task_count = $upcoming_task_count->join('adm_trn_term as t', function($join){
              $join->on('t.term_id', 'c.term_id')
              ->where('t.is_active','y');
            });


            $upcoming_task_count = $upcoming_task_count->select('e.exam_type','e.exam_method','e.name','e.duration','e.pop_quiz_duration','e.result_publish_type','e.result_process_status','e.status','e.off_line_examination_paper_status','e.approver_status','e.sms_gate_data_approve_status','e.is_proctoring_exam','elps.start_time','elps.end_time','ec.configuration_name','ec.end_date')
            ->selectRaw('GROUP_CONCAT( c.title, " ;") as title')
            ->where('aet.teacher_id',Auth::User()->id)
            ->where('e.is_active','y')
            //->whereDate('e.start_time', '=', now()->format('Y-m-d')) // Filter for today's date or later
           // ->where('e.start_time','>=',date('Y-m-d H:m:d'))
            ->groupBy('e.examination_id')
            ->get()->count();


            $this->data['upcoming_task_count'] = $upcoming_task_count;


            $upcoming_task = ExaminationModel::from('adm_tran_examination as e')
            ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
            ->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id')

            ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
            ->join('courses as c','c.id','ecd.course_id');

            $upcoming_task = $upcoming_task->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
                $join->on('elps.examination_id', '=', 'aet.examination_id')
                     ->orOn('elps.course_structure_content_session_id', '=', 'aet.course_structure_content_session_id')
                     ->orOn('elps.routine_lesson_plan_session_id', '=', 'aet.routine_lesson_plan_session_id');                   
            });
            $upcoming_task = $upcoming_task->join('adm_trn_term as t', function($join){
              $join->on('t.term_id', 'c.term_id')
              ->where('t.is_active','y');
            });
            $upcoming_task = $upcoming_task->select('e.exam_type','e.exam_method','e.name','e.duration','e.pop_quiz_duration','e.result_publish_type','e.result_process_status','e.status','e.off_line_examination_paper_status','e.approver_status','e.sms_gate_data_approve_status','e.is_proctoring_exam','elps.start_time','elps.end_time','ec.configuration_name','ec.end_date')
            ->selectRaw('GROUP_CONCAT( c.title, " ;") as title')
            ->where('aet.teacher_id',Auth::User()->id)
            ->where('e.is_active','y')
            ->groupBy('e.examination_id')
            ->orderBy('ec.end_date','desc')
            ->orderBy('elps.end_time','desc')
            ->skip(0)
            ->take(3)            
            ->get();



            $this->data['upcoming_task'] = $upcoming_task;


            $this->data['upcoming_course'] = $this->data['teacher_course'];


            //$datetime_1 = '15:15:30'; 
            // $datetime_2 = '13:30:45'; 

            // $from_time = strtotime($datetime_1); 
            // $to_time = strtotime($datetime_2); 
            // $diff_minutes = round(abs($from_time - $to_time) / 60,2). " minutes";

            // dd($diff_minutes);

            //dd(date("H:i:s"));

            return view(view_teacher.'.index',$this->data);
        }
        elseif(Auth::User()->user_type == 's' || Auth::User()->is_student_view == 'y' )
        {

           
            $id = Auth::user()->id;
            $user = User::leftJoin('countries as conloc','conloc.id','users.country_id')
                ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
                ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
                ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
                ->leftJoin('adm_trn_term as t','t.term_id','ps.term_id')
                ->where('users.id',$id);
            if(Auth::User()->user_type=='s' && Auth::User()->suppot_user_type!='c')
            {
              $user = $user->where('ps.is_active','y');
              $user = $user->where('t.is_active','y');
            }  
            $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                          ->first();

                         // echo "<pre>";print_r($user);dd();

            $this->data['user_details'] = $user;


            $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
            $teacher_course = Course::join('adm_trn_term as t','t.term_id','courses.term_id')
            ->join('adm_tran_course_student as cs','cs.course_id','courses.id')
            ->leftjoin('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
            ->leftJoin('adm_tran_course_structure_content_session as course_structure_content_sessions', function ($join) {
                $join->on('course_structure_content_sessions.course_structure_id', '=', 'course_structures.course_structure_id')
                    ->whereNotNull('course_structure_content_sessions.course_content_id');
            })
            ->leftJoin('adm_tran_course_content as course_contents', 'course_contents.course_content_id', '=', 'course_structure_content_sessions.course_content_id')
            ->leftJoin('adm_tran_course_student_performance as course_student_performances', function ($join) use ($userId) {
                $join->on('course_student_performances.course_structure_content_session_id', '=', 'course_structure_content_sessions.course_structure_content_session_id')
                    ->where('cs.user_id', '=', $userId)
                    ->on('course_student_performances.student_id', '=', 'cs.user_id');
            })
            // ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
            ->leftJoin('adm_trn_course_user as cu', function($join) {
                $join->on('cu.course_id', '=', 'courses.id')
                    ->on('cu.section_id', '=', 'cs.section_id');
            })
            ->leftJoin('users as u','cu.user_id','u.id')
            ->where('courses.is_active','y')
             ->where('t.is_active','y')
            ->where('cs.user_id',$userId)
            ->groupBy('cs.course_student_id','cs.section_id');
            $teacher_course = $teacher_course->select('courses.*','cs.section_id',
                \DB::raw('(SUM(course_student_performances.performance_percentage) / COUNT(course_contents.course_content_id)) AS total_red_performance_percentage'),
                \DB::raw("group_concat(DISTINCT CONCAT(u.full_name)) as instructors")
            );
            $this->data['teacher_course'] = $teacher_course->get();
            $this->data['acive_course_count'] = count($this->data['teacher_course']);
            $this->data['today_class'] = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
            ->join('adm_tran_routine_header as rh','rh.routine_header_id','adm_tran_routine.routine_header_id')
            ->join('adm_tran_routine_header_section as rhs','rhs.routine_header_id','rh.routine_header_id')
           ->join('adm_mst_program as p','p.program_id','c.program_id')
           ->join('adm_trn_term as t','t.term_id','c.term_id')


           ->leftjoin('adm_tran_venue as atv','atv.venue_id','adm_tran_routine.location')

           ->join('adm_mst_section as se','se.section_id','rhs.section_id')
           ->join('users as u', 'u.id', 'rh.user_id')
           ->join('adm_tran_course_student as cs',function($join) use ($userId){
            $join->on('cs.course_id','adm_tran_routine.course_id')
            ->on('cs.section_id','rhs.section_id')
            ->where('cs.user_id',$userId);
          
            })

           ->leftJoin('adm_trn_student_attendence as sa',function($join) use ($userId){
            $join->on('sa.routine_id','adm_tran_routine.routine_id')
            ->where('sa.student_id',$userId);
            })


            ->select('adm_tran_routine.*','c.title','c.course_code','p.name as p_name','t.term_name as t_name','se.name as se_name','sa.attendence_type','atv.name as location')
            ->selectRaw("full_name as instructor_full_name")

            ->where('t.is_active','y')
            ->where('cs.user_id',$userId)

            ->where('rh.is_deleted','n')
            ->where('adm_tran_routine.is_active','y')

            ->where('date',date('Y-m-d'))
            ->groupBy('adm_tran_routine.routine_id')
           
            ->get()
            ->map(function($row) {
                $row->hasLessonPlan = RoutineLessonPlanSession::where('routine_id', $row->routine_id)->exists();
                return $row;
            });

            

            $upcoming_task_count = ExaminationModel::from('adm_tran_examination as e')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
            ->join('adm_tran_assign_exam_student as aet', 'aet.examination_id', 'e.examination_id')
            ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                $join->on('elps.examination_id', '=', 'aet.examination_id')

                     ->orOn('elps.course_structure_content_session_id', '=', 'aet.course_structure_content_session_id')

                     ->orOn('elps.routine_lesson_plan_session_id', '=', 'aet.routine_lesson_plan_session_id')

                     ->orOn('elps.course_survey_header_id', '=', 'aet.course_survey_header_id');

            })
 
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
            ->join('courses as c', 'c.id', 'ecd.course_id')
            ->join('adm_trn_term as t', function ($join) {
                $join->on('t.term_id', 'c.term_id')
                    ->where('t.is_active', 'y');
            })
            ->leftJoin('adm_tran_course_content as acc', 'acc.media_content', '=', 'e.examination_id')
            ->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_content_id', '=', 'acc.course_content_id')
            ->where(function ($query) {
                // Logic for `q` and `a`
                $query->where(function ($subQuery) {
                    $subQuery->whereIn('e.exam_type', ['q', 'a', 'e'])
                            ->where('cscs.is_active', 'y');
                });
                // Include `e` without additional conditions
                //->orWhere('e.exam_type', 'e');
            })
            ->whereNotNull('elps.start_time')
            ->whereNotNull('elps.end_time')
            ->where('aet.student_id', $userId)
            ->where('e.is_active', 'y')
            ->select('e.*', 'ec.configuration_name', 'ec.end_date')
            ->selectRaw('GROUP_CONCAT(c.title, " ;") as title')
            ->groupBy('e.examination_id')
            ->get()
            ->count();

            $this->data['upcoming_task_count'] = $upcoming_task_count;

            // Query for Upcoming Tasks
            $upcoming_task = ExaminationModel::from('adm_tran_examination as e')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
            ->join('adm_tran_assign_exam_student as aet', 'aet.examination_id', 'e.examination_id')
            ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                $join->on('elps.examination_id', '=', 'aet.examination_id')

                     ->orOn('elps.course_structure_content_session_id', '=', 'aet.course_structure_content_session_id')

                     ->orOn('elps.routine_lesson_plan_session_id', '=', 'aet.routine_lesson_plan_session_id')

                     ->orOn('elps.course_survey_header_id', '=', 'aet.course_survey_header_id');

            })
 
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
            ->join('courses as c', 'c.id', 'ecd.course_id')
            ->join('adm_trn_term as t', function ($join) {
                $join->on('t.term_id', 'c.term_id')
                    ->where('t.is_active', 'y');
            })
            ->leftJoin('adm_tran_course_content as acc', 'acc.media_content', '=', 'e.examination_id')
            ->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_content_id', '=', 'acc.course_content_id')
            ->where(function ($query) {
                // Logic for `q` and `a`
                $query->where(function ($subQuery) {
                    $subQuery->whereIn('e.exam_type', ['q', 'a'])
                            ->where('cscs.is_active', 'y');
                })
                // Include `e` without additional conditions
                ->orWhere('e.exam_type', 'e');
            })
            ->whereNotNull('elps.start_time')
            ->whereNotNull('elps.end_time')
            ->where('aet.student_id', $userId)
            ->where('e.is_active', 'y')
            // ->select('e.*', 'ec.configuration_name', 'ec.end_date')
            ->select(
                'e.examination_id', 
                'e.name', 
                'e.exam_type', 
                'e.exam_method',
                'e.duration', 
                'e.instruction', 
                'e.result_publish_type',
                'e.status',
                'ec.configuration_name', 
                'ec.end_date',
                'elps.start_time', 
                
                'elps.end_time AS end_at' 
            )
            ->selectRaw('GROUP_CONCAT(c.title, " ;") as title')
            ->groupBy('e.examination_id')

            
            ->orderBy('elps.end_time','desc')

            ->orderBy('e.examination_id','DESC')

            ->skip(0)
            ->take(3)
            ->get();


            $this->data['upcoming_task'] = $upcoming_task;

            $teacher_course = Course::join('adm_trn_term as t','t.term_id','courses.term_id')
            ->join('adm_tran_course_student as cs','cs.course_id','courses.id')
          
          
            ->leftJoin('adm_trn_course_user as cu', function($join) {
                $join->on('cu.course_id', '=', 'courses.id')
                    ->on('cu.section_id', '=', 'cs.section_id');
            })
            ->leftJoin('users as u','cu.user_id','u.id')
            ->where('courses.is_active','y')
             ->where('t.is_active','y')
            ->where('cs.user_id',$userId)
            ->groupBy('cs.course_student_id','cs.section_id');
            $teacher_course = $teacher_course->select('courses.*','cs.section_id',
        
                \DB::raw("group_concat(DISTINCT CONCAT(u.full_name)) as instructors")
            );
         
            $clientSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
                ->where('is_active','y')
                ->first();

            $studentCardDisplayUptoMonth = $clientSetting->student_card_display_upto_month ?? null;
            $this->data['upcoming_course'] = array();
            $upcoming_course = $teacher_course->get();
            // foreach($upcoming_course as $key=>$value)
            // {
            //     $per_formance = DB::select('call test_student_course_performance_course_id('.$value->id.','.Auth::User()->id.')');
            //     $value->total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;

            //    $this->data['upcoming_course'][] = $value; 
            // }
            foreach($upcoming_course as $key=>$value)
            {
                $per_formance = DB::select('call test_student_course_performance_course_id('.$value->id.','.$userId.')');
                $value->total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage ?? 0;

                $courseInfo = DB::table('adm_mst_courses as mc')
                    ->leftJoin('adm_tran_course_user_due_date as cdd', function ($join) use ($value, $userId) {
                        $join->on('cdd.mst_course_id', '=', 'mc.mst_courses_id')
                            ->where('cdd.course_id', '=', $value->id)
                            ->where('cdd.student_id', '=', $userId)
                            ->where('cdd.is_active', '=', 'y');
                    })
                    ->where('mc.mst_courses_id', $value->mst_courses_id)
                    ->select(
                        'mc.course_duration',
                        'mc.course_display_order',
                        'cdd.course_due_date'
                    )
                    ->first();

                $value->course_info = $courseInfo;
                $value->resume_url = $this->getResumeUrl($value->id, $userId);

                /*
                * Course Reactivation visibility logic:
                * If student_card_display_upto_month = 3,
                * show all cards whose due date is less than or equal to today + 3 months.
                * This includes old/past due dates also.
                */
                if (!empty($studentCardDisplayUptoMonth)) {

                    if (empty($courseInfo) || empty($courseInfo->course_due_date)) {
                        continue;
                    }

                    $maxDueDate = \Carbon\Carbon::today()->addMonths((int) $studentCardDisplayUptoMonth);
                    $courseDueDate = \Carbon\Carbon::parse($courseInfo->course_due_date);

                    if ($courseDueDate->gt($maxDueDate)) {
                        continue;
                    }
                }

                $this->data['upcoming_course'][] = $value;
            }

            

            //dd( $this->data['upcoming_course'] );
            //dd($this->data['upcoming_course']);



            $attendance = DB::select("


                SELECT
                t1.title
                ,t1.course_code
                ,t1.id
                ,t1.attendence_type
                ,count(t1.date) as total_class
                ,sum(t1.prasent) as prasent
                ,sum(t1.absent) as absent
                ,sum(t1.no_mark) as no_mark

                FROM
                (

                SELECT
                r.routine_id
                ,c.title
                ,c.course_code
                ,c.id
                ,sa.attendence_type
                ,IF(COALESCE(sa.attendence_type) = 1,1,0) prasent
                ,IF(COALESCE(sa.attendence_type) = 0,1,0) absent
                ,IF(sa.attendence_type,0,1) no_mark
                ,r.date
                FROM
                `adm_tran_routine` as r
                JOIN adm_tran_routine_header AS rh
                    ON rh.routine_header_id = r.routine_header_id
                JOIN adm_tran_routine_header_section AS rhs
                    ON rh.routine_header_id = rhs.routine_header_id
                JOIN courses as c on c.id=rh.course_id
                JOIN adm_trn_term as t on t.term_id = c.term_id
                JOIN adm_tran_course_student as cs on cs.course_id = c.id and cs.section_id = rhs.section_id and cs.user_id = ".$userId." 
                JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id
                and sa.student_id = ".$userId."
                WHERE
                NOW() >= r.`date` and t.is_active = 'y') as t1");

                if($attendance[0]->total_class != 0) { 
                $this->data['attendance'] = round($attendance[0]->prasent * 100/$attendance[0]->total_class,2);
                } else {
                    $this->data['attendance'] = 0;
                }
               
                $this->data['certificates'] = StudentCertification::from('adm_mst_ind_student_certification as isc')
                    ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
                    ->join('courses as c', 'c.id', '=', 'cs.course_id')
                    ->join('adm_tran_marksheet_course_student as mcs', function($join) {
                        $join->on('mcs.mst_course_id', '=', 'c.mst_courses_id')
                            ->on('mcs.student_id', '=', 'cs.user_id');
                    })
                    ->where('isc.is_publish', 'y')
                    ->where('isc.client_id', Auth::user()->client_id)
                    ->where('cs.user_id', Auth::user()->id)
                    ->select(
                        'isc.ind_student_certification_id',
                        'cs.course_id'
                    )
                    ->get();

                $this->data['published_certificates_map'] = $this->data['certificates']
                    ->pluck('ind_student_certification_id', 'course_id')
                    ->toArray();

                $this->data['course_certificate_map'] = StudentCertification::from('adm_mst_ind_course_student_certification as isc')
                    ->where('isc.is_publish', 'y')
                    ->where('isc.client_id', Auth::user()->client_id)
                    ->where('isc.student_id', Auth::user()->id)
                    ->select(
                        'isc.course_id',
                        'isc.view_url',
                        'isc.download_url',
                        'isc.publish_date'
                    )
                    ->get()
                    ->keyBy('course_id')
                    ->toArray();

                // $clientSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
                //     ->where('is_active','y')
                //     ->first();
                // $studentCardDisplayUptoMonth = $clientSetting->student_card_display_upto_month ?? null;

                $this->data['student_course_card_layout'] = 
                    $clientSetting->student_course_card_layout ?? 'list';
                // dd($this->data['student_course_card_layout']);

                $this->data['student_course_show_image'] =
                    $clientSetting->student_course_show_image ?? 'y';

                $this->data['student_course_filter_enable'] =
                    $clientSetting->student_course_filter_enable ?? 'y';
                
                $this->data['student_course_display_border'] =
                    $clientSetting->student_course_display_border ?? 'y';

                $this->data['student_course_border_color_logic'] =
                    $clientSetting->student_course_border_color_logic ?? 'progress';

                $this->data['student_course_arrangement_logic'] =
                    $clientSetting->student_course_arrangement_logic ?? 'no_order';

                $this->data['student_course_button_color_enable'] =
                    $clientSetting->student_course_button_color_enable ?? 'n';

                $this->data['student_course_button_color_logic'] =
                    $clientSetting->student_course_button_color_logic ?? 'no_color';

            $this->data['title'] = __('adminstaticword.Dashboard');
            return view(view_student.'.index',$this->data);
        }
        else
        {



            switch (true) {

            case permissionCheck(['pi_square_client_dashboard']):


                if($city_id==null && $state_id==null && $country_id==null)
                {
                    $countryStruct = AcademicStructModel::where('client_id', Auth::user()->client_id)
                        ->where('academic_type_id', 9)
                        ->orderBy('name','asc')
                        ->first();
                    // dd($countryStruct);
                    if ($countryStruct) {
                        // dd("in if");
                        $country_id = $countryStruct->academic_struct_id;
                    } else {
                        // dd("in else");
                        $country_id = null;
                    }
                }
            
                
                if($city_id)
                {
                    if($state_id==null)
                    {
                        $state_id = AcademicStructModel::where('academic_struct_id',$city_id)->first()->parent_academic_struct_id;
                    } 
                    
                    if($country_id==null)
                    {
                        $country_id =AcademicStructModel::where('academic_struct_id',$state_id)->first()->parent_academic_struct_id;

                    }
                }

                if($state_id)
                {
                
                    if($country_id==null)
                    {
                        $country_id =AcademicStructModel::where('academic_struct_id',$state_id)->first()->parent_academic_struct_id;

                    }
                    if($city_id==null)
                    {
                        $city_id = AcademicStructModel::where('parent_academic_struct_id',$state_id)->first()->academic_struct_id;
                    }
                }

                if($country_id)
                {
                
                    if($state_id==null)
                    {
                        $state_id = AcademicStructModel::where('parent_academic_struct_id',$country_id)->first()->academic_struct_id;
                    }
                    if($city_id==null)
                    {
                        $city_id = AcademicStructModel::where('parent_academic_struct_id',$state_id)->first()->academic_struct_id;
                    }
                }

                $this->data['report_count'] = User::getReportUserCount($city_id,$state_id,$country_id,$term_id);

                //dd($this->data['report_count']);

                $this->data['city_id_param'] = $city_id;


                $this->data['state_id_param'] = $state_id;
                $this->data['country_id_param'] = $country_id;

                $this->data['title'] = "Dashboard";    
                $this->data['terms'] = Terms::getActiveTermsWithActiveCourses();

                $this->data['certificate_issued'] = StudentCertification::join('adm_tran_course_student as cs','cs.course_student_id','adm_mst_ind_student_certification.course_student_id')
                ->join('courses as c','c.id','cs.course_id')
                ->where('c.term_id',$term_id)->where('is_publish','y')->count();

                // dd($this->data['certificate_issued']);

                $this->data['last_week_certificate_issued'] = StudentCertification::join('adm_tran_course_student as cs','cs.course_student_id','adm_mst_ind_student_certification.course_student_id')
                    ->join('courses as c','c.id','cs.course_id')
                    ->where('c.term_id',$term_id)
                    ->where('is_publish','y')
                    ->whereBetween(DB::raw('DATE(adm_mst_ind_student_certification.publish_date)'), [
                        DB::raw('DATE_SUB(CURDATE(), INTERVAL 7 DAY)'), 
                        DB::raw('CURDATE()')
                    ])
                    ->count();
                // dd($this->data['last_week_certificate_issued']);

                


                $this->data['last_week_attendance'] =  DB::table('adm_trn_student_attendence as sa')
                ->join('adm_tran_routine as r', 'r.routine_id', '=', 'sa.routine_id')
                ->join('courses as c', 'c.id', '=', 'r.course_id')
                ->selectRaw('
                COUNT(sa.student_attendence_id) AS num_student,
                COUNT(IF(sa.attendence_type = "1", 1, NULL)) AS num_prasent_student,
                COUNT(IF(sa.attendence_type = "0", 1, NULL)) AS num_absent_student,
                (COUNT(IF(sa.attendence_type = "1", 1, NULL)) * 100 / COUNT(sa.student_attendence_id)) AS percentage_of_present
                ')
                ->where('c.term_id', $term_id)
                ->whereBetween('r.date', [DB::raw('DATE_SUB(CURDATE(), INTERVAL 7 DAY)'), DB::raw('CURDATE()')])
                ->first();

                // dd($this->data['last_week_attendance']);

                $this->data['last_2week_attendance'] =  DB::table('adm_trn_student_attendence as sa')
                ->join('adm_tran_routine as r', 'r.routine_id', '=', 'sa.routine_id')
                ->join('courses as c', 'c.id', '=', 'r.course_id')
                ->selectRaw('
                COUNT(sa.student_attendence_id) AS num_student,
                COUNT(IF(sa.attendence_type = "1", 1, NULL)) AS num_prasent_student,
                COUNT(IF(sa.attendence_type = "0", 1, NULL)) AS num_absent_student,
                (COUNT(IF(sa.attendence_type = "1", 1, NULL)) * 100 / COUNT(sa.student_attendence_id)) AS percentage_of_present
                ')
                ->where('c.term_id', $term_id)
                ->whereBetween('r.date', [DB::raw('DATE_SUB(CURDATE(), INTERVAL 15 DAY)'), DB::raw('DATE_SUB(CURDATE(), INTERVAL 7 DAY)')])
                ->first();

                // dd($term_id);
                $this->data['lest_term_details'] = Terms::where('client_id', Auth::user()->client_id)->where('term_id', $term_id)->orderBy('ordering_key', 'DESC')->first() ?? Terms::getActiveTerms();
                // dd($this->data['lest_term_details']);



                $this->data['course_completion'] = DB::select("
                    SELECT
                    t3.course_id,
                    SUM(t3.num_taken_class) AS total_taken_class,
                    SUM(
                    t3.section_wise_coursecomputaion
                    ) AS total_section_wise_coursecomputaion,
                    SUM(
                    t3.section_wise_coursecomputaion
                    ) / if(COUNT(t3.section_id)>0,COUNT(t3.section_id),100000) AS total_conducted_percentage
                    FROM
                    (
                    SELECT
                    t1.course_id,
                    t1.section_id,
                    t2.routine_id,
                    t2.routine_header_id,
                    t2.section_id AS routine_section,
                    COUNT(DISTINCT sa.routine_id) AS num_taken_class,
                    IF(
                    COUNT(DISTINCT sa.routine_id) * 2.5 > 99,
                    100,
                    COUNT(DISTINCT sa.routine_id) * 2.5
                    ) AS section_wise_coursecomputaion,
                    COUNT(
                    IF(sa.attendence_type = '0', 1, NULL)
                    ) AS num_absent_student,
                    COUNT(
                    IF(sa.attendence_type = '1', 1, NULL)
                    ) AS num_pransent_student,
                    COUNT(sa.student_attendence_id) AS num_student
                    FROM
                    (
                    SELECT
                    c.id AS course_id,
                    cu.section_id
                    FROM
                    `courses` AS c
                    JOIN adm_trn_course_user AS cu
                    ON
                    c.id = cu.course_id
                    JOIN adm_mst_section AS s
                    ON
                    s.section_id = cu.section_id
                    WHERE
                    c.term_id = ".$term_id."
                    GROUP BY
                    c.id,
                    cu.section_id
                    ) AS t1
                    LEFT JOIN(
                    SELECT
                    r.routine_id,
                    r.course_id,
                    rhs.routine_header_id,
                    rhs.section_id
                    FROM
                    adm_tran_routine AS r
                    LEFT JOIN adm_tran_routine_header_section AS rhs
                    ON
                    rhs.routine_header_id = r.routine_header_id
                    ) AS t2
                    ON
                    t2.course_id = t1.course_id AND t2.section_id = t1.section_id
                    LEFT JOIN adm_tran_course_student AS cs
                    ON
                    cs.course_id = t2.course_id AND cs.section_id = t2.section_id
                    LEFT JOIN adm_trn_student_attendence AS sa
                    ON
                    sa.student_id = cs.user_id AND t2.routine_id = sa.routine_id
                    GROUP BY
                    t1.course_id,
                    t1.section_id
                    ) AS t3;
                    ");



                $this->data['last_week_course_completion'] = DB::select("

                        SELECT
                    t3.course_id,
                    SUM(t3.num_taken_class) AS total_taken_class,
                    SUM(
                    t3.section_wise_coursecomputaion
                    ) AS total_section_wise_coursecomputaion,
                    SUM(
                    t3.section_wise_coursecomputaion
                    ) / if(COUNT(t3.section_id)>0,COUNT(t3.section_id),100000) AS total_conducted_percentage
                    FROM
                    (
                    SELECT
                    t1.course_id,
                    t1.section_id,
                    t2.routine_id,
                    t2.routine_header_id,
                    t2.section_id AS routine_section,
                    COUNT(DISTINCT sa.routine_id) AS num_taken_class,
                    IF(
                    COUNT(DISTINCT sa.routine_id) * 2.5 > 99,
                    100,
                    COUNT(DISTINCT sa.routine_id) * 2.5
                    ) AS section_wise_coursecomputaion,
                    COUNT(
                    IF(sa.attendence_type = '0', 1, NULL)
                    ) AS num_absent_student,
                    COUNT(
                    IF(sa.attendence_type = '1', 1, NULL)
                    ) AS num_pransent_student,
                    COUNT(sa.student_attendence_id) AS num_student
                    FROM
                    (
                    SELECT
                    c.id AS course_id,
                    cu.section_id
                    FROM
                    `courses` AS c
                    JOIN adm_trn_course_user AS cu
                    ON
                    c.id = cu.course_id
                    JOIN adm_mst_section AS s
                    ON
                    s.section_id = cu.section_id
                    WHERE
                    c.term_id = ".$term_id."
                    GROUP BY
                    c.id,
                    cu.section_id
                    ) AS t1
                    LEFT JOIN(
                    SELECT
                    r.routine_id,
                    r.course_id,
                    rhs.routine_header_id,
                    rhs.section_id
                    FROM
                    adm_tran_routine AS r
                    LEFT JOIN adm_tran_routine_header_section AS rhs
                    ON
                    rhs.routine_header_id = r.routine_header_id
                    where r.date BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE()
                    ) AS t2
                    ON
                    t2.course_id = t1.course_id AND t2.section_id = t1.section_id
                    LEFT JOIN adm_tran_course_student AS cs
                    ON
                    cs.course_id = t2.course_id AND cs.section_id = t2.section_id
                    LEFT JOIN adm_trn_student_attendence AS sa
                    ON
                    sa.student_id = cs.user_id AND t2.routine_id = sa.routine_id
                    GROUP BY
                    t1.course_id,
                    t1.section_id
                    ) AS t3;

                        ");
                
                $attendancePercent = (int)$this->data['last_week_attendance']->percentage_of_present;
                $courseCompletionPercent = round($this->data['course_completion'][0]->total_conducted_percentage);

                $chartData = array(
                  'attendancePercent' => $attendancePercent,
                  'courseCompletionPercent' => $courseCompletionPercent,
                );
                $this->data['chartData'] = json_encode($chartData);
                $this->data['term_id'] = $term_id;
                // dd($this->data['term_id'] = $term_id);
                return view(theme_admin.'.pi_square_dashboard.pi_square_dashboard', $this->data);

                


            break;

            case permissionCheck(['pi_square_admin_dashboard']):

                $academic_struct_id=Auth::user()->last_login_auth_struct;
                    

                $struct = AcademicStructModel::find($academic_struct_id);

                if ($struct) {
                    $this->data['title'] = $struct->name;

                    // Call method from User model

                    $institute_data = User::getInstituteUserCount($academic_struct_id);

               

                    // Format the data to match your blade template expectations
                    $this->data['report_count'] = [
                        'institute' => [
                            'info' => $struct,
                            'count' => $institute_data
                        ]
                    ];

                    $this->data['academic_struct_id'] = $academic_struct_id;
                }
      

                return view(view_admin.'.reports.user_structure_count', $this->data);


            break;

            default:

                $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
                $this->data['student'] = count(User::getStudent(Auth::User()->client_id,$parentChildAccount));
                $this->data['teachers'] = count(User::getTeacher(Auth::User()->client_id, $parentChildAccount));
                $this->data['employee'] = count(User::getEmployee(Auth::User()->client_id, $parentChildAccount));
                
               
                $this->data['cto'] = count(User::getCTO(Auth::User()->client_id));
                $this->data['admin'] = count(User::getStaff(Auth::User()->client_id));
                $this->data['active_programmes'] = count(UniversityProgramModel::getClientProgram($parentChildAccount));
                $this->data['active_courses'] = count(Course::getClientCourseDashboard());
                $this->data['active_terms'] = Terms::getClientTermsCount();
                $this->data['active_examination'] = ExaminationModel::getClientExaminationCount(Auth::User()->client_id);
                $this->data['new_active_terms'] = Terms::where('is_admission','y')->first();
              
                $announcement_list =  AnnouncementModel::join('users as u','u.id','adm_tran_announcements.created_by')
                ->leftJoin('adm_mst_section as s','s.section_id','adm_tran_announcements.section_id')
                ->leftJoin('courses as c','c.id','adm_tran_announcements.course_id')
                ->leftJoin('adm_mst_university_program_course as upc','upc.mst_courses_id','c.mst_courses_id')
                ->leftJoin('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->leftJoin('adm_mst_program as p','p.program_id','adm_tran_announcements.program_id')
                ->where('adm_tran_announcements.client_id', Auth::User()->client_id);

                if(!empty($parentChildAccount)){
                $announcement_list = $announcement_list->where(function($con) use($parentChildAccount){
                    $con->whereIn('adm_tran_announcements.academic_struct_id',$parentChildAccount)->orWhereNull('adm_tran_announcements.academic_struct_id');
                    });
                }

                $announcement_list = $announcement_list
                ->select(
                        'adm_tran_announcements.*',
                        's.name as section_name',
                        DB::raw("CONCAT(c.title, ' (', c.course_code, ')') AS c_title"),
                        'up.name as p_name',
                        'adm_tran_announcements.is_active'
                    )

                ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by")
                ->orderBy('adm_tran_announcements.publish_on', 'desc')
                ->limit(10)
                ->get();

                $this->data['announcement_list'] = $announcement_list;            

                $subQuery = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id');
                if(!empty($parentChildAccount))
                {
                $subQuery = $subQuery->whereIn('up.academic_struct_id',$parentChildAccount);
                }
                $subQuery = $subQuery->where('adm_tran_routine.client_id', Auth::User()->client_id)
                ->whereDate('adm_tran_routine.date', date('Y-m-d'))
                ->groupBy('c.id', 'adm_tran_routine.routine_id')
                ->select('c.id', 'adm_tran_routine.routine_id');
                $query = RoutineModel::join('courses as c', 'c.id', '=', 'adm_tran_routine.course_id')
                ->joinSub($subQuery, 't1', function ($join) {
                $join->on('t1.id', '=', 'c.id')
                ->on('t1.routine_id', '=', 'adm_tran_routine.routine_id');
                })
                ->join('users as u', 'u.id', '=', 'adm_tran_routine.user_id')
                ->where('adm_tran_routine.client_id', Auth::User()->client_id)
                ->whereDate('adm_tran_routine.date', date('Y-m-d'))
                ->groupBy('adm_tran_routine.user_id', 'u.fname', 'u.lname', 'u.user_img')
                ->select(
                DB::raw('COUNT(adm_tran_routine.user_id) AS total_class'),
                'adm_tran_routine.user_id',
                DB::raw('CONCAT(u.fname, " ", u.lname) AS full_name'),
                'u.user_img'
                )
                ->get();
                $this->data['today_list'] = $query;
                $this->data['chart_date'] = [];

                $today = \Carbon\Carbon::today();

                $coursesDueSummary = DB::table('adm_mst_courses')
                    ->where('course_due_date', '!=', null)
                    ->where('client_id', '=', Auth::User()->client_id)
                    ->whereNotNull('course_due_date')
                    ->select(
                        DB::raw("SUM(CASE WHEN course_due_date <= '{$today->copy()->addDays(30)->format('Y-m-d')}' AND course_due_date >= '{$today->format('Y-m-d')}' THEN 1 ELSE 0 END) as due_in_30_days"),
                        DB::raw("SUM(CASE WHEN course_due_date <= '{$today->copy()->addMonths(6)->format('Y-m-d')}' AND course_due_date >= '{$today->format('Y-m-d')}' THEN 1 ELSE 0 END) as due_in_6_months"),
                        DB::raw("SUM(CASE WHEN course_due_date <= '{$today->copy()->addYear()->format('Y-m-d')}' AND course_due_date >= '{$today->format('Y-m-d')}' THEN 1 ELSE 0 END) as due_in_1_year")
                    )
                    ->first();

                $this->data['due_in_30_days']  = $coursesDueSummary->due_in_30_days  ?? 0;
                $this->data['due_in_6_months'] = $coursesDueSummary->due_in_6_months ?? 0;
                $this->data['due_in_1_year']   = $coursesDueSummary->due_in_1_year   ?? 0;

                $totalStudents = DB::table('adm_tran_course_student as cs')
                    ->join('courses as c', 'c.id', 'cs.course_id')
                    ->join('adm_trn_term as t', 't.term_id', 'c.term_id')
                    ->where('c.is_active', 'y')
                    ->where('t.is_active', 'y')
                    ->where('c.client_id', Auth::user()->client_id)
                    ->distinct()
                    ->count('cs.user_id');

                $studentsWithIncomplete = DB::table(function($query) {
                    $query->from('adm_tran_course_student as cs')
                        ->join('courses as c', 'c.id', 'cs.course_id')
                        ->join('adm_trn_term as t', 't.term_id', 'c.term_id')
                        ->leftJoin('adm_tran_course_student_performance as csp', function($join) {
                            $join->on('csp.student_id', '=', 'cs.user_id')
                                ->on('csp.course_id', '=', 'cs.course_id');
                        })
                        ->where('c.is_active', 'y')
                        ->where('t.is_active', 'y')
                        ->where('c.client_id', Auth::user()->client_id)
                        ->groupBy('cs.user_id')
                        ->havingRaw('ROUND(SUM(csp.performance_percentage) / NULLIF(COUNT(csp.course_structure_content_session_id), 0)) < 100')
                        ->select('cs.user_id');
                }, 'incomplete')
                ->count();

                $this->data['students_completed_all_courses'] = $totalStudents - $studentsWithIncomplete;
            
                return view(theme_admin.'.index',$this->data);


            break;


            }
            
        }

    }

    public function student_engagement(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $categories = array();
        $series = array();
        $sl = 0;
        $end_date_1 = Carbon::createFromFormat('Y-m-d', $end_date)->addDays(1)->format('Y-m-d');
        // while($start_date != $end_date_1)
        // {
        //     $categories[] = Carbon::createFromFormat('Y-m-d',$start_date)->format('d/m');
        //     $series[] = RoutineModel::join('adm_trn_student_attendence as sa','sa.routine_id','adm_tran_routine.routine_id')
        //                             ->where('adm_tran_routine.date',$start_date)
        //                             ->where('sa.attendence_type','1')
        //                             ->where('sa.client_id',Auth::User()->client_id)->count();
        //     $start_date = Carbon::createFromFormat('Y-m-d', $start_date)->addDays(1)->format('Y-m-d');
        // }
        while($start_date != $end_date_1)
        {
            $categories[] = Carbon::createFromFormat('Y-m-d',$start_date)->format('d/m');
            $series[] = ActivityLog::join('users as u',function($join){
                            $join->on('u.id','=','activity_log.created_by')
                              ->where('u.user_type','s')
                              ->where('u.client_id',Auth::User()->client_id);
                          })
                          ->whereDate('activity_log.created_at',$start_date)
                          ->where('activity_log.action_taken','site_visit')
                          ->count();
            $start_date = Carbon::createFromFormat('Y-m-d', $start_date)->addDays(1)->format('Y-m-d');
        }
        $this->data['lineChart'] = array(
            'series' => $series,
            'categories' => $categories
        );
        return response()->json($this->data);
    }

    public function changedomain(Request $request)
    {

        $request->validate([
            'domain' => 'required'
        ]);

        $code = (file_exists(public_path().'/code.txt') &&  @file_get_contents(public_path().'/code.txt') != null) ? @file_get_contents(public_path().'/code.txt') : 0;
        if($code == NULL || $code == 0){
            return back()->withInput()->withErrors(['domain' => 'Purchase code not found please contact support !']);
        }

        $d = $request->domain;
        $domain = str_replace("www.", "", $d);  
        $domain = str_replace("http://", "", $domain);  
        $domain = str_replace("https://", "", $domain);  
        $alldata = ['app_id' => "25613271", 'ip' => $request->ip(), 'domain' => $domain , 'code' => $code];
        $data = $this->make_request($alldata);

        if ($data['status'] == 1)
        {
            $put = 1;
            file_put_contents(public_path().'/config.txt', $put);

            Session::flash('success', 'Domain permission changed successfully !');

            return redirect('/');
        }
        elseif ($data['msg'] == 'Already Register')
        {   
            return back()->withInput()->withErrors(['domain' => 'User is already registered !']);
        }
        else
        {
            return back()->withInput()->withErrors(['domain' => $data['msg']]);
        }

    }

    public function make_request($alldata)
    {
            return array(
                'msg' => 'Valid key!',
                'status' => '1'
            );
    }

    private function getResumeUrl($courseId, $userId)
    {
        $lastSession = DB::table('adm_tran_course_student_performance as p')
            ->join(
                'adm_tran_course_structure_content_session as s',
                'p.course_structure_content_session_id',
                '=',
                's.course_structure_content_session_id'
            )
            ->where('p.course_id', $courseId)
            ->where('p.student_id', $userId)
            ->whereNotNull('p.course_structure_content_session_id')
            ->orderByRaw('COALESCE(p.updated_at, p.created_at) DESC')
            ->orderByDesc('p.course_student_performance_id')
            ->select('p.course_structure_content_session_id')
            ->first();

        if ($lastSession && $lastSession->course_structure_content_session_id) {
            return route('student.course.view_content', [
                'id' => $courseId,
                'content_session_id' => $lastSession->course_structure_content_session_id,
            ]);
        }

        return route('student.course.content', $courseId);
    }
}
