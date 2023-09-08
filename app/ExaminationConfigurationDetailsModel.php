<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class ExaminationConfigurationDetailsModel extends Model
{
	protected $table = 'adm_mst_examination_configuration_details';
	protected $primaryKey = 'examination_configuration_details_id';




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