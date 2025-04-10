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
use App\Models\ActivityLog;
use App\Models\RoutineLessonPlanSession;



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

   
    public function index()
    {


        //permissionCheck(['user_management']);

        $user = Auth::user();


        if(Auth::user()->forcefully_logout == 'y')
        {
            return redirect()->route('logout');
        }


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
            ->select('adm_tran_routine.*','c.title','p.name as p_name','t.term_name as t_name',DB::raw('GROUP_CONCAT( DISTINCT se.name) as se_name'),'sa.student_attendence_id','atv.name as location')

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


            $upcoming_task_count = DB::table('adm_tran_examination as e')
            ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
            ->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id')
            ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
            ->join('courses as c','c.id','ecd.course_id');


            $upcoming_task_count = $upcoming_task_count->join('adm_trn_term as t', function($join){
              $join->on('t.term_id', 'c.term_id')
              ->where('t.is_active','y');
            });


            $upcoming_task_count = $upcoming_task_count->select('e.*','ec.configuration_name','ec.end_date')
            ->selectRaw('GROUP_CONCAT( c.title, " ;") as title')
            ->where('aet.teacher_id',Auth::User()->id)
            ->where('e.is_active','y')
            //->whereDate('e.start_time', '=', now()->format('Y-m-d')) // Filter for today's date or later
           // ->where('e.start_time','>=',date('Y-m-d H:m:d'))
            ->groupBy('e.examination_id')
            ->get()->count();


            $this->data['upcoming_task_count'] = $upcoming_task_count;


            $upcoming_task = DB::table('adm_tran_examination as e')
            ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
            ->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id')
            ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
            ->join('courses as c','c.id','ecd.course_id');


            $upcoming_task = $upcoming_task->join('adm_trn_term as t', function($join){
              $join->on('t.term_id', 'c.term_id')
              ->where('t.is_active','y');
            });


            $upcoming_task = $upcoming_task->select('e.*','ec.configuration_name','ec.end_date')
            ->selectRaw('GROUP_CONCAT( c.title, " ;") as title')
            ->where('aet.teacher_id',Auth::User()->id)
            ->where('e.is_active','y')
           // ->whereDate('e.start_time', '=', now()->format('Y-m-d')) // Filter for today's date or later
           // ->where('e.start_time','>=',date('Y-m-d H:m:d'))
            ->groupBy('e.examination_id')
            ->orderBy('e.examination_id','DESC')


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
            ->join('adm_tran_course_structure as course_structures', 'course_structures.course_id', '=', 'courses.id')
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


            ->select('adm_tran_routine.*','c.title','p.name as p_name','t.term_name as t_name','se.name as se_name','sa.attendence_type','atv.name as location')
            ->selectRaw("full_name as instructor_full_name")

            ->where('t.is_active','y')
            ->where('cs.user_id',$userId)

            ->where('rh.is_deleted','n')

            ->where('date',date('Y-m-d'))
            ->groupBy('adm_tran_routine.routine_id')
           
            ->get();

            //dd(321);
            //echo $this->data['today_class'];dd();
            //dd($this->data['today_class']->toArray());






        //     $upcoming_task_count = DB::table('adm_tran_examination as e')
        //     ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
        //     ->join('adm_tran_assign_exam_student as aet','aet.examination_id','e.examination_id')
        //     ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
        //     ->join('courses as c','c.id','ecd.course_id');

        //     $upcoming_task_count = $upcoming_task_count->join('adm_trn_term as t', function($join){
        //       $join->on('t.term_id', 'c.term_id')
        //       ->where('t.is_active','y');
        //     });

        //     $upcoming_task_count = $upcoming_task_count->select('e.*','ec.configuration_name','ec.end_date')
        //     ->selectRaw('GROUP_CONCAT( c.title, " ;") as title')
        //     ->where('aet.student_id',$userId)
        //     ->where('e.is_active','y')
        //  //   ->whereDate('e.start_time', '=', now()->format('Y-m-d')) // Filter for today's date or later
        //     //->where('e.start_time','>=',date('Y-m-d H:m:d'))
        //     ->groupBy('e.examination_id')
        
        //     ->get()->count();

        //     $this->data['upcoming_task_count'] = $upcoming_task_count;

        //     $upcoming_task = DB::table('adm_tran_examination as e')
        //     ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
        //     ->join('adm_tran_assign_exam_student as aet','aet.examination_id','e.examination_id')
        //     ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
        //     ->join('courses as c','c.id','ecd.course_id');


        //     $upcoming_task = $upcoming_task->join('adm_trn_term as t', function($join){
        //       $join->on('t.term_id', 'c.term_id')
        //       ->where('t.is_active','y');
        //     });

        //     $upcoming_task = $upcoming_task->select('e.*','ec.configuration_name','ec.end_date')
        //     ->selectRaw('GROUP_CONCAT( c.title, " ;") as title')
        //     ->where('aet.student_id',$userId)
        //     ->where('e.is_active','y')
        //  //   ->whereDate('e.start_time', '=', now()->format('Y-m-d')) // Filter for today's date or later
        //    // ->where('e.start_time','>=',date('Y-m-d H:m:d'))
        //     ->groupBy('e.examination_id')
        //     ->orderBy('e.examination_id','DESC')

        //     ->skip(0)
        //     ->take(3)
            
        //     ->get();

//         $upcoming_task_count = DB::table('adm_tran_examination as e')
//     ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
//     ->join('adm_tran_assign_exam_student as aet', 'aet.examination_id', 'e.examination_id')
//     ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
//     ->join('courses as c', 'c.id', 'ecd.course_id')
//     ->join('adm_trn_term as t', function($join) {
//         $join->on('t.term_id', 'c.term_id')
//              ->where('t.is_active', 'y');
//     })
//     ->leftJoin('adm_tran_course_content as acc', 'acc.media_content', '=', 'e.examination_id')
//     ->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_content_id', '=', 'acc.course_content_id')
//     ->where(function ($query) {
//         $query->where(function ($subQuery) {
//             $subQuery->where('e.exam_type', 'q')
//                      ->orWhere('e.exam_type', 'a')
//                      ->where('cscs.is_active', 'y');
//         })
//         ->orWhere('e.exam_type', 'e'); 
//     })
//     ->whereNotNull('e.start_time')
//     ->whereNotNull('e.end_at')
//     ->select('e.*', 'ec.configuration_name', 'ec.end_date')
//     ->selectRaw('GROUP_CONCAT(c.title, " ;") as title')
//     ->where('aet.student_id', $userId)
//     ->where('e.is_active', 'y')
//     ->groupBy('e.examination_id')
//     ->get()
//     ->count();

// $this->data['upcoming_task_count'] = $upcoming_task_count;

// $upcoming_task = DB::table('adm_tran_examination as e')
//     ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
//     ->join('adm_tran_assign_exam_student as aet', 'aet.examination_id', 'e.examination_id')
//     ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
//     ->join('courses as c', 'c.id', 'ecd.course_id')
//     ->join('adm_trn_term as t', function($join) {
//         $join->on('t.term_id', 'c.term_id')
//              ->where('t.is_active', 'y');
//     })
//     ->leftJoin('adm_tran_course_content as acc', 'acc.media_content', '=', 'e.examination_id')
//     ->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_content_id', '=', 'acc.course_content_id')
//     ->where(function ($query) {
//         $query->where(function ($subQuery) {
//             $subQuery->where('e.exam_type', 'q')
//                      ->orWhere('e.exam_type', 'a')
//                      ->where('cscs.is_active', 'y');
//         })
//         ->orWhere('e.exam_type', 'e'); 
//     })
//     ->whereNotNull('ec.publish_date')
//     ->whereNotNull('ec.end_date')
//     ->select('e.*', 'ec.configuration_name', 'ec.end_date')
//     ->selectRaw('GROUP_CONCAT(c.title, " ;") as title')
//     ->where('aet.student_id', $userId)
//     ->where('e.is_active', 'y')
//     ->groupBy('e.examination_id')
//     ->orderBy('e.examination_id', 'DESC')
//     ->skip(0)
//     ->take(3)
//     ->get();

$upcoming_task_count = DB::table('adm_tran_examination as e')
    ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
    ->join('adm_tran_assign_exam_student as aet', 'aet.examination_id', 'e.examination_id')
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
    ->whereNotNull('e.start_time')
    ->whereNotNull('e.end_at')
    ->where('aet.student_id', $userId)
    ->where('e.is_active', 'y')
    ->select('e.*', 'ec.configuration_name', 'ec.end_date')
    ->selectRaw('GROUP_CONCAT(c.title, " ;") as title')
    ->groupBy('e.examination_id')
    ->get()
    ->count();

$this->data['upcoming_task_count'] = $upcoming_task_count;

// Query for Upcoming Tasks
$upcoming_task = DB::table('adm_tran_examination as e')
->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'e.exam_configuration_id')
->join('adm_tran_assign_exam_student as aet', 'aet.examination_id', 'e.examination_id')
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
->whereNotNull('e.start_time')
->whereNotNull('e.end_at')
->where('aet.student_id', $userId)
->where('e.is_active', 'y')
->select('e.*', 'ec.configuration_name', 'ec.end_date')
->selectRaw('GROUP_CONCAT(c.title, " ;") as title')
->groupBy('e.examination_id')
->skip(0)
->take(3)
->get();

    //dd($upcoming_task);

            $this->data['upcoming_task'] = $upcoming_task;

          //  dd($this->data['upcoming_task']);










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
         
            $this->data['upcoming_course'] = array();
            $upcoming_course = $teacher_course->get();
            foreach($upcoming_course as $key=>$value)
            {
                $per_formance = DB::select('call test_student_course_performance_course_id('.$value->id.','.Auth::User()->id.')');
                $value->total_red_performance_percentage = $per_formance[0]->total_red_performance_percentage;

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
                JOIN courses as c on c.id=r.course_id
                JOIN adm_trn_term as t on t.term_id = c.term_id
                JOIN adm_tran_course_student as cs on cs.course_id = c.id and cs.user_id = ".$userId." 
                LEFT JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id
                and sa.student_id = ".$userId."
                WHERE
                NOW() >= r.`date` and t.is_active = 'y') as t1");

                if($attendance[0]->total_class != 0) { 
                $this->data['attendance'] = round($attendance[0]->prasent * 100/$attendance[0]->total_class,2);
                } else {
                    $this->data['attendance'] = 0;
                }
               


            $this->data['title'] = __('adminstaticword.Dashboard');
            return view(view_student.'.index',$this->data);
        }
        else
        {
          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
          $this->data['student'] = count(User::getStudent(Auth::User()->client_id,$parentChildAccount));
          $this->data['teachers'] = count(User::getTeacher(Auth::User()->client_id, $parentChildAccount));
          $this->data['admin'] = count(User::getStaff(Auth::User()->client_id));
          $this->data['active_programmes'] = count(UniversityProgramModel::getClientProgram($parentChildAccount));
          $this->data['active_courses'] = count(Course::getClientCourse());
          $this->data['active_terms'] = Terms::getClientTermsCount();
          $this->data['active_examination'] = ExaminationModel::getClientExaminationCount(Auth::User()->client_id);
          $this->data['new_active_terms'] = Terms::where('is_admission','y')->first();
          
          $announcement_list =  DB::table('adm_tran_announcements as ca')
                                ->join('users as u','u.id','ca.created_by')
                                ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                                ->leftJoin('courses as c','c.id','ca.course_id')
                                ->leftJoin('adm_mst_university_program_course as upc','upc.mst_courses_id','c.mst_courses_id')
                                ->leftJoin('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                                ->leftJoin('adm_mst_program as p','p.program_id','ca.program_id')
                                ->where('ca.client_id', Auth::User()->client_id);

                                if(!empty($parentChildAccount)){
                                $announcement_list = $announcement_list->where(function($con) use($parentChildAccount){
                                    $con->whereIn('ca.academic_struct_id',$parentChildAccount)->orWhereNull('ca.academic_struct_id');
                                    });
                                }

                                $announcement_list = $announcement_list->select('ca.*','s.name as section_name','c.title as c_title','up.name as p_name','ca.is_active')
                                ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by")
                                ->orderBy('ca.publish_on', 'desc')
                                ->limit(10)
                                ->get();

            $this->data['announcement_list'] = $announcement_list;            

            $subQuery = DB::table('adm_tran_routine as r')
                          ->join('courses as c', 'c.id', '=', 'r.course_id')
                          ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                          ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
                          ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id');
                          if(!empty($parentChildAccount))
                          {
                            $subQuery = $subQuery->whereIn('up.academic_struct_id',$parentChildAccount);
                          }
            $subQuery = $subQuery->where('r.client_id', Auth::User()->client_id)
                                ->whereDate('r.date', date('Y-m-d'))
                                ->groupBy('c.id', 'r.routine_id')
                                ->select('c.id', 'r.routine_id');
            $query = DB::table('adm_tran_routine as r')
                      ->join('courses as c', 'c.id', '=', 'r.course_id')
                      ->joinSub($subQuery, 't1', function ($join) {
                        $join->on('t1.id', '=', 'c.id')
                            ->on('t1.routine_id', '=', 'r.routine_id');
                        })
                      ->join('users as u', 'u.id', '=', 'r.user_id')
                      ->where('r.client_id', Auth::User()->client_id)
                      ->whereDate('r.date', date('Y-m-d'))
                      ->groupBy('r.user_id', 'u.fname', 'u.lname', 'u.user_img')
                      ->select(
                        DB::raw('COUNT(r.user_id) AS total_class'),
                        'r.user_id',
                        DB::raw('CONCAT(u.fname, " ", u.lname) AS full_name'),
                        'u.user_img'
                      )
                      ->get();
            $this->data['today_list'] = $query;
            $this->data['chart_date'] = [];
            return view(theme_admin.'.index',$this->data);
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
            $series[] = DB::table('activity_log as actlog')
                          ->join('users as u',function($join){
                            $join->on('u.id','=','actlog.created_by')
                              ->where('u.user_type','s')
                              ->where('u.client_id',Auth::User()->client_id);
                          })
                          ->whereDate('actlog.created_at',$start_date)
                          ->where('actlog.action_taken','site_visit')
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
}
