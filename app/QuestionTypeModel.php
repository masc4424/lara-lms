<?php

namespace App;
use Auth;
use DB;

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

    public static function getQuestionTypeIdByErpId($erp_id, $client_id)
    {
        if (!empty($erp_id)) {
            $record = DB::table('adm_mst_question_type')
                ->where('client_id', $client_id)
                ->where('erp_id', $erp_id)
                ->value('question_type_id');
            return $record;
        }
        return null;
    }

    public static function updateQuestionTypeByErpId($update_data,$update_by) 
    {
        QuestionTypeModel::where([
        'client_id' => $update_by['client_id'],
        'erp_id' => $update_by['erp_id']
        ])->update(
        [
        'name'                       => $update_data['name'],
        'question_type_id'           => $update_data['question_type_id'],
        'is_numeric_or_single_word'  => $update_data['is_numeric_or_single_word'],
        'updated_by'                 => $update_data['updated_by']
        ]
        );
    }

    public static function insertQuestionTypeByErpId($insert_data) 
    {
        QuestionTypeModel::insert($insert_data);
    }



}
