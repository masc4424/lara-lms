<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;

use App\Course;
use App\RoutineModel;

class ReportsContoller extends Controller
{
  public function running_exam()
  {
    $this->data['title'] = 'Running Exam';
    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() BETWEEN c.start_time and c.end_at group by  c.examination_id;");

    //dd($this->data['running_exam_list']);
  

    return view(view_admin.'.reports.running_exam', $this->data);
  }

  public function todays_exam()
  {
    $this->data['title'] = "Today's Exam";


    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student ,CURDATE() as c_date ,DATE_FORMAT(c.start_time,'%Y-%m-%d') as s_date FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND CURDATE() BETWEEN  DATE_FORMAT(c.start_time, '%Y-%m-%d') AND  DATE_FORMAT(c.end_at, '%Y-%m-%d') and c.end_at  GROUP by c.examination_id;");

    return view(view_admin.'.reports.todays_exam', $this->data);
  }

  public function upcoming_exam()
  {
    $this->data['title'] = "Upcoming Exam";


    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.upcoming_exam', $this->data);
  }


  public function completed_exam()
  {
    $this->data['title'] = "completed Exam";


    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() >= c.end_at group by c.examination_id;");

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.completed_exam', $this->data);
  }

  public function list_exam()
  {
    $this->data['title'] = "Examination Summary";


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

    WHERE
        c.client_id = ".Auth::User()->client_id."
    GROUP BY
        c.examination_id


          ");

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.list_exam', $this->data);
  }


  public function list_attence()
  {


        $this->data['title'] = "Attendance Log";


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

    WHERE
        c.client_id = ".Auth::User()->client_id."
    GROUP BY
        c.examination_id


          ");

        //dd($this->data['running_exam_list']);


        return view(view_admin.'.reports.list_attence', $this->data);


  }

  public function list_marks()
  {


         $this->data['title'] = "Student Marks";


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

    WHERE
        c.client_id = ".Auth::User()->client_id."
    GROUP BY
        c.examination_id


          ");

        //dd($this->data['running_exam_list']);


        return view(view_admin.'.reports.list_marks', $this->data);
    
  }

  public function attendence_exam($examination_id)
  {

   
    $this->data['title'] = "Student Attendence Log";


    $this->data['running_exam_list'] = DB::Select("SELECT es.start_time ,es.end_at ,if(es.start_time,if(es.end_at,'Complete','In-complete'),'Absent') as exam_status ,u.* FROM `adm_tran_assign_exam_student` as es JOIN users as u on es.student_id = u.id WHERE es.examination_id = ".$examination_id);

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.attendence_exam', $this->data);
  }

  public function marks_exam($examination_id)
  {




    $this->data['title'] = "Student Marks of Examination";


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
    rd.examination_id = ".$examination_id."
GROUP BY
    rd.student_id


        ");

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.marks_exam', $this->data);
  }

  public function student_deatils($examination_id,$student_id)
  {
    $this->data['title'] = "Student Examination Summary";


    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.student_deatils', $this->data);
  }




  /*Course Report*/

  public function todays_course()
  {
    $this->data['title'] = "Today's Course";


    $this->data['running_exam_list'] = DB::Select("SELECT r.date ,r.start_time,r.end_time ,r.routine_type ,r.location ,c.title ,u.fname ,u.mname ,u.lname ,se.name as section FROM `adm_tran_routine` as r JOIN courses as c on c.id = r.course_id JOIN users as u on u.id = r.user_id JOIN adm_mst_section as se on se.section_id = r.section_id WHERE r.date = CURDATE() AND r.client_id =".Auth::User()->client_id);

    return view(view_admin.'.reports.todays_course', $this->data);
  }


