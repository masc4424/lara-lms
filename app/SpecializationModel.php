<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SpecializationModel extends Model
{

  protected $table = 'adm_mst_specialization';
  protected $primaryKey = 'specialization_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 
}