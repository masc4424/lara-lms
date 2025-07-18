<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class PermissionsModel extends Model
{
	protected $table = 'permissions';
	protected $primaryKey = 'id';
	

	protected $fillable = [
	'name','description'
	];

public static function setClientPermission($client_id,$role,$insertId,$permissions=[])
{

	//$sql = "INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('".$role."', 'App\\\User', '".$insertId."')";


/*
	$sql ="insert into role_has_permissions 
(
SELECT
    `am`.`permissions_id`,".$role." as role_id
FROM
    `adm_trn_client_package` AS `cp`
INNER JOIN `adm_mst_package_module` AS `pm`
ON
    `pm`.`package_id` = `cp`.`package_id`
INNER JOIN `adm_mst_access_module` AS `am`
ON
    `am`.`module_id` = `pm`.`module_id`
WHERE
    `cp`.`client_id` = ".$client_id."
GROUP BY
    `am`.`permissions_id`)";

dd($sql); */    

if(!empty($permissions)){

    RoleHasPermissionsModel::where('role_id',$role)->delete();
    
    $inserts = [];
    foreach($permissions as $pem){
        $inserts[] = "($pem,$role)";
    }
    DB::statement("INSERT INTO role_has_permissions VALUES ". implode(", ", $inserts));
}else{
    // DB::statement("insert into role_has_permissions 
    // (
    // SELECT
    //     `am`.`id`,".$role." as role_id
    // FROM
    //     `adm_trn_client_package` AS `cp`
    // INNER JOIN `adm_mst_package_module` AS `pm`
    // ON
    //     `pm`.`package_id` = `cp`.`package_id`
    // INNER JOIN `permissions` AS `am`
    // ON
    //     `am`.`module_id` = `pm`.`module_id`
    // WHERE
    //     `cp`.`client_id` = ".$client_id."
    // GROUP BY
    //     `am`.`id`)");
}

$checkRole = ModelHasRolesModel::where('role_id',$role)->where('model_id',$insertId)->first();

if(!$checkRole){
    DB::statement("INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('".$role."', 'App\\\User', '".$insertId."');");
}



//dd("INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('".$role."', 'App\\\User', '".$insertId."');");
	return true;		
}



	





}