<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use Auth;

use DB;

class LibraryModel extends Model
{

	use HasTranslations;

	protected $table = 'adm_mst_library';
	protected $primaryKey = 'library_id';

	public $translatable = ['title', 'short_detail', 'detail', 'requirement'];


	protected $fillable = [
	'name'
	
	]; 


	public Static function getInfo($library_id=null)
	{
		$sqlobj = DB::table('adm_mst_library as qpm')
					->leftJoin('adm_trn_library_integrate_question as liq','liq.library_id','qpm.library_id')

					->select('qpm.*',DB::raw('sum(if(liq.question_id,1,0)) as total_integrated_question'));
		if($library_id)
		{
			
			$sqlobj = $sqlobj->where('qpm.library_id',$library_id);
			$result =$sqlobj->groupBy('qpm.library_id')->first();
		}	
		else{
			$result =$sqlobj->groupBy('qpm.library_id')->orderBy('qpm.library_id','DESC')->get();
		}		
		
		return $result;			
	} 

	public Static function getSelectOption()
    {
    	$result =  LibraryModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->select('library_id as id','name')->get();
    	return $result;
    }




	// public Static function deleteQuestion($library_id)
	// {

	// 	$sql = "delete t1.*, t3.*
	// 	FROM adm_mst_library AS t1
	// 	LEFT JOIN adm_trn_library_integrate_question as t3 on t3.library_id = t1.library_id
		
	// 	WHERE t1.library_id  = ".$library_id;
	// 	$is_delete = DB::select($sql);

	// 	return true; 
	// 	// join adm_tran_library_course_subject as t2 on t2.library_id = t1.library_id

	// }

	public static function deleteQuestion($library_id)
	{
		$sql = "DELETE t1, t3
						FROM adm_mst_library AS t1
						LEFT JOIN adm_trn_library_integrate_question as t3 ON t3.library_id = t1.library_id
						WHERE t1.library_id = ?";
		
		// FIX 3: Pass the parameter as an array
		$is_delete = DB::delete($sql, [$library_id]);
		
		return $is_delete > 0;
	}

	public Static function questionPaperSummary($library_id)
	{
		
	}

	public Static function getCourseSubjectLibrary($course_id,$subject_id=null)
	{
		$sql =  LibraryModel::join('adm_tran_library_course as lcs','lcs.library_id','adm_mst_library.library_id');
		$sql = $sql->where('lcs.courses_id',$course_id);
		
		$sql=$sql->select('adm_mst_library.*')->groupBy('adm_mst_library.library_id')->get();
		return $sql;
		

	} 

	public Static function getQuestionLibrary($question_id)
	{

		$sql = DB::table('adm_tran_question_tagging as qt')

		->join('adm_tran_library_course as lcs',function($join) use($question_id){
		$join->on('lcs.courses_id','qt.courses_id')
		//->on('lcs.subject_id','qt.subject_id')
		->whereRaw("lcs.subject_id = qt.subject_id OR lcs.subject_id IS NULL")
		->where('qt.question_id',$question_id);
		})
		->join('adm_mst_library as l','l.library_id','lcs.library_id')

		->leftJoin('adm_trn_library_integrate_question as liq',function($join) use ($question_id){
			$join->on('liq.question_id','qt.question_id')
			->on('l.library_id','liq.library_id')
			->where('liq.question_id',$question_id);
		})
		->where('l.status','on')
		->select('l.*','liq.library_integrate_question_id')
		->get();
		return $sql;

	}

	





}