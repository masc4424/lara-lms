<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TopicModel extends Model
{


    protected $table = 'adm_mst_topic';

    protected $primaryKey = 'topic_id';

    protected $fillable = [
		'name'
    ]; 
 


    public Static function getSelectOption()
    {
    	$result =  TopicModel::where('status','on')->select('topic_id as id','name')->get();
    	return $result;
    } 

    public Static function getSelectOptionQBank($course_id=null)
    {

        $result =  TopicModel::where('adm_mst_topic.status','on')
        ->join('adm_tran_question_tagging as tqt','tqt.topic_id','adm_mst_topic.topic_id');

        if($course_id)
        {
            $result = $result->where('tqt.courses_id',$course_id);
        }

       $result =$result->select('adm_mst_topic.topic_id as id','adm_mst_topic.name')
        ->groupBy('adm_mst_topic.topic_id')
        ->get();
        return $result;
    } 
    

}
