<?php


namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;



use DB;
use Auth;
use Session;
use Validator;

use App\Course;
use App\RoutineModel;
use App\ProgramModel;
use App\Terms;
use App\User;

class ReportsContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {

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
                    cs.user_id = u.id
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
      if($request->course_id && $request->term_id)
      {
        $exams_by_course_query = "SELECT 
                                examination_id,
                                name
                            FROM
                                adm_tran_examination exm
                            INNER JOIN adm_mst_examination_configuration_details ecd ON
                                ecd.examination_configuration_id = exm.exam_configuration_id
                            WHERE
                                ecd.course_id = ".$request->course_id;
        $exams_by_course = DB::select($exams_by_course_query);
        if($exams_by_course)
        {
            $report_query = "SELECT
                    CONCAT(u.fname, ' ', u.lname) AS student_name, CONCAT(SUBSTRING(u.fname,1,1),SUBSTRING(u.lname,1,1)) AS student_short_name,
                    u.user_img AS student_image, ps.roll_no";
                    foreach($exams_by_course as $key => $exam)
                    {
                        // $sub_query = "(SELECT (SUM(IF(rd.answer_status = 'c', 1, 0))/ 
                        //                     IF(
                        //                         ecd.question_marks,
                        //                         ecd.question_marks * ecd.max_attempt_question,
                        //                         SUM(COALESCE(eq.weightage))
                        //                     )) AS total_marks
                        //                 FROM
                        //                     `adm_tran_result_details` AS rd
                        //                 JOIN adm_mst_examination_configuration_details AS ecd
                        //                 ON ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                        //                 JOIN adm_tran_examination_question AS eq
                        //                 ON eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                        //                 WHERE examination_id = ".$exam->examination_id." AND student_id = cs.user_id)";
                        $report_query .= ",'45%' as exam_".$key;
                    }
            $report_query .=   " FROM
                    adm_tran_course_student cs
                INNER JOIN users u ON
                    cs.user_id = u.id
                INNER JOIN adm_tran_program_student ps ON
                    ps.user_id = cs.user_id
                WHERE cs.course_id = ".$request->course_id;
            $report_query .= " GROUP BY cs.user_id";
            $this->data['report_header'] = $exams_by_course;
            $this->data['report_data'] = DB::select($report_query);
        }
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
                c.examination_id = ".$request->exam_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                      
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
            JOIN users as u on u.id=rd.student_id    
            WHERE
                rd.examination_id = ".$request->exam_id."
            GROUP BY
                rd.student_id

            ORDER BY get_marks DESC) as t1 

            ");

          






             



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



        /*


        if($request->term_id)
        {

            $sql = DB::select("

                SELECT
                t3.`user_id`
                ,t3.`term_id`
                ,t3.course_id
                ,t3.title
                ,t3.course_code
                ,COALESCE(t3.total_content,0) as total_content

                ,t3.exam_type
                ,sum(t3.exam) as total_exam
                ,sum(t3.attemp_exam) as total_attemp_exam
                ,sum(t3.asessment) as total_asessment
                ,sum(t3.attemp_asessment) as total_attemp_asessment
                ,sum(t3.quize) as total_quize
                ,sum(t3.attemp_quize) as total_attemp_quize
                  
                FROM
                (

                select
                t1.*
                ,t2.exam_type
                ,if(t2.exam_type = 'e',1,0) as exam
                ,if(t2.exam_type = 'a',1,0) as asessment
                ,if(t2.exam_type = 'q',1,0) as quize
                
                      
                ,t2.examination_id
                ,t2.examination_name_id

                ,t2.student_id
                ,t2.start_time
                ,t2.end_at
                FROM
                (

                SELECT
                    
                     cs.`course_student_id`
                    ,cs.`course_id`
                    ,cs.`section_id`
                    ,cs.`user_id`
                    ,cs.`term_id`
                    ,c.title
                    ,c.course_code
                    ,count(cc.course_content_id) as total_content
                   
                    
                    
                FROM
                    `adm_tran_course_student` as cs
                    JOIN courses as c on cs.course_id = c.id
                    JOIN adm_tran_course_structure as cstr on cstr.course_id = c.id
                    LEFT JOIN adm_tran_course_structure_content_session as cscs on cscs.course_structure_id = cstr.course_structure_id and cscs.course_content_id is not null
                    left JOIN adm_tran_course_content as cc on cc.course_content_id = cscs.course_content_id
                    -- LEFT JOIN adm_tran_course_student_performance as csp on csp.course_structure_content_session_id = cscs.course_structure_content_session_id and cs.user_id = csp.student_id
                    
                WHERE
                   
                    c.term_id=".$request->term_id."
                
                   GROUP by cs.course_id) as t1
                   
                   left JOIN
                   (
                       SELECT
                    e.exam_type
                    ,e.examination_id
                    ,e.examination_name_id
                    ,ecd.course_id
                  
                FROM
                    `adm_tran_examination` as e
                    JOIN adm_mst_examination_configuration as ec on e.exam_configuration_id=ec.examination_configuration_id
                    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id and ecd.course_id is not null
                    -- JOIN adm_tran_assign_exam_student as aes on aes.examination_id = e.examination_id
                       
                    ) as t2 on t1.course_id = t2.course_id and t1.user_id = t2.student_id
                      ) as t3 where t3.course_id is not null and t3.user_id is not null GROUP by t3.user_id,t3.exam_type,t3.course_id;

            ");

                
            dd($sql);
            $this->data['reports_result'] = $sql;

        }*/
        return view(view_teacher.'.reports.term', $this->data);
    }

    public function attendance_report(Request $request)
    {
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
                                    WHERE 
                                        sa.teacher_id = ".Auth::User()->id." AND r.course_id = ".$request->course_id;
            if($request->section_id)
            {
                $class_taken_query .= " AND r.section_id = ".$request->section_id;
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
                        WHERE
                            sa.teacher_id = ".Auth::User()->id." AND r.course_id = ".$request->course_id;

                    if($request->section_id)
                    {
                        $low_attendance_query .= " AND r.section_id = ".$request->section_id;
                    }

                    $low_attendance_query .= " GROUP BY sa.student_id HAVING total < 75) as t1";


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
                                INNER JOIN users u ON
                                    u.id = sa.student_id
                                WHERE
                                    sa.teacher_id = ".Auth::User()->id." AND r.course_id = ".$request->course_id;
            if($request->section_id) {
                $report_query   .=  " AND r.section_id = ".$request->section_id;
            }

            $report_query .= " GROUP BY
                                    sa.student_id) as t1
                                INNER JOIN adm_tran_program_student ps ON
                                    ps.user_id = t1.student_id";
            
            $this->data['report_data'] = DB::select($report_query);
            
            //dd($this->data['report_data']);
        }
        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
        return view(view_teacher.'.reports.attendance', $this->data);
    }


  public function running_exam(Request $request)
  {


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
            c.client_id = ".Auth::User()->client_id." AND NOW() BETWEEN c.start_time AND c.end_at
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND  NOW() BETWEEN c.start_time AND c.end_at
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
            c.client_id = ".Auth::User()->client_id." AND CURDATE() BETWEEN  DATE_FORMAT(c.start_time, '%Y-%m-%d') AND  DATE_FORMAT(c.end_at, '%Y-%m-%d')
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND CURDATE() BETWEEN  DATE_FORMAT(c.start_time, '%Y-%m-%d') AND  DATE_FORMAT(c.end_at, '%Y-%m-%d')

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
            c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND now() <= c.start_time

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
            c.client_id = ".Auth::User()->client_id." AND now() >= c.end_at
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND now() >= c.end_at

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
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition."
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
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id


    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition."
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


        $this->data['title'] = "Student Marks";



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
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id

    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition."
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

   
    $this->data['title'] = "Student Attendence Log";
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
        WHEN NOW() BETWEEN e.start_time and e.end_at THEN 
        if(es.start_time,
           IF(es.end_at,'c','on_going')
           ,'na')
         WHEN e.end_at < NOW() THEN
         if(es.start_time,
           IF(es.end_at,'c','In_com')
           ,'a'
           )
         ELSE
         'N_start'
         
    END AS exam_status,
    u.*
    FROM
        `adm_tran_assign_exam_student` AS es
    JOIN adm_tran_examination as e on e.examination_id = es.examination_id    
    JOIN users AS u
    ON
        es.student_id = u.id
    WHERE
        es.examination_id = ".$examination_id." ".$costom_condition
    );

    return view(view_teacher.'.reports.attendence_exam', $this->data);
  }

  public function marks_exam(Request $request,$examination_id)
  {



    $this->data['examination_id'] = $examination_id;

    $this->data['title'] = "Student Marks of Examination";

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
        JOIN users as u on u.id=rd.student_id    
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
        JOIN users as u on u.id=rd.student_id    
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
        JOIN users as u on u.id=rd.student_id    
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
    $this->data['title'] = "Student Examination Summary";






    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);



    return view(view_teacher.'.reports.student_deatils', $this->data);
  }

  /*Course Report*/

  public function todays_course(Request $request)
  {
    $this->data['title'] = "Today's Classes";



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



    $this->data['running_exam_list'] = DB::Select("SELECT c.id,se.section_id ,r.routine_id, r.date ,r.start_time,r.end_time ,r.routine_type ,r.location ,c.title ,u.fname ,u.mname ,u.lname ,se.name as section FROM `adm_tran_routine` as r JOIN courses as c on c.id = r.course_id JOIN users as u on u.id = r.user_id JOIN adm_mst_section as se on se.section_id = r.section_id WHERE r.date = CURDATE() ".$costom_condition." AND r.client_id =".Auth::User()->client_id);




  
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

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
    -- ,se.name as section
    ,p.name as program
    ,count(cs.user_id) as student

    FROM
    `courses` as c
    JOIN adm_tran_course_student as cs on cs.course_id = c.id 
    -- JOIN adm_mst_section as se on se.section_id = cs.section_id
    JOIN adm_mst_program as p on p.program_id = c.program_id
    WHERE
    c.client_id = ".Auth::User()->client_id." ".$costom_condition."
    GROUP by c.id,c.term_id,c.program_id;



    ");

    //dd($this->data['running_exam_list']);

    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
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
            u.mobile
         
        FROM
            `adm_tran_course_student` AS cs
    
        JOIN users AS u
        ON
            u.id = cs.user_id
      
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


    $this->data['running_exam_list'] = DB::Select("SELECT c.title ,se.name as section ,p.name as program ,count(cs.user_id) as teacher ,GROUP_CONCAT(CONCAT(u.fname,' ',u.lname)) as teacher_name FROM `courses` as c JOIN adm_trn_course_user as cs on cs.course_id = c.id JOIN adm_mst_section as se on se.section_id = cs.section_id JOIN adm_mst_program as p on p.program_id = c.program_id JOIN users as u on u.id = cs.user_id WHERE c.client_id = ".Auth::User()->client_id." ".$costom_condition." GROUP by c.id,c.term_id,c.program_id,se.section_id;");

    //dd($this->data['running_exam_list']);


    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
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




    $this->data['running_exam_list'] = DB::Select("SELECT c.id ,se.section_id ,c.title ,se.name as section ,p.name as program ,count(sa.student_id) as number_student FROM `adm_trn_student_attendence` as sa JOIN adm_tran_routine as r on r.routine_id = sa.routine_id JOIN courses as c on c.id = r.course_id and c.program_id = r.program_id JOIN adm_mst_section as se on se.section_id = r.section_id JOIN adm_mst_program as p on p.program_id = c.program_id WHERE sa.client_id = ".Auth::User()->client_id." ".$costom_condition." GROUP BY c.id,c.program_id,se.section_id");

    //dd($this->data['running_exam_list']);


    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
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



        $this->data['running_exam_list'] = DB::Select("SELECT u.id ,u.fname ,u.mname ,u.lname ,u.email ,if(sa.student_attendence_id,'Pasent','Absent') as attendence_satus FROM `adm_tran_routine` as r JOIN courses as c on c.id = r.course_id JOIN adm_tran_course_student as cs on cs.course_id = c.id JOIN users as u on u.id = cs.user_id LEFT join adm_trn_student_attendence as sa on sa.routine_id = r.routine_id and u.id = sa.student_id WHERE r.routine_id = ".$routine_id." ".$costom_condition);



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
                if(sa.attendence_type=1,'p','a'),
                'N_start'
            ) AS status
        FROM
            `adm_tran_routine` AS r
        JOIN courses AS c
        ON
            c.id = r.course_id
        JOIN adm_tran_course_student AS cs
        ON
            cs.course_id = c.id
        JOIN users AS u
        ON
            u.id = cs.user_id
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

}