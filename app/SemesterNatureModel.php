<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SemesterNatureModel extends Model
{
  protected $table = 'adm_mst_semester_nature';
  protected $primaryKey = 'semester_nature_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by'];   
}