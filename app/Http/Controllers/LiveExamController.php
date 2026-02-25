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
use App\AssignExamTeacherStudentModel;

use App\Models\LessonPlan;

class LiveExamController extends Controller
{
    public function today(Request $request)
    {
        if(!permissionCheck(['live_exam','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        $currentDateTime = Carbon::now('Asia/Kolkata');
        $currentDate = Carbon::today('Asia/Kolkata');

        // dd($currentDateTime);
        
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_type_id'] = isset($request->exam_type_id) ? $request->exam_type_id : NULL;
        $this->data['status'] = isset($request->status) ? $request->status : NULL;

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['exam_types'] = ExaminationNameModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get(['examination_name_id','name']);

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

        // $costom_condition .= " AND CURDATE() BETWEEN DATE(elps.start_time) AND DATE(elps.end_time) ";
        // $costom_condition .= " AND now() < elps.end_time ";

        $costom_condition .= " AND '".$currentDate->format('Y-m-d')."' BETWEEN DATE(elps.start_time) AND DATE(elps.end_time) ";
        $costom_condition .= " AND '".$currentDateTime->format('Y-m-d H:i:s')."' < elps.end_time ";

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
                    when '".$currentDateTime->format('Y-m-d H:i:s')."' BETWEEN elps.start_time AND elps.end_time then 'Running'
                    when '".$currentDateTime->format('Y-m-d H:i:s')."' <= elps.start_time then 'Upcoming'
                    when '".$currentDateTime->format('Y-m-d H:i:s')."' >= elps.end_time then 'Completed'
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

        if (empty($this->data['running_exam_list'])) {
            $this->data['no_exams_message'] = 'No exams are scheduled for today.';
        }

        return view(theme_admin.'.live_exam.today', $this->data);
    }
  
    public function upcoming(Request $request)
    {
      if(!permissionCheck(['live_exam','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }

        $currentDateTime = Carbon::now('Asia/Kolkata');
        $currentDate = Carbon::today('Asia/Kolkata');
      
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_type_id'] = isset($request->exam_type_id) ? $request->exam_type_id : NULL;
        $this->data['status'] = isset($request->status) ? $request->status : NULL;

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['exam_types'] = ExaminationNameModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get(['examination_name_id','name']);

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
        //$costom_condition .= " AND now() <= elps.start_time ";
        // $costom_condition .= " AND CURDATE() < DATE(elps.start_time)";
        $costom_condition .= " AND '".$currentDate->format('Y-m-d')."' < DATE(elps.start_time)";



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
                when '".$currentDateTime->format('Y-m-d H:i:s')."' BETWEEN elps.start_time AND elps.end_time then 'Running'
                when '".$currentDateTime->format('Y-m-d H:i:s')."' <= elps.start_time then 'Upcoming'
                when '".$currentDateTime->format('Y-m-d H:i:s')."' >= elps.end_time then 'Completed'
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

        return view(theme_admin.'.live_exam.upcoming', $this->data);
    }

    public function expired(Request $request)
    {
      if(!permissionCheck(['live_exam','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }

        $currentDateTime = Carbon::now('Asia/Kolkata');
        $currentDate = Carbon::today('Asia/Kolkata');
      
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
        // $costom_condition .= " AND now() >= elps.end_time ";
        $costom_condition .= " AND '".$currentDateTime->format('Y-m-d H:i:s')."' >= elps.end_time ";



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
                when '".$currentDateTime->format('Y-m-d H:i:s')."' BETWEEN elps.start_time AND elps.end_time then 'Running'
                when '".$currentDateTime->format('Y-m-d H:i:s')."' <= elps.start_time then 'Upcoming'
                when '".$currentDateTime->format('Y-m-d H:i:s')."' >= elps.end_time then 'Completed'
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
    //     if(!permissionCheck(['live_exam_attendance','All Permission']))
    //     {
    //         return redirect()->back()->withErrors(trans('flash.NoPermission'));
    //     }
    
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
    //             main_data.*,
    //             invigilator_data.invigilator_names AS `Invigilator Name`,
    //             invigilator_data.invigilator_emails AS `Invigilator Email`
    //         FROM (
    //             SELECT DISTINCT
    //                 e.name AS `Exam Name`,
    //                 up.name AS program,
    //                 p.name AS semester,
    //                 u.full_name AS `Student Name`,
    //                 u.email AS `Email`,
    //                 u.identification_number AS `Student ID`,
    //                 IF(aes.all_question_one_file_upload,'Yes','No') AS `Upload Answer Sheet`,
    //                 IF(aes.start_time,'Present','Absent') AS `Attemp Exam`,
    //                 aes.start_time AS `Student Start`,
    //                 aes.end_at AS `Student End Time`,
    //                 aes.is_answer_sheet_upload AS `Student Answer Sheet Upload`,
    //                 aes.is_apply_for_reupload_answersheet AS `Student Answer Sheet Reupload`,
    //                 aes.assign_exam_student_id AS assign_exam_student_id,
    //                 aes.is_excalate AS is_excalate,
    //                 aes.updated_at AS updated_at,
    //                 aes.is_photo_verification_required AS is_photo_verification_required,
    //                 aes.is_live_streaming_required AS is_live_streaming_required,
    //                 tc_al.paper_checking_status AS is_active,
    //                 e.duration AS `Duration`,
    //                 elps.start_time AS `Exam Shedule From`,
    //                 elps.end_time AS `Exam Shedule End At`,
    //                 IF(elps.end_time < NOW(), 'y', 'n') AS `is_exam_schedule_ended`,
    //                 -- Get the sum of pass_marks and questions per exam (not per student)
    //                 exam_config.pass_marks as pass_marks,
    //                 exam_config.total_marks as total_marks,
    //                 exam_config.max_attempt_question as max_attempt_question,
    //                 exam_config.total_number_question as total_number_question,
    //                 CASE
    //                     WHEN NOW() BETWEEN elps.start_time AND elps.end_time THEN
    //                         IF(aes.start_time, IF(aes.end_at, 'c', 'on_going'), 'na')
    //                     WHEN elps.end_time < NOW() THEN
    //                         IF(aes.start_time, IF(aes.end_at, 'c', 'In_com'), 'a')
    //                     ELSE 'N_start'
    //                 END AS exam_status,
    //                 aes.examination_id
    //             FROM
    //                 `adm_tran_assign_exam_student` AS aes
    //             JOIN adm_tran_assign_exam_teacher_student as tc_al
    //                 ON tc_al.assign_exam_student_id = aes.assign_exam_student_id
    //             JOIN adm_tran_examination AS e
    //                 ON e.examination_id = aes.examination_id
    //             JOIN adm_mst_examination_configuration as ec 
    //                 ON ec.examination_configuration_id = e.exam_configuration_id
    //             JOIN users AS u
    //                 ON u.id = aes.student_id AND u.user_type = 's'
    //             JOIN adm_tran_program_student AS ps
    //                 ON ps.user_id = aes.student_id AND ps.is_active = 'y'
    //             JOIN adm_mst_university_program AS up
    //                 ON up.university_program_id = ps.university_program_id
    //             JOIN adm_mst_program AS p
    //                 ON p.program_id = ps.program_id
    //             JOIN adm_tran_examination_lesson_plan_schedule AS elps
    //                 ON elps.examination_id = aes.examination_id
    //             -- Separate subquery for exam configuration to avoid duplication
    //             JOIN (
    //                 SELECT 
    //                     ec.examination_configuration_id,
    //                     ec.total_marks,
    //                     SUM(cd.pass_marks) as pass_marks,
    //                     SUM(cd.max_attempt_question) as max_attempt_question,
    //                     SUM(cd.total_number_question) as total_number_question
    //                 FROM adm_mst_examination_configuration as ec
    //                 JOIN adm_mst_examination_configuration_details as cd 
    //                     ON cd.examination_configuration_id = ec.examination_configuration_id
    //                 GROUP BY ec.examination_configuration_id, ec.total_marks
    //             ) as exam_config ON exam_config.examination_configuration_id = ec.examination_configuration_id
    //             WHERE
    //                 aes.examination_id = ? " . $custom_condition . "
    //         ) as main_data
    //         LEFT JOIN (
    //             -- Get teachers assigned to specific students
    //             SELECT 
    //                 tc_al.assign_exam_student_id,
    //                 GROUP_CONCAT(DISTINCT u_.full_name SEPARATOR ', ') AS invigilator_names,
    //                 GROUP_CONCAT(DISTINCT u_.email SEPARATOR ', ') AS invigilator_emails
    //             FROM adm_tran_assign_exam_teacher_student as tc_al
    //             JOIN adm_tran_assign_exam_teacher AS aet ON aet.assign_exam_teacher_id = tc_al.assign_exam_teacher__id
    //             LEFT JOIN users AS u_ ON u_.id = aet.teacher_id
    //             GROUP BY tc_al.assign_exam_student_id
    //         ) as invigilator_data ON invigilator_data.assign_exam_student_id = main_data.assign_exam_student_id
    //         ORDER BY
    //             main_data.`Student Name` ASC
    //     ", [$examination_id]);
    
    //     $this->data['exam_name'] = count($this->data['running_exam_list']) > 0 ? $this->data['running_exam_list'][0]->{"Exam Name"} : 'N/A';
    //     $this->data['conducted_on'] = count($this->data['running_exam_list']) > 0 ? $this->data['running_exam_list'][0]->{"Exam Shedule From"} : 'N/A';
    //     $this->data['total_marks'] = count($this->data['running_exam_list']) > 0 ? $this->data['running_exam_list'][0]->total_marks : 'N/A';
    //     $this->data['total_number_question'] = count($this->data['running_exam_list']) > 0 ? $this->data['running_exam_list'][0]->total_number_question : 'N/A';
    //     $this->data['duration'] = count($this->data['running_exam_list']) > 0 ? $this->data['running_exam_list'][0]->{"Duration"} : 'N/A';
    //     $this->data['pass_marks'] = count($this->data['running_exam_list']) > 0 ? $this->data['running_exam_list'][0]->pass_marks : 'N/A';
     
    //     return view(theme_admin . '.live_exam.attendence_exam', $this->data);
    // }

    public function attendence_exam(Request $request, $examination_id)
    {
        if(!permissionCheck(['live_exam_attendance','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        $this->data['title'] = "Student Attendance Log";
        $this->data['examination_id'] = $examination_id;

        // Debug: Check if examination_id exists
        $exam_exists = DB::selectOne("SELECT COUNT(*) as count FROM adm_tran_examination WHERE examination_id = ?", [$examination_id]);
        if ($exam_exists->count == 0) {
            // Log or handle the case where examination doesn't exist
            $this->data['debug_message'] = "Examination ID {$examination_id} not found";
        }

        // Get exam details separately
        $examination_details = DB::selectOne("
            SELECT 
                e.name AS exam_name,
                e.duration AS duration,
                elps.start_time AS conducted_on,
                ec.total_marks AS total_marks,
                exam_config.pass_marks as pass_marks,
                exam_config.total_number_question as total_number_question
            FROM adm_tran_examination AS e
            JOIN adm_mst_examination_configuration as ec 
                ON ec.examination_configuration_id = e.exam_configuration_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
                ON elps.examination_id = e.examination_id
            JOIN (
                SELECT 
                    ec.examination_configuration_id,
                    SUM(cd.pass_marks) as pass_marks,
                    SUM(cd.total_number_question) as total_number_question
                FROM adm_mst_examination_configuration as ec
                JOIN adm_mst_examination_configuration_details as cd 
                    ON cd.examination_configuration_id = ec.examination_configuration_id
                GROUP BY ec.examination_configuration_id
            ) as exam_config ON exam_config.examination_configuration_id = ec.examination_configuration_id
            WHERE e.examination_id = ?
        ", [$examination_id]);

        // Set exam details data
        $this->data['exam_name'] = $examination_details ? $examination_details->exam_name : 'N/A';
        $this->data['conducted_on'] = $examination_details ? $examination_details->conducted_on : 'N/A';
        $this->data['total_marks'] = $examination_details ? $examination_details->total_marks : 'N/A';
        $this->data['total_number_question'] = $examination_details ? $examination_details->total_number_question : 'N/A';
        $this->data['duration'] = $examination_details ? $examination_details->duration : 'N/A';
        $this->data['pass_marks'] = $examination_details ? $examination_details->pass_marks : 'N/A';

        // Build custom conditions with proper escaping
        $custom_condition = '';
        $binding_params = [$examination_id];

        // Mobile filter
        if ($request->filled('mobile')) {
            $custom_condition .= " AND u.mobile LIKE ?";
            $binding_params[] = '%' . $request->input('mobile') . '%';
        }

        // Name filter
        if ($request->filled('name')) {
            $custom_condition .= " AND u.full_name LIKE ?";
            $binding_params[] = '%' . $request->input('name') . '%';
        }

        // Status filter
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status == 'a') {
                $custom_condition .= " AND aes.start_time IS NULL";
            } elseif ($status == 'c') {
                $custom_condition .= " AND aes.start_time IS NOT NULL";
            }
        }

        // Debug: Check base student assignments
        $base_count = DB::selectOne("
            SELECT COUNT(*) as count 
            FROM adm_tran_assign_exam_student AS aes 
            WHERE aes.examination_id = ?
        ", [$examination_id]);
        
        $this->data['debug_base_count'] = $base_count ? $base_count->count : 0;

        // Simplified query to check data step by step
        $basic_student_data = DB::select("
            SELECT 
                aes.assign_exam_student_id,
                u.full_name AS student_name,
                u.email,
                u.identification_number
            FROM adm_tran_assign_exam_student AS aes
            JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
            WHERE aes.examination_id = ?
            LIMIT 5
        ", [$examination_id]);
        
        $this->data['debug_basic_data'] = $basic_student_data;

        // Get running exam list (student data) - Fixed query
        $this->data['running_exam_list'] = DB::select("
            SELECT DISTINCT
                main_data.*,
                COALESCE(invigilator_data.invigilator_names, 'Not Assigned') AS `Invigilator Name`,
                COALESCE(invigilator_data.invigilator_emails, 'N/A') AS `Invigilator Email`
            FROM (
                SELECT DISTINCT
                    u.full_name AS `Student Name`,
                    u.email AS `Email`,
                    u.identification_number AS `Student ID`,
                    IF(aes.all_question_one_file_upload IS NOT NULL, 'Yes', 'No') AS `Upload Answer Sheet`,
                    IF(aes.start_time IS NOT NULL, 'Present', 'Absent') AS `Attemp Exam`,
                    aes.start_time AS `Student Start`,
                    aes.end_at AS `Student End Time`,
                    COALESCE(aes.is_answer_sheet_upload, 'n') AS `Student Answer Sheet Upload`,
                    COALESCE(aes.is_apply_for_reupload_answersheet, 'n') AS `Student Answer Sheet Reupload`,
                    aes.assign_exam_student_id AS assign_exam_student_id,
                    COALESCE(aes.is_excalate, 'n') AS is_excalate,
                    aes.updated_at AS updated_at,
                    COALESCE(aes.is_photo_verification_required, 'n') AS is_photo_verification_required,
                    COALESCE(aes.is_live_streaming_required, 'n') AS is_live_streaming_required,
                    COALESCE(tc_al.paper_checking_status, 'n') AS is_active,
                    elps.start_time AS `Exam Shedule From`,
                    elps.end_time AS `Exam Shedule End At`,
                    IF(elps.end_time < NOW(), 'y', 'n') AS `is_exam_schedule_ended`,
                    CASE
                        WHEN NOW() BETWEEN elps.start_time AND elps.end_time THEN
                            IF(aes.start_time IS NOT NULL, IF(aes.end_at IS NOT NULL, 'c', 'on_going'), 'na')
                        WHEN elps.end_time < NOW() THEN
                            IF(aes.start_time IS NOT NULL, IF(aes.end_at IS NOT NULL, 'c', 'In_com'), 'a')
                        ELSE 'N_start'
                    END AS exam_status,
                    aes.examination_id
                FROM adm_tran_assign_exam_student AS aes
                LEFT JOIN adm_tran_assign_exam_teacher_student as tc_al
                    ON tc_al.assign_exam_student_id = aes.assign_exam_student_id
                JOIN adm_tran_examination AS e
                    ON e.examination_id = aes.examination_id
                JOIN users AS u
                    ON u.id = aes.student_id AND u.user_type = 's'
                LEFT JOIN adm_tran_program_student AS ps
                    ON ps.user_id = aes.student_id AND ps.is_active = 'y'
                LEFT JOIN adm_mst_university_program AS up
                    ON up.university_program_id = ps.university_program_id
                LEFT JOIN adm_mst_program AS p
                    ON p.program_id = ps.program_id
                LEFT JOIN adm_tran_examination_lesson_plan_schedule AS elps
                    ON elps.examination_id = aes.examination_id
                WHERE aes.examination_id = ? " . $custom_condition . "
            ) as main_data
            LEFT JOIN (
                SELECT 
                    tc_al.assign_exam_student_id,
                    GROUP_CONCAT(DISTINCT u_.full_name SEPARATOR ', ') AS invigilator_names,
                    GROUP_CONCAT(DISTINCT u_.email SEPARATOR ', ') AS invigilator_emails
                FROM adm_tran_assign_exam_teacher_student as tc_al
                LEFT JOIN adm_tran_assign_exam_teacher AS aet 
                    ON aet.assign_exam_teacher_id = tc_al.assign_exam_teacher__id
                LEFT JOIN users AS u_ 
                    ON u_.id = aet.teacher_id
                GROUP BY tc_al.assign_exam_student_id
            ) as invigilator_data ON invigilator_data.assign_exam_student_id = main_data.assign_exam_student_id
            ORDER BY main_data.`Student Name` ASC
        ", $binding_params);
        // dd($this->data['running_exam_list']);

        // Debug: Count final results
        $this->data['debug_final_count'] = count($this->data['running_exam_list']);

        // Debug: Add raw query for troubleshooting
        if (config('app.debug')) {
            $this->data['debug_query'] = "
                Examination ID: {$examination_id}
                Custom Condition: {$custom_condition}
                Binding Parameters: " . json_encode($binding_params);
        }

            $this->data['lable'] = [
                'c' => 'Completed',
                'on_going' => 'Ongoing',
                'na' => 'Not Attempted',
                'In_com' => 'Incomplete',
                'a' => 'Absent',
                'N_start' => 'Not Started'
            ];

            $this->data['lebale_color'] = [
                'c' => 'bg-label-success',
                'on_going' => 'bg-label-primary',
                'na' => 'bg-label-warning',
                'In_com' => 'bg-label-danger',
                'a' => 'bg-label-secondary',
                'N_start' => 'bg-label-info'
            ];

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
                'adm_tran_examination.exam_slot_id',
                'en.name as exam_type',
                'ec.duration as duration',
                'ec.total_marks as total_marks',
                DB::raw('SUM(cd.total_number_question) as total_number_question')
            )
            ->first(); 

            // Get Invigilators
            $exam_slot_id = $this->data['examinations']->exam_slot_id;
            
            $this->data['invigilators'] = DB::table('adm_tran_exam_slot_invigilator as esi')
                ->join('users as u', 'u.id', 'esi.user_id')
                ->leftJoin('adm_tran_exam_slot_invigilator_student as esis', 'esis.exam_slot_invigilator_id', 'esi.exam_slot_invigilator_id')
                ->where('esi.exam_slot_id', $exam_slot_id)
                ->where('esi.is_active', 'y')
                ->select(
                    'u.id as teacher_id',
                    'u.full_name as teacher_name',
                    'u.user_img as teacher_img',
                    DB::raw('COUNT(DISTINCT esis.assign_exam_student_id) as student_count')
                )
                ->groupBy('u.id', 'u.full_name', 'u.user_img')
                ->get();

            // Get Evaluators (existing teachers query)
            $this->data['evaluators'] = AssignExamTeacherStudentModel::join('adm_tran_assign_exam_teacher as aet','aet.assign_exam_teacher_id','adm_tran_assign_exam_teacher_student.assign_exam_teacher__id')
                                                                    ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id','adm_tran_assign_exam_teacher_student.assign_exam_student_id')
                                                                    ->join('users as u','u.id','aet.teacher_id')
                                                                    ->where('adm_tran_assign_exam_teacher_student.examination_id', $examination_id)
                                                                    ->select(
                                                                        'u.id as teacher_id',
                                                                        'u.full_name as teacher_name',
                                                                        'u.user_img as teacher_img',
                                                                        DB::raw('COUNT(aes.assign_exam_student_id) as student_count')
                                                                    )
                                                                    ->groupBy('u.id', 'u.full_name', 'u.user_img')
                                                                    ->get();
            // dd($this->data['invigilators']);
            
            $returnHTML = view(theme_admin.'.live_exam.exam_details_side_modal', $this->data)->render();
            return response()->json(array('success' => true, 'html'=>$returnHTML) );
        } catch (\Throwable $e) {   
            dd($e);
            return response()->json(['errors' => "Some error occurred!"]);
        }
    }
}