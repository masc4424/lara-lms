<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ModuleModel extends Model
{
    protected $table = 'adm_mst_module'; 
    protected $primaryKey = 'module_id';

    protected $fillable = [
		'name'
    ]; 


    public Static function getSelectOption()
    {
    	$result =  ModuleModel::where('status','on')->select('module_id  as id','name')->get();
    	return $result;
    } 

    public Static function getSelectOptionQBank($course_id=null)
    {

        $result =  ModuleModel::where('adm_mst_module.status','on')
        ->join('adm_tran_question_tagging as tqt','tqt.module_id','adm_mst_module.module_id');

        if($course_id)
        {
            $result = $result->where('tqt.courses_id',$course_id);
        }


        $result =$result->select('adm_mst_module.module_id as id','adm_mst_module.name')
        ->groupBy('adm_mst_module.module_id')
        ->get();
        return $result;
    } 

    public static function getModel($UserRole)
    {
        if($UserRole == 1)
        {
            $result = ModuleModel::join('permissions','permissions.module_id','adm_mst_module.module_id')
                ->groupBy('adm_mst_module.module_id')
                ->select('adm_mst_module.*')
                ->where('adm_mst_module.status','on')
                ->get();

            return $result;
            
        }
        else
        {

            $result = ModuleModel::join('permissions','permissions.module_id','adm_mst_module.module_id')
            ->join('role_has_permissions as rhp','rhp.permission_id','permissions.id')
            ->where('rhp.role_id',$UserRole)
            ->where('adm_mst_module.status','on')
            ->groupBy('adm_mst_module.module_id')
            ->select('adm_mst_module.*')
            ->get();

            return $result;

        }

    }


}
