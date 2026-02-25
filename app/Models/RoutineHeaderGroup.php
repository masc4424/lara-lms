<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RoutineHeaderGroup extends Model
{
  protected $table = 'adm_tran_routine_header_group';
  protected $primaryKey = 'routine_header_group_id';
  protected $fillable = [
      'routine_header_id',
      'group_id',
      'is_active',
      'created_by',
      'updated_by',
  ];
  

}
