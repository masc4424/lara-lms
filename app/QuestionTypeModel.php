<?php

namespace App;
use Auth;

use Illuminate\Database\Eloquent\Model;

class QuestionTypeModel extends Model
{


    protected $table = 'adm_mst_question_type_label'; 
    protected $primaryKey = 'question_type_label_id';
    protected $fillable = ['name','question_type_id','menual_order','description', 'client_id', 'is_active', 'created_by', 'updated_by','is_numeric_or_single_word'];

    public Static function getSelectOption()
    {
        $result =  QuestionTypeModel::join('adm_mst_question_type as qt','qt.question_type_id','adm_mst_question_type_label.question_type_id')->where('adm_mst_question_type_label.is_active','y')->where('adm_mst_question_type_label.client_id',Auth::user()->client_id)->select('adm_mst_question_type_label.question_type_label_id as id', 'adm_mst_question_type_label.question_type_id as type_id', 'adm_mst_question_type_label.name')->orderBy('qt.menual_order')->get();
        return $result;
    }

    



}
