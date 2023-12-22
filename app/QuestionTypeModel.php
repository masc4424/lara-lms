<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuestionTypeModel extends Model
{


    protected $table = 'adm_mst_question_type_label'; 
    protected $primaryKey = 'question_type_label_id';
    protected $fillable = ['name','question_type_id','menual_order','description', 'client_id', 'is_active', 'created_by', 'updated_by'];

    public Static function getSelectOption()
    {
        $result =  QuestionTypeModel::where('is_active','y')->select('question_type_label_id as id','name')->orderBy('menual_order')->get();
        return $result;
    }

    



}
