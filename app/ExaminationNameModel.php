<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ExaminationNameModel extends Model
{

    protected $table = 'adm_mst_examination_name';
    protected $primaryKey = 'examination_name_id';
    protected $fillable = ['name','description', 'client_id', 'is_active', 'examination_name_id','created_by', 'updated_by','erp_id']; 


    public static function getClientExaminationName()
    {
    	$client_id = Auth::User()->client_id;
       
    	$sql = ExaminationNameModel::where('client_id',$client_id)->get();
    	return $sql;
    }

    public static function getClientExaminationNameActive()
    {
    	$client_id = Auth::User()->client_id;
       
    	$sql = ExaminationNameModel::where('is_active','y')->where('client_id',$client_id)->get();
    	return $sql;
    }


    public function examinationModel()
    {
        return $this->hasMany('App\ExaminationModel','examination_name_id');
    }

    public function arivooDelete()
    {
        
    }

    public static function updateExamTypeByErpId($update_data,$update_by) 
    {
        ExaminationNameModel::where([
            'client_id' => $update_by['client_id'],
            'erp_id' => $update_by['erp_id']
        ])->update(
        [
            'name'        => $update_data['name'],
            'updated_by'  => $update_data['updated_by']
        ]
        );
    }

    public static function insertExamTypeByErpId($insert_data) 
    {
        ExaminationNameModel::insert($insert_data);
    }



}