<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use DataTables;
use Session;
use Validator;
use Carbon\Carbon;

use App\Course;
use App\RoutineModel;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\AcademicStructModel;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\User;
use App\RoleModel;
use App\SectionModel;

use App\CommonModel;
use App\ProgramStudentModel;
use App\ExaminationModel;

use App\Models\LessonPlan;

class LiveExamController extends Controller
{
    public function today(Request $request)
    {

      
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_type_id'] = isset($request->exam_type_id) ? $request->exam_type_id : NULL;
        $this->data['status'] = isset($request->status) ? $request->status : NULL;

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['exam_types'] = ExaminationNameModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get(['examination_name_id','name']);

        /*Report data*/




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
        if($request->input('exam_type_id'))
        {

            $costom_condition .= " AND c.examination_name_id ='".$request->input('exam_type_id')."' ";

        }
        $costom_condition .= " AND NOW() BETWEEN elps.start_time AND elps.end_time ";



        $this->data['running_exam_list'] = DB::Select("

        SELECT t1.*
        ,COUNT(es.student_id) as total_student
        ,SUM(IF(es.start_time,1,0)) as attendent_student
        ,SUM(IF(es.end_at,1,0)) as submite_student
        ,SUM(IF(es.all_question_one_file_upload IS NOT NULL AND es.all_question_one_file_upload != '' AND es.all_question_one_file_upload != 0, 1, 0)) as files_uploaded
        FROM
        (   
            SELECT
            c.examination_id,
            en.name AS exam_type,
            elps.start_time,
            elps.end_time as end_at,
            case
                when NOW() BETWEEN elps.start_time AND elps.end_time then 'Running'
                when now() <= elps.start_time then 'Upcoming'
                when now() >= elps.end_time then 'Completed'
                else 'no'
            end as status,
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
            JOIN adm_mst_examination_name AS en ON en.examination_name_id = c.examination_name_id
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
            JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.examination_id = c.examination_id
            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
            WHERE c.exam_type = 'e' AND c.client_id = ".Auth::User()->client_id." ".$costom_condition." AND elps.start_time IS NOT NULL
            GROUP BY
            c.examination_id
        ) as t1

        LEFT JOIN (select aes.* from adm_tran_assign_exam_student as aes join users as u on u.id = aes.student_id and u.user_type='s') as es on es.examination_id = t1.examination_id
        GROUP by t1.examination_id

        ");


        // dd($this->data['running_exam_list']);




      
        /*End report data*/

        return view(theme_admin.'.live_exam.today', $this->data);
    }
  
    public function upcoming(Request $request)
    {

      
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_type_id'] = isset($request->exam_type_id) ? $request->exam_type_id : NULL;
        $this->data['status'] = isset($request->status) ? $request->status : NULL;

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['exam_types'] = ExaminationNameModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get(['examination_name_id','name']);

        /*Report data*/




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
        if($request->input('exam_type_id'))
        {

            $costom_condition .= " AND c.examination_name_id ='".$request->input('exam_type_id')."' ";

        }
        $costom_condition .= " AND now() <= elps.start_time ";



        $this->data['running_exam_list'] = DB::Select("

        SELECT t1.*
        ,COUNT(es.student_id) as total_student
        ,SUM(IF(es.start_time,1,0)) as attendent_student
        ,SUM(IF(es.end_at,1,0)) as submite_student
        ,SUM(IF(es.all_question_one_file_upload IS NOT NULL AND es.all_question_one_file_upload != '' AND es.all_question_one_file_upload != 0, 1, 0)) as files_uploaded
        FROM
        (   
            SELECT
            c.examination_id,
            en.name AS exam_type,
            elps.start_time,
            elps.end_time as end_at,
            case
                when NOW() BETWEEN elps.start_time AND elps.end_time then 'Running'
                when now() <= elps.start_time then 'Upcoming'
                when now() >= elps.end_time then 'Completed'
                else 'no'
            end as status,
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
            JOIN adm_mst_examination_name AS en ON en.examination_name_id = c.examination_name_id
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
            JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.examination_id = c.examination_id
            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
            WHERE c.exam_type = 'e' AND c.client_id = ".Auth::User()->client_id." ".$costom_condition." AND elps.start_time IS NOT NULL
            GROUP BY
            c.examination_id
        ) as t1

        LEFT JOIN (select aes.* from adm_tran_assign_exam_student as aes join users as u on u.id = aes.student_id and u.user_type='s') as es on es.examination_id = t1.examination_id
        GROUP by t1.examination_id

        ");


        // dd($this->data['running_exam_list']);




      
        /*End report data*/

        return view(theme_admin.'.live_exam.upcoming', $this->data);
    }

    public function expired(Request $request)
    {

      
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_type_id'] = isset($request->exam_type_id) ? $request->exam_type_id : NULL;
        $this->data['status'] = isset($request->status) ? $request->status : NULL;

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['exam_types'] = ExaminationNameModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get(['examination_name_id','name']);

        /*Report data*/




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
        if($request->input('exam_type_id'))
        {

            $costom_condition .= " AND c.examination_name_id ='".$request->input('exam_type_id')."' ";

        }
        $costom_condition .= " AND now() >= elps.end_time ";



        $this->data['running_exam_list'] = DB::Select("

        SELECT t1.*
        ,COUNT(es.student_id) as total_student
        ,SUM(IF(es.start_time,1,0)) as attendent_student
        ,SUM(IF(es.end_at,1,0)) as submite_student
        ,SUM(IF(es.all_question_one_file_upload IS NOT NULL AND es.all_question_one_file_upload != '' AND es.all_question_one_file_upload != 0, 1, 0)) as files_uploaded
        FROM
        (   
            SELECT
            c.examination_id,
            en.name AS exam_type,
            elps.start_time,
            elps.end_time as end_at,
            case
                when NOW() BETWEEN elps.start_time AND elps.end_time then 'Running'
                when now() <= elps.start_time then 'Upcoming'
                when now() >= elps.end_time then 'Completed'
                else 'no'
            end as status,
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
            JOIN adm_mst_examination_name AS en ON en.examination_name_id = c.examination_name_id
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
            JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.examination_id = c.examination_id
            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
            WHERE c.exam_type = 'e' AND c.client_id = ".Auth::User()->client_id." ".$costom_condition." AND elps.start_time IS NOT NULL
            GROUP BY
            c.examination_id
        ) as t1

        LEFT JOIN (select aes.* from adm_tran_assign_exam_student as aes join users as u on u.id = aes.student_id and u.user_type='s') as es on es.examination_id = t1.examination_id
        GROUP by t1.examination_id

        ");


        // dd($this->data['running_exam_list']);




      
        /*End report data*/

        return view(theme_admin.'.live_exam.expired', $this->data);
    }

    // public function attendence_exam(Request $request, $examination_id)
    // {
    //     $this->data['title'] = "Student Attendance Log";
    //     $this->data['examination_id'] = $examination_id;

    //     $custom_condition = '';

    //     // Mobile filter
    //     if ($request->input('mobile')) {
    //         $mobile = $request->input('mobile');
    //         $custom_condition .= " AND u.mobile LIKE '%" . $mobile . "%'";
    //     }

    //     // Name filter
    //     if ($request->input('name')) {
    //         $name = $request->input('name');
    //         $custom_condition .= " AND u.full_name LIKE '%" . $name . "%'";
    //     }

    //     // Status filter
    //     if ($request->input('status')) {
    //         $status = $request->input('status');
    //         if ($status == 'a') {
    //             $custom_condition .= " AND aes.start_time IS NULL";
    //         } elseif ($status == 'c') {
    //             $custom_condition .= " AND aes.start_time IS NOT NULL";
    //         }
    //     }

    //     $this->data['running_exam_list'] = DB::select("
    //         SELECT DISTINCT
    //             e.name AS `Exam Name`,
    //             up.name AS program,
    //             p.name AS semester,
    //             u.full_name AS `Student Name`,
    //             u.email AS `Email`,
    //             u.identification_number AS `Student ID`,
    //             IF(aes.all_question_one_file_upload,'Yes','No') AS `Upload Answer Sheet`,
    //             IF(aes.start_time,'Present','Absent') AS `Attemp Exam`,
    //             aes.start_time AS `Student Start`,
    //             aes.end_at AS `Student End Time`,
    //             GROUP_CONCAT(DISTINCT u_.full_name SEPARATOR ', ') AS `Invigilator Name`,
    //             GROUP_CONCAT(DISTINCT u_.email SEPARATOR ', ') AS `Invigilator Email`,
    //             e.duration AS `Duration`,
    //             elps.start_time AS `Exam Shedule From`,
    //             elps.end_time AS `Exam Shedule End At`
    //         FROM
    //             `adm_tran_assign_exam_student` AS aes
    //         JOIN adm_tran_examination AS e
    //             ON e.examination_id = aes.examination_id
    //         JOIN users AS u
    //             ON u.id = aes.student_id AND u.user_type = 's'
    //         JOIN adm_tran_program_student AS ps
    //             ON ps.user_id = aes.student_id AND ps.is_active = 'y'
    //         JOIN adm_mst_university_program AS up
    //             ON up.university_program_id = ps.university_program_id
    //         JOIN adm_mst_program AS p
    //             ON p.program_id = ps.program_id
    //         JOIN adm_tran_examination_lesson_plan_schedule AS elps
    //             ON elps.examination_id = aes.examination_id
    //         LEFT JOIN adm_tran_assign_exam_teacher AS aet 
    //             ON aet.examination_id = aes.examination_id 
    //         LEFT JOIN users AS u_ 
    //             ON u_.id = aet.teacher_id
    //         WHERE
    //             aes.examination_id = ? " . $custom_condition . "
    //         GROUP BY
    //             aes.student_id, aes.examination_id, e.name, up.name, p.name, 
    //             u.full_name, u.email, u.identification_number, 
    //             aes.all_question_one_file_upload, aes.start_time, aes.end_at,
    //             e.duration, elps.start_time, elps.end_time
    //         ORDER BY
    //             u.full_name ASC
    //     ", [$examination_id]);

    //     return view(view_admin . '.live_exam.attendence_exam', $this->data);
    // }

    public function attendence_exam(Request $request, $examination_id)
    {
        $this->data['title'] = "Student Attendance Log";
        $this->data['examination_id'] = $examination_id;
     
        $custom_condition = '';
     
        // Mobile filter
        if ($request->input('mobile')) {
            $mobile = $request->input('mobile');
            $custom_condition .= " AND u.mobile LIKE '%" . $mobile . "%'";
        }
     
        // Name filter
        if ($request->input('name')) {
            $name = $request->input('name');
            $custom_condition .= " AND u.full_name LIKE '%" . $name . "%'";
        }
     
        // Status filter
        if ($request->input('status')) {
            $status = $request->input('status');
            if ($status == 'a') {
                $custom_condition .= " AND aes.start_time IS NULL";
            } elseif ($status == 'c') {
                $custom_condition .= " AND aes.start_time IS NOT NULL";
            }
        }
     
        $this->data['running_exam_list'] = DB::select("
            SELECT DISTINCT
                e.name AS `Exam Name`,
                up.name AS program,
                p.name AS semester,
                u.full_name AS `Student Name`,
                u.email AS `Email`,
                u.identification_number AS `Student ID`,
                IF(aes.all_question_one_file_upload,'Yes','No') AS `Upload Answer Sheet`,
                IF(aes.start_time,'Present','Absent') AS `Attemp Exam`,
                aes.start_time AS `Student Start`,
                aes.end_at AS `Student End Time`,
                aes.is_answer_sheet_upload AS `Student Answer Sheet Upload`,
                aes.is_apply_for_reupload_answersheet AS `Student Answer Sheet Reupload`,
                aes.assign_exam_student_id AS assign_exam_student_id,
                aes.is_excalate AS is_excalate,
                aes.is_photo_verification_required AS is_photo_verification_required,
                aes.is_live_streaming_required AS is_live_streaming_required,
                tc_al.paper_checking_status AS is_active,
                GROUP_CONCAT(DISTINCT u_.full_name SEPARATOR ', ') AS `Invigilator Name`,
                GROUP_CONCAT(DISTINCT u_.email SEPARATOR ', ') AS `Invigilator Email`,
                e.duration AS `Duration`,
                elps.start_time AS `Exam Shedule From`,
                elps.end_time AS `Exam Shedule End At`,
                CASE
                    WHEN NOW() BETWEEN elps.start_time AND elps.end_time THEN
                        IF(aes.start_time, IF(aes.end_at, 'c', 'on_going'), 'na')
                    WHEN elps.end_time < NOW() THEN
                        IF(aes.start_time, IF(aes.end_at, 'c', 'In_com'), 'a')
                    ELSE 'N_start'
                END AS exam_status
            FROM
                `adm_tran_assign_exam_student` AS aes
            JOIN adm_tran_assign_exam_teacher_student as tc_al
                ON tc_al.assign_exam_student_id = aes.assign_exam_student_id
            JOIN adm_tran_examination AS e
                ON e.examination_id = aes.examination_id
            JOIN users AS u
                ON u.id = aes.student_id AND u.user_type = 's'
            JOIN adm_tran_program_student AS ps
                ON ps.user_id = aes.student_id AND ps.is_active = 'y'
            JOIN adm_mst_university_program AS up
                ON up.university_program_id = ps.university_program_id
            JOIN adm_mst_program AS p
                ON p.program_id = ps.program_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
                ON elps.examination_id = aes.examination_id
            LEFT JOIN adm_tran_assign_exam_teacher AS aet 
                ON aet.examination_id = aes.examination_id 
            LEFT JOIN users AS u_ 
                ON u_.id = aet.teacher_id
            WHERE
                aes.examination_id = ? " . $custom_condition . "
            GROUP BY
                aes.student_id, aes.examination_id, e.name, up.name, p.name, 
                u.full_name, u.email, u.identification_number, 
                aes.all_question_one_file_upload, aes.start_time, aes.end_at,
                e.duration, elps.start_time, elps.end_time
            ORDER BY
                u.full_name ASC
        ", [$examination_id]);
     
        return view(theme_admin . '.live_exam.attendence_exam', $this->data);
    }

    public function exam_details(Request $request, $examination_id){
      try {
        $this->data['examinations'] = ExaminationModel::join('adm_mst_examination_name as en','en.examination_name_id', 'adm_tran_examination.examination_name_id')
    ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
    ->join('adm_mst_examination_configuration_details as cd', 'cd.examination_configuration_id', 'ec.examination_configuration_id')
    ->where('adm_tran_examination.examination_id', $examination_id)
    ->select(
        'adm_tran_examination.name as exam_name',
        'en.name as exam_type',
        'ec.duration as duration',
        //DB::raw('SUM(cd.total_marks) as total_marks'),
        'ec.total_marks as total_marks',
        DB::raw('SUM(cd.total_number_question) as total_number_question')
    )
    ->first(); 

        $returnHTML = view(theme_admin.'.live_exam.exam_details_side_modal', $this->data)->render();
        return response()->json(array('success' => true, 'html'=>$returnHTML) );
      } catch (\Throwable $e) {   
        dd($e); 
        return response()->json(['errors' => "Some error occurred!"]);
      }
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


    $is_result_process_is_complete = ExaminationModel::where('examination_id', $examination_id)->where('result_process_status', 'c')->count() ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';
    
    $this->data['running_exam_list'] = DB::Select("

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
        JOIN  ".$is_result_process_is_complete." AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id  and u.user_type = 's'   
        WHERE
            rd.examination_id = ".$examination_id." ".$costom_condition."
        GROUP BY
            rd.student_id


                ");

  
   


    return view(view_admin.'.reports.marks_exam', $this->data);
  }

  public function exam_report(Request $request,$examination_id,$student_id)
  {
    
    $this->data['student_id'] = AssignExamStudentModel::where('examination_id',$examination_id)->where('student_id',$student_id)->count() ? AssignExamStudentModel::where('examination_id',$examination_id)->where('student_id',$student_id)->first()->assign_exam_student_id : 0;
    $this->data['user_info'] = User::find($student_id);

    $this->data['exam_id'] = $examination_id;
    
    $is_result_process_is_complete = ExaminationModel::where('examination_id', $examination_id)->where('result_process_status', 'c')->count() ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';
    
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
        JOIN ".$is_result_process_is_complete." AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id   and u.user_type = 's' 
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
        JOIN ".$is_result_process_is_complete." AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id    and u.user_type = 's'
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

        $get_persentage = round($get_persentage,1);

        /*Get Accuracy*/
        $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

        $get_accuracy = round($get_accuracy,1);

        /*Correct Persentage*/
        $correct_persentage = round(($my_rank->get_correct*100/$my_rank->total_question),1);



        /*In correct Persentage*/
        $incorrect_persentage = round(($my_rank->get_incorrect*100/$my_rank->total_question),1);


        /*Not Attemp*/




        $not_atm_persentage = round(($my_rank->not_attempted*100/$my_rank->total_question),1);



        /*percentile cal*/
        $percentile_cal = round((((count($this->data['Rank_list'])-$my_rank->student_rank)+1)/count($this->data['Rank_list']))*100,2);
        //dd($percentile_cal);
          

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
            'series' => [$percentile_cal],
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
      return view(view_admin.'.reports.exam', $this->data);
  }

  public function student_deatils($examination_id,$student_id)
  {
    $this->data['title'] = "Student Examination Summary";






    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);



    return view(view_admin.'.reports.student_deatils', $this->data);
  }

  /*Course Report*/

  public function todays_course(Request $request)
  {
    $this->data['title'] = "Today's Classes";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;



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



    $this->data['running_exam_list'] = DB::Select("SELECT c.id,se.section_id ,r.routine_id, r.date ,r.start_time,r.end_time ,r.routine_type ,v.name as location_name,c.title ,u.fname ,u.mname ,u.lname ,se.name as section 
        FROM `adm_tran_routine` as r 
        JOIN courses as c on c.id = r.course_id 
        JOIN users as u on u.id = r.user_id 
        JOIN adm_tran_venue as v on v.venue_id = r.location


        LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id



        JOIN adm_mst_section as se on se.section_id = trhs.section_id 
        WHERE r.date = CURDATE() ".$costom_condition." AND r.client_id =".Auth::User()->client_id);




  
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();
    

    return view(view_admin.'.reports.todays_course', $this->data);
  }


  public function student_course(Request $request)
  {
    $this->data['title'] = "Enrolled Students";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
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
        ,count(DISTINCT cs.user_id) as student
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
    return view(view_admin.'.reports.student_course', $this->data);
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
    if($request->input('full_name'))
    {
      $costom_condition .= " AND u.full_name like '%".$request->input('full_name')."%'";
    }
    if($request->input('email'))
    {
      $costom_condition .= " AND u.email like '%".$request->input('email')."%'";
    }
    $this->data['running_exam_list'] = DB::Select("
      SELECT
        u.id,
        u.fname,
        u.mname,
        u.lname,
        u.email,
        u.mobile,
        u.full_name
      FROM
        `adm_tran_course_student` AS cs
      JOIN users AS u ON u.id = cs.user_id and u.user_type = 's'
      WHERE cs.course_id = ".$course_id." ".$costom_condition." 
      GROUP BY cs.user_id");
    return view(view_admin.'.reports.course_student_list', $this->data);
  }


  public function instractor_course(Request $request)
  {

    $this->data['title'] = "Assigned Teachers";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;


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


    $this->data['running_exam_list'] = DB::Select("SELECT c.title ,se.name as section ,p.name as program ,count(cs.user_id) as teacher ,GROUP_CONCAT(CONCAT(u.fname,' ',u.lname)) as teacher_name FROM `courses` as c JOIN adm_trn_course_user as cs on cs.course_id = c.id JOIN adm_mst_section as se on se.section_id = cs.section_id JOIN adm_mst_program 
        as p on p.program_id = c.program_id JOIN users as u on u.id = cs.user_id WHERE c.client_id = ".Auth::User()->client_id." ".$costom_condition." GROUP by c.id,c.term_id,c.program_id,se.section_id;");

    //dd($this->data['running_exam_list']);


    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_admin.'.reports.instractor_course', $this->data);
  }


  public function attendence_course_list(Request $request)
  {
    $this->data['title'] = "Student Attendance";

    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;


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


    //dd(Auth::User()->client_id);

    $this->data['running_exam_list'] = DB::Select("SELECT c.id ,
    se.section_id 
    ,c.title 
    ,se.name as section 
    ,p.name as program 
    ,count(DISTINCT sa.student_id) as number_student 
    FROM `adm_trn_student_attendence` as sa 
    JOIN adm_tran_routine as r on r.routine_id = sa.routine_id 
    JOIN courses as c on c.id = r.course_id -- and c.program_id = r.program_id 



    LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id
    



    JOIN adm_mst_section as se on se.section_id = trhs.section_id 
    JOIN adm_mst_program as p on p.program_id = c.program_id 
    WHERE sa.client_id = ".Auth::User()->client_id." " .$costom_condition. " GROUP BY c.id,c.program_id,se.section_id");

    //dd($this->data['running_exam_list']);


    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_admin.'.reports.attendence_course_list', $this->data);
  }



  public function attendence_course(Request $request,$course_id)
  {

    $this->data['per_info'] =$per_info= Course::find($course_id);

    if(isset($per_info->title))
    {
       $this->data['title'] = "Day to Day Attendence of ".$per_info->title; 
    }
    else
    {
        $this->data['title'] = "";
    }
    




    $costom_condition = '';

    if($request->input('section_id'))
    {
        $costom_condition .= ' AND trhs.section_id='.$request->input('section_id');

    }

    if($request->input('date')) 
    {
        $costom_condition .= " AND DATE(r.date) = '". $request->input('date') ."'";
    }


        $this->data['running_exam_list'] = DB::Select("SELECT c.id 
        ,se.section_id 
        ,c.title 
        ,se.name as section 
        ,p.name as program 
        ,count(sa.student_id) as number_student 
        ,r.date 
        ,r.start_time 
        ,r.end_time
        ,r.routine_id 
        FROM `adm_trn_student_attendence` as sa 
        JOIN adm_tran_routine as r on r.routine_id = sa.routine_id 
        JOIN courses as c on c.id = r.course_id -- and c.program_id = r.program_id 


        LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id    



        JOIN adm_mst_section as se on se.section_id = trhs.section_id 
        JOIN adm_mst_program as p on p.program_id = c.program_id 
        WHERE sa.client_id = ".Auth::User()->client_id." ". $costom_condition." and c.id=".$course_id." GROUP BY c.id,c.program_id,se.section_id,r.routine_id;");

    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();  
    $this->data['section_list'] = SectionModel::getClientSection();
    $this->data['course_id'] = $course_id;

    return view(view_admin.'.reports.attendence_course', $this->data);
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



    return view(view_admin.'.reports.attendence_course_log', $this->data);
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

        if($request->input('full_name'))
        {
            $costom_condition .= " AND u.full_name like '%".$request->input('full_name')."%'";

        }

        if($request->input('email'))
        {
            $costom_condition .= " AND u.email like '%".$request->input('email')."%'";

        }

        $this->data['running_exam_list'] = DB::Select("


            SELECT
            u.id,
            u.fname,
            u.mname,
            u.lname,
            u.email,
            u.full_name,
            IF(
                sa.student_attendence_id,
                if(sa.attendence_type='1','p','a'),
                'N_start'
            ) AS status
        FROM
            `adm_tran_routine` AS r
        JOIN courses AS c
        ON
            c.id = r.course_id


LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id
    




        JOIN adm_tran_course_student AS cs
        ON
            cs.course_id = c.id and cs.section_id = trhs.section_id
        JOIN users AS u
        ON
            u.id = cs.user_id and u.user_type = 's'
        LEFT JOIN adm_trn_student_attendence AS sa
        ON
            sa.routine_id = r.routine_id AND u.id = sa.student_id
        WHERE
            r.routine_id = ".$routine_id." ".$costom_condition);

        //dd($this->data['running_exam_list']);

    return view(view_admin.'.reports.attendence_course_log', $this->data);
  }



  public function running_exam_attendance()
  {
    $this->data['title'] = 'Running Exam Attendance';
    return view(view_admin.'.reports.running_exam', $this->data);
  }


    public function deptprogramstaff(Request $request)
    {
        if ($request->ajax()) {
            try {
                $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                ->join('roles as r',function($join){
                $join->on('r.id','mhr.role_id')
                ->where('is_teacher_spacific','!=','y')
                ->where('student_specific','!=','y');
                })
                ->join('adm_trn_academic_structure_user_role as asur',function($join){
                $join->on('asur.user_id','users.id')
                ->on('r.id','asur.role_id');
                })
                ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                ->where('users.is_deleted','n')
                ->where('users.client_id',Auth::User()->client_id)
                ->where('users.user_type','!=','c')
                ->where(function($con){
                $con->where('users.suppot_user_type','<>','c')
                ->orWhereNull('users.suppot_user_type');
                });

                $users =$users->orderBy('users.fname');
                $users =$users->groupBy('users.id')
                ->select('users.*')
                ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name");

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('full_name', function($row){
                        return '<a href="'.route('user.profile',$row->id).'">'.$row->full_name.'</a>';
                    })
                    ->addColumn('email', function($row){
                    return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
                    })
                    ->addColumn('role_name', function($row){
                    return $row->role_name;
                    })
                    ->addColumn('semester', function($row){
                        return 'Semester-I';
                    })
                    ->rawColumns(['full_name','email'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {
            $this->data['title'] = __('adminstaticword.Staff');
            $this->data['user_type'] = 'staff';
            $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
            $this->data['is_teacher'] = false;
            $this->data['route_list'] = route('reports.deptprogramstaff');
            $this->data['programs'] = ProgramModel::getClientProgram();

            return view(view_admin.'.reports.user_staff', $this->data);
        }
    }

    public function deptprogramteacher(Request $request,$id)
    {
        $this->data['terms'] = Terms::getUniversityProgramTerms($id);
        $leatest_term = count($this->data['terms']) ? $this->data['terms'][0]->term_id : NULL;

        $this->data['id'] = $id;
        if ($request->ajax()) {
            try {
                $users = DB::table('adm_trn_course_user as cu')
                ->join('users as u', 'u.id', '=', 'cu.user_id')
                ->join('courses as c', 'c.id', '=', 'cu.course_id')
                ->join('adm_trn_term as t', function($join) {
                $join->on('t.term_id', '=', 'c.term_id')
                ->where('t.is_active', 'y');
                })
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
                ->where('upc.university_program_id', $id)
                ->groupBy('u.id')
                ->select('u.*');

                if ($request->has('search') && $request->get('search')['value']) {
                    $searchValue = $request->get('search')['value'];
                    $users->where(function($query) use ($searchValue) {
                        $query->where('u.full_name', 'like', "%{$searchValue}%")
                            ->orWhere('u.email', 'like', "%{$searchValue}%");
                    });
                }
          
                if($request->mobile_no)
                {
                    $users =$users->where('u.mobile','like','%'.$request->mobile_no.'%');
                }
                
                if($request->email)
                {
                    $users =$users->where('u.email','like','%'.$request->email.'%');
                }

                if($request->program_id)
                {
                    $users = $users->where('ps.program_id',$request->program_id);
                }

                

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('full_name', function($row){
                        return '<a href="'.route('user.profile',$row->id).'">'.$row->full_name.'</a>';
                    })
                    ->addColumn('email', function($row){
                    return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
                    })
                 

                    ->addColumn('action', function($row){
                        $btn = '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="text-primary ti ti-dots-vertical"></i>
                                  </a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">
                                    <a href="' . route('errors.featurelaunchsoon') . '" class="dropdown-item change-status">Semester wise class</a>
                                  </div>
                                </div>';
                        return $btn;
                    })
                    

                    ->rawColumns(['full_name','email','action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {

            $this->data['title'] = __('adminstaticword.teacher');
            $this->data['user_type'] = 'teacher';
            //$this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
            $this->data['is_teacher'] = true;
            $this->data['route_list'] = route('reports.deptprogramteacher',$id);
            $this->data['programs'] = ProgramModel::getClientProgram();
           // $this->data['terms'] = Terms::getClientTerms();
            //dd($this->data['terms']);

            return view(view_admin.'.reports.user_teacher', $this->data);
        }
    }

    public function deptprogramstudent(Request $request,$id)
    {
        $this->data['id'] = $id;
        if ($request->ajax()) {
            try {
                $users = ProgramStudentModel::join('adm_trn_term as t',function($join){
                    $join->on('t.term_id','adm_tran_program_student.term_id')
                    ->where('t.is_active','y');
                })
                ->join('users',function($join){
                    $join->on('users.id','adm_tran_program_student.user_id')
                    ->where('users.status','1');
                }) 
                ->join('adm_mst_program as p','p.program_id','adm_tran_program_student.program_id')
                ->join('adm_tran_program_student as ps',function($join) {
                    $join->on('ps.user_id','users.id')
                         ->where('ps.is_active','y');
                  })
              ->where('users.is_deleted','n')
              ->where('adm_tran_program_student.client_id',Auth::User()->client_id)
              ->where('adm_tran_program_student.university_program_id',$id)
              ->where('adm_tran_program_student.is_active','y')
              ->select('users.*','p.name as program_name','adm_tran_program_student.program_student_id');

              if ($request->has('search') && $request->get('search')['value']) {
                    $searchValue = $request->get('search')['value'];
                    $users->where(function($query) use ($searchValue) {
                        $query->where('users.full_name', 'like', "%{$searchValue}%")
                            ->orWhere('users.email', 'like', "%{$searchValue}%")
                            ->orWhere('p.name', 'like', "%{$searchValue}%");
                    });
                }

                if($request->mobile_no)
                {
                    $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
                }

                if($request->email)
                {
                    $users =$users->where('users.email','like','%'.$request->email.'%');
                }

                if($request->program_id)
                {
                    $users = $users->where('ps.program_id',$request->program_id);
                }

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('full_name', function($row){
                        return '<a href="'.route('student.profile',$row->id).'">'.$row->full_name.'</a>';
                    })
                    ->addColumn('email', function($row){
                    return '<a href="'.route('student.profile',$row->id).'">'.$row->email.'</a>';
                    })
                   
                    ->addColumn('semester', function($row){
                        return $row->program_name;
                    })

                    ->addColumn('action', function($row){
                        $btn = '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="text-primary ti ti-dots-vertical"></i>
                                  </a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">
                                    <a href="' . route('student.course_details',$row->id) . '" class="dropdown-item">View course details</a>
                                  </div>
                                </div>';
                        return $btn;
                    })

                    ->rawColumns(['full_name','email','action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {

            $this->data['title'] = __('adminstaticword.Student');
            $this->data['user_type'] = 'student';
            $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
            $this->data['is_student'] = true;
            $this->data['is_teacher'] = false;
            $this->data['route_list'] = route('reports.deptprogramstudent',$id);
            $this->data['programs'] = ProgramModel::getClientProgram($id);


            return view(view_admin.'.reports.user_student', $this->data);
        }
    }

    public function teacher_activity_course_progress(Request $request)
    {
        $term_id = $request->term_id;
        $university_program_id = $request->university_program_id;
        $program_id = $request->program_id;
        $teacher_id = $request->teacher_id;

        $this->data['term_id'] = $term_id;
        $this->data['university_program_id'] = $university_program_id;
        $this->data['program_id'] = $program_id;
        $this->data['user_id'] = $teacher_id;

        $this->data['qparam'] = '';
        if ($term_id && $university_program_id && $program_id && $teacher_id) {
            $this->data['qparam'] = '?term_id=' . $term_id . '&university_program_id=' . $university_program_id . '&program_id=' . $program_id . '&teacher_id=' . $teacher_id;
        }

        $this->data['report_data'] = [];
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
        $this->data['programs'] = UniversityProgramModel::getClientProgram();
        $this->data['lesson_details'] = [];

        if ($term_id && $university_program_id && $program_id && $teacher_id) {
            // dd($term_id, $university_program_id, $program_id, $teacher_id);
            $this->data['lesson_plans_list'] = LessonPlan::course_progress($term_id, $university_program_id, $program_id, $teacher_id);
            // dd($this->data['lesson_plans_list']);
        }

        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();



        return view(view_admin . '.reports.teacher_activity_course_progress', $this->data);
    }


    public function teacher_activity_lession_plan(Request $request, $user_id, $term_id, $course_id)
    {
        // $university_program_id = $request->university_program_id;
        // $program_id = $request->program_id;
        // $teacher_id = $request->teacher_id;

        // $this->data['lesson_plan_details'] = LessonPlan::teacher_activity_lession_plan($university_program_id, $program_id, $teacher_id);
        $teachers = DB::table('adm_tran_course_student as acs')
                ->join('adm_trn_course_user as acu', function($join) {
                    $join->on('acs.course_id', '=', 'acu.course_id')
                         ->on('acs.section_id', '=', 'acu.section_id');
                })
                ->join('users as u', 'acu.user_id', '=', 'u.id')
                ->groupBy('u.id')
                //->where('acs.user_id', $userId)
                ->where('acs.course_id', $course_id)
                ->where('acu.client_id', Auth::user()->client_id)->get();
        $this->data['teachers'] = $teachers;

        $this->data['user_id'] = $user_id;
        $this->data['term_id'] = $term_id;
        $this->data['course_id'] = $course_id;


        if ($user_id && $term_id && $course_id) {

            // dd($user_id, $term_id, $course_id);
            $this->data['lesson_plans_list'] = LessonPlan::teacher_report_lesson_plan($user_id, $term_id, $course_id);

            // dd($this->data['lesson_plans_list']);
        }

        return view(view_admin . '.reports.teacher_activity_lession_plan', $this->data);
    }

    public function ajaxTeacherLessonPlan(Request $request)
    {
        $teacher_id = $request->teacher_id;
        $term_id = $request->term_id;
        $course_id = $request->course_id;

        if ($teacher_id && $term_id && $course_id) {
            $lessonPlans = LessonPlan::teacher_report_lesson_plan($teacher_id, $term_id, $course_id);

            return response()->json([
                'success' => true,
                'lesson_plans_list' => $lessonPlans,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid Data'
        ]);
    }

     // public function class_allotment_report(Request $request)
    // {
    //   $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    //   if ($request->ajax()) 
    //   {
    //     $teacher_id = $request->teacher_id;
    //     $report_data =  Course::where('courses.client_id', '=' , Auth::User()->client_id)
    //                           ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
    //                           ->Join('adm_trn_term as t','t.term_id','courses.term_id')
    //                           ->Join('adm_mst_program as p','p.program_id','courses.program_id')
    //                           ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
    //                           ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
    //                           ->join('users as u','cu.user_id','u.id')
    //                           ->where('cu.user_id', $teacher_id)

    //                         //   ->where('cu.user_id',Auth::User()->id)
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
    //   $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);

    //   return view(view_admin.'.reports.class_allotment', $this->data);
    // }

    public function class_allotment_report(Request $request)
{
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    
    if ($request->ajax()) {
        $teacher_id = $request->teacher_id;
        
        if (!$teacher_id) {
            return DataTables::of(collect([]))->make(true);
        }
        
        $report_data = Course::where('courses.client_id', '=', Auth::User()->client_id)
            ->Join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
            ->Join('adm_trn_term as t', 't.term_id', 'courses.term_id')
            ->Join('adm_mst_program as p', 'p.program_id', 'courses.program_id')
            ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'courses.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', 'upc.university_program_id')
            ->join('users as u', 'cu.user_id', 'u.id')
            ->where('cu.user_id', $teacher_id)
            ->when($request->term_id, function ($q) use ($request) {
                $q->where('courses.term_id', $request->term_id);
            })
            ->when($request->university_program_id, function ($q) use ($request) {
                $q->where('upc.university_program_id', $request->university_program_id);
            })
            ->when($request->course_id, function ($q) use ($request) {
                $q->where('courses.id', $request->course_id);
            })
            ->when($request->semester_program_id, function ($q) use ($request) {
                $q->where('courses.program_id', $request->semester_program_id);
            })
            ->when($parentChildAccount, function ($q) use ($parentChildAccount) {
                $q->whereIn('courses.academic_struct_id', $parentChildAccount);
            })
            ->orderBy('p.name', 'asc')
            ->selectRaw("
                t.term_name AS term,
                up.name AS program,
                p.name AS semester,
                courses.title,
                courses.id AS course_id,
                t.term_id
            ")
            ->get();
        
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
            
            $weeklyClasses = DB::table('adm_tran_routine')
                ->where('course_id', $item->course_id)
                ->where('user_id', $teacher_id)
                ->where('routine_categories', 'Classes')
                ->where('is_active', 'y')
                ->whereBetween('date', [$weekStart->format('Y-m-d'), $currentDate->format('Y-m-d')])
                ->count();
            
            $monthlyClasses = DB::table('adm_tran_routine')
                ->where('course_id', $item->course_id)
                ->where('user_id', $teacher_id)
                ->where('routine_categories', 'Classes')
                ->where('is_active', 'y')
                ->whereBetween('date', [$monthStart->format('Y-m-d'), $currentDate->format('Y-m-d')])
                ->count();
            
            $termWiseClasses = 0;
            if ($termStart && $termEnd) {
                $termWiseClasses = DB::table('adm_tran_routine')
                    ->where('course_id', $item->course_id)
                    ->where('user_id', $teacher_id)
                    ->where('routine_categories', 'Classes')
                    ->where('is_active', 'y')
                    ->whereBetween('date', [$termStart->format('Y-m-d'), $termEnd->format('Y-m-d')])
                    ->count();
            }
            
            $item->weekly = $weeklyClasses;
            $item->monthly = $monthlyClasses;
            $item->term_wise = $termWiseClasses;
            
            unset($item->course_id);
            unset($item->term_id);
        }
        
        return DataTables::of($report_data)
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
    $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    
    return view(view_admin.'.reports.class_allotment', $this->data);
}


}