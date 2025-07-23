<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class ClientPackageModel extends Model
{


    protected $table = 'adm_trn_client_package';
    protected $primaryKey = 'client_package_id';

    protected $fillable = [
        'client_id'
    ];

    public Static function list()
    {
    	$PackageList = PackageModel::where('is_active','y')->get();
    	return $PackageList;
    } 



   

}
