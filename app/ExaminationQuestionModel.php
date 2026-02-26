<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class ExaminationQuestionModel extends Model
{


    protected $table = 'adm_tran_examination_question';
	protected $primaryKey = 'examination_question_id';
	 protected $fillable = [
        'examination_configuration_details_id',
        'examination_id',
        'off_line_question_lebel_id',
        'off_line_question_sl',
        'option_columns_no',
        'position_order',
        'question_id',
        'weightage',
        'negative_marks',
        'partial_marks',
        'client_id',
        'erp_id',
        'status',
        'created_by',
        'updated_by',
    ];

    public function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->get();
    	return $result;
    } 

    public Static function getQuestionPaperIntregateQuestion($examination_configuration_details_id,$examination_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_configuration_details_id,$examination_id){
						$join->on('eq.question_id','qtm.question_id')->where('eq.examination_configuration_details_id',$examination_configuration_details_id)->where('examination_id',$examination_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('eq.examination_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','eq.examination_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->get();
				
		
		return $result;			
	} 

	public Static function getQuestionPaperIntregateQuestionCount($examination_configuration_details_id,$examination_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_configuration_details_id,$examination_id){
						$join->on('eq.question_id','qtm.question_id')
						->where('eq.examination_configuration_details_id',$examination_configuration_details_id)
						->where('eq.examination_id',$examination_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('eq.question_paper_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','eq.question_paper_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->count();
				
		
		return $result;			
	}

	public Static function getInfo($examination_configuration_details_id)
	{
		// $sqlobj = DB::table('adm_mst_question_paper_integrate_question as eq')
		// ->leftJoin('adm_tran_examination_question as qpq',function($join) use ($examination_configuration_details_id){
		// 	$join->on('qpq.question_id','eq.question_id')
		// 	->where('qpq.examination_configuration_details_id',$examination_configuration_details_id);

		// })

		$sqlobj = DB::table('adm_tran_examination_question as eq')
		// ->leftJoin('adm_tran_examination_question as qpq',function($join) use ($examination_configuration_details_id){
		// 	$join->on('qpq.question_id','eq.question_id')
		// 	->where('qpq.examination_configuration_details_id',$examination_configuration_details_id);

		// })


		->join('adm_tran_question as q','q.question_id','eq.question_id')


		->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','q.question_type_id')


		->select('q.*','qutype.name as qutype_name','eq.weightage','eq.negative_marks','eq.partial_marks');

		$sqlobj = $sqlobj->where('eq.examination_configuration_details_id',$examination_configuration_details_id);


		$result =$sqlobj->orderBy('q.question_id','DESC')->get();
		
		
		return $result;			
	} 

	public Static function getGroupQuestion($examination_configuration_details_id,$question_paper_formate)
    {

    	/*Get group info*/
    	$getGroupInfo = PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->count() ? PaperStructureDetailsModel::where('paper_structure_id',$question_paper_formate)->get() : [];
    	$resultArray = array();
    	foreach ($getGroupInfo as $key => $value) {
    		$resultArray[$value->paper_structure_details_id] = QuestionPaperQuestionModel::
    		join('adm_tran_question as q','q.question_id','adm_tran_examination_question.question_id')
    		->where('adm_tran_examination_question.examination_configuration_details_id',$examination_configuration_details_id)
    		->where('adm_tran_examination_question.paper_structure_details_id',$value->paper_structure_details_id)
    		->select('adm_tran_examination_question.*','q.question_txt')
    		->get();
    	}
    	return $resultArray;



    }

    // public Static function assignQuestionSelectionDelete($examination_question_id)
    // {
    // 	$sqlobj = DB::table('adm_tran_examination_question as eq')->where('eq.examination_question_id',$examination_question_id)->delete();
    // 	return $sqlobj;
    // }  

		public static function assignQuestionSelectionDelete($examination_question_id)
		{
				$sqlobj = DB::table('adm_tran_examination_question')->where('examination_question_id', $examination_question_id)->delete();
				return $sqlobj;
		}



}
