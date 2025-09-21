<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RubricModel extends Model
{

  protected $table = 'adm_tran_rubric';
  protected $primaryKey = 'rubric_id';

  protected $fillable = [
        'client_id',
        'erp_id',
        'program_id',
        'clone_by_id',
        'term_id',
        'university_program_id',
        'academic_group_id',
        'academic_struct_id',
        'mst_course_id',
        'section_id',
        'tran_gc_marking_scheme_id',
        'name',
        'points',
        'description',
        'announcement_file',
        'is_rapa',
        'rapa_schedule_details_id',
        'created_by',
        'is_active',
        'updated_by',
        'gc_marking_scheme_ind_total_custom_marks_id',
        'orders'
    ];
}
