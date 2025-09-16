<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\ExaminationModel;
use App\AssignExamStudentModel;
use App\StudentExaminationOptionModel;
use App\StudentExaminationMatchingOptionModel;
use App\ExaminationResultDetailsModel;

use DB;

class StudentExaminationFinalModel extends Model
{
	protected $table = 'adm_tran_student_examination_final';
	protected $primaryKey = 'student_examination_id';
	protected $fillable = [
        'examination_configuration_details_id',
        'assign_exam_student_id',
        'student_id',
        'sequence_number',
        'question_id',
        'is_student_answered',
        'ans1',
        'ans2',
        'ans3',
        'ans4',
        'ans5',
        'desc_ans1',
        'desc_ans2',
        'doc_ans1',
        'doc_ans2',
        'student_remark',
        'teacher_remark',
        'created_by',
        'updated_by',
    ];

	public Static function get_student_examination_final($student_id,$search_param=array(),$exam_type=NULL)
	{

		$current_datetime = date('Y-m-d H:i:s');

		$sql_obj = 	ExaminationModel::join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id")
								->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

									$join->on('elps.examination_id', '=', 'asgn_exm.examination_id')
							
										->orOn('elps.course_structure_content_session_id', '=', 'asgn_exm.course_structure_content_session_id')
							
										->orOn('elps.routine_lesson_plan_session_id', '=', 'asgn_exm.routine_lesson_plan_session_id')
							
										->orOn('elps.course_survey_header_id', '=', 'asgn_exm.course_survey_header_id');
							
								})
	 
								->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "adm_tran_examination.examination_name_id")
								->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "adm_tran_examination.exam_configuration_id")
								 ->where('asgn_exm.student_id', '=', $student_id);

		if(isset($search_param['program_id']) && !empty($search_param['program_id'])) {
				$sql_obj = $sql_obj->join("adm_mst_examination_configuration_details as ecd", "ecd.examination_configuration_id", "=", "exm_config.examination_configuration_id");
				$sql_obj = $sql_obj->leftjoin("courses as co", "co.id", "=", "ecd.course_id");
				$sql_obj = $sql_obj->leftjoin("adm_mst_program as mp", "mp.program_id", "=", "co.program_id");

				$sql_obj = $sql_obj->where('mp.program_id', '=', $search_param['program_id']);
		}
		
		if(isset($search_param['examination_id']) && !empty($search_param['examination_id'])) {
			$sql_obj = $sql_obj->where('asgn_exm.examination_id', '=', $search_param['examination_id']);
		}
		if(isset($search_param['exam_type']) && !empty($search_param['exam_type'])) {
			$sql_obj = $sql_obj->where('adm_tran_examination.exam_type', '=', $search_param['exam_type']);
		}
		if(isset($search_param['exam_status']) && !empty($search_param['exam_status'])) {
			if($search_param['exam_status'] == 'upcoming')
			{
				$sql_obj = $sql_obj->where('elps.start_time','>',$current_datetime);
			}
			else if($search_param['exam_status'] == 'completed')
			{
				$sql_obj = $sql_obj->where('elps.start_time', '<', $current_datetime);
				$sql_obj = $sql_obj->whereNotNull('asgn_exm.end_at');
			}

			else if($search_param['exam_status'] == 'yet_to_start')
			{
				$sql_obj = $sql_obj->where(function($join)  use ($current_datetime) { $join->where(function($join1) use ($current_datetime){

				$join1->whereNull('asgn_exm.start_time')
				 ->whereNull('asgn_exm.end_at')->whereNull('adm_tran_examination.grace_time')->whereRaw("'".$current_datetime."' BETWEEN elps.start_time AND elps.end_time"
				 );
				})
				->orWhere(function($join2) use ($current_datetime) { $join2->whereNull('asgn_exm.start_time')
				->whereNull('asgn_exm.end_at')
				->whereNotNull('adm_tran_examination.grace_time')
				->whereRaw("'".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)");});
				
				
				});

			}

			
			
		}

		// Exclude exams where start_time is null
		$sql_obj = $sql_obj->whereNotNull('elps.start_time');

		$sql_obj = $sql_obj->selectRaw("adm_tran_examination.examination_id, adm_tran_examination.exam_configuration_id, adm_tran_examination.name as exam_name, elps.start_time, adm_tran_examination.have_grace_time, adm_tran_examination.grace_time, elps.end_time, adm_tran_examination.is_fixed_end_time, adm_tran_examination.instruction, adm_tran_examination.result_publish_type, adm_tran_examination.publish_time, asgn_exm.assign_exam_student_id,asgn_exm.start_time as exam_start_time, asgn_exm.is_paused, COALESCE(asgn_exm.time_elapsed,0), asgn_exm.attendence_status_in_centre, asgn_exm.end_at as exam_end_at,
		IFNULL(adm_tran_examination.duration,TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) as duration,
		IF(adm_tran_examination.duration, least(((adm_tran_examination.duration*60)-COALESCE(asgn_exm.time_elapsed,0)), TIMESTAMPDIFF(SECOND, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(SECOND, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.time_elapsed,0))) as duration_pending,
		adm_mst_examination_name.name,adm_tran_examination.exam_type,exm_config.exam_review_by_student,exm_config.total_marks,exm_config.end_date,adm_tran_examination.result_process_status,adm_tran_examination.require_attendance_in_centre,adm_tran_examination.is_proctoring_exam,adm_tran_examination.has_manual_submit");
		$sql_obj = $sql_obj->selectRaw("CASE WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'
		WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'
				WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)) THEN 'yet_to_start' 
				WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 
				WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
				WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 
				WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
		END AS exam_scheduled_status");
    
    if($exam_type) {
      $sql_obj->where('adm_tran_examination.exam_type',$exam_type);
    }
		//$sql_obj->where('exam_scheduled_status',1);



		$sql_obj = $sql_obj->orderBy('elps.start_time', 'DESC');

		
		return  $sql_obj->get();
	}


	public Static  function prepare_examination_questions_final($student_id,$assign_exam_student_id)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_student_examination_final as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;
		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_student_examination_final as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}

		$sub_sql = 'SELECT mst.name as question_type_name,pc.contain,atq.*,ateq.weightage,ateq.negative_marks,mst.description as question_type_desc,se.examination_configuration_details_id,se.student_examination_id,se.sequence_number,rd.answer_status as student_give_ans_status,se.is_student_answered,ans1,ans2,ans3,ans4,ans5,desc_ans1,desc_ans2,student_remark,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';
		$option_number ='option_';
		$option_id ='option_id_';
		$is_correct ='is_correct_';
		for($i=1; $i<=$get_max_option; $i++) 
		{
			$sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
			$sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
			$sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.is_correct, NULL ) ) AS '.$is_correct.$i;
		}
		$left_matching = "left_matching_";
		$right_matching = "right_matching_";
		for($i=1; $i<=$get_max_matching; $i++) 
		{
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.left_option, NULL ) ) AS '.$left_matching.$i;
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.right_option, NULL ) ) AS '.$right_matching.$i;
		}

		$details_sql = $sub_sql.' '." FROM adm_tran_student_examination_final as se JOIN adm_tran_examination_question AS ateq on se.examination_configuration_details_id=ateq.examination_configuration_details_id and se.question_id=ateq.question_id

		

		 JOIN adm_tran_question AS atq on se.question_id=atq.question_id LEFT JOIN adm_tran_result_details as rd on rd.question_id = se.question_id and  se.assign_exam_student_id = rd.assign_exam_student_id  JOIN `adm_mst_question_type` AS mst ON atq.question_type_id = mst.question_type_id LEFT JOIN `adm_tran_student_examination_option_final` as seo on atq.question_id = seo.question_id AND seo.assign_exam_student_id=".$assign_exam_student_id." and seo.student_id=".$student_id."  LEFT JOIN  `adm_tran_question_option` as tqo on seo.question_option_id = tqo.question_option_id AND seo.question_id = tqo.question_id LEFT JOIN `adm_tran_matching_option` as tmo on seo.question_id = tmo.question_id LEFT JOIN adm_tran_paragraph_contain as pc on pc.paragraph_contain_id  = atq.paragraph_contain_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY se.question_id order by se.sequence_number asc ";
		$examination_questions = DB::select($details_sql);

		//dd($examination_questions);
		return $examination_questions;
	}

	public Static function get_examination_question_group_final($assign_exam_student_id)
	{
		return DB::table('adm_tran_student_examination_final as stud_exm')
		  ->join("adm_mst_examination_configuration_details as ques_grp", "ques_grp.examination_configuration_details_id", "=", "stud_exm.examination_configuration_details_id")
			->where('stud_exm.assign_exam_student_id', '=', $assign_exam_student_id)
			->whereNotNull('stud_exm.examination_configuration_details_id')
			->groupby('stud_exm.examination_configuration_details_id')
			->orderBy('stud_exm.sequence_number')
			->get(['ques_grp.examination_configuration_details_id','ques_grp.group_name','ques_grp.duration_in_minutes','ques_grp.negative_marks as ex_det_negative_marks']);
	}
}