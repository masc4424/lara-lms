<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class QuestionPaperQuestionModel extends Model
{


    protected $table = 'adm_mst_question_paper_question';
	protected $primaryKey = 'question_paper_question_id';

    public Static function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->get();
    	return $result;
    } 

    public Static  function getQuestionPaperIntregateQuestion($question_paper_master_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_mst_question_paper_question as qpiq',function($join) use ($question_paper_master_id){
						$join->on('qpiq.question_id','qtm.question_id')->where('qpiq.question_paper_master_id',$question_paper_master_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('qpiq.question_paper_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','qpiq.question_paper_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->get();
				
		
		return $result;			
	} 

	public Static  function getQuestionPaperIntregateQuestionCount($question_paper_master_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_mst_question_paper_question as qpiq',function($join) use ($question_paper_master_id){
						$join->on('qpiq.question_id','qtm.question_id')->where('qpiq.question_paper_master_id',$question_paper_master_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('qpiq.question_paper_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','qpiq.question_paper_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->count();
				
		
		return $result;			
	}

	public Static  function getInfo($question_paper_master_id)
	{
		// $sqlobj = DB::table('adm_mst_question_paper_integrate_question as qpiq')
		// ->leftJoin('adm_mst_question_paper_question as qpq',function($join) use ($question_paper_master_id){
		// 	$join->on('qpq.question_id','qpiq.question_id')
		// 	->where('qpq.question_paper_master_id',$question_paper_master_id);

		// })

		$sqlobj = DB::table('adm_mst_question_paper_question as qpiq')
		// ->leftJoin('adm_mst_question_paper_question as qpq',function($join) use ($question_paper_master_id){
		// 	$join->on('qpq.question_id','qpiq.question_id')
		// 	->where('qpq.question_paper_master_id',$question_paper_master_id);

		// })


		->join('adm_tran_question as q','q.question_id','qpiq.question_id')


		->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','q.question_type_id')


		->select('q.*','qutype.name as qutype_name','qpiq.weightage','qpiq.negative_marks','qpiq.partial_marks');

		$sqlobj = $sqlobj->where('qpiq.question_paper_master_id',$question_paper_master_id);


		$result =$sqlobj->orderBy('q.question_id','DESC')->get();
		
		
		return $result;			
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
