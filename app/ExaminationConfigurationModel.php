<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class ExaminationConfigurationModel extends Model
{
	protected $table = 'adm_mst_examination_configuration';
	protected $primaryKey = 'examination_configuration_id';
	protected $fillable = [
        'is_template',
        'map_template_id',
        'examination_name_id',
        'examination_schedule_id',
        'examination_schedule_details_id',
        'course_survey_id',
        'rapa_schedule_id',
        'rapa_schedule_details_id',
        'break_between_pls_gd',
        'exam_method',
        'is_graded_exam',
        'is_live_streaming_required',
        'is_photo_verification_required',
        'question_type',
        'answer_sheet',
        'integrated_course_id',
        'attachment_allow_for_subjective_exam',
        'proctoring_type',
        'no_student_per_invigilator',
        'no_student_in_gd',
        'exam_template_type',
        'configuration_name',
        'schedule_type',
        'description',
        'question_navigation',
        'is_course_specific_question',
        'shuffle_question',
        'shuffle_question_option',
        'exam_review_by_student',
        'total_marks',
        'pass_marks',
        'have_grace_time',
        'grace_time',
        'is_fixed_end_time',
        'duration',
        'is_end_time_alert',
        'endtimealert_duration',
        'all_question_one_file_upload',
        'individual_question_file_upload',
        'client_id',
        'erp_id',
        'is_default',
        'is_active',
        'is_testgurad',
        'is_pop_quiz',
        'publish_date',
        'end_date',
        'submission_type',
        'is_nat_exam_format',
        'nat_number_of_q_p_set',
        'number_of_set',
        'number_of_suffle_set',
        'number_of_selective_exam_paper',
        'created_by',
        'updated_by',
    ];

	public Static function getSelectOption()
    {
    	$result =  ExaminationConfigurationModel::where('is_active','y')
    	->where('is_template','y')
    	->where('client_id',Auth::User()->client_id)
    	->select('configuration_name as name','examination_configuration_id as id')
    	->get();
    	return $result;
    }
    public Static function deleteInfo($examination_configuration_id)
    {
    	$sql = "delete t1.*,t2.* 
		FROM adm_mst_examination_configuration AS t1 
		join adm_mst_examination_configuration_details as t2 on t2.examination_configuration_id = t1.examination_configuration_id
		
		WHERE t1.examination_configuration_id = ".$examination_configuration_id;
		$is_delete = DB::select($sql);

		//dd();

		return true;
    }
}


