<?php


namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;
use Carbon\Carbon;

use App\Course;
use App\RoutineModel;
use App\ProgramModel;
use App\Terms;
use App\User;
use App\UniversityProgramModel;
use App\CommonModel;
use DataTables;

use App\Models\LessonPlan;

class ReportsContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        if(!permissionCheck(['reports_course_attendance_list','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }  
        return view(view_teacher.'.reports.index');
    }

    public function course_activity(Request $request)
    {
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
      $this->data['report_data'] = array();
      if($request->course_id && $request->term_id)
      {
        $report_query = "SELECT
                    CONCAT(u.fname, ' ', u.lname) AS student_name, CONCAT(SUBSTRING(u.fname,1,1),SUBSTRING(u.lname,1,1)) AS student_short_name,
                    u.user_img AS student_image, ps.roll_no,
                    (
                        SELECT MAX(updated_at)
                        FROM
                            adm_tran_course_student_performance
                        WHERE
                            course_id = ".$request->course_id." AND student_id = cs.user_id
                    ) AS last_activity,
                    (
                        SELECT COUNT(course_student_performance_id)
                        FROM
                            adm_tran_course_student_performance
                        WHERE
                            course_id = ".$request->course_id." AND student_id = cs.user_id
                    ) AS performance_count
                FROM
                    adm_tran_course_student cs
                INNER JOIN users u ON
                    cs.user_id = u.id and u.user_type = 's'
                INNER JOIN adm_tran_program_student ps ON
                    ps.user_id = cs.user_id
                WHERE cs.course_id = ".$request->course_id;
        if($request->section_id) {
            $report_query .=  " AND cs.section_id = ".$request->section_id;
        } else {
            $report_query .= " GROUP BY cs.user_id";
        }
        $this->data['report_data'] = DB::select($report_query);
      }
      $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
      return view(view_teacher.'.reports.course_activity', $this->data);
    }

    public function course_progress(Request $request)
    {
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      $this->data['report_header'] = array();
      $this->data['report_data'] = array();

       $this->data['per_formance'] = array();

      // $this->data['arravar'] = response()->json([0,1,2,3,4,5]);
       $array_var = array();
      // dd($array);
        
       

       //echo($this->data['arravar']);die;


      if($request->course_id && $request->term_id)
      {

        $this->data['per_formance'] = DB::select('call sp_getAllexamResultByStudentID(0,'.$request->course_id.')');

        $sl = 0;

        foreach($this->data['per_formance'][0] as $key => $value)
        {
            $array_var[] = $sl+1;
        }

        $this->data['arravar'] = json_encode($array_var);
      
  
      }
      //dd($this->data['report_data']);
      $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
      return view(view_teacher.'.reports.course_progress', $this->data);
    }

    public function examination_report(Request $request)
    {

        // $chartData = array(
        //     'studentResponseChart' => array(
        //       'labels' => ['Exam 1', 'Exam 2', 'Exam 3', 'Quiz 1', 'Assignment 1', 'Exam 4', 'Quiz 2', 'Assignment 2', 'Exam 4'],
        //       'dataSet' => [275, 90, 55, 87, 127, 150, 230, 280, 390],
        //       'maxValue' => 400,
        //       'stepSize' => 50,
        //     ),
        // );


        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_id'] = isset($request->exam_id) ? $request->exam_id : NULL;


        $this->data['programs'] = ProgramModel::getTeacherPrograms();

        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
        $chartData = array();


        if($request->exam_id)
        {

            $exam_info = DB::select("
                SELECT
                    c.examination_id,
                    IF(
                        c.exam_type = 'e',
                        'Examination',
                        IF(c.exam_type = 'q', 'Quizze', 'Assessment')
                    ) AS exam_type,
                    elps.start_time,
                    elps.end_time,
                    c.name,
                    IF(
                        ec.schedule_type = 'nt',
                        'No timer',
                        IF(ec.schedule_type = 'npt', 'No Pause Time', 'Pause Time')
                    ) AS schedule_type,
                    IF(
                        ec.exam_template_type = 'ns',
                        'Non-Sectional',
                        IF(ec.exam_template_type = 'st', 'Sectional With Time', 'Sectional without time')
                    ) AS exam_template_type,
                    COALESCE(c.duration, ec.duration, elps.duration) AS duration,
                    SUM(cd.pass_marks) AS pass_marks,
                    SUM(ec.total_marks) AS total_marks,
                    SUM(cd.max_attempt_question) AS max_attempt_question,
                    SUM(cd.total_number_question) AS total_number_question
                FROM adm_tran_examination c
                LEFT JOIN adm_mst_examination_configuration ec
                    ON ec.examination_configuration_id = c.exam_configuration_id
                LEFT JOIN adm_mst_examination_configuration_details cd
                    ON cd.examination_configuration_id = ec.examination_configuration_id
                LEFT JOIN adm_tran_examination_lesson_plan_schedule elps
                    ON elps.examination_id = c.examination_id
                LEFT JOIN courses c1
                    ON c1.id = cd.course_id
                LEFT JOIN adm_mst_program p
                    ON p.program_id = c1.program_id
                WHERE c.examination_id = ".$request->exam_id."
                LIMIT 1
            ");

            // dd($exam_info);
          
            if(count($exam_info)){

              $this->data['exam_info'] = $exam_info[0];

               $exam_stats = DB::select("
                    SELECT 
                        COUNT(CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL THEN 1 END) AS completed_count,
                        COUNT(aes.student_id) AS total_students,
                        COALESCE(elps.due_date, elps.end_time) AS due_date
                    FROM adm_tran_assign_exam_student aes
                    LEFT JOIN adm_tran_examination_lesson_plan_schedule elps 
                        ON elps.examination_id = aes.examination_id
                    WHERE aes.examination_id = ".$request->exam_id."
                    LIMIT 1
                ");

                if(count($exam_stats)){
                    $this->data['completed_count'] = $exam_stats[0]->completed_count;
                    $this->data['total_students'] = $exam_stats[0]->total_students;
                    $this->data['pending_count'] = $exam_stats[0]->total_students - $exam_stats[0]->completed_count;
                    $this->data['due_date'] = $exam_stats[0]->due_date;
                } else {
                    $this->data['completed_count'] = 0;
                    $this->data['total_students'] = 0;
                    $this->data['pending_count'] = 0;
                    $this->data['due_date'] = null;
                }

            //   dd($this->data['exam_info']);

             /*Rank List*/

            $this->data['Rank_list'] = DB::Select("
                select t1.*,
                ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                from(
                    SELECT
                    u.id,u.identification_number ,u.fname ,u.mname ,u.lname ,u.email ,
                    ecd.group_name,
                    ec.configuration_name,
                    SUM(rd.weightage) AS get_marks,
                    IF(
                        ecd.question_marks,
                        ecd.question_marks * ecd.max_attempt_question,
                        SUM(COALESCE(eq.weightage))
                    ) AS total_marks,
                    SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
                    SUM(IF(rd.answer_status = 'p' or rd.answer_status = 'c', 0, 1)) AS not_attempted,
                    ecd.max_attempt_question AS total_question,
                    ecd.max_attempt_question - SUM(IF(rd.answer_status = 'c' or rd.answer_status = 'p', 1, 0)) AS get_incorrect,
                    ecd.pass_marks,
                    rd.examination_configuration_details_id,
                    rd.examination_id,
                    aes.assign_exam_student_id,
                    aes.start_time,
                    aes.end_at,
                    CASE 
                        WHEN aes.end_at IS NULL THEN NULL
                        ELSE TIMESTAMPDIFF(MINUTE, aes.start_time, aes.end_at)
                    END AS time_taken_minutes,
                    elps.start_time AS exam_start_time,
                    elps.end_time AS exam_end_time,
                    CAST(COALESCE(c.duration, ec.duration, elps.duration) AS UNSIGNED) AS exam_duration_minutes

                FROM adm_tran_result_details AS rd
                JOIN adm_mst_examination_configuration_details AS ecd ON ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                JOIN adm_mst_examination_configuration ec ON ec.examination_configuration_id = ecd.examination_configuration_id
                JOIN adm_tran_examination_lesson_plan_schedule AS elps ON elps.examination_id = rd.examination_id
                JOIN adm_tran_examination_question AS eq ON eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                JOIN adm_tran_student_examination_final AS se ON se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                JOIN adm_tran_assign_exam_student AS aes ON aes.assign_exam_student_id = rd.assign_exam_student_id
                JOIN users as u on u.id=rd.student_id and u.user_type = 's' 
                JOIN adm_tran_examination c ON c.examination_id = rd.examination_id  
                WHERE
                    rd.examination_id = ".$request->exam_id."
                GROUP BY
                    rd.student_id
                ORDER BY get_marks DESC) as t1 
            ");

            // dd($this->data['Rank_list']);
            }
            else
            {
              $this->data['exam_id'] = NULL;
            }
        }
        return view(view_teacher.'.reports.examination', $this->data);
    }

    public function term_report(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        
        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);



        
        $this->data['reports_result'] = array();

        if($request->term_id)
        {

            $sql = DB::select("

                SELECT
                t4.*
                ,t5.total_class
                ,t5.total_get_class

                FROM(
                SELECT
                t3.`term_id`,
                t3.course_id,
                t3.title,
                t3.course_code,
                COALESCE(t3.total_content, 0) AS total_content,
                COALESCE(t3.total_publish, 0) AS total_publish,
                COALESCE(t3.total_unpublish, 0) AS total_unpublish,
                t3.exam_type,
                SUM(t3.exam) AS total_exam,
                SUM(t3.asessment) AS total_asessment,
                SUM(t3.quize) AS total_quize

                FROM
                (
                SELECT
                t1.*,
                t2.exam_type,
                IF(t2.exam_type = 'e', 1, 0) AS exam,
                IF(t2.exam_type = 'a', 1, 0) AS asessment,
                IF(t2.exam_type = 'q', 1, 0) AS quize,
                t2.examination_id,
                t2.examination_name_id

                FROM
                (
                SELECT
                        cs.`course_id`,
                        cs.`section_id`,
                        cs.`term_id`,
                        c.title,
                        c.course_code,
                        COUNT(cc.course_content_id) AS total_content,
                        SUM(if(cscs.is_active = 'y',1,0)) as total_publish,
                        SUM(if(cscs.is_active = 'n',1,0)) as total_unpublish
                    FROM
                        `adm_trn_course_user` AS cs
                    JOIN courses AS c
                    ON
                        cs.course_id = c.id and cs.user_id=".Auth::User()->id."
                    JOIN adm_tran_course_structure AS cstr
                    ON
                        cstr.course_id = c.id
                    LEFT JOIN adm_tran_course_structure_content_session AS cscs
                    ON
                        cscs.course_structure_id = cstr.course_structure_id AND cscs.course_content_id IS NOT NULL
                    LEFT JOIN adm_tran_course_content AS cc
                    ON
                        cc.course_content_id = cscs.course_content_id

                WHERE
                c.term_id = ".$request->term_id." and cs.user_id = ".Auth::User()->id."
                GROUP BY
                cs.course_id
                ) AS t1



                LEFT JOIN(
                SELECT
                e.exam_type,
                e.examination_id,
                e.examination_name_id,
                ecd.course_id
                FROM
                `adm_tran_examination` AS e
                JOIN adm_mst_examination_configuration AS ec
                ON
                e.exam_configuration_id = ec.examination_configuration_id
                JOIN adm_mst_examination_configuration_details AS ecd
                ON
                ecd.examination_configuration_id = ec.examination_configuration_id AND ecd.course_id IS NOT NULL
                JOIN adm_tran_assign_exam_student AS aes
                ON
                aes.examination_id = e.examination_id
                ) AS t2
                ON
                t1.course_id = t2.course_id

                ) AS t3
                WHERE
                t3.course_id IS NOT NULL
                GROUP BY

                t3.exam_type,
                t3.course_id) as t4


                left JOIN(
                select t1.*
                ,sum(if(t2.id,1,0)) as total_get_class
                FROM
                (
                SELECT
                r.routine_id
                ,COUNT(r.routine_id) as total_class
                ,c.title
                ,c.course_code
                ,c.id   
                ,r.date
                FROM
                `adm_tran_routine` as r
                JOIN courses as c on c.id=r.course_id
                WHERE
                NOW() >= r.`date`

                GROUP by c.id) as t1
                LEFT JOIN(
                SELECT

                c.id


                FROM
                `adm_tran_routine` as r
                JOIN courses as c on c.id=r.course_id
                JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id

                WHERE
                NOW() >= r.`date`

                GROUP by c.id,r.date) as t2 on t1.id = t2.id
                GROUP by t1.id) as t5 on t5.id= t4.course_id;

            ");


                
        
            $this->data['reports_result'] = $sql;

            //dd( $this->data['reports_result']);

        }
        return view(view_teacher.'.reports.term', $this->data);
    }

    public function attendance_report(Request $request)
    {
        if(!permissionCheck(['reports_course_attendance_list','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        } 

        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
        $this->data['class_taken'] = 0;
        $this->data['low_attendance'] = 'N/A';
        $this->data['report_data'] = array();
        if($request->course_id && $request->term_id)
        {
            $class_taken_query = "SELECT COUNT(DISTINCT(sa.routine_id)) as total_class_taken 
                                    FROM `adm_trn_student_attendence` sa
                                    INNER JOIN `adm_tran_routine` r ON r.routine_id = sa.routine_id

                                    LEFT JOIN `adm_tran_routine_header` AS trh
                                    ON
                                        trh.routine_header_id = r.routine_header_id
                                    LEFT JOIN `adm_tran_routine_header_section` AS trhs
                                    ON
                                        trhs.routine_header_id = trh.routine_header_id



                                    WHERE 
                                        sa.teacher_id = ".Auth::User()->id." AND r.course_id = ".$request->course_id;
            if($request->section_id)
            {
                $class_taken_query .= " AND trhs.section_id = ".$request->section_id;
            }

            $class_taken = DB::select($class_taken_query);
            
            if(isset($class_taken[0])) {
                $total_class_taken = $class_taken[0]->total_class_taken;
                $this->data['class_taken'] = $class_taken[0]->total_class_taken;
                if($total_class_taken>0) {
                    $low_attendance_query = "SELECT COUNT(*) as low_attendance FROM (
                        SELECT
                            sa.student_id,
                            ROUND((SUM(IF(sa.attendence_type = '1', 1, 0))*100)/$total_class_taken) AS total
                        FROM
                            adm_trn_student_attendence sa
                        INNER JOIN adm_tran_routine r ON
                            r.routine_id = sa.routine_id


                        LEFT JOIN `adm_tran_routine_header` AS trh
                                    ON
                                        trh.routine_header_id = r.routine_header_id
                                    LEFT JOIN `adm_tran_routine_header_section` AS trhs
                                    ON
                                        trhs.routine_header_id = trh.routine_header_id

                        INNER JOIN users u ON
                                    u.id = sa.student_id and u.user_type = 's'
                        WHERE
                            sa.teacher_id = ".Auth::User()->id." AND r.course_id = ".$request->course_id;

                    if($request->section_id)
                    {
                        $low_attendance_query .= " AND trhs.section_id = ".$request->section_id;
                    }

                    $low_attendance_query .= " GROUP BY sa.student_id HAVING total < 75) as t1 INNER JOIN adm_tran_program_student ps ON
                                    ps.user_id = t1.student_id";


                    $low_attendance = DB::select($low_attendance_query);
                    if(isset($low_attendance[0])) {
                        $this->data['low_attendance'] = $low_attendance[0]->low_attendance;
                    }
                } 
            }
            $report_query = "SELECT t1.*, ps.roll_no
                                FROM (
                                SELECT
                                    sa.student_id,
                                    CONCAT(u.fname, ' ', u.lname) AS student_name,
                                    CONCAT(
                                        SUBSTRING(u.fname, 1, 1),
                                        SUBSTRING(u.lname, 1, 1)
                                    ) AS student_short_name,
                                    u.user_img AS student_image,
                                    SUM(
                                        IF(sa.attendence_type = '1', 1, 0)
                                    ) AS attendance
                                FROM
                                    adm_trn_student_attendence sa
                                INNER JOIN adm_tran_routine r ON
                                    r.routine_id = sa.routine_id


                                    LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id
 


                                INNER JOIN users u ON
                                    u.id = sa.student_id and u.user_type = 's'
                                WHERE
                                    sa.teacher_id = ".Auth::User()->id." AND r.course_id = ".$request->course_id;
            if($request->section_id) {
                $report_query   .=  " AND trhs.section_id = ".$request->section_id;
            }

            $report_query .= " GROUP BY
                                    sa.student_id) as t1
                                INNER JOIN adm_tran_program_student ps ON
                                    ps.user_id = t1.student_id";
            $report_query .= " GROUP BY t1.student_id";
            
            $this->data['report_data'] = DB::select($report_query);
            
            //dd($this->data['report_data']);
        }
        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
        return view(view_teacher.'.reports.attendance', $this->data);
    }


  public function running_exam(Request $request)
  {

    if(!permissionCheck(['exam_running','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    } 
    $this->data['title'] = 'Running Exam';

    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            c.start_time,
            c.end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id

        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."

        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." AND NOW() BETWEEN c.start_time AND c.end_at and c.exam_type = 'e' 
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND  NOW() BETWEEN c.start_time AND c.end_at and cu.course_user_id is not null
        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    //dd($this->data['term_list']);

    return view(view_teacher.'.reports.running_exam', $this->data);
  }

  public function todays_exam(Request $request)
  {
    if(!permissionCheck(['exam_todays','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    } 
    $this->data['title'] = "Today's Exam";


    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,

            CASE
            WHEN NOW() BETWEEN c.start_time and c.end_at THEN 
            'on_going'
             WHEN c.end_at < NOW() THEN
            'com'
             ELSE
             'N_start_e'
             END AS status,



            c.start_time,
            c.end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id

        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."

        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." AND CURDATE() BETWEEN  DATE_FORMAT(c.start_time, '%Y-%m-%d') AND  DATE_FORMAT(c.end_at, '%Y-%m-%d') and c.exam_type = 'e'
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND CURDATE() BETWEEN  DATE_FORMAT(c.start_time, '%Y-%m-%d') AND  DATE_FORMAT(c.end_at, '%Y-%m-%d') and cu.course_user_id is not null

        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    //dd($this->data['term_list']);





    return view(view_teacher.'.reports.todays_exam', $this->data);
  }

 


  public function upcoming_exam(Request $request)
  {
    if(!permissionCheck(['reports_exam_upcoming','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['title'] = "Upcoming Exam";


   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,

            CASE
            WHEN NOW() BETWEEN c.start_time and c.end_at THEN 
            'on_going'
             WHEN c.end_at < NOW() THEN
            'com'
             ELSE
             'N_start_e'
             END AS status,

             
            c.start_time,
            c.end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id

        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."

        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time and c.exam_type = 'e'
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND now() <= c.start_time and cu.course_user_id is not null

        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    //dd($this->data['term_list']);




    return view(view_teacher.'.reports.upcoming_exam', $this->data);
  }





  public function completed_exam(Request $request)
  {
    if(!permissionCheck(['reports_exam_completed','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['title'] = "completed Exam";



   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            c.start_time,
            c.end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id

        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."

        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." AND now() >= c.end_at  and c.exam_type = 'e'
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND now() >= c.end_at and cu.course_user_id is not null

        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    //dd($this->data['term_list']);








    return view(view_teacher.'.reports.completed_exam', $this->data);
  }


  public function list_exam(Request $request)
  {

    if(!permissionCheck(['reports_exam_list','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    $this->data['title'] = "Examination Summary";




   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }




        $this->data['running_exam_list'] = DB::Select("

          SELECT
        c.examination_id,
        IF(
            c.exam_type = 'e',
            'Examination',
            IF(
                c.exam_type = 'q',
                'Quizze',
                'Assessment'
            )
        ) AS exam_type,
        c.start_time,
        c.end_at,
        c.name,
        if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
         if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
         ec.duration,
         sum(cd.pass_marks) as pass_marks,
         sum(cd.total_marks) as total_marks,
         sum(cd.max_attempt_question) as max_attempt_question,
         sum(cd.total_number_question) as total_number_question 
    FROM
        adm_tran_examination AS c
        JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

        left JOIN courses as c1 on c1.id = cd.course_id
        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition." and c.exam_type = 'e' and cu.course_user_id is not null
    GROUP BY
        c.examination_id


          ");

  

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    //dd($this->data['term_list']);   


    return view(view_teacher.'.reports.list_exam', $this->data);
  }


  public function list_attence(Request $request)
  {
    if(!permissionCheck(['reports_exam_list_attence','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

        $this->data['title'] = "Attendance Log";






   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



        $this->data['running_exam_list'] = DB::Select("

          SELECT
        c.examination_id,
        IF(
            c.exam_type = 'e',
            'Examination',
            IF(
                c.exam_type = 'q',
                'Quizze',
                'Assessment'
            )
        ) AS exam_type,
        c.start_time,
        c.end_at,
        c.name,
        if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
         if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
         ec.duration,
         sum(cd.pass_marks) as pass_marks,
         sum(cd.total_marks) as total_marks,
         sum(cd.max_attempt_question) as max_attempt_question,
         sum(cd.total_number_question) as total_number_question 
    FROM
        adm_tran_examination AS c
        JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

        left JOIN courses as c1 on c1.id = cd.course_id

        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."

        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id


    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition." and c.exam_type = 'e' and cu.course_user_id is not null
    GROUP BY
        c.examination_id


          ");

        //dd($this->data['running_exam_list']);




        //dd($this->data['running_exam_list']);
        $this->data['program_list'] = ProgramModel::getClientProgram();
        $this->data['course_list'] = Course::getClientCourse();
        $this->data['term_list'] = Terms::getClientTerms();

        //dd($this->data['term_list']);


        return view(view_teacher.'.reports.list_attence', $this->data);


  }

  public function list_marks(Request $request)
  {
    if(!permissionCheck(['reports_exam_list_marks','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

        $this->data['title'] = "Learner Marks";



        $costom_condition = '';

        if($request->input('program_id'))
        {
            $costom_condition .= ' AND p.program_id='.$request->input('program_id');

        }

        if($request->input('course_id'))
        {

            $costom_condition .= ' AND c1.id='.$request->input('course_id');

        }

        if($request->input('term_id'))
        {

            $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

        }


        if($request->input('schedule_type'))
        {

            $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

        }

        if($request->input('exam_template_type'))
        {

            $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

        }


        $this->data['running_exam_list'] = DB::Select("

          SELECT
        c.examination_id,
        IF(
            c.exam_type = 'e',
            'Examination',
            IF(
                c.exam_type = 'q',
                'Quizze',
                'Assessment'
            )
        ) AS exam_type,
        c.start_time,
        c.end_at,
        c.name,
        if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
         if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
         ec.duration,
         sum(cd.pass_marks) as pass_marks,
         sum(cd.total_marks) as total_marks,
         sum(cd.max_attempt_question) as max_attempt_question,
         sum(cd.total_number_question) as total_number_question 
    FROM
        adm_tran_examination AS c
        JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

        left JOIN courses as c1 on c1.id = cd.course_id

        left JOIN adm_trn_course_user as cu on cu.course_id = c1.id and cu.user_id = ".Auth::User()->id."

        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id

    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition." and c.exam_type = 'e' and cu.course_user_id is not null
    GROUP BY
        c.examination_id


          ");

        //dd($this->data['running_exam_list']);


        $this->data['program_list'] = ProgramModel::getClientProgram();
        $this->data['course_list'] = Course::getClientCourse();
        $this->data['term_list'] = Terms::getClientTerms();


        return view(view_teacher.'.reports.list_marks', $this->data);
    
  }

  public function attendence_exam(Request $request,$examination_id)
  {

   
    $this->data['title'] = "Learner Attendence Log";
    $this->data['examination_id'] = $examination_id;

    $costom_condition = '';

    if($request->input('mobile'))
    {
        $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

    }


    $this->data['running_exam_list'] = DB::Select("

    SELECT
        es.start_time,
        es.end_at,
        CASE
            WHEN NOW() BETWEEN elps.start_time AND elps.end_time THEN 
                IF(es.start_time,
                   IF(es.end_at, 'c', 'on_going'),
                   'na')
            WHEN elps.end_time < NOW() THEN
                IF(es.start_time,
                   IF(es.end_at, 'c', 'In_com'),
                   'a')
            ELSE
                'N_start'
        END AS exam_status,
        u.*
    FROM
        `adm_tran_assign_exam_student` AS es
    JOIN adm_tran_examination AS e 
        ON e.examination_id = es.examination_id
    INNER JOIN adm_tran_examination_lesson_plan_schedule AS elps 
        ON (
            elps.examination_id = es.examination_id 
            OR elps.course_structure_content_session_id = es.course_structure_content_session_id 
            OR elps.routine_lesson_plan_session_id = es.routine_lesson_plan_session_id
            OR elps.course_survey_header_id = es.course_survey_header_id
        )
    JOIN users AS u
        ON es.student_id = u.id AND u.user_type = 's'
    WHERE
        es.examination_id = ".$examination_id." ".$costom_condition."
    ");


    return view(view_teacher.'.reports.attendence_exam', $this->data);
  }

  public function marks_exam(Request $request,$examination_id)
  {



    $this->data['examination_id'] = $examination_id;

    $this->data['title'] = "Learner Marks of Examination";

    $costom_condition = '';

    if($request->input('mobile'))
    {
        $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

    }


    $this->data['running_exam_list'] = DB::Select("

                SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
            SUM(COALESCE(rd.weightage)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id
        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id  and u.user_type = 's'   
        WHERE
            rd.examination_id = ".$examination_id." ".$costom_condition."
        GROUP BY
            rd.student_id


                ");

  



    return view(view_teacher.'.reports.marks_exam', $this->data);
  }


    public function exam_report(Request $request,$examination_id,$student_id)
  {


    $this->data['user_info'] = User::find($student_id);

      $this->data['exam_id'] = $examination_id;

      
      $chartData = array();
      /*Data*/
      if($examination_id)
      {
        $exam_info = DB::select("

              SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            c.start_time,
            c.end_at,
            c.name,
            if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
            if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
            ec.duration,
            sum(cd.pass_marks) as pass_marks,
            sum(cd.total_marks) as total_marks,
            sum(cd.max_attempt_question) as max_attempt_question,
            sum(cd.total_number_question) as total_number_question 
            FROM
            adm_tran_examination AS c
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



            WHERE
            c.examination_id = ".$examination_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                  
        );
      
        if(count($exam_info)){

          $this->data['exam_info'] = $exam_info[0];

         /*Rank List*/

         $this->data['Rank_list'] = DB::Select("
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
         
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id

        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id and u.user_type = 's'   
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1 

        ");

        
        if(count($this->data['Rank_list'])){

          $my_rank_sql = DB::Select("
          select t2.* from(
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
            
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id

        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN adm_tran_student_examination AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id and u.user_type = 's'   
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1) as t2 where t2.id =".$student_id

                );

         $this->data['my_rank'] = $my_rank = $my_rank_sql[0];

        //dd($this->data['my_rank']); 
        /*Get persentage*/
        $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks / $my_rank->total_marks * 100) : 0; 

        $get_persentage = round($get_persentage);

        /*Get Accuracy*/
        $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

        /*Correct Persentage*/
        $correct_persentage = $my_rank->get_correct*100/$my_rank->total_question;



        /*In correct Persentage*/
        $incorrect_persentage = $my_rank->get_incorrect*100/$my_rank->total_question;


        /*Not Attemp*/

        $not_atm_persentage = $my_rank->not_attempted*100/$my_rank->total_question;

        $chartData = array(
          'analysisChart' => array(
            'labels' => ['Correct '.$correct_persentage.'%', 'Incorrect '.$incorrect_persentage.'%', 'Not Attempted '.$not_atm_persentage.'%'],
            'series' => [$correct_persentage, $incorrect_persentage, $not_atm_persentage],
            'correctValue' => $correct_persentage
          ),
          'accuracyChart' => array(
            'series' => [$get_accuracy],
          ),

          
        
          'percentileChart' => array(
            'series' => [$get_persentage],
          )
        );



        } 
        else
        {
          $this->data['exam_id'] = null;
        }


       /*My rank*/


        }
        else
        {
          $this->data['exam_id'] = NULL;
        }
      }
      $this->data['chartData'] = json_encode($chartData);
      return view(view_teacher.'.reports.exam', $this->data);
  }



  public function student_deatils($examination_id,$student_id)
  {
    $this->data['title'] = "Learner Examination Summary";






    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);



    return view(view_teacher.'.reports.student_deatils', $this->data);
  }

  /*Course Report*/

//   public function todays_course(Request $request)
//   {
//     $this->data['title'] = "Today's Classes";



//    $costom_condition = '';

//     if($request->input('program_id'))
//     {
//         $costom_condition .= ' AND c.program_id='.$request->input('program_id');

//     }

//     if($request->input('course_id'))
//     {

//         $costom_condition .= ' AND c.id='.$request->input('course_id');

//     }

//     if($request->input('term_id'))
//     {

//         $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

//     }



//     $this->data['running_exam_list'] = DB::Select("SELECT
//     c.id,
//     se.section_id,
//     r.routine_id,
//     r.date,
//     r.start_time,
//     r.end_time,
//     r.routine_type,
//     r.location,
//     c.title,
//     u.fname,
//     u.mname,
//     u.lname,
//     se.name AS section
// FROM
//     `adm_tran_routine` AS r
// JOIN courses AS c
// ON
//     c.id = r.course_id
// JOIN adm_trn_course_user as cu on cu.course_id = c.id and cu.user_id = ".Auth::User()->id."    
// JOIN users AS u 
// ON
//     u.id = r.user_id and u.user_type = 's'


// LEFT JOIN `adm_tran_routine_header` AS trh
// ON
//     trh.routine_header_id = r.routine_header_id
// LEFT JOIN `adm_tran_routine_header_section` AS trhs
// ON
//     trhs.routine_header_id = trh.routine_header_id
 


    
// JOIN adm_mst_section AS se
// ON
//     se.section_id = trhs.section_id
// WHERE r.date = CURDATE() ".$costom_condition." AND r.client_id =".Auth::User()->client_id);




  
//     $this->data['program_list'] = ProgramModel::getClientProgram();
//     $this->data['course_list'] = Course::getTeacherCourses();
//     $this->data['term_list'] = Terms::getClientTerms();

//     return view(view_teacher.'.reports.todays_course', $this->data);
//   }

public function todays_course(Request $request)
{
    $this->data['title'] = "Today's Classes";

    $request->validate([
        // 'program_id' => 'nullable|integer',
        'course_id' => 'nullable|integer',
        'term_id' => 'nullable|integer',
    ]);

    $costom_condition = '';

    // if ($request->filled('program_id')) {
    //     $costom_condition .= ' AND c.program_id = ' . intval($request->input('program_id'));
    // }

    if ($request->filled('course_id')) {
        $costom_condition .= ' AND c.id = ' . intval($request->input('course_id'));
    }

    if ($request->filled('term_id')) {
        $costom_condition .= ' AND c.term_id = ' . intval($request->input('term_id'));
    }

    $this->data['running_exam_list'] = DB::select("
        SELECT
            c.id,
            se.section_id,
            r.routine_id,
            DATE(r.date) AS date,
            r.start_time,
            r.end_time,
            r.routine_type,
            r.location,
            v.name AS venue_name,
            c.title,
            u.fname,
            u.mname,
            u.lname,
            se.name AS section
        FROM
            `adm_tran_routine` AS r
            JOIN courses AS c ON c.id = r.course_id
            JOIN adm_trn_course_user AS cu ON cu.course_id = c.id AND cu.user_id = " . Auth::user()->id . "
            JOIN users AS u ON u.id = r.user_id
            LEFT JOIN `adm_tran_routine_header` AS trh ON trh.routine_header_id = r.routine_header_id
            LEFT JOIN `adm_tran_routine_header_section` AS trhs ON trhs.routine_header_id = trh.routine_header_id
            JOIN adm_mst_section AS se ON se.section_id = trhs.section_id
            LEFT JOIN adm_tran_venue AS v ON v.venue_id = r.location
            WHERE r.date = CURDATE() 
            $costom_condition
            AND r.client_id = " . Auth::user()->client_id."
            GROUP BY r.routine_id
    ");

    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getTeacherCourses();
    $this->data['term_list'] = Terms::getUserTerms('t');

    return view(view_teacher.'.reports.todays_course', $this->data);
}



  public function student_course(Request $request)
  {
    $this->data['title'] = "Enrolled Students";
    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND c.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

    }



    $this->data['running_exam_list'] = DB::Select("


    SELECT
    c.id
    ,c.title
    ,c.course_code
    -- ,se.name as section
    ,p.name as program
    ,COUNT(DISTINCT cs.user_id) as student

    FROM
    `courses` as c
    JOIN adm_trn_course_user as cu on cu.course_id = c.id and cu.user_id = ".Auth::User()->id."
    JOIN adm_tran_course_student as cs on cs.course_id = c.id 
    -- JOIN adm_mst_section as se on se.section_id = cs.section_id
    JOIN adm_mst_program as p on p.program_id = c.program_id
    WHERE
    c.client_id = ".Auth::User()->client_id." ".$costom_condition."
    GROUP by c.id,c.term_id,c.program_id;



    ");

    //dd($this->data['running_exam_list']);

    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_teacher.'.reports.student_course', $this->data);
  }

  public function student_course_list(Request $request,$course_id)
  {

    $this->data['course_info'] = Course::find($course_id);
    $this->data['title'] = "Student List of ".$this->data['course_info'] ->title;




     $costom_condition = '';

        if($request->input('mobile'))
        {
            $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

        }



        $this->data['running_exam_list'] = DB::Select("


            SELECT
            u.id,
            u.fname,
            u.mname,
            u.lname,
            u.email,
            u.mobile,
            u.identification_number
         
        FROM
            `adm_tran_course_student` AS cs
    
        JOIN users AS u
        ON
            u.id = cs.user_id and u.user_type = 's'
      
        WHERE
            cs.course_id = ".$course_id." ".$costom_condition);



    return view(view_teacher.'.reports.course_student_list', $this->data);
  }


  public function instractor_course(Request $request)
  {
    $this->data['title'] = "Co-Teachers";


   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND c.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

    }


    $this->data['running_exam_list'] = DB::Select("SELECT
    c.title,
    c.course_code,
    se.name AS section,
    p.name AS program,
    COUNT(cs.user_id) AS teacher,
    GROUP_CONCAT(CONCAT(u.fname, ' ', u.lname)) AS teacher_name
FROM
courses as c

JOIN adm_trn_course_user AS cs
ON
    cs.course_id = c.id AND cs.user_id != ".Auth::User()->id."

JOIN(
    SELECT c.id,19 as self_user FROM
    `courses` AS c
JOIN adm_trn_course_user AS cs
ON
    cs.course_id = c.id AND cs.user_id = ".Auth::User()->id." GROUP by c.id) as self_tech on c.id = self_tech.id
JOIN adm_mst_section AS se
ON
    se.section_id = cs.section_id
JOIN adm_mst_program AS p
ON
    p.program_id = c.program_id
JOIN users AS u
ON
    u.id = cs.user_id 
WHERE
 c.client_id = ".Auth::User()->client_id." ".$costom_condition." GROUP by c.id,c.term_id,c.program_id,se.section_id;");

    //dd($this->data['running_exam_list']);


    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_teacher.'.reports.instractor_course', $this->data);
  }


  public function attendence_course_list(Request $request)
  {
    $this->data['title'] = "Course Attendance";




    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND c.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

    }




    $this->data['running_exam_list'] = DB::Select("SELECT c.id ,se.section_id ,c.title ,se.name as section ,p.name as program ,count(sa.student_id) as number_student FROM `adm_trn_student_attendence` as sa JOIN adm_tran_routine as r on r.routine_id = sa.routine_id JOIN courses as c on c.id = r.course_id and c.program_id = r.program_id 

        JOIN adm_trn_course_user as cu on cu.course_id = c.id and cu.user_id = ".Auth::User()->id."

        JOIN adm_mst_section as se on se.section_id = r.section_id JOIN adm_mst_program as p on p.program_id = c.program_id WHERE sa.client_id = ".Auth::User()->client_id." ".$costom_condition." GROUP BY c.id,c.program_id,se.section_id");

    //dd($this->data['running_exam_list']);


    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_teacher.'.reports.attendence_course_list', $this->data);
  }



  public function attendence_course(Request $request,$course_id)
  {

    $this->data['per_info'] =$per_info= Course::find($course_id);
    $this->data['title'] = "Day to Day Attendence of ".$per_info->title;




    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND c.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

    }


        $this->data['running_exam_list'] = DB::Select("SELECT c.id ,se.section_id ,c.title ,se.name as section ,p.name as program ,count(sa.student_id) as number_student ,r.date ,r.start_time ,r.end_time,r.routine_id FROM `adm_trn_student_attendence` as sa JOIN adm_tran_routine as r on r.routine_id = sa.routine_id JOIN courses as c on c.id = r.course_id and c.program_id = r.program_id JOIN adm_mst_section as se on se.section_id = r.section_id JOIN adm_mst_program as p on p.program_id = c.program_id WHERE sa.client_id = ".Auth::User()->client_id." ". $costom_condition." and c.id=".$course_id." GROUP BY c.id,c.program_id,se.section_id,r.routine_id;");

    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();  

    return view(view_teacher.'.reports.attendence_course', $this->data);
  }

  public function attendence_routine_course_back(Request $request,$routine_id)
  {
    $this->data['per_info']=$per_info = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')->select('c.*','adm_tran_routine.date','routine_id')->find($routine_id);


    $this->data['title'] = $per_info->date." Attendence of ".$per_info->title;



        $costom_condition = '';

        if($request->input('mobile'))
        {
            $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

        }



        $this->data['running_exam_list'] = DB::Select("SELECT u.id ,u.fname ,u.mname ,u.lname ,u.email ,if(sa.student_attendence_id,'Pasent','Absent') as attendence_satus FROM `adm_tran_routine` as r JOIN courses as c on c.id = r.course_id JOIN adm_tran_course_student as cs on cs.course_id = c.id JOIN users as u on u.id = cs.user_id and u.user_type = 's' LEFT join adm_trn_student_attendence as sa on sa.routine_id = r.routine_id and u.id = sa.student_id WHERE r.routine_id = ".$routine_id." ".$costom_condition);



    return view(view_teacher.'.reports.attendence_course_log', $this->data);
  }


  public function attendence_routine_course(Request $request,$routine_id)
  {

    $this->data['per_info']=$per_info = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')->select('c.*','adm_tran_routine.date','routine_id')->find($routine_id);


    $this->data['title'] = $per_info->date." Attendence of ".$per_info->title;



        $costom_condition = '';

        if($request->input('mobile'))
        {
            $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

        }



        $this->data['running_exam_list'] = DB::Select("


            SELECT
            u.id,
            u.fname,
            u.mname,
            u.lname,
            u.email,
            IF(
                sa.student_attendence_id,
                if(sa.attendence_type='1','p','a'),
                'N_start'
            ) AS status
        FROM
            `adm_tran_routine` AS r
        JOIN adm_tran_routine_header as rh
        ON
            r.routine_header_id = rh.routine_header_id
        JOIN adm_tran_routine_header_section as rhs
        ON
            rhs.routine_header_id = rh.routine_header_id
        JOIN courses AS c
        ON
            c.id = r.course_id
        JOIN adm_mst_section as section
        ON
            rhs.section_id = section.section_id
        JOIN adm_tran_course_student AS cs
        ON
            cs.course_id = r.course_id
            AND cs.section_id = rhs.section_id
        JOIN users AS u
        ON
            u.id = cs.user_id and u.user_type = 's'
        LEFT JOIN adm_trn_student_attendence AS sa
        ON
            sa.routine_id = r.routine_id AND u.id = sa.student_id
        WHERE
            r.routine_id = ".$routine_id." ".$costom_condition);



    return view(view_teacher.'.reports.attendence_course_log', $this->data);
  }



  public function running_exam_attendance()
  {
    $this->data['title'] = 'Running Exam Attendance';
    return view(view_teacher.'.reports.running_exam', $this->data);
  }

    // public function class_allotment_report(Request $request)
    // {
    //   $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    //   if ($request->ajax()) 
    //   {
    //     $report_data =  Course::where('courses.client_id', '=' , Auth::User()->client_id)
    //                           ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
    //                           ->Join('adm_trn_term as t','t.term_id','courses.term_id')
    //                           ->Join('adm_mst_program as p','p.program_id','courses.program_id')
    //                           ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
    //                           ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
    //                           ->join('users as u','cu.user_id','u.id')
    //                           ->where('cu.user_id',Auth::User()->id)
    //                           // Apply condition if 'term' filter is provided
    //                           ->when($request->term_id, function($q) use ($request) {
    //                             $q->where('courses.term_id',$request->term_id);
    //                           })
    //                           // University Program Filter
    //                           ->when($request->university_program_id, function($q) use ($request) {
    //                             $q->where('upc.university_program_id', $request->university_program_id);
    //                           })                                
                            
    //                           // Course Filter
    //                           ->when($request->course_id, function($q) use ($request) {
    //                             $q->where('courses.id', $request->course_id);
    //                            })
                            
    //                            // Program (Semester) Filter
    //                            ->when($request->program_id, function($q) use ($request) {
    //                             $q->where('courses.program_id', $request->program_id);
    //                            })
                            
    //                           // Apply condition if 'Account' filter is provided
    //                           ->when($parentChildAccount, function($q) use ($parentChildAccount) {
    //                             $q->whereIn('courses.academic_struct_id',$parentChildAccount);
    //                           })
    //                           ->orderBy('p.name','asc')
    //                           ->selectRaw("
    //                             'Odd Term 2024' AS term,
    //                             'B.Tech (Electrical Engineering)' AS program,
    //                             p.name AS semester,
    //                             courses.title,
    //                             '3' AS weekly,
    //                             '5' AS monthly,
    //                             '9' AS term_wise
    //                           ");
    //     return DataTables::of($report_data)
    //                     ->addIndexColumn()
    //                     ->make(true);
    //   }
      
    //   $this->data['title'] = "Class Allotment";
    //   $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    //   $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
    //   $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
    //   $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    //   $this->data['programs'] = ProgramModel::getClientProgram();
    //   $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);

    //   return view(view_teacher.'.reports.class_allotment', $this->data);
    // }

    public function class_allotment_report(Request $request)
{
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    if ($request->ajax()) 
    {
        $report_data =  Course::where('courses.client_id', '=' , Auth::User()->client_id)
                            ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                            ->Join('adm_trn_term as t','t.term_id','courses.term_id')
                            ->Join('adm_mst_program as p','p.program_id','courses.program_id')
                            ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                            ->join('users as u','cu.user_id','u.id')
                            ->where('cu.user_id',Auth::User()->id)
                            // Apply condition if 'term' filter is provided
                            ->when($request->term_id, function($q) use ($request) {
                                $q->where('courses.term_id',$request->term_id);
                            })
                            // University Program Filter
                            ->when($request->university_program_id, function($q) use ($request) {
                                $q->where('upc.university_program_id', $request->university_program_id);
                            })                                
                            
                            // Course Filter
                            ->when($request->course_id, function($q) use ($request) {
                                $q->where('courses.id', $request->course_id);
                            })
                            
                            // Program (Semester) Filter
                            ->when($request->program_id, function($q) use ($request) {
                                $q->where('courses.program_id', $request->program_id);
                            })
                            
                            // Apply condition if 'Account' filter is provided
                            ->when($parentChildAccount, function($q) use ($parentChildAccount) {
                                $q->whereIn('courses.academic_struct_id',$parentChildAccount);
                            })
                            ->orderBy('p.name','asc')
                            ->selectRaw("
                                t.term_name AS term,
                                CONCAT(up.name, ' (', up.code, ')') as program,
                                p.name AS semester,
                                CONCAT(courses.title, ' (', courses.course_code, ')') as title,
                                courses.id AS course_id,
                                t.term_id
                            ")
                            ->get(); // Add get() to execute the query

        $processedData = [];
        foreach ($report_data as $item) {
            $currentDate = Carbon::now();
            $weekStart = Carbon::now()->subDays(7);
            $monthStart = Carbon::now()->subDays(30);
            $termStart = null;
            $termEnd = null;
            
            $termDates = Terms::where('term_id', $item->term_id)->first();
            if ($termDates) {
                $termStart = Carbon::parse($termDates->start_date);
                $termEnd = Carbon::parse($termDates->end_date);
            }
            
            $weeklyClasses = RoutineModel::where('course_id', $item->course_id)
                ->where('user_id', Auth::User()->id)
                ->where('routine_categories', 'Classes')
                ->where('is_active', 'y')
                ->whereBetween('date', [$weekStart->format('Y-m-d'), $currentDate->format('Y-m-d')])
                ->count();
            
            $monthlyClasses = RoutineModel::where('course_id', $item->course_id)
                ->where('user_id', Auth::User()->id)
                ->where('routine_categories', 'Classes')
                ->where('is_active', 'y')
                ->whereBetween('date', [$monthStart->format('Y-m-d'), $currentDate->format('Y-m-d')])
                ->count();
            
            $termWiseClasses = 0;
            if ($termStart && $termEnd) {
                $termWiseClasses = RoutineModel::where('course_id', $item->course_id)
                    ->where('user_id', Auth::User()->id)
                    ->where('routine_categories', 'Classes')
                    ->where('is_active', 'y')
                    ->whereBetween('date', [$termStart->format('Y-m-d'), $termEnd->format('Y-m-d')])
                    ->count();
            }
            
            // Create a new array with all required data
            $processedData[] = [
                'term' => $item->term,
                'program' => $item->program,
                'semester' => $item->semester,
                'title' => $item->title,
                'weekly' => $weeklyClasses,
                'monthly' => $monthlyClasses,
                'term_wise' => $termWiseClasses
            ];
        }
        
        return DataTables::of($processedData)
                        ->addIndexColumn()
                        ->make(true);
    }
    
    $this->data['title'] = "Class Allotment";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
    $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    $this->data['programs'] = ProgramModel::getClientProgram();
    $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);

    return view(view_teacher.'.reports.class_allotment', $this->data);
}

    public function lesson_plan(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['user_id'] = Auth::User()->id;
        
        if ($request->term_id && $request->course_id) {
            // dd($this->data['user_id'], $request->term_id, $request->course_id);
            $this->data['lesson_plans_list'] = LessonPlan::teacher_report_lesson_plan(
                $this->data['user_id'], $request->term_id, $request->course_id
            );
        }


        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
            // dd($this->data['lesson_plans_list']);

        return view(view_teacher.'.reports.lesson_plan', $this->data);
    }

}