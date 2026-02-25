<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class QuestionDifficultyModel extends Model
{


    protected $table = 'adm_mst_question_difficulty'; 
    protected $primaryKey = 'question_difficulty_id';
    protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 



    public Static function getInfo()
    {
        $client_id = Auth::User()->client_id;
    	$result =  QuestionDifficultyModel::where('adm_mst_question_difficulty.status','on')
    	->select('adm_mst_question_difficulty.question_difficulty_id as id','adm_mst_question_difficulty.name')
        ->where('client_id',$client_id)
    	->get();
    	return $result;
    }

    public Static function getSelectOptionQBank($course_id=null)
    {

    	$result =  QuestionDifficultyModel::where('adm_mst_question_difficulty.status','on')
    	->join('adm_tran_question_tagging as tqt','tqt.question_difficulty_id','adm_mst_question_difficulty.question_difficulty_id');
        if($course_id)
        {
            $result = $result->where('tqt.courses_id',$course_id);
        }

    	$result =$result->select('adm_mst_question_difficulty.question_difficulty_id as id','adm_mst_question_difficulty.name')
    	->groupBy('adm_mst_question_difficulty.question_difficulty_id')
    	->get();
    	return $result;
    } 

    public static function getClientDifficaltyName()
    {
        $client_id = Auth::User()->client_id;
       
        $sql = QuestionDifficultyModel::where('client_id',$client_id)->get();
        return $sql;
    }

    public static function getClientDifficaltyNameActive()
    {
        $client_id = Auth::User()->client_id;
       
        $sql = QuestionDifficultyModel::where('status','on')->where('client_id',$client_id)->get();
        return $sql;
    }

    public static function updateQuestionDeficultyByErpId($update_data,$update_by) 
    {
        QuestionDifficultyModel::where([
            'client_id' => $update_by['client_id'],
            'erp_id' => $update_by['erp_id']
        ])->update(
        [
            'name'        => $update_data['name'],
            'updated_by'  => $update_data['updated_by']
        ]
        );
    }

    public static function insertQuestionDeficultyByErpId($insert_data) 
    {
        QuestionDifficultyModel::insert($insert_data);
    }


}
