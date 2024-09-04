<?php

namespace App\Helpers;

use App\Setting;
use DB;


class GetPermissionLabeHelperl
{ 

    public static function paprentLabel($model_id,$client_id){

        $result = DB::table('adm_mst_client as c')
                    ->join('adm_trn_client_package as cp','cp.client_id','c.client_id')
                    ->join('roles as r',function($join){
                        $join->on('r.name','c.client_id');
                        //->whereNull('r.client_role_id');
                    })
                    ->join('adm_mst_package_module as pm','pm.package_id','cp.package_id')
                    ->join('permissions as p','p.module_id','pm.module_id')
                    ->leftJoin('role_has_permissions as hp',function($join) {
                        $join->on('hp.permission_id','p.id')
                        ->where('hp.role_id','r.id');

                    })
                    //->where('c.client_id = 13')
                    ->where('p.parents_id',0)
                    ->where('p.spacial_case','n')
                    ->where('pm.module_id',$model_id)
                    ->where('c.client_id',$client_id)
                    ->orderBy('p.ordering','asc')
                    ->select('c.client_id','cp.package_id','p.*','hp.permission_id')
                    ->get();

        return $result;
        
    }

    public static function childLable($parent_id,$client_id)
    {
        $result = DB::table('adm_mst_client as c')
                    ->join('adm_trn_client_package as cp','cp.client_id','c.client_id')
                    ->join('roles as r',function($join){
                        $join->on('r.name','c.client_id')
                        ->whereNull('r.client_role_id');
                    })
                    ->join('adm_mst_package_module as pm','pm.package_id','cp.package_id')
                    ->join('permissions as p','p.module_id','pm.module_id')
                    ->leftJoin('role_has_permissions as hp',function($join){
                        $join->on('hp.permission_id','p.id')
                        ->on('hp.role_id','r.id');
                    })
                    ->where('p.parents_id',$parent_id)
                    ->where('c.client_id',$client_id)
                    ->select('c.client_id','cp.package_id','p.*','hp.permission_id')
                    ->orderBy('p.ordering','asc')
                    ->get();

        return $result;

    }

    public static function paprentLabelRole($model_id,$client_role,$role_id)
    {
        //dd($model_id,$client_role,$role_id);
        if($client_role == 1)
        {
            $result = DB::table('permissions as p')

            ->where('p.spacial_case','n')
            ->where('p.parents_id',0)
            ->where('p.module_id',$model_id)
            ->orderBy('p.ordering','asc')
            ->get();
            return $result;
                
        }
        else
        {
            
            /*$result = DB::table('role_has_permissions as rhp')
            ->join('permissions as p','p.id','rhp.permission_id')
            ->leftJoin('permissions as p1','p.id','p1.parents_id')


            ->where('rhp.role_id',$client_role)
            ->where('p.module_id',$model_id)
            ->whereNotNull('p1.id')
            ->groupBy('p.id')
            ->select('p.id','p.name','p.label_name')
            ->get();*/

            $result = DB::select("
                    SELECT
                    p1.id,
                    p1.name,
                    p1.label_name,
                    p1.parents_id
                    FROM permissions as p1
                    LEFT JOIN(

                    SELECT
                    p.id,
                    p.name,
                    p.label_name,
                    p.parents_id
                    FROM
                    role_has_permissions AS rhp
                    INNER JOIN permissions AS p
                    ON
                    p.id = rhp.permission_id
                    where rhp.role_id = $client_role AND p.module_id = $model_id
                    ) as t2 on t2.parents_id = p1.id
                    where t2.id is not null
                    GROUP BY p1.id
                    ORDER BY p1.ordering
                    ;
                ");
           
            return $result;


        }

    }

    public static function childLableRole($parent_id,$client_role,$role_id)
    {

        if($client_role == 1)
        {
            $result = DB::table('permissions as p')
                        ->leftJoin('role_has_permissions as rhp',function($join) use($role_id){
                            $join->on('rhp.permission_id','p.id')
                            ->where('rhp.role_id',$role_id);
                        })
                        ->where('p.spacial_case','n')
                        ->where('p.parents_id',$parent_id)
                        ->select('p.id','p.name','p.label_name','p.description','rhp.permission_id')
                        ->orderBy('p.ordering','asc')
                        ->get();
            return $result;
        }
        else
        {
            $result = DB::table('role_has_permissions as rhp')
                        ->join('permissions as p','p.id','rhp.permission_id')
                        ->leftJoin('role_has_permissions as rhp1',function($join) use($role_id){
                        $join->on('rhp1.permission_id','p.id')
                        ->where('rhp1.role_id',$role_id);
                        })
                        ->where('rhp.role_id',$client_role)
                        ->where('p.parents_id',$parent_id)
                        ->select('p.id','p.name','p.label_name','p.description','rhp1.permission_id')
                        ->orderBy('p.ordering','asc')
                        ->get();
            return $result;

        }


    }

}
