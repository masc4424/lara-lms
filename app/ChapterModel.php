<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class ChapterModel extends Model
{
    protected $table = 'adm_mst_chapter';

    protected $primaryKey = 'chapter_id';

    protected $fillable = [
		'name'
    ]; 


    public Static function getSelectOption()
    {
    	$result =  ChapterModel::where('status','on')->select('chapter_id as id','name')->get();
    	return $result;
    }

    public Static function getSelectOptionQBank($course_id=null)
    {

        $result =  ChapterModel::where('adm_mst_chapter.status','on')
        ->join('adm_tran_question_tagging as tqt','tqt.chapter_id','adm_mst_chapter.chapter_id');

        if($course_id)
        {
            $result = $result->where('tqt.courses_id',$course_id);
        }


        $result =$result->select('adm_mst_chapter.chapter_id as id','adm_mst_chapter.name')
        ->groupBy('adm_mst_chapter.chapter_id')
        ->get();
        return $result;
    } 



}
