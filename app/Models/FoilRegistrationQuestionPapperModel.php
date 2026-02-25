<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class FoilRegistrationQuestionPapperModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_foil_registration_question_papper';
	protected $primaryKey = 'foil_registration_question_papper_id';

	protected $fillable = ['examination_schedule_details_id','examination_id','venue_id','foil_no','is_active','created_by','updated_by'];


	public static function getExamPaperByFoil($foil_id = null){
		$exam_paper = ExamScheduleFoilModel::join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id','adm_tran_exam_schedule_foil.examination_schedule_details_id');
        $exam_paper = $exam_paper->join('adm_mst_examination_configuration as ec','ec.examination_schedule_details_id','esd.examination_schedule_details_id');
        $exam_paper = $exam_paper->join('adm_tran_examination as e','e.exam_configuration_id','ec.examination_configuration_id');
        $exam_paper = $exam_paper->join('adm_mst_question_paper_set as qps','qps.question_paper_set_id','e.set_name_id')        
        ->select('e.examination_id','e.name as exam_name','qps.name as set')
        ->where('e.is_scheduled_selective_exam_paper','y')->where('adm_tran_exam_schedule_foil.exam_schedule_foil_id', $foil_id)->get();
		return $exam_paper;

	}


	

	

	
}