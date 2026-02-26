<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutineHeaderSection extends Model
{
  protected $table = 'adm_tran_routine_header_section';
  protected $primaryKey = 'routine_header_section_id';

  protected $fillable = [
    'routine_header_id',
    'section_id',
    'university_program_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
