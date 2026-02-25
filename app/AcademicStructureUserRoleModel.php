<?php

namespace App;
use DB;
use Auth;

use Illuminate\Database\Eloquent\Model;

class AcademicStructureUserRoleModel extends Model
{
  protected $table = 'adm_trn_academic_structure_user_role';

  protected $primaryKey = 'academic_structure_user_role_id';

  protected $fillable = [
      'academic_group_id','academic_struct_id', 'user_id', 'role_id', 'client_id', 'status', 'created_by', 'updated_by'
  ];

  public Static function getMultipleRolesWithAccountStructure()
  {
    if(Auth::User()->user_type == "c" || Auth::User()->suppot_user_type == "c")
    {
      $sql = 'SELECT
           t1.*,
           `cr`.`role_name`,
           roles.id as role_id,
           `roles`.`name` AS `unique_role_name`
       FROM
           `roles`
       JOIN `adm_trn_client_role` AS `cr`
       ON
           `cr`.`client_role_id` = `roles`.`client_role_id`
           and cr.client_id = '.Auth::User()->client_id.'
       JOIN
       (
       SELECT
           as.academic_struct_id,
           `as`.`name` AS `account_name`,
           `at`.`type_name`,
           as.academic_group_id
           FROM
       `adm_tran_academic_struct` AS `as`
       
       JOIN `adm_mst_academic_type` AS `at`
       ON
           `at`.`academic_type_id` = `as`.`academic_type_id` and as.client_id = '.Auth::User()->client_id.' ) as t1 on 1=1
           ORDER BY `t1`.`type_name`';
    } else {
      $sql = 'SELECT
      `asur`.`academic_struct_id`,
      `asur`.`academic_group_id`,
      `asur`.`role_id`,
      `asur`.`user_id`,
      `cr`.`role_name`,
      `as`.`name` AS `account_name`,
      `at`.`type_name`,
      `roles`.`name` AS `unique_role_name`
      FROM
          `adm_trn_academic_structure_user_role` AS `asur`
      JOIN `roles` ON `roles`.`id` = `asur`.`role_id`
      JOIN `adm_trn_client_role` AS `cr`
      ON
          `cr`.`client_role_id` = `roles`.`client_role_id`
      JOIN `adm_tran_academic_struct` AS `as`
      ON
          `asur`.`academic_struct_id` = `as`.`academic_struct_id`
      JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id`
      where `asur`.`user_id` = '.Auth::User()->id;
    }
    return DB::select($sql);
  }
    
}
