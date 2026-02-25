<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class LibraryCourseModel extends Model
{
	protected $table = 'adm_tran_library_course';
	protected $primaryKey = 'library_course_id';
	public $translatable = ['title', 'short_detail', 'detail', 'requirement'];


	protected $fillable = [
	'name'
	];

	public Static function getInfo($library_id)
	{
		return LibraryCourseModel::where('library_id',$library_id)->where('status','on')->get();

	}

	public Static function preRecodeDelete($library_id=null)
	{
		LibraryCourseModel::where('library_id',$library_id)->delete();
		return true;

	} 


	public Static function getCourseList($library_id=null)
	{

		$sql = new Course();
		$sql = $sql->leftJoin('adm_tran_library_course as lcs','lcs.courses_id','courses.id');
		if($library_id)
		{
			$sql = $sql->where('lcs.library_id',$library_id);
		}
		$sql = $sql->select('lcs.library_course_id','courses.*');


		// $sql = $sql->where('courses.status',1);
		// $sql = $sql->where('lcs.status','on'); 
		return $sql->get();

	}

	public Static function getMstCourseList($library_id=null)
	{

		$sql = new MstCourse();
		$sql = $sql->leftJoin('adm_tran_library_course as lcs','lcs.courses_id','adm_mst_courses.mst_courses_id');
		if($library_id)
		{
			$sql = $sql->where('lcs.library_id',$library_id);
		}
		$sql = $sql->select('lcs.library_course_id','adm_mst_courses.*')
		->groupBy('adm_mst_courses.mst_courses_id');

		return $sql->get();

	}

	// public function getSubjectList($library_id)
	// {

	// 	$sql = new SubjectModel();
	// 	$sql = $sql->leftJoin('adm_tran_library_course_subject as lcs','lcs.subject_id','courses.subject_id');
	// 	$sql = $sql->select('lcs.library_course_subject_id','adm_mst_subject.*');
	// 	$sql = $sql->where('adm_mst_subject.status',1);
	// 	$sql = $sql->where('lcs.status','on'); 
	// 	return $sql->get();

	// }





}