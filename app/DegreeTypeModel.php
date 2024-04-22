<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class DegreeTypeModel extends Model
{

  protected $table = 'adm_mst_degree_type';
  protected $primaryKey = 'degree_type_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 
}