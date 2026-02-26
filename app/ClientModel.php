<?php

namespace App;

use DB;

use Auth;

use Illuminate\Database\Eloquent\Model;

class ClientModel extends Model
{


    protected $table = 'adm_mst_client';
    protected $primaryKey = 'client_id';

    protected $fillable = [
        'erp_id',
        'parent_client_id',
        'code',
        'name',
        'domain',
        'parent_domain',
        'ums_domain',
        'web_secret_key',
        'is_active',
        'width_demo_data',
        'release_status',
        'active_from',
        'active_to',
        'completed_step',
        'details',
        'logomark',
        'logomark_dimension',
        'logo_2',
        'logo_2_dimension',
        'full_logo',
        'full_logo_dimension',
        'fav_icon',
        'fav_icon_dimension',
        'mobile_logo',
        'mobile_logo_dimension',
        'is_schedule_exam_internal',
        'schedule_exam_in_singale_venue',
        'copyright',
        'support_email',
        'support_phone',
        'created_by',
        'updated_by'
    ]; 

    public static function getPerInfo($client_id=null)
    {

        $client_id  = Auth::User()->client_id;
    	$perInfo = ClientModel::where('adm_mst_client.client_id',$client_id)->select('adm_mst_client.*')->first();

    	return $perInfo; 

    }

    public static function getClientModel($client_id)
    {

        $result = ClientModel::join('adm_trn_client_package as cp','cp.client_id','adm_mst_client.client_id')
            ->join('adm_mst_package_module as pm','pm.package_id','cp.package_id')
            ->join('adm_mst_module as m','m.module_id','pm.module_id')
            ->where('adm_mst_client.client_id',$client_id)
            ->select('m.*')
            ->get();
        return $result;    

    }

  

   

}
