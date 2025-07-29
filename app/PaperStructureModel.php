<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class PaperStructureModel extends Model
{


    protected $table = 'adm_mst_paper_structure'; 
    protected $primaryKey = 'paper_structure_id'; 

    public Static function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->get();
    	return $result;
    }


    public Static  function deletePaperFormate($paper_structure_id)
	{

		/*
			left JOIN adm_tran_question_option AS t2 ON t1.question_id = t2.question_id
			left JOIN adm_tran_matching_option AS t3 ON t1.question_id = t3.question_id 
			left JOIN adm_tran_course_question_difficulty AS t4 ON t1.question_id = t4.question_id
		*/
		$sql = "delete t1.*,t2.* 
		FROM adm_mst_paper_structure AS t1
		left JOIN adm_tran_paper_structure_details as t2 on t1.paper_structure_id = t2.paper_structure_id
	
		WHERE t1.paper_structure_id = ".$paper_structure_id;
		$is_delete = DB::select($sql);

		//dd();

		return true;
	}  




}
