<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class QuestionBankMasterModel extends Model
{
	protected $table = 'adm_mst_question_bank_master';
	protected $primaryKey = 'question_bank_master_id';


	protected $fillable = [
	'name'
	]; 


	public static function getInfo($question_bank_master_id=null)
	{
		$sqlobj = DB::table('adm_mst_question_bank_master as qpm')

					->select('qpm.*');
		if($question_bank_master_id)
		{
			$sqlobj = $sqlobj->where('qpm.question_bank_master_id',$question_bank_master_id);
			$result =$sqlobj->first();
		}	
		else{
			$result =$sqlobj->orderBy('qpm.question_bank_master_id','DESC')->get();
		}		
		
		return $result;			
	} 

	public Static function getSelectOption()
    {
    	$result =  QuestionBankMasterModel::where('status','on')->select('question_bank_master_id as id','name')->get();
    	return $result;
    }




	public static function deleteQuestion($question_bank_master_id)
	{

		$sql = "delete t1.*
		FROM adm_mst_question_bank_master AS t1 
		
		WHERE t1.question_bank_master_id  = ".$question_bank_master_id;
		$is_delete = DB::select($sql);

		return true;

	}

	public static function questionPaperSummary($question_bank_master_id)
	{
		
	} 



}