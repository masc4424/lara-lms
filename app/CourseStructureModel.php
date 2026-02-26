<?php

namespace App;
use Auth;
use DB;

use Illuminate\Database\Eloquent\Model;

class CourseStructureModel extends Model
{
  protected $table = 'adm_tran_course_structure';
  protected $primaryKey = 'course_structure_id';
  protected $fillable = ['course_template_id','course_id', 'parent_course_structure_id', 'section_id', 'title', 'description', 'estimated_hour', 'is_active', 'created_by', 'updated_by'];
  
  public Static function getCourseStructures($user_type = 'op', $course_id, $section_id=NULL)
  {
    $data = CourseStructureModel::join('courses as c','c.id','adm_tran_course_structure.course_id')
                                ->join('adm_tran_course_template as ct1', 'adm_tran_course_structure.course_template_id', 'ct1.course_template_id')
                                ->leftJoin('adm_tran_course_template as ct2','ct2.parent_course_template_id','ct1.course_template_id')
                                ->where('c.client_id', Auth::User()->client_id)
                                ->where('adm_tran_course_structure.course_id', $course_id)
                                ->where(function($query) use ($section_id) {
                                $query->where('c.contain_seperation', 'y')
                                      ->orWhere(function($query) use ($section_id) {
                                          $query->where('adm_tran_course_structure.section_id', $section_id);
                                      });
                                });
    if($user_type=='s') {
      $data = $data->where('adm_tran_course_structure.is_active', '=' , 'y');
    }
    $data = $data->orderBy('adm_tran_course_structure.ordering', 'asc');
    $data = $data->get([
      'adm_tran_course_structure.course_structure_id',
      'adm_tran_course_structure.course_template_id',
      'ct1.parent_course_template_id',
      'ct1.name as template_name',
      'adm_tran_course_structure.course_id',
      'adm_tran_course_structure.parent_course_structure_id',
      'adm_tran_course_structure.title',
      'adm_tran_course_structure.is_active',
      'ct1.is_leaf_node',
      'ct2.course_template_id as child_template_id',
      'ct2.name as child_template_name'
    ]);
    return $data;
  }
  public Static function getAllStructuresByLastNode($last_node)
  {
    $query = "WITH RECURSIVE parent_cte AS (
                SELECT course_structure_id,parent_course_structure_id FROM adm_tran_course_structure WHERE course_structure_id = $last_node
                UNION ALL
                SELECT t.course_structure_id,t.parent_course_structure_id FROM adm_tran_course_structure t 
                INNER JOIN parent_cte p ON t.course_structure_id = p.parent_course_structure_id
              )
              SELECT * FROM parent_cte;";
    return DB::select($query);
  }
}


