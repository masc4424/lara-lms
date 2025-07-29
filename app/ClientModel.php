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
        'name','primary_color','secondary_color'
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
