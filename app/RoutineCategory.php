<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class RoutineCategory extends Model
{
  protected $table = 'adm_mst_routine_categories';
  protected $primaryKey = 'category_id';
  protected $fillable = [ 'client_id', 'name', 'is_active' ];

  

}