  public function student_course()
  {
    $this->data['title'] = "Course Student";


    $this->data['running_exam_list'] = DB::Select("


    SELECT
    c.title
    -- ,se.name as section
    ,p.name as program
    ,count(cs.user_id) as student

    FROM
    `courses` as c
    JOIN adm_tran_course_student as cs on cs.course_id = c.id 
    -- JOIN adm_mst_section as se on se.section_id = cs.section_id
    JOIN adm_mst_program as p on p.program_id = c.program_id
    WHERE
    c.client_id = ".Auth::User()->client_id."
    GROUP by c.id,c.term_id,c.program_id;



    ");

    //dd($this->data['running_exam_list']);

    return view(view_admin.'.reports.student_course', $this->data);
  }


  public function instractor_course()
  {
    $this->data['title'] = "Course Teacher";


    $this->data['running_exam_list'] = DB::Select("SELECT c.title ,se.name as section ,p.name as program ,count(cs.user_id) as teacher ,GROUP_CONCAT(CONCAT(u.fname,' ',u.lname)) as teacher_name FROM `courses` as c JOIN adm_trn_course_user as cs on cs.course_id = c.id JOIN adm_mst_section as se on se.section_id = cs.section_id JOIN adm_mst_program as p on p.program_id = c.program_id JOIN users as u on u.id = cs.user_id WHERE c.client_id = ".Auth::User()->client_id." GROUP by c.id,c.term_id,c.program_id,se.section_id;");

    //dd($this->data['running_exam_list']);

    return view(view_admin.'.reports.instractor_course', $this->data);
  }


  public function attendence_course_list()
  {
    $this->data['title'] = "Course Attendence";


    $this->data['running_exam_list'] = DB::Select("SELECT c.id ,se.section_id ,c.title ,se.name as section ,p.name as program ,count(sa.student_id) as number_student FROM `adm_trn_student_attendence` as sa JOIN adm_tran_routine as r on r.routine_id = sa.routine_id JOIN courses as c on c.id = r.course_id and c.program_id = r.program_id JOIN adm_mst_section as se on se.section_id = r.section_id JOIN adm_mst_program as p on p.program_id = c.program_id WHERE sa.client_id = ".Auth::User()->client_id." GROUP BY c.id,c.program_id,se.section_id");

    //dd($this->data['running_exam_list']);

    return view(view_admin.'.reports.attendence_course_list', $this->data);
  }



  public function attendence_course($course_id)
  {

    $per_info = Course::find($course_id);
    $this->data['title'] = "Day to Day Attendence of ".$per_info->title;


        $this->data['running_exam_list'] = DB::Select("SELECT c.id ,se.section_id ,c.title ,se.name as section ,p.name as program ,count(sa.student_id) as number_student ,r.date ,r.start_time ,r.end_time,r.routine_id FROM `adm_trn_student_attendence` as sa JOIN adm_tran_routine as r on r.routine_id = sa.routine_id JOIN courses as c on c.id = r.course_id and c.program_id = r.program_id JOIN adm_mst_section as se on se.section_id = r.section_id JOIN adm_mst_program as p on p.program_id = c.program_id WHERE sa.client_id = ".Auth::User()->client_id." and c.id=".$course_id." GROUP BY c.id,c.program_id,se.section_id,r.routine_id;");

    return view(view_admin.'.reports.attendence_course', $this->data);
  }

  public function attendence_routine_course($routine_id)
  {
    $per_info = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')->select('c.*','adm_tran_routine.date')->find($routine_id);

    $this->data['title'] = $per_info->date." Attendence of ".$per_info->title;


        $this->data['running_exam_list'] = DB::Select("SELECT u.id ,u.fname ,u.mname ,u.lname ,u.email ,if(sa.student_attendence_id,'Pasent','Absent') as attendence_satus FROM `adm_tran_routine` as r JOIN courses as c on c.id = r.course_id JOIN adm_tran_course_student as cs on cs.course_id = c.id JOIN users as u on u.id = cs.user_id LEFT join adm_trn_student_attendence as sa on sa.routine_id = r.routine_id and u.id = sa.student_id WHERE r.routine_id = ".$routine_id);



    return view(view_admin.'.reports.attendence_course_log', $this->data);
  }












  public function running_exam_attendance()
  {
    $this->data['title'] = 'Running Exam Attendance';
    return view(view_admin.'.reports.running_exam', $this->data);
  }
}