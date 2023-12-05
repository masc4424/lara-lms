<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\PaperStructureDetailsModel;
use App\QuestionPaperQuestionModel;

class QuestionPaperIntegrateQuestionModel extends Model
{


    protected $table = 'adm_mst_question_paper_integrate_question';
    protected $primaryKey = 'question_paper_integrate_question_id';

    
	public static function getInfo($question_paper_master_id)
	{
		$sqlobj = DB::table('adm_mst_question_paper_integrate_question as qpiq')
		->leftJoin('adm_mst_question_paper_question as qpq',function($join) use ($question_paper_master_id){
			$join->on('qpq.question_id','qpiq.question_id')
			->where('qpq.question_paper_master_id',$question_paper_master_id);

		})
		->join('adm_tran_question as q','q.question_id','qpiq.question_id')


		->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','q.question_type_id')


		->select('q.*','qutype.name as qutype_name','qpq.weightage','qpq.negative_marks','qpq.partial_marks');

		$sqlobj = $sqlobj->where('qpiq.question_paper_master_id',$question_paper_master_id);


		$result =$sqlobj->orderBy('q.question_id','DESC')->get();
		
		
		return $result;			
	} 

	public static function getGroupInfo($question_paper_master_id)
	{
		$sqlobj = DB::table('adm_mst_question_paper_integrate_question as qpiq')
		->leftJoin('adm_mst_question_paper_question as qpq',function($join) use ($question_paper_master_id){
			$join->on('qpq.question_id','qpiq.question_id')
			->where('qpq.question_paper_master_id',$question_paper_master_id);

		})
		->join('adm_tran_question as q','q.question_id','qpiq.question_id')


		->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','q.question_type_id')


		->select('q.*','qutype.name as qutype_name','qpq.weightage','qpq.negative_marks','qpq.partial_marks');

		$sqlobj = $sqlobj->where('qpiq.question_paper_master_id',$question_paper_master_id);
		$sqlobj = $sqlobj->whereNull('qpq.question_id');



		$result =$sqlobj->orderBy('q.question_id','DESC')->get();
		
		
		return $result;			
	} 


    public Static function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->get();
    	return $result;
    }

    
    public Static function deleteIntegrate($question_paper_integrate_question_id)
    {
    	$sql = "delete t1.* 
		FROM adm_mst_question_paper_integrate_question AS t1 
		
		WHERE t1.question_paper_integrate_question_id = ".$question_paper_integrate_question_id;
		$is_delete = DB::select($sql);

		//dd();

		return true;	

    }

    public Static function getGroupQuestion($question_paper_master_id,$question_paper_formate)
    {

    	/*Get group info*/
    	$getGroupInfo = PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->count() ? PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->get() : [];
    	$resultArray = array();
    	foreach ($getGroupInfo as $key => $value) {
    		$resultArray[$value->paper_structure_details_id] = QuestionPaperQuestionModel::
    		join('adm_tran_question as q','q.question_id','adm_mst_question_paper_question.question_id')
    		->where('adm_mst_question_paper_question.question_paper_master_id',$question_paper_master_id)
    		->where('adm_mst_question_paper_question.paper_structure_details_id',$value->paper_structure_details_id)
    		->select('adm_mst_question_paper_question.*','q.question_txt')
    		->get();
    	}
    	return $resultArray;



    }  




}
