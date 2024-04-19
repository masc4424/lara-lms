<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class AwardModel extends Model
{

  protected $table = 'adm_mst_award';
  protected $primaryKey = 'award_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 
}