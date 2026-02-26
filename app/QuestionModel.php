<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\MatchingOptionModel;

use DB;

class QuestionModel extends Model
{


    protected $table = 'adm_tran_question';  

	protected $primaryKey = 'question_id';

	 protected $fillable = [
        'question_type_id',
        'question_type_label_id',
        'is_group_question',
        'question_txt',
        'question_img',
        'question_hint_txt',
        'question_hint_img',
        'paragraph_contain_id',
        'marks',
        'remark_search_key_id',
        'is_active',
        'is_deleted',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
        'marge_by_db_question_id',
        'course_survey_question_id',
        'bulk_import_details_id',
    ];
	public static function getInfo($question_id=null)
	{
		$sqlobj = DB::table('adm_tran_question as qtm')
				

					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')

					->select('qtm.*','qutype.name as qutype_name');
		if($question_id)
		{
			$sqlobj = $sqlobj->where('qtm.question_id',$question_id);

			$result =$sqlobj->first();
		}	
		else{
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->get();
		}
		
		
		return $result;			
	} 

	public static function getQuestionDetails($question_id = null,$question_type_id =null,$start_date=null,$end_date=null)
	{


		$condition = '';
		if($question_id !=null)
		{
			$condition .= $condition !='' ? ' And atq.question_id ='.$question_id : ' where atq.question_id ='.$question_id;
		}

		if($question_type_id !=null)
		{
			$condition .= $condition !='' ? ' And atq.question_type_id ='.$question_type_id : ' where atq.question_type_id ='.$question_type_id;

			
		}
		if($start_date != null)
		{
			$condition .= $condition !='' ? ' And atq.created_at > date("'.$start_date.'")' : ' where atq.created_at > date("'.$start_date.'")';


		}
		

		$sql = "SELECT MAX(temp.num_option) AS max_option FROM ( SELECT atq.question_id, COUNT(qop.question_id) AS num_option FROM adm_tran_question AS atq JOIN adm_tran_question_option AS qop ON atq.question_id = qop.question_id ".$condition." GROUP BY atq.question_id ) AS temp";


	

		$get_max_option = DB::select($sql)[0]->max_option;


		if($get_max_option!=null)
		{

			$sub_sql = 'SELECT pc.contain,atq.*,'.$get_max_option.' as maxoption ';
			$option_number ='option_';
			$courrect_number ='courrect_';
			for($i=1; $i<=$get_max_option; $i++) 
			{
			
				$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.option_value, NULL ) ) AS '.$option_number.$i;

				$sub_sql .=', MAX( IF( tqo.option_sequence = '.$i.', tqo.is_correct, NULL ) ) AS '.$courrect_number.$i;
			}


			$details_sql = $sub_sql.' '." FROM adm_tran_question as atq JOIN `adm_tran_question_option` as tqo on atq.question_id = tqo.question_id left JOIN adm_tran_paragraph_contain as pc on pc.paragraph_contain_id  = atq.paragraph_contain_id ".$condition." GROUP BY tqo.question_id order by atq.question_id desc ";


			

			$final_result = array();

			$result = DB::select($details_sql);

			switch ($question_type_id) {
				case (1):
					$final_result = $result;
					
					break;

				case (2):
					$final_result = $result;
					
					break;

				case (3):

					



					$details_sql = "select * from adm_tran_question as atq ".$condition." order by atq.question_id desc ";
					$result1 = DB::select($details_sql);
					$final_result = array();

					$final_result[0]['matching_ans_option'] = $result;
					foreach ($result1 as $key => $value) {
					$matching_option = MatchingOptionModel::where('question_id',$value->question_id)->orderBy('sequence_number','ASC')->get();

					$final_result[$key]['matching_option'] = $matching_option;
					//$final_result[$key]['matching_option'] = $matching_option;

					$final_result[$key]['qution_option'] = $value;
					}



					//dd($final_result);
					return $final_result;

					
					
					break;	



				case (4):
					$final_result = $result;
					
					break;

				case (5):
					$final_result = $result;
					
					break;

				case (9):
					$final_result = $result;
					
					break;
				
				case (10):
					$final_result = $result;
					
					break;		

				case (7):
					$final_result = $result;
					
					break;		
				
				default:
					$final_result = $result;
					break;
			}

