<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class QuestionCategoriesModel extends Model
{

    protected $table = 'adm_mst_question_categories';
    protected $primaryKey = 'question_categories_id';
    protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 


    public static function getCategoriesName()
    {
    	$client_id = Auth::User()->client_id;
       
    	$sql = QuestionCategoriesModel::where('client_id',$client_id)->get();
    	return $sql;
    }

    public static function getCategoriesNameActive()
    {
    	$client_id = Auth::User()->client_id;
       
    	$sql = QuestionCategoriesModel::where('status','on')->where('client_id',$client_id)->get();
    	return $sql;
    }

    public static function updateQuestionCategoryByErpId($update_data,$update_by) 
    {
        QuestionCategoriesModel::where([
            'client_id' => $update_by['client_id'],
            'erp_id' => $update_by['erp_id']
        ])->update(
        [
            'name'        => $update_data['name'],
            'updated_by'  => $update_data['updated_by']
        ]
        );
    }

    public static function insertQuestionCategoryByErpId($insert_data) 
    {
        QuestionCategoriesModel::insert($insert_data);
    }



}