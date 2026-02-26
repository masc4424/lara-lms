<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseStructureCoMapping extends Model
{
  protected $table = 'adm_tran_course_structure_co_mapping';
  protected $primaryKey = 'course_structure_co_mapping_id';

  protected $fillable = [
    'course_structure_id',
    'co_id',
    'client_id',
    'created_by',
    'updated_by'


  ];
}	