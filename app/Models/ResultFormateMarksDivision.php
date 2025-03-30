<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class ResultFormateMarksDivision extends Model
{
  protected $table = 'adm_mst_result_formate_marks_divition'; 
  protected $primaryKey = 'result_formate_marks_divition_id'; 
  protected $fillable = ['result_formate_header_id','course_id','marks_from','marks_to','name','credit','description','client_id','is_active','created_by','updated_by'];

  public Static function applyGradingSchemeToCourse($user_id,$course_id,$result_formate_header_id)
  {
    DB::statement("INSERT INTO `adm_mst_result_formate_marks_divition`
      (
        `result_formate_header_id`,
        `course_id`,
        `marks_from`,
        `marks_to`,
        `name`,
        `credit`,
        `description`,
        `client_id`,
        `is_active`,
        `created_by`
      )
      select t1.* FROM
      (
      SELECT
          ".$result_formate_header_id." as result_formate_header_id,
          ".$course_id." as course_id,
          rfmd.`marks_from`,
          rfmd.`marks_to`,
          rfmd.`name`,
          rfmd.`credit`,
          rfmd.`description`,
          rfmd.`client_id`,
          rfmd.`is_active`,
          ".$user_id." as created_by
      FROM
        `adm_mst_result_formate_marks_divition` as rfmd

      WHERE
        rfmd.`result_formate_header_id` = ".$result_formate_header_id." and rfmd.course_id is null
          ) as t1 
          LEFT JOIN adm_mst_result_formate_marks_divition as t2 on t2.result_formate_header_id = t1.result_formate_header_id and t2.course_id = t1.course_id and t2.course_id = ".$course_id."
          where t2.result_formate_marks_divition_id is null");
  }
}