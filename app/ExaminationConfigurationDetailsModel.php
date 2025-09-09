<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class ExaminationConfigurationDetailsModel extends Model
{
	protected $table = 'adm_mst_examination_configuration_details';
	protected $primaryKey = 'examination_configuration_details_id';

	protected $fillable = [
        'examination_configuration_id',
        'group_name',
        'course_id',
        'pass_marks',
        'question_marks',
        'negative_marks',
        'partial_marks',
        'total_marks',
        'max_attempt_question',
        'total_number_question',
        'duration_in_minutes',
        'note',
        'publish_date',
        'end_date',
        'no_of_attempt',
        'submission_type',
        'client_id',
        'erp_id',
        'status',
        'created_by',
        'updated_by',
    ];


	public Static function getGroupQuestion($examination_configuration_id,$examination_id)
    {

    	/*Get group info*/
    	$getGroupInfo = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$examination_configuration_id)->count() ? ExaminationConfigurationDetailsModel::where('examination_configuration_id',$examination_configuration_id)->get() : [];

    	$resultArray = array();
    	foreach ($getGroupInfo as $key => $value) {
    		$resultArray[$value->examination_configuration_details_id] = ExaminationQuestionModel::
    		join('adm_tran_question as q','q.question_id','adm_tran_examination_question.question_id')
    		->where('adm_tran_examination_question.examination_configuration_details_id',$value->examination_configuration_details_id)
    		->where('adm_tran_examination_question.examination_id',$examination_id)
    		->select('adm_tran_examination_question.*','q.question_txt')
    		->get();
    	}
    	return $resultArray;



    } 
}