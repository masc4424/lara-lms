<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuestionTypeModel extends Model
{


    protected $table = 'adm_mst_question_type'; 

    public Static function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->orderBy('menual_order')->get();
    	return $result;
    }

    



}
