<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TopicModel extends Model
{


    protected $table = ' adm_mst_topic';

    protected $primaryKey = 'topic_id';

    protected $fillable = [
		'name'
    ]; 


    public function getSelectOption()
    {
    	$result =  TopicModel::where('status','on')->select('topic_id as id','name')->get();
    	return $result;
    } 

}
