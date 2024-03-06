<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class QuestionPaperMasterModel extends Model
{
	protected $table = 'adm_mst_question_paper_master';
	protected $primaryKey = 'question_paper_master_id';


	protected $fillable = [
	'name'
	]; 


	public Static function getInfo($question_paper_master_id=null)
	{
		$sqlobj = DB::table('adm_mst_question_paper_master as qpm')
					->leftJoin('adm_mst_paper_structure as ps','ps.paper_structure_id','qpm.paper_structure_id')
					->select('qpm.*','ps.have_group as ps_have_group','ps.name as ps_name');
		if($question_paper_master_id)
		{
			$sqlobj = $sqlobj->where('qpm.question_paper_master_id',$question_paper_master_id);
			$result =$sqlobj->first();
		}	
		else{
			$result =$sqlobj->orderBy('qpm.question_paper_master_id','DESC')->get();
		}		
		
		return $result;			
	} 



	public Static function deleteQuestion($question_paper_master_id)
	{

		$sql = "delete t1.*
		FROM adm_mst_question_paper_master AS t1 
		
		WHERE t1.question_paper_master_id  = ".$question_paper_master_id;
		$is_delete = DB::select($sql);

		return true;

	}

	public Static function questionPaperSummary($question_paper_master_id)
	{
		
	}

	 



}