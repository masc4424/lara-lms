<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\ExaminationModel;
use App\AssignExamStudentModel;
use App\StudentExaminationOptionModel;
use App\StudentExaminationMatchingOptionModel;
use App\ExaminationResultDetailsModel;
use Auth;
use DB;

class StudentExaminationModel extends Model
{
	protected $table = 'adm_tran_student_examination';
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

	public Static function get_student_examination($student_id,$search_param=array(),$exam_type=NULL, $custom_param = null)
	{
		// Code updated by satyajit for lesson plan //
		
		// $current_datetime = date('Y-m-d H:i:s');
    $timezone = new \DateTimeZone('Asia/Kolkata');
    $current_datetime_obj = new \DateTime('now', $timezone);
    $current_datetime = $current_datetime_obj->format('Y-m-d H:i:s');
    $current_date = $current_datetime_obj->format('Y-m-d');
		
		$exam_id = isset($search_param['examination_id']) && !empty($search_param['examination_id']) ? $search_param['examination_id'] : null;

		$sql_obj = 	ExaminationModel::join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id");
		if(Auth::User()->user_type=='s'){
			$sql_obj = $sql_obj->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

									$join->on('elps.examination_id', '=', 'asgn_exm.examination_id')
							
										->orOn('elps.course_structure_content_session_id', '=', 'asgn_exm.course_structure_content_session_id')
							
										->orOn('elps.routine_lesson_plan_session_id', '=', 'asgn_exm.routine_lesson_plan_session_id')
							
										->orOn('elps.course_survey_header_id', '=', 'asgn_exm.course_survey_header_id');
							
								});
		}
		else{
			$sql_obj = $sql_obj->leftjoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

									$join->on('elps.examination_id', '=', 'asgn_exm.examination_id')
							
										->orOn('elps.course_structure_content_session_id', '=', 'asgn_exm.course_structure_content_session_id')
							
										->orOn('elps.routine_lesson_plan_session_id', '=', 'asgn_exm.routine_lesson_plan_session_id')
							
										->orOn('elps.course_survey_header_id', '=', 'asgn_exm.course_survey_header_id');
							
								});

		}
								
								
		$sql_obj = $sql_obj->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "adm_tran_examination.exam_configuration_id")
								 ->where('asgn_exm.student_id', '=', $student_id)
								 ->leftJoin("adm_tran_course_content as acc", "acc.media_content", "=", "adm_tran_examination.examination_id")
									->leftJoin("adm_tran_course_structure_content_session as cscs", "cscs.course_content_id", "=", "acc.course_content_id")


									

									

									->leftjoin('adm_mst_examination_lesson_plan as elp', function($join) use($exam_id) {
										$join->on('elp.examination_lesson_plan_id','elps.examination_lesson_plan_id')
										->where('elp.examination_id', $exam_id);
									})




									->where('asgn_exm.student_id', '=', $student_id);
		if (Auth::User()->user_type == 's') {
			$sql_obj = $sql_obj->where(function ($query) {
				$query->where(function ($subQuery) {
					$subQuery->whereIn('adm_tran_examination.exam_type', ['q', 'a'])
							->where('cscs.is_active', 'y')
							->orWhereNotNull('asgn_exm.routine_lesson_plan_session_id');
				})
				->orWhere('adm_tran_examination.exam_type', 'e');
			});
		} else {
			$sql_obj = $sql_obj->whereIn('adm_tran_examination.exam_type', ['q', 'a', 'e']);
		}


    $course_field = 'NULL as course_name,';
		if(isset($search_param['program_id']) && !empty($search_param['program_id'])) {
				$sql_obj = $sql_obj->join("adm_mst_examination_configuration_details as ecd", "ecd.examination_configuration_id", "=", "exm_config.examination_configuration_id");
				$sql_obj = $sql_obj->leftjoin("courses as co", "co.id", "=", "ecd.course_id");
				$sql_obj = $sql_obj->leftjoin("adm_mst_program as mp", "mp.program_id", "=", "co.program_id");
				$sql_obj = $sql_obj->where('mp.program_id', '=', $search_param['program_id']);
		} else if($exam_type=='a') {
      $sql_obj = $sql_obj->join("adm_mst_examination_configuration_details as ecd", "ecd.examination_configuration_id", "=", "exm_config.examination_configuration_id");
      $sql_obj = $sql_obj->leftjoin("courses as co", "co.id", "=", "ecd.course_id");
      $course_field = "CONCAT(co.title, ' (', co.course_code, ')') as course_name,";
    }

    $sql_obj = $sql_obj->leftJoin("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "adm_tran_examination.examination_name_id");
		
		if(isset($search_param['examination_id']) && !empty($search_param['examination_id'])) {
			$sql_obj = $sql_obj->where('asgn_exm.examination_id', '=', $search_param['examination_id']);
		}

		if(isset($search_param['examination_name_id']) && !empty($search_param['examination_name_id'])) {
				$sql_obj = $sql_obj->where('adm_tran_examination.examination_name_id', '=', $search_param['examination_name_id']);
		}

		if (isset($search_param['tab_filter']) && !empty($search_param['tab_filter'])) {
				$current_date = date('Y-m-d');
				$current_datetime = date('Y-m-d H:i:s');
				
				if ($search_param['tab_filter'] === 'upcoming') {
						$sql_obj = $sql_obj->where(DB::raw('DATE(elps.start_time)'), '>', $current_date);
						
				} elseif ($search_param['tab_filter'] === 'today') {
					$sql_obj = $sql_obj->where(DB::raw('DATE(elps.start_time)'), '<=', $current_date)
										->where(DB::raw('DATE(elps.end_time)'), '>=', $current_date)
										->where(function($query) use ($current_datetime) {
												$query->where(function($subQuery) use ($current_datetime) {
														// Exam is still running (not expired)
														$subQuery->where('elps.end_time', '>=', $current_datetime);
												})
												->orWhere(function($subQuery) use ($current_datetime) {
														// Exam ended but student hasn't ended exam session
														$subQuery->where('elps.end_time', '<', $current_datetime)
																		->whereNull('asgn_exm.end_at');
												});
												
										})
										->havingRaw("exam_scheduled_status != 'expired'");
				} elseif ($search_param['tab_filter'] === 'expired') {
						$sql_obj = $sql_obj->where(function($query) use ($current_datetime) {
								$query->where(function($subQuery) use ($current_datetime) {
										// Condition 1: Exam time has expired AND answer sheet uploaded AND student has ended exam
										$subQuery->where('elps.end_time', '<', $current_datetime)
														->where('asgn_exm.is_answer_sheet_upload', 'y')
														->whereNotNull('asgn_exm.end_at');
								})
								->orWhere(function($subQuery) use ($current_datetime) {
										// Condition 2: Exam time has expired AND student has ended exam (regardless of upload status)
										$subQuery->where('elps.end_time', '<', $current_datetime)
														->whereNotNull('asgn_exm.end_at');
								})
								->orWhere(function($subQuery) use ($current_datetime) {
										// Condition 3: Exam time has expired AND student never started/ended the exam
										$subQuery->where('elps.end_time', '<', $current_datetime)
														->whereNull('asgn_exm.start_time')
														->whereNull('asgn_exm.end_at');
								})
								->orWhere(function($subQuery) use ($current_datetime) {
										// Condition 4: Exam time expired AND student started but never finished
										$subQuery->where('elps.end_time', '<', $current_datetime)
														->whereNotNull('asgn_exm.start_time')
														->whereNull('asgn_exm.end_at');
								});
						});
				}
		}
		// if(isset($search_param['exam_type']) && !empty($search_param['exam_type'])) {
		// 	$sql_obj = $sql_obj->where('adm_tran_examination.exam_type', '=', $search_param['exam_type']);
		// }
		if(isset($search_param['exam_status']) && !empty($search_param['exam_status']) && !isset($search_param['tab_filter'])) {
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

			else if($search_param['exam_status'] == 'expired')
			{
					$sql_obj = $sql_obj->where(function ($query) use ($current_datetime) {
							$query->where(function ($q1) use ($current_datetime) {
									$q1->whereNull('asgn_exm.start_time')
										->whereNull('adm_tran_examination.grace_time')
										->where('elps.end_time', '<', $current_datetime);
							})
							->orWhere(function ($q2) use ($current_datetime) {
									$q2->whereNull('asgn_exm.start_time')
										->whereNotNull('adm_tran_examination.grace_time')
										->whereRaw("DATE_ADD(elps.start_time, INTERVAL adm_tran_examination.grace_time MINUTE) < ?", [$current_datetime]);
							});
					});
			}


		}

		
		// Exclude exams where start_time is null
		//$sql_obj = $sql_obj->whereNotNull('adm_tran_elps.start_time');
		if(Auth::User()->user_type == 's') {
			$sql_obj = $sql_obj->whereNotNull('elps.end_time');
		}
		$sql_obj = $sql_obj->selectRaw("adm_tran_examination.examination_id, adm_tran_examination.exam_configuration_id, adm_tran_examination.name as exam_name, ".$course_field." 
		elps.start_time, 
		elps.end_time,
		elps.due_date,  
		adm_tran_examination.have_grace_time, adm_tran_examination.grace_time,
		elps.end_time as end_at, 

		adm_tran_examination.is_fixed_end_time, adm_tran_examination.instruction, 

		adm_tran_examination.result_publish_type,		
		adm_tran_examination.publish_time, 
		asgn_exm.assign_exam_student_id,		
		elps.start_time as exam_start_time,		
		asgn_exm.is_paused,	
		asgn_exm.is_excalate,		
		asgn_exm.is_live_streaming_required,		
		asgn_exm.is_photo_verification_required,
		asgn_exm.is_answer_sheet_upload,
		asgn_exm.is_process_image_to_pdf,
		asgn_exm.is_upload_one_pdf,
		asgn_exm.start_time as student_start_time,
		asgn_exm.is_apply_for_reupload_answersheet,	
		exm_config.answer_sheet,
		COALESCE(asgn_exm.time_elapsed,0), 
		asgn_exm.attendence_status_in_centre, 
		cscs.course_structure_content_session_id,
		elps.end_time as exam_end_at,
		elps.max_instruction_page_time,
    elps.max_answer_sheet_upload_time,
		IFNULL(adm_tran_examination.duration,
		TIMESTAMPDIFF(minute,  elps.start_time, elps.end_time)) as duration,
    
		case 
		when elps.end_time is not null then
		 
		IF(adm_tran_examination.duration, least(((adm_tran_examination.duration*60)-COALESCE(asgn_exm.time_elapsed,0)), TIMESTAMPDIFF(SECOND, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(SECOND, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.time_elapsed,0)))

		when elps.end_time is not null then
		
		
		IF(elps.duration, 
		
		least(((
		
		case when elp.validity_type='h'
		 then elps.duration*60*60
		 when elp.validity_type='m'
		 then elps.duration*60
		 when elp.validity_type='d'
		 then elps.duration*60*60*24
		 else 0
		 end
		 
		
		)-COALESCE(asgn_exm.time_elapsed,0)), TIMESTAMPDIFF(SECOND, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(SECOND, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.time_elapsed,0)))
 
		else 0
		 
		end as duration_pending,

		adm_mst_examination_name.name,adm_tran_examination.exam_type,exm_config.exam_review_by_student,exm_config.total_marks,exm_config.end_date,adm_tran_examination.result_process_status,adm_tran_examination.require_attendance_in_centre,adm_tran_examination.is_proctoring_exam,adm_tran_examination.has_manual_submit");
		$sql_obj = $sql_obj->selectRaw("CASE 
				WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN DATE_SUB(elps.start_time, INTERVAL COALESCE(elps.max_instruction_page_time, 0) MINUTE) AND elps.end_time) THEN 'yet_to_start'
				WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'
				WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN DATE_SUB(elps.start_time, INTERVAL COALESCE(elps.max_instruction_page_time, 0) MINUTE) AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)) THEN 'yet_to_start' 
				WHEN(DATE_SUB(elps.start_time, INTERVAL COALESCE(elps.max_instruction_page_time, 0) MINUTE) > '".$current_datetime."') THEN 'upcoming' 
				WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
				WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 
				WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
		END AS exam_scheduled_status");
				if($exam_type) {
      $sql_obj->where('adm_tran_examination.exam_type',$exam_type);
    }
		$sql_obj = $sql_obj->orderBy('exam_scheduled_status', 'DESC');
		// dd($sql_obj->get());
		return  $sql_obj->get();
	}

	/*hello satyajit*/

	public Static  function init_student_exam($student_id,$examination_id)
	{
		
		DB::statement("INSERT INTO adm_tran_student_examination(
			assign_exam_student_id,
			student_id,
			sequence_number,
			examination_configuration_details_id,
			question_id,
			created_by
		)
		SELECT
			t1.assign_exam_student_id AS assign_exam_id,
			t1.student_id,
			t1.sequence_number,
			t1.examination_configuration_details_id,
			t1.question_id,
			'1' AS created_by
		FROM
			(
			SELECT
				assign_exam_student_id,
				student_id,
				IF(@st = student_id, @sl := @sl +1, @sl := 1) AS sequence_number,
				examination_configuration_details_id,
				question_id,
				@st := student_id
			FROM
				(
				SELECT
						t1.assign_exam_student_id,
						t1.student_id,
						t3.examination_configuration_details_id,
						t3.question_id,
						FLOOR(15 + RAND() *(100 -15)) AS rnd
				FROM
						`adm_tran_assign_exam_student` AS t1
				JOIN adm_tran_examination AS t2
				ON
						t1.examination_id = t2.examination_id
				JOIN adm_mst_examination_configuration as ec
				ON 
						ec.examination_configuration_id = t2.exam_configuration_id		
				JOIN adm_tran_examination_question AS t3
				ON
						t3.examination_id = t2.examination_id
				JOIN(
				SELECT
						@sl := 0,
						@st := 0
				) AS v
			WHERE
				t1.examination_id = $examination_id
				and t1.student_id = $student_id   
			ORDER BY
					t1.student_id, t3.examination_configuration_details_id,
					case when ec.shuffle_question = 'y' then 
					rnd else t3.question_id end) AS t1
			) AS t1
		LEFT JOIN adm_tran_student_examination AS t2
		ON
			t1.assign_exam_student_id = t2.assign_exam_student_id AND t1.student_id = t2.student_id
		WHERE
			t2.student_examination_id IS NULL");

	

		/*Reandom option*/
		DB::statement("INSERT INTO adm_tran_student_examination_option(
			assign_exam_student_id,
			student_id,
			sequence_number,
			question_id,
			question_option_id,
			created_by
		)
		SELECT
			r.assign_exam_student_id,
			r.student_id,
			r.sequence_number,
			r.question_id,
			r.question_option_id,
			r.created_by
		FROM
		(
			SELECT
			v.assign_exam_student_id,
			v.student_id,
			/*IF(
			    @st = v.question_id,
			    @sl := @sl +1,
			    @sl := 1
			) AS sequence_number,*/
			v.rnd as sequence_number,
			v.question_id,
			v.question_option_id,
			1 AS created_by,
			@st := v.question_id
			FROM
			(
				SELECT
				    se.question_id,
				    se.assign_exam_student_id,
				    se.student_id,
				    qp.question_option_id,
				    -- FLOOR(15 + RAND() *(100 -15)) AS rnd
				    qp.option_sequence as rnd
				FROM
				    adm_tran_question_option AS qp
				JOIN adm_tran_student_examination AS se
				ON
				    se.question_id = qp.question_id
				JOIN adm_tran_assign_exam_student AS aes
				ON
				    aes.assign_exam_student_id = se.assign_exam_student_id
				JOIN adm_tran_examination AS exa 
					ON exa.examination_id  =  aes.examination_id

				JOIN adm_mst_examination_configuration as ec
				ON 
						ec.examination_configuration_id = exa.exam_configuration_id

				JOIN(
				SELECT
				    @sl := 0,
				    @st := 0
			) AS t
			WHERE

			aes.examination_id = $examination_id 
			AND aes.student_id = $student_id

			-- ORDER BY
			-- se.question_id,
		
			/*case when ec.shuffle_question_option = 'y' then 
					rnd else qp.question_option_id end ASC*/
					
					 -- qp.question_option_id  ASC

					) AS v
			LEFT JOIN adm_tran_student_examination_option AS seo
			ON
			    seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.question_option_id
			WHERE
			    seo.assign_exam_student_id IS NULL
		) AS r ORDER BY r.question_option_id");


		/*Rander Matching option*/

		DB::statement("INSERT INTO adm_tran_student_examination_matching_option(
			assign_exam_student_id,
			student_id,
			sequence_number,
			question_id,
			question_option_id,
			created_by
		)
		SELECT
			r.assign_exam_student_id,
			r.student_id,
			r.sequence_number,
			r.question_id,
			r.matching_option_id,
			r.created_by
		FROM
		(
			SELECT
			v.assign_exam_student_id,
			v.student_id,
			IF(
			    @st = v.question_id,
			    @sl := @sl +1,
			    @sl := 1
			) AS sequence_number,
			v.question_id,
			v.matching_option_id,
			1 AS created_by,
			@st := v.question_id
			FROM
			(
				SELECT
				    se.question_id,
				    se.assign_exam_student_id,
				    se.student_id,
				    qp.matching_option_id,
				    FLOOR(15 + RAND() *(100 -15)) AS rnd
				FROM
				    adm_tran_matching_option AS qp
				JOIN adm_tran_student_examination AS se
				ON
				    se.question_id = qp.question_id
				JOIN adm_tran_assign_exam_student AS aes
				ON
				    aes.assign_exam_student_id = se.assign_exam_student_id
				JOIN adm_tran_examination AS exa
				ON 
					 exa.examination_id  =  aes.examination_id

				JOIN adm_mst_examination_configuration as ec
				ON 
						ec.examination_configuration_id = exa.exam_configuration_id
						    
				JOIN(
				SELECT
				    @sl := 0,
				    @st := 0
			) AS t
			WHERE
			aes.examination_id = $examination_id AND aes.student_id = $student_id
			ORDER BY
			se.question_id,
			 qp.matching_option_id) AS v
			LEFT JOIN adm_tran_student_examination_matching_option AS seo
			ON
			    seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.matching_option_id
			WHERE
			    seo.assign_exam_student_id IS NULL
		) AS r;");



	}

	public Static  function prepare_examination_questions($student_id,$assign_exam_student_id)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_student_examination as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;
		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_student_examination as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}

		$sub_sql = 'SELECT mst.name as question_type_name,qtl.is_numeric_or_single_word,pc.contain,atq.*,ateq.weightage,ateq.negative_marks,mst.description as question_type_desc,se.examination_configuration_details_id,se.student_examination_id,se.sequence_number,rd.answer_status as student_give_ans_status,se.is_student_answered,ans1,ans2,ans3,ans4,ans5,desc_ans1,desc_ans2,student_remark,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';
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
		$details_sql = $sub_sql.' '." FROM adm_tran_student_examination as se 
                                  JOIN adm_tran_examination_question AS ateq on se.examination_configuration_details_id=ateq.examination_configuration_details_id and se.question_id=ateq.question_id
                                  JOIN adm_tran_question AS atq on se.question_id=atq.question_id
                                  JOIN `adm_mst_question_type` AS mst ON atq.question_type_id = mst.question_type_id
                                  JOIN `adm_mst_question_type_label` as qtl ON qtl.question_type_label_id = atq.question_type_label_id
                                  LEFT JOIN adm_tran_result_details as rd on rd.question_id = se.question_id and se.assign_exam_student_id = rd.assign_exam_student_id 
                                  LEFT JOIN `adm_tran_student_examination_option` as seo on atq.question_id = seo.question_id AND seo.assign_exam_student_id=".$assign_exam_student_id." and seo.student_id=".$student_id."  
                                  LEFT JOIN  `adm_tran_question_option` as tqo on seo.question_option_id = tqo.question_option_id AND seo.question_id = tqo.question_id 
                                  LEFT JOIN `adm_tran_matching_option` as tmo on seo.question_id = tmo.question_id 
                                  LEFT JOIN adm_tran_paragraph_contain as pc on pc.paragraph_contain_id  = atq.paragraph_contain_id 
                                  where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." 
                                  GROUP BY se.question_id 
                                  order by se.sequence_number asc ";
		$examination_questions = DB::select($details_sql);

		//dd($examination_questions);
		return $examination_questions;
	}

	public Static  function prepare_examination_questions_init($student_id,$assign_exam_student_id)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_student_examination as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;
		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_student_examination as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}

		$sub_sql = 'SELECT mst.name as question_type_name,pc.contain,atq.*,ateq.weightage,ateq.negative_marks,mst.description as question_type_desc,se.examination_configuration_details_id,se.student_examination_id,se.sequence_number,se.is_student_answered,ans1,ans2,ans3,ans4,ans5,desc_ans1,desc_ans2,student_remark,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';
		$option_number ='option_';
		$option_id ='option_id_';
		for($i=1; $i<=$get_max_option; $i++) 
		{
			$sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
			$sub_sql .=', MAX( IF( seo.sequence_number = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
		}
		$left_matching = "left_matching_";
		$right_matching = "right_matching_";
		for($i=1; $i<=$get_max_matching; $i++) 
		{
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.left_option, NULL ) ) AS '.$left_matching.$i;
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.right_option, NULL ) ) AS '.$right_matching.$i;
		}

		$details_sql = $sub_sql.' '." FROM adm_tran_student_examination AS se
				JOIN adm_tran_examination_question AS ateq
				ON
						se.examination_configuration_details_id = ateq.examination_configuration_details_id AND se.question_id = ateq.question_id
				JOIN adm_tran_question AS atq
				ON
						se.question_id = atq.question_id
				
				JOIN `adm_mst_question_type` AS mst
				ON
						atq.question_type_id = mst.question_type_id
				JOIN `adm_tran_student_examination_option` AS seo
				ON
						atq.question_id = seo.question_id AND seo.assign_exam_student_id = ".$assign_exam_student_id." AND seo.student_id = ".$student_id."
				left JOIN `adm_tran_question_option` AS tqo
				ON
						seo.question_option_id = tqo.question_option_id AND seo.question_id = tqo.question_id
				LEFT JOIN `adm_tran_matching_option` AS tmo
				ON
						seo.question_id = tmo.question_id
				LEFT JOIN adm_tran_paragraph_contain AS pc
				ON
						pc.paragraph_contain_id = atq.paragraph_contain_id
				WHERE
						se.assign_exam_student_id = ".$assign_exam_student_id." AND se.student_id = ".$student_id."
				GROUP BY
						se.question_id
				ORDER BY
						se.sequence_number ASC";
		$examination_questions = DB::select($details_sql);
		return $examination_questions;
	}

	public Static  function prepare_examination_questions_paper($student_id,$assign_exam_student_id,$examination_configuration_details_id)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_student_examination as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;
		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_student_examination as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." GROUP BY atq.question_id ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}

		$sub_sql = 'SELECT mst.name as question_type_name,pc.contain,atq.*,ateq.weightage,ateq.negative_marks,mst.description as question_type_desc,se.examination_configuration_details_id,se.student_examination_id,se.sequence_number,se.is_student_answered,ans1,ans2,ans3,ans4,ans5,desc_ans1,desc_ans2,student_remark,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';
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

		$details_sql = $sub_sql.' '." FROM adm_tran_student_examination as se JOIN adm_tran_examination_question AS ateq on se.examination_configuration_details_id=ateq.examination_configuration_details_id and se.question_id=ateq.question_id JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN `adm_mst_question_type` AS mst ON atq.question_type_id = mst.question_type_id LEFT JOIN `adm_tran_student_examination_option` as seo on atq.question_id = seo.question_id AND seo.assign_exam_student_id=".$assign_exam_student_id." and seo.student_id=".$student_id."  LEFT JOIN  `adm_tran_question_option` as tqo on seo.question_option_id = tqo.question_option_id AND seo.question_id = tqo.question_id LEFT JOIN `adm_tran_matching_option` as tmo on seo.question_id = tmo.question_id LEFT JOIN adm_tran_paragraph_contain as pc on pc.paragraph_contain_id  = atq.paragraph_contain_id where se.assign_exam_student_id=".$assign_exam_student_id." and se.student_id=".$student_id." and se.examination_configuration_details_id=".$examination_configuration_details_id." GROUP BY se.question_id order by se.sequence_number asc ";
		$examination_questions = DB::select($details_sql);

		//dd($details_sql);

		return $examination_questions;
	}







	public Static  function prepare_examination_questions_paper_admin($examination_id,$examination_configuration_details_id)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_examination_question as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.examination_id=".$examination_id."  GROUP BY atq.question_id,se.off_line_question_sl ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;




		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_examination_question as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.examination_id=".$examination_id."  GROUP BY atq.question_id,se.off_line_question_sl ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}


		$sub_sql = 'SELECT mst.name as question_type_name,pc.contain,atq.*,ROW_NUMBER() OVER(ORDER BY sum(ateq.examination_question_id) DESC) as sequence_number,ateq.weightage,ateq.negative_marks,mst.description as question_type_desc,ateq.examination_configuration_details_id,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';
		$option_number ='option_';
		$option_id ='option_id_';
		$is_correct ='is_correct_';
		for($i=1; $i<=$get_max_option; $i++) 
		{
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.is_correct, NULL ) ) AS '.$is_correct.$i;
		}
		$left_matching = "left_matching_";
		$right_matching = "right_matching_";
		for($i=1; $i<=$get_max_matching; $i++) 
		{
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.left_option, NULL ) ) AS '.$left_matching.$i;
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.right_option, NULL ) ) AS '.$right_matching.$i;
		}

		$details_sql = $sub_sql.' '." FROM
		adm_tran_examination_question AS ateq

		JOIN adm_tran_question AS atq
		ON
		ateq.question_id = atq.question_id
		JOIN `adm_mst_question_type` AS mst
		ON
		atq.question_type_id = mst.question_type_id

		LEFT JOIN `adm_tran_question_option` AS tqo
		ON
		ateq.question_id = tqo.question_id
		LEFT JOIN `adm_tran_matching_option` AS tmo
		ON
		ateq.question_id = tmo.question_id
		LEFT JOIN adm_tran_paragraph_contain AS pc
		ON
		pc.paragraph_contain_id = atq.paragraph_contain_id
		WHERE
		ateq.examination_id = ".$examination_id." AND  ateq.examination_configuration_details_id = ".$examination_configuration_details_id."
		GROUP BY
		ateq.question_id
		ORDER BY
		sequence_number ASC";



		$examination_questions = DB::select($details_sql);

		//dd($examination_questions);

		return $examination_questions;
	}



	public Static  function prepare_examination_questions_paper_admin_off_line($examination_id,$examination_configuration_details_id)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_examination_question as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.examination_id=".$examination_id."  GROUP BY atq.question_id,se.off_line_question_sl ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;



		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_examination_question as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.examination_id=".$examination_id."  GROUP BY atq.question_id,se.off_line_question_sl ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}


		$sub_sql = 'SELECT
		e.examination_id
		,e.examination_name_id
		,ecd.examination_configuration_details_id
		,ecd.group_name
		,lqs.off_line_question_sl_id
		,lqs.sl_no
		,length(lqs.sl_no) as legth_sl_no
		,lqs.question_sl_txt
		,lqs.marks_division
		,lqs.total_marks
		,lql.off_line_question_lebel_id
		,lql.off_line_question_lebel_id
		,lql.lebel_order_no
		,length(lql.lebel_order_no) as legth_lebel_order_no
		,lql.lebel_txt
		,lql.marks_division as lql_marks_division
		,lql.total_marks as lql_total_marks
		,lql.add_on_opt
		,atq.question_txt
		,concat("CO",t_co.co_order) as co_name 
		,atq.question_hint_txt
		,atq.paragraph_contain_id
		,atq.question_type_id
		,atq.question_type_label_id
		,1 as sequence_number

		,ateq.examination_question_id
		,ateq.off_line_question_sl
		,length(ateq.off_line_question_sl) AS legth_off_line_question_sl
		,ateq.question_id
		,ateq.weightage
    ,ateq.option_columns_no
		,pc.paragraph_contain_id
		,pc.contain
		,mst.description AS question_type_desc,
		ateq.examination_configuration_details_id,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';

		$option_number ='option_';
		$option_id ='option_id_';
		$is_correct ='is_correct_';
		for($i=1; $i<=$get_max_option; $i++) 
		{
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.is_correct, NULL ) ) AS '.$is_correct.$i;
		}
		$left_matching = "left_matching_";
		$right_matching = "right_matching_";
		for($i=1; $i<=$get_max_matching; $i++) 
		{
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.left_option, NULL ) ) AS '.$left_matching.$i;
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.right_option, NULL ) ) AS '.$right_matching.$i;
		}

		$details_sql = $sub_sql.' '." FROM
		adm_tran_examination AS e
		JOIN adm_mst_examination_configuration_details as ecd ON ecd.`examination_configuration_id` = e.exam_configuration_id
		JOIN adm_off_line_question_sl as lqs on lqs.examination_id = e.examination_id and lqs.examination_configuration_details_id = ecd.examination_configuration_details_id
		JOIN adm_off_line_question_lebel as lql on lql.off_line_question_sl_id = lqs.off_line_question_sl_id
		JOIN adm_tran_examination_question as ateq on ateq.off_line_question_lebel_id = lql.off_line_question_lebel_id
		JOIN adm_tran_question AS atq
		ON
		ateq.question_id = atq.question_id










		JOIN `adm_mst_question_type` AS mst
		ON
		atq.question_type_id = mst.question_type_id
		LEFT JOIN `adm_tran_question_option` AS tqo
		ON
		ateq.question_id = tqo.question_id
		LEFT JOIN `adm_tran_matching_option` AS tmo
		ON
		ateq.question_id = tmo.question_id
		LEFT JOIN adm_tran_paragraph_contain AS pc
		ON
		pc.paragraph_contain_id = atq.paragraph_contain_id


		left JOIN adm_tran_question_co_tagging as qct 
		ON
		qct.question_id = atq.question_id

		left join  adm_mst_co as t_co on t_co.co_id  = qct.co_id 


		WHERE e.examination_id = $examination_id and ecd.examination_configuration_details_id = $examination_configuration_details_id
		GROUP BY
		ateq.question_id,ateq.off_line_question_sl
	
		ORDER BY
		ecd.examination_configuration_details_id,
		sl_no,
		lebel_order_no,
		CASE WHEN ateq.position_order is null then ateq.examination_question_id else ateq.position_order END ASC;

		";

		//dd($details_sql);

		$examination_questions = DB::select($details_sql);
	

		return $examination_questions;
	}




	public Static  function prepare_examination_questions_paper_admin_off_line_saffal($examination_id,$examination_configuration_details_id,$question_set)
	{
		$examination_questions = array();
		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_examination_question as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id where se.examination_id=".$examination_id."  GROUP BY atq.question_id,se.off_line_question_sl ) AS temp";
		$get_max_option = DB::select($sql)[0]->max_option;



		if(!$get_max_option)
		{
			$get_max_option = 0;
		}

		$sql = "SELECT MAX(temp.num_matching) AS max_matching FROM ( SELECT atq.question_id, COUNT(mop.question_id) AS num_matching FROM adm_tran_examination_question as se JOIN adm_tran_question AS atq on se.question_id=atq.question_id JOIN adm_tran_matching_option AS mop ON atq.question_id = mop.question_id where se.examination_id=".$examination_id."  GROUP BY atq.question_id,se.off_line_question_sl ) AS temp";
		$get_max_matching = DB::select($sql)[0]->max_matching;
		if(!$get_max_matching)
		{
			$get_max_matching = 0;
		}


		$sub_sql = 'SELECT
		e.examination_id
		,e.examination_name_id
		,ecd.examination_configuration_details_id
		,ecd.group_name
		,lqs.off_line_question_sl_id
		,saffl_q.sequence_number as sl_no
		-- ,lqs.sl_no
		,length(lqs.sl_no) as legth_sl_no
		,lqs.question_sl_txt
		,lqs.marks_division
		,lqs.total_marks
		,lql.off_line_question_lebel_id
		,lql.off_line_question_lebel_id
		,lql.lebel_order_no
		,length(lql.lebel_order_no) as legth_lebel_order_no
		,lql.lebel_txt
		,lql.marks_division as lql_marks_division
		,lql.total_marks as lql_total_marks
		,lql.add_on_opt
		,atq.question_txt
		,atq.question_hint_txt
		,atq.paragraph_contain_id
		,atq.question_type_id
		,atq.question_type_label_id
		,1 as sequence_number

		,ateq.examination_question_id
		,ateq.off_line_question_sl
		,length(ateq.off_line_question_sl) AS legth_off_line_question_sl
		,ateq.question_id
		,ateq.weightage
		,pc.paragraph_contain_id
		,pc.contain
		,mst.description AS question_type_desc,
		ateq.examination_configuration_details_id,'.$get_max_option.' as maxoption, '.$get_max_matching.' as maxmatching ';

		$option_number ='option_';
		$option_id ='option_id_';
		$is_correct ='is_correct_';
		for($i=1; $i<=$get_max_option; $i++) 
		{
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.question_option_id, NULL ) ) AS '.$option_id.$i;
			$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.is_correct, NULL ) ) AS '.$is_correct.$i;
		}
		$left_matching = "left_matching_";
		$right_matching = "right_matching_";
		for($i=1; $i<=$get_max_matching; $i++) 
		{
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.left_option, NULL ) ) AS '.$left_matching.$i;
			$sub_sql .=', MAX( IF( tmo.sequence_number = '.$i.', tmo.right_option, NULL ) ) AS '.$right_matching.$i;
		}

		$details_sql = $sub_sql.' '." FROM
		adm_tran_examination AS e
		JOIN adm_mst_examination_configuration_details as ecd ON ecd.`examination_configuration_id` = e.exam_configuration_id
		JOIN adm_off_line_question_sl as lqs on lqs.examination_id = e.examination_id and lqs.examination_configuration_details_id = ecd.examination_configuration_details_id
		JOIN adm_off_line_question_lebel as lql on lql.off_line_question_sl_id = lqs.off_line_question_sl_id

		JOIN adm_tran_examination_question as ateq on ateq.off_line_question_lebel_id = lql.off_line_question_lebel_id

		JOIN adm_tran_off_line_question_saffal as saffl_q on saffl_q.question_id = ateq.question_id and  ateq.examination_configuration_details_id = saffl_q.examination_configuration_details_id and saffl_q.off_safal_question_set_id = $question_set 

		JOIN adm_tran_question AS atq
		ON
		ateq.question_id = atq.question_id
		JOIN `adm_mst_question_type` AS mst
		ON
		atq.question_type_id = mst.question_type_id
		LEFT JOIN `adm_tran_question_option` AS tqo
		ON
		ateq.question_id = tqo.question_id
		LEFT JOIN `adm_tran_matching_option` AS tmo
		ON
		ateq.question_id = tmo.question_id
		LEFT JOIN adm_tran_paragraph_contain AS pc
		ON
		pc.paragraph_contain_id = atq.paragraph_contain_id

		WHERE e.examination_id = $examination_id and ecd.examination_configuration_details_id = $examination_configuration_details_id

		GROUP BY
		ateq.question_id
		/*
		ORDER BY
		legth_sl_no
		,sl_no
		,legth_lebel_order_no
		,lebel_order_no
		,legth_off_line_question_sl
		,off_line_question_sl ASC
		*/

		ORDER BY
		ecd.examination_configuration_details_id,

		sl_no,
		lebel_order_no,
		CASE WHEN ateq.position_order is null then ateq.examination_question_id else ateq.position_order END ASC 
		-- limit 1
		;

		";

		//dd($details_sql);

		$examination_questions = DB::select($details_sql);

		return $examination_questions;
	}



	public Static function get_examination_question_group($assign_exam_student_id)
	{
		return DB::table('adm_tran_student_examination as stud_exm')
		  ->join("adm_mst_examination_configuration_details as ques_grp", "ques_grp.examination_configuration_details_id", "=", "stud_exm.examination_configuration_details_id")
			->where('stud_exm.assign_exam_student_id', '=', $assign_exam_student_id)
			->whereNotNull('stud_exm.examination_configuration_details_id')
			->groupby('stud_exm.examination_configuration_details_id')
			->orderBy('stud_exm.sequence_number')
			->get(['ques_grp.examination_configuration_details_id','ques_grp.group_name','ques_grp.duration_in_minutes','ques_grp.negative_marks as ex_det_negative_marks']);
	}

	public Static function get_examination_question_group_admin($assign_exam_student_id)
	{
		return DB::table('adm_tran_examination_question as stud_exm')
		  ->join("adm_mst_examination_configuration_details as ques_grp", "ques_grp.examination_configuration_details_id", "=", "stud_exm.examination_configuration_details_id")
			->where('stud_exm.examination_id', '=', $assign_exam_student_id)
			->whereNotNull('stud_exm.examination_configuration_details_id')
			->groupby('stud_exm.examination_configuration_details_id')
			->orderBy('stud_exm.examination_configuration_details_id')
			->get(['ques_grp.examination_configuration_details_id','ques_grp.group_name','ques_grp.duration_in_minutes']);
	}
	public Static function get_student_examination_for_task($student_id,$search_param=array(),$exam_type=NULL)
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
								->leftJoin("adm_tran_course_content as acc", "acc.media_content", "=", "adm_tran_examination.examination_id")
								->leftJoin("adm_tran_course_structure_content_session as cscs", "cscs.course_content_id", "=", "acc.course_content_id")
								->where('asgn_exm.student_id', '=', $student_id)
								->where(function ($query) {
									$query->where(function ($subQuery) {
											$subQuery->whereIn('adm_tran_examination.exam_type', ['q', 'a'])
															 ->where('cscs.is_active', 'y');
									})
									->orWhere('adm_tran_examination.exam_type', 'e');
								});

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
				 ->whereNull('asgn_exm.end_at')->whereNull('adm_tran_examination.grace_time')->whereRaw("'".$current_datetime."' BETWEEN elps.start_time AND adm_tran_elps.end_time"
				 );
				})
				->orWhere(function($join2) use ($current_datetime) { $join2->whereNull('asgn_exm.start_time')
				->whereNull('asgn_exm.end_at')
				->whereNotNull('adm_tran_examination.grace_time')
				->whereRaw("'".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)");});
				
				
				});

			}

		
			
		}

		$sql_obj = $sql_obj->whereNotNull('elps.start_time');
		$sql_obj = $sql_obj->whereNotNull('elps.end_time');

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
    $sql_obj->where('adm_tran_examination.is_active','y');
    if($exam_type) {
      $sql_obj->where('adm_tran_examination.exam_type',$exam_type);
    }
		$sql_obj = $sql_obj->orderBy('elps.start_time', 'DESC');

		
		return  $sql_obj->get();
	}
}