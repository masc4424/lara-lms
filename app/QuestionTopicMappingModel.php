<?php

namespace App;


use Illuminate\Database\Eloquent\Model;

use DB;

class QuestionTopicMappingModel extends Model
{


    protected $table = 'adm_mst_question_totic_mapping';


    public Static function getInfo()
    {
    	$result = DB::table('adm_mst_question_totic_mapping as qtm')
    				->leftJoin('adm_mst_subject as sub','qtm.subject_id','sub.subject_id')
    				->leftJoin('adm_mst_module as mod','mod.module_id','qtm.module_id')
    				->leftJoin('adm_mst_chapter as cha','cha.question_chapter_id','qtm.question_chapter_id')
    				->leftJoin('adm_mst_topic as top','top.question_totic_id','qtm.question_totic_id')
    				->select('qtm.*','sub.name as sub_name','mod.name as mod_name','cha.name as cha_name','top.name as top_name')
    				->get();
    	return $result;			
    }  

}
