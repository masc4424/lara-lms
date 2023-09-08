<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaperStructureDetailsModel extends Model
{


    protected $table = 'adm_tran_paper_structure_details'; 
    protected $primaryKey = 'paper_structure_details_id'; 

    public Static function getSelectOption()
    {
    	$result =  QuestionTypeModel::where('status','on')->select('question_type_id as id','name')->get();
    	return $result;
    }  




}
