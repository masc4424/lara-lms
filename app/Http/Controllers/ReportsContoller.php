<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;

class ReportsContoller extends Controller
{
  public function running_exam()
  {
    $this->data['title'] = 'Running Exam';
    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id LEFT JOIN adm_tran_assign_exam_student as temp_aes on temp_aes.examination_id = c.examination_id WHERE c.client_id = ".Auth::User()->client_id." AND now() BETWEEN c.start_time and c.end_at group by  c.examination_id;");

    //dd($this->data['running_exam_list']);
  

    return view(view_admin.'.reports.running_exam', $this->data);
  }

  public function todays_exam()
  {
    $this->data['title'] = "Today's Exam";


    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student ,CURDATE() as c_date ,DATE_FORMAT(c.start_time,'%Y-%m-%d') as s_date FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id LEFT JOIN adm_tran_assign_exam_student as temp_aes on temp_aes.examination_id = c.examination_id WHERE c.client_id = ".Auth::User()->client_id." AND CURDATE() = DATE_FORMAT(c.start_time,'%Y-%m-%d') GROUP by c.examination_id;");

    return view(view_admin.'.reports.todays_exam', $this->data);
  }

  public function upcoming_exam()
  {
    $this->data['title'] = "Upcoming Exam";


    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id LEFT JOIN adm_tran_assign_exam_student as temp_aes on temp_aes.examination_id = c.examination_id WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);


    return view(view_admin.'.reports.upcoming_exam', $this->data);
  }

  public function running_exam_attendance()
  {
    $this->data['title'] = 'Running Exam Attendance';
    return view(view_admin.'.reports.running_exam', $this->data);
  }
}