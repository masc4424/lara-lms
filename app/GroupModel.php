<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class GroupModel extends Model
{
  protected $table = 'adm_mst_groups';
  protected $primaryKey = 'group_id';
  protected $fillable = [ 'client_id','erp_id','name', 'is_active', 'created_by', 'updated_by' ];


  public static function sectionGroupByAjax($course_id, $section_id = array(), $university_program_id = array()){
    $groups = GroupModel::join('adm_tran_course_student as cs', 'cs.group_id', 'adm_mst_groups.group_id')
      ->where(
        [
          'adm_mst_groups.client_id' => Auth::User()->client_id, 
          'adm_mst_groups.is_active' => 'y',
          'cs.course_id' => $course_id
        ])
        ->whereIn('cs.section_id', $section_id);
        if(!empty($university_program_id)){
          $groups = $groups->whereIn('cs.university_program_id', $university_program_id);
        }
        

      $groups = $groups->groupBy('adm_mst_groups.group_id')
      ->pluck('adm_mst_groups.name as group_name','adm_mst_groups.group_id')->all();
      //dd($groups);
      return $groups;
  }


}