<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\PaperStructureDetailsModel;
use App\QuestionPaperQuestionModel;

class LibraryIntegrateQuestionModel extends Model
{


    protected $table = 'adm_trn_library_integrate_question';
    protected $primaryKey = 'library_integrate_question_id';

    
	public Static function getInfo($library_id)
	{
		$sqlobj = DB::table('adm_trn_library_integrate_question as qpiq')
		->leftJoin('adm_mst_question_bank_question as qpq',function($join) use ($library_id){
			$join->on('qpq.question_id','qpiq.question_id')
			->where('qpq.library_id',$library_id);

		})
		->join('adm_tran_question as q','q.question_id','qpiq.question_id')


		->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','q.question_type_id')


		->select('q.*','qutype.name as qutype_name','qpq.weightage','qpq.negative_marks','qpq.partial_marks');

		$sqlobj = $sqlobj->where('qpiq.library_id',$library_id);


		$result =$sqlobj->orderBy('q.question_id','DESC')->get();
		
		
		return $result;			
	} 

	public Static function getGroupInfo($library_id)
	{
		$sqlobj = DB::table('adm_trn_library_integrate_question as qpiq')
		->leftJoin('adm_mst_question_bank_question as qpq',function($join) use ($library_id){
			$join->on('qpq.question_id','qpiq.question_id')
			->where('qpq.library_id',$library_id);

		})
		->join('adm_tran_question as q','q.question_id','qpiq.question_id')


		->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','q.question_type_id')


		->select('q.*','qutype.name as qutype_name','qpq.weightage','qpq.negative_marks','qpq.partial_marks');

		$sqlobj = $sqlobj->where('qpiq.library_id',$library_id);
		$sqlobj = $sqlobj->whereNull('qpq.question_id');



		$result =$sqlobj->orderBy('q.question_id','DESC')->get();
		
		
		return $result;			
	} 


    public Static function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->get();
    	return $result;
    }
    public Static function deleteIntegrate($library_integrate_question_id)
    {
    	$sql = "delete t1.* 
		FROM adm_trn_library_integrate_question AS t1 
		
		WHERE t1.library_integrate_question_id = ".$library_integrate_question_id;
		$is_delete = DB::select($sql);

		//dd();

		return true;	

    }

    public Static function getGroupQuestion($library_id,$question_paper_formate)
    {

    	/*Get group info*/
    	$getGroupInfo = PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->count() ? PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->get() : [];
    	$resultArray = array();
    	foreach ($getGroupInfo as $key => $value) {
    		$resultArray[$value->paper_structure_details_id] = QuestionPaperQuestionModel::
    		join('adm_tran_question as q','q.question_id','adm_mst_question_bank_question.question_id')
    		->where('adm_mst_question_bank_question.library_id',$library_id)
    		->where('adm_mst_question_bank_question.paper_structure_details_id',$value->paper_structure_details_id)
    		->select('adm_mst_question_bank_question.*','q.question_txt')
    		->get();
    	}
    	return $resultArray;



    }  




}
