<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class SubjectModel extends Model
{


    protected $table = 'adm_mst_subject';
    protected $primaryKey = 'subject_id';





    protected $fillable = [
        'name'
    ]; 


    public Static function getSelectOption()
    {
    	$result =  SubjectModel::where('status','on')->select('subject_id as id','name','code')->get();
    	return $result;
    }
    public Static function getSelectOptionQBank($course_id=null)
    {
        $result =  SubjectModel::where('adm_mst_subject.status','on')
        ->join('adm_tran_question_tagging as tqt','tqt.subject_id','adm_mst_subject.subject_id');

        if($course_id)
        {
            $result = $result->where('tqt.courses_id',$course_id);
        }

        $result =$result->select('adm_mst_subject.subject_id as id','adm_mst_subject.name','adm_mst_subject.code')
        ->groupBy('adm_mst_subject.subject_id')
        ->get();
        return $result;
    }

}
