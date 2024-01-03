<?php

namespace App\Helpers;

use Auth;

// use App\GenderModel;
use App\RoleModel;

class RoleHelper
{ 

    public static function get(){

        $client_id = Auth::User()->client_id;
        $programs = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
                          ->where(function($join) use($client_id){
                            $join->where('roles.client_id', '=' , Auth::User()->client_id)
                            ->orWhere('roles.system_create','y'); 
                          })
                          ->where('roles.name','!=',$client_id)
                          ->select('roles.id','roles.is_active','roles.system_create')
                          ->selectRaw("if (roles.system_create = 'y',CONCAT(roles.name),cr.role_name) as role_name")
                          ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
                          ->get()->toArray();


        // echo "<pre>";
        // print_r($programs);
        // echo "</pre>";dd();


        return $programs;
    }

}
