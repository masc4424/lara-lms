<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursetypeDegreetypeMapping extends Model
{
  protected $table = 'adm_tran_coursetype_degreetype_mapping';
  protected $primaryKey = 'coursetype_degreetype_mapping_id';

  protected $fillable = [
      'course_type_id',
      'degree_type_id',
      'client_id',
      'erp_id',
      'created_by',
      'updated_by'
  ];



}