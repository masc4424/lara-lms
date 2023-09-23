<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class ExaminationConfigurationModel extends Model
{
	protected $table = 'adm_mst_examination_configuration';
	protected $primaryKey = 'examination_configuration_id';

	public Static function getSelectOption()
    {
    	$result =  ExaminationConfigurationModel::where('is_active','y')
    	->where('is_template','y')
    	->where('client_id',Auth::User()->client_id)
    	->select('configuration_name as name','examination_configuration_id as id')
    	->get();
    	return $result;
    }
    public Static function deleteInfo($examination_configuration_id)
    {
    	$sql = "delete t1.*,t2.* 
		FROM adm_mst_examination_configuration AS t1 
		join adm_mst_examination_configuration_details as t2 on t2.examination_configuration_id = t1.examination_configuration_id
		
		WHERE t1.examination_configuration_id = ".$examination_configuration_id;
		$is_delete = DB::select($sql);

		//dd();

		return true;
    }
}


