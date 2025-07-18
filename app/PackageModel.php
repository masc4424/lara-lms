<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class PackageModel extends Model
{


    protected $table = 'adm_mst_package';
    protected $primaryKey = 'package_id';

    protected $fillable = [
        'name'
    ];

    public Static function list()
    {
    	$PackageList = PackageModel::where('is_active','y')->get();
    	return $PackageList;
    } 

    public Static function clientList($client_id)
    {
        $package_list = PackageModel::leftJoin('adm_trn_client_package as cp',function($join) use ($client_id){
            $join->on('cp.package_id','adm_mst_package.package_id')
            ->where('cp.client_id',$client_id);
    })->where('adm_mst_package.is_active','y')->select('adm_mst_package.*','cp.client_package_id')->get();

        return $package_list;

    }



   

}