			return $final_result;
		}
		else
		{
			
			if($question_type_id == 6 || $question_type_id == 12)
			{
				$details_sql = "select * from adm_tran_question as atq ".$condition." order by atq.question_id desc ";
				$final_result = array();
				$result = DB::select($details_sql);
				return $result;

			}
			else
			{
				return [];
			}
		}
	}


	public static function getQuestionInQuestionPaper($question_paper_master_id)
	{
		return [];
	}

	public static function deleteQuestion($question_id)
	{
		$sql = "delete t1.*,t2.*,t3.*,t4.* 
		FROM adm_tran_question AS t1 
		left JOIN adm_tran_question_option AS t2 ON t1.question_id = t2.question_id
		left JOIN adm_tran_matching_option AS t3 ON t1.question_id = t3.question_id 
		left JOIN adm_tran_question_tagging AS t4 ON t1.question_id = t4.question_id
		WHERE t1.question_id = ".$question_id;


		$is_delete = DB::select($sql);

		//dd();

		return true;
	} 



	public static function getQuestionPaperIntregateQuestion($question_paper_master_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_mst_question_paper_integrate_question as qpiq',function($join) use ($question_paper_master_id){
						$join->on('qpiq.question_id','qtm.question_id')->where('qpiq.question_paper_master_id',$question_paper_master_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('qpiq.question_paper_integrate_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','qpiq.question_paper_integrate_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->get();
				
		
		return $result;			
	}


	public static function getQuestionPaperIntregateQuestionCount($question_paper_master_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_mst_question_paper_integrate_question as qpiq',function($join) use ($question_paper_master_id){
						$join->on('qpiq.question_id','qtm.question_id')->where('qpiq.question_paper_master_id',$question_paper_master_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('qpiq.question_paper_integrate_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','qpiq.question_paper_integrate_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->count();
				
		
		return $result;			
	}



	public static function getLibraryIntregateQuestion($library_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')
					->Join('adm_tran_question_tagging as qt','qt.question_id','qtm.question_id')
					->Join('adm_tran_library_course_subject as lcs',function($join) use ($library_id){
						$join->on('lcs.courses_id','qt.courses_id')
						->whereRaw("lcs.subject_id = qt.subject_id OR lcs.subject_id IS NULL")
				
						->where('lcs.library_id',$library_id);
					})

					->leftJoin('adm_trn_library_integrate_question as qpiq',function($join) use ($library_id){
						$join->on('qpiq.question_id','qtm.question_id')->where('qpiq.library_id',$library_id);
					});

					//$sqlobj =$sqlobj->where('lcs.subject_id','qt.subject_id');
							
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('qpiq.library_integrate_question_id'); 
					}

				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','qpiq.library_integrate_question_id');
					
		
			$result =$sqlobj->groupBy('qtm.question_id')->orderBy('qtm.question_id','DESC')->get();

			
				
		
		return $result;			
	}


	public static function getLibraryIntregateQuestionCount($library_id,$onlyIntregate_question = null)
	{

		$sqlobj = DB::table('adm_tran_question as qtm')
				
					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')

					->leftJoin('adm_trn_library_integrate_question as qpiq',function($join) use ($library_id){
						$join->on('qpiq.question_id','qtm.question_id')->where('qpiq.library_id',$library_id);
					});
					
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')
					if($onlyIntregate_question)
					{
						$sqlobj =$sqlobj->whereNotNull('qpiq.library_integrate_question_id'); 
					}




				$sqlobj =$sqlobj->select('qtm.*','qutype.name as qutype_name','qpiq.library_integrate_question_id');
					
		
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->count();
				
		
		return $result;			
	}


	public static function getInfoforevaluation($question_id=null)
	{
		$sqlobj = DB::table('adm_tran_question as qtm')
				

					->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','qtm.question_type_id')
					//->leftJoin('adm_mst_question_difficulty as qudiff','qudiff.question_difficulty_id','qtm.question_difficulty_id')

					->select('qtm.*','qutype.name as qutype_name');
		if($question_id)
		{
			$sqlobj = $sqlobj->where('qtm.question_id',$question_id);

			$result =$sqlobj->first();
		}	
		else{
			$result =$sqlobj->orderBy('qtm.question_id','DESC')->get();
		}
		
		
		return $result;			
	}






    }
