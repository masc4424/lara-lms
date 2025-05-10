<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlanBloomsTaxonomy extends Model
{
  protected $table = 'adm_tran_lesson_plan_blooms_taxonomy';
  protected $primaryKey = 'lesson_plan_blooms_taxonomy_id';

  protected $fillable = [
    'lesson_plan_id',
    'lesson_plan_units_id',
    'blooms_taxonomy_level_id',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
