<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use DB;
use Auth;

class ExaminationModel extends Model
{
	use HasTranslations;
    
  public $translatable = ['title', 'short_detail', 'detail', 'requirement'];
	protected $table = 'adm_tran_examination';
	protected $primaryKey = 'examination_id';


	protected $fillable = [
        'examination_name_id',
        'exam_configuration_id',
        'exam_type',
        'exam_method',
        'require_attendance_in_centre',
        'name',
        'set_name_id',
        'have_grace_time',
        'grace_time',
        'is_fixed_end_time',
        'duration',
        'pop_quiz_duration',
        'is_end_time_alert',
        'endtimealert_duration',
        'is_publish',
        'is_examination_paper_generate',
        'examination_step_complete',
        'schedule_id',
        'remark',
        'instruction',
        'question_paper_uploaded_file',
				'pdf_question_paper',
        'result_publish_type',
        'result_process_status',
        'publish_time',
        'client_id',
        'erp_id',
        'status',
        'off_line_examination_paper_status',
        'approver_id',
        'approver_status',
        'sms_gate_data_approve_status',
        'is_active',
        'is_scheduled_selective_exam_paper',
        'is_proctoring_exam',
        'has_manual_submit',
        'is_lesson_plan',
        'course_survey_id',
        'created_by',
        'updated_by',
        'mercy_misbehaviour',
        'exam_slot_id',
    ];
	public Static function getExamCourse($examination_id)
  {
    $client_id = Auth::User()->client_id;
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $results = DB::table('courses as c')
                ->select('c.*', 'c.title as course_name')
                ->join('adm_trn_term as t','t.term_id','c.term_id')
                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','c.mst_courses_id')
                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->join('adm_mst_examination_configuration_details as ecd', function ($join) {
                    $join->on('ecd.course_id', '=', 'c.id')
                        ->orWhereRaw('ecd.course_id IS NULL');
                })
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'ecd.examination_configuration_id')
                ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                ->where('t.is_active','y')
                ->where('e.examination_id', '=', $examination_id)
                ->where('c.client_id', '=' , $client_id)
                ->when($parentChildAccount, function ($query, $parentChildAccount) {
                  return $query->whereIn('up.academic_struct_id',$parentChildAccount);
                })
                ->groupBy('c.id')
                ->get();
      return $results;
    } 


	public Static function getInfo($examination_id =null)
	{
		$sqlobj = DB::table('adm_tran_examination as qpm')
					->select('qpm.*');
		$sqlobj = $sqlobj->where('qpm.status','on');			
		if($examination_id)
		{
			$sqlobj = $sqlobj->where('qpm.examination_id',$examination_id);
			$result =$sqlobj->first();
		}	
		else{
			$result =$sqlobj->orderBy('qpm.examination_id','DESC')->get();
		}		
		
		return $result;			
	} 


	public Static function deleteExamination($examination_id)
	{

		/*
			left JOIN adm_tran_question_option AS t2 ON t1.question_id = t2.question_id
			left JOIN adm_tran_matching_option AS t3 ON t1.question_id = t3.question_id 
			left JOIN adm_tran_course_question_difficulty AS t4 ON t1.question_id = t4.question_id
		*/
		$sql = "delete t1.*,t2.*,t3.*
		FROM adm_tran_examination AS t1 
		join adm_mst_examination_configuration as t2 on t2.examination_configuration_id  = t1.exam_configuration_id
		join adm_mst_examination_configuration_details as t3 on t3.examination_configuration_id =t2.examination_configuration_id 
	
		WHERE t1.examination_id = ".$examination_id;
		$is_delete = DB::select($sql);

		//dd();

		return true;
	}

	public Static function getUserExamination($user_id)
	{
		$result = ExaminationModel::join('adm_tran_assign_exam_teacher as aet','aet.examination_id','adm_tran_examination.examination_id')
			->where('aet.teacher_id',$user_id)
			->select('adm_tran_examination.examination_id','adm_tran_examination.name')
			->get();
		return $result;	
	}

	public Static function getResultSummaryDetails($assign_exam_student_id)
	{





		$sql = "SELECT
		ecd.group_name,
		ec.configuration_name,
		sum(COALESCE(rd.weightage)) as get_marks_,
		sum(COALESCE(rd.negative_marks)) as negative_marks,

		sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

		if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
		sum(if(rd.answer_status='c',1,0)) as get_correct,
		sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
		ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
		ecd.max_attempt_question as total_question,

		sum(if(rd.answer_status='i',1,0))  as get_incorrect,

		ecd.pass_marks,

		rd.examination_configuration_details_id
		FROM
		`adm_tran_result_details` as rd

		JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
		JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
		JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
		JOIN adm_tran_student_examination_final as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
		WHERE
		rd.`assign_exam_student_id` = ".$assign_exam_student_id."
		GROUP BY rd.examination_configuration_details_id";
		$result = DB::select($sql);
		return $result;

	} 



	public static function getAdminResult($examination_id)
	{

		$details_result = DB::select("

		SELECT
		rd.`assign_exam_student_id`,
		ecd.group_name,
		ec.configuration_name,
		sum(COALESCE(rd.weightage)) as get_marks_,
		sum(COALESCE(rd.negative_marks)) as negative_marks,

		sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

		CASE
			WHEN SUM(eq.weightage) IS NOT NULL AND SUM(eq.weightage) > 0
			THEN SUM(eq.weightage)
			ELSE ecd.question_marks * ecd.max_attempt_question
		END AS total_marks,
		sum(if(rd.answer_status='c',1,0)) as get_correct,
		ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
		ecd.max_attempt_question as total_question,

		sum(if(rd.answer_status='i',1,0))  as get_incorrect,

		ecd.pass_marks,

		rd.examination_configuration_details_id
		FROM
		`adm_tran_result_details` as rd

		JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
		JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
		JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
		JOIN adm_tran_student_examination_final as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
		WHERE
		rd.examination_id = $examination_id
		-- rd.`assign_exam_student_id` = 26

		GROUP BY rd.examination_configuration_details_id,rd.assign_exam_student_id;
		");



		$result = array();
		foreach($details_result as $key=>$value)
		{
			$result[$value->assign_exam_student_id][]=$value;
		}




		$result_samary = DB::select("SELECT 
		users.id,
		users.identification_number,
		users.full_name,
		users.dob,
		users.email,
		sch.name  as school_type,
		sect.name as section,
		strm.name as stream,

		t1.assign_exam_student_id,
		sum(t1.get_marks) as actual_total_get_marks,
		sum(t1.get_marks_) as original_total_get_marks,
		sum(t1.negative_marks) as original_total_negative_marks,

		count(*) as total_row,
		ROW_NUMBER() OVER(ORDER BY sum(t1.get_marks) DESC) as rank_
		-- ROW_NUMBER() OVER(ORDER BY sum(t1.get_marks) DESC) as rank


		FROM adm_tran_assign_exam_student  as t2

		JOIN users on t2.student_id = users.id and users.user_type='s'
		JOIN adm_tran_program_student as ps on ps.user_id = users.id and ps.is_active = 'y'
		LEFT JOIN adm_mst_section as sect 
			ON ps.section_id = sect.section_id        

		LEFT JOIN adm_mst_section as strm 
			ON ps.section_id_2 = strm.section_id     

		LEFT JOIN adm_mst_section as sch  
			ON ps.section_id_3 = sch.section_id       


		JOIN
		(
		SELECT
		rd.`assign_exam_student_id`,
		ecd.group_name,
		ec.configuration_name,
		sum(COALESCE(rd.weightage)) as get_marks_,
		sum(COALESCE(rd.negative_marks)) as negative_marks,

		sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

		-- if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
		CASE
			WHEN SUM(eq.weightage) IS NOT NULL AND SUM(eq.weightage) > 0
			THEN SUM(eq.weightage)
			ELSE ecd.question_marks * ecd.max_attempt_question
		END AS total_marks,

		sum(if(rd.answer_status='c',1,0)) as get_correct,
		ecd.max_attempt_question - sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attempted,
		ecd.max_attempt_question as total_question,

		sum(if(rd.answer_status='i',1,0))  as get_incorrect,

		ecd.pass_marks,

		rd.examination_configuration_details_id

		FROM
		`adm_tran_result_details` as rd

		JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
		JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
		JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
		JOIN adm_tran_student_examination_final as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
		WHERE
		rd.examination_id = $examination_id
		-- rd.`assign_exam_student_id` = 26

		GROUP BY rd.examination_configuration_details_id,rd.assign_exam_student_id) as t1 on t1.assign_exam_student_id = t2.assign_exam_student_id 
			AND t2.start_time IS NOT NULL 
		GROUP BY t1.assign_exam_student_id ORDER BY actual_total_get_marks DESC;");

		$final_result = array();

		foreach($result_samary as $key=>$value)
		{
			if(isset($result[$value->assign_exam_student_id]))
			{
				$final_result[]=[

				'result_samary'=>$value,
				'result_details'=>$result[$value->assign_exam_student_id]

				];
			}
			
		}

		return($final_result);




	}



	public function examinationNameModel()
    {
    	return $this->belongsTo('App\ExaminationNameModel','examination_name_id','examination_name_id');
    }

    public static function getExamByProgramTermCourseUser($program_id=null,$term_id=null,$course_id=null)
    {


    	 $exams = DB::table('adm_tran_examination as e')
        ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')

        ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
        ->join('users as u','aes.student_id','u.id')
        ->leftJoin('courses as c','c.id','ed.course_id')
        //->where('ed.course_id', $id)


        ->where('e.client_id', Auth::User()->client_id)
        ->where('e.is_active', 'y');

        if(Auth::User()->user_type == 's')
        {
            $exams =  $exams->where('aes.student_id', Auth::User()->id);
        }
        if($program_id)
        {
            $exams =  $exams->where('c.program_id',$program_id);
        }
        if($term_id)
        {
            $exams =  $exams->where('c.term_id',$term_id);
        }
        if($course_id)
        {
            $exams =  $exams->where('c.id',$course_id);
        }

        $exams =  $exams->groupby('e.examination_id');
        $exams =  $exams->pluck('e.name','e.examination_id')->all();
        return $exams;

    }

		public Static function getStudentsByExamination($client_id,$examination_id,$attendence_status_in_centre = 'p',$section_id,$section_id_two,$section_id_three)
		{
			$student = DB::table('adm_tran_assign_exam_student as aes')
									->join('users as u','u.id','aes.student_id')
									->join('adm_tran_program_student as tps','tps.user_id','u.id')


									->where('aes.client_id',$client_id)
									->where('aes.examination_id',$examination_id)
									->where('u.user_type','s')
									->whereRaw("IF('".$attendence_status_in_centre."' = 'p', aes.attendence_status_in_centre = 'p', aes.attendence_status_in_centre != 'p')")
									->groupBy('aes.assign_exam_student_id')
									->select('aes.assign_exam_student_id','aes.attendence_status_in_centre','u.full_name','u.email');

			if($section_id)
	        {
	            $student =  $student->where('tps.section_id',$section_id);
	        }
	        if($section_id_two)
	        {
	            $student =  $student->where('tps.section_id_2',$section_id_two);
	        }
	        if($section_id_three)
	        {
	            $student =  $student->where('tps.section_id_3',$section_id_three);
	        }

			return $student = $student->get();
									
		}

		public Static function getClientExaminationCount($client_id)
		{
			
			$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);



			$subQuery = DB::table('adm_mst_examination_configuration_details as ecd')
				->join('courses as c', function ($join) {
				$join->on('c.id', '=', 'ecd.course_id')
				->orWhereNull('ecd.course_id');
				})
				->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
				->join('adm_trn_term as t', 't.term_id', '=', 'c.term_id')
				->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
				->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
				->where('t.is_active', 'y');

				if(!empty($parentChildAccount))
		        {
		          $subQuery = $subQuery->whereIn('up.academic_struct_id',$parentChildAccount);
		        }


				$subQuery = $subQuery->groupBy('ecd.examination_configuration_id')
				->select('ecd.examination_configuration_id');




			$current_datetime = date('Y-m-d H:i:s');
			return  DB::table('adm_tran_examination as e')
								->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

									$join->on('elps.examination_id', '=', 'e.examination_id');
							

								})
								->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
								->joinSub($subQuery, 't1', function ($join) {
								$join->on('t1.examination_configuration_id', '=', 'ec.examination_configuration_id');
								})

								->where('e.client_id', $client_id)
								->where('e.exam_type', 'e')
								->whereNotNull('elps.start_time')
								->where(function ($query) {
										$query->where(function ($query) {
												$query->whereNotNull('e.grace_time')
														->whereRaw('NOW() BETWEEN elps.start_time AND DATE_ADD(elps.start_time, INTERVAL e.grace_time MINUTE)');
										})
										->orWhere(function ($query) {
												$query->whereNull('e.grace_time')
														->where('elps.start_time', '<=', DB::raw('NOW()'));
										});
								})
								->whereNull('ec.examination_schedule_id')
								->whereNull('ec.examination_schedule_details_id')
								->count();
		}

    public Static function countExaminationPaperCheck($examination_id)
    {
      return DB::table('adm_tran_assign_exam_teacher_student as aets')
                  ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id','aets.assign_exam_student_id')
                  ->join('users as u','u.id','aes.student_id')
                  ->where('aets.paper_checking_status','c')
                  ->where('aets.examination_id',$examination_id)
                  ->count();
    }

    public Static function countStudentExamGiven($examination_id)
    {
      return DB::table('adm_tran_assign_exam_student as aes')
      ->join('users as u','u.id','aes.student_id')
      ->where('aes.examination_id',$examination_id)
      ->whereNotNull('aes.start_time')
      ->count();
    }


		public static function getSlotList($exam_config_id){
			$slots = DB::table('adm_tran_examination as e')->select(
				'name',
				'examination_id',
				DB::raw("DATE_FORMAT(start_time, '%d-%m-%Y %h:%i %p') as start_time_formatted"),
    		DB::raw("DATE_FORMAT(end_at, '%d-%m-%Y %h:%i %p') as end_at_formatted")
			)->where(['exam_configuration_id' => $exam_config_id])->get();
			return $slots;
		}

	public Static function checkGrammer($assign_exam_student_id)
	{
		$coun = 0;
		$assign_exam_student_details = AssignExamStudentModel::join('adm_tran_student_examination as se','se.assign_exam_student_id','adm_tran_assign_exam_student.assign_exam_student_id')->where('adm_tran_assign_exam_student.assign_exam_student_id',$assign_exam_student_id)->get();


		$is_call_first_time = AssignExamStudentModel::join('adm_tran_student_examination as se','se.assign_exam_student_id','adm_tran_assign_exam_student.assign_exam_student_id')->where('adm_tran_assign_exam_student.assign_exam_student_id',$assign_exam_student_id)
		->join('adm_tran_student_examination_ai_respone as ai_re','ai_re.student_examination_id','se.student_examination_id')
		->count();

        if(isset($assign_exam_student_details) && $is_call_first_time == 0)
        {
            

            DB::beginTransaction();

                foreach($assign_exam_student_details as $ind => $assign_exam_student_details_val)
                {
                    $curl = curl_init();

                    $data = array( 
                        "question" => array($assign_exam_student_details_val->desc_ans1),
                        "choices"=>[[]],
                        "answer"=>array(),
                        "explanation"=>array(""),
                        "subject"=>array("")

                    ); 
                    $json_string = json_encode($data);
                    //dd($json_string);          
                    

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://grammarcheck.adamastech.org/grammarcheck',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>$json_string,
                    CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                    ),
                    ));  

                    $core_response = curl_exec($curl);

                    curl_close($curl);

                    $response = json_decode($core_response, true);
                    //dd($response);
                    //if(isset($response['success']))
                    if(isset($response))
                    {
                       // $coloured_original_ans1 = $response['output'][0]['coloured_original_question'];
                       // $coloured_predicted_ans1 = $response['output'][0]['coloured_predicted_question'];

                    	$coloured_original_ans1 = $response['answer'][0];
                        $coloured_predicted_ans1 = $response['question'][0];

                        $assign_ai_data=[
                            'student_examination_id'=>$assign_exam_student_details_val->student_examination_id,
                            'coloured_original_ans1'=>$coloured_original_ans1,
                            'coloured_predicted_ans1'=>$coloured_predicted_ans1
                        ];
                        DB::table('adm_tran_student_examination_ai_respone')->insert($assign_ai_data);
                     $coun = 1;
                    }
                }
                DB::commit();
        }
    return $coun;
	}

	public static function assignStudentsToInvigilatorsByExamSlot($exam_slot_id)
	{
		$examinations = DB::table('adm_tran_examination')
			->where('exam_slot_id', $exam_slot_id)
			->where('client_id', Auth::user()->client_id)
			->pluck('examination_id');

		$assign_exam_student_ids = DB::table('adm_tran_assign_exam_student as aes')
		 	->leftJoin('adm_tran_exam_slot_invigilator_student as esis', 'esis.assign_exam_student_id', 'aes.assign_exam_student_id')
			->whereIn('aes.examination_id', $examinations)
			->whereNull('esis.assign_exam_student_id')
			->where('aes.client_id', Auth::user()->client_id)
			->pluck('aes.assign_exam_student_id');

		$invigilators = DB::table('adm_tran_exam_slot_invigilator')
			->where('exam_slot_id', $exam_slot_id)
			->where('client_id', Auth::user()->client_id)
			->where('is_active', 'y')
			->get();

			if($assign_exam_student_ids && $invigilators){
				foreach ($assign_exam_student_ids as $assign_exam_student_id) {
					$invigilator_student_counts = DB::table('adm_tran_exam_slot_invigilator as esi')
						->leftJoin('adm_tran_exam_slot_invigilator_student as esis', 'esi.exam_slot_invigilator_id', '=', 'esis.exam_slot_invigilator_id')
						->where('esi.exam_slot_id', $exam_slot_id)
						->groupBy('esi.exam_slot_invigilator_id')
						->select('esi.exam_slot_invigilator_id', DB::raw('COUNT(esis.exam_slot_invigilator_student_id) as student_count'))
						->orderBy('student_count')
						->get();

					$selected_invigilator = $invigilator_student_counts->first();

					if ($selected_invigilator) {
						try {
							DB::table('adm_tran_exam_slot_invigilator_student')->insert([
									'exam_slot_invigilator_id' => $selected_invigilator->exam_slot_invigilator_id,
									'assign_exam_student_id' => $assign_exam_student_id,
									'client_id' => Auth::user()->client_id,
									'is_active' => 'y',
									'created_by' => Auth::user()->id,
							]);
						} catch (\Exception $e) {
								\Log::error("Insert failed for student ID $assign_exam_student_id: " . $e->getMessage());
						}
					} else {
							\Log::warning("No invigilator available for student ID: $assign_exam_student_id");
					}
				}
			}

		
	}
}