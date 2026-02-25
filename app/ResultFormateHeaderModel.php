<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ResultFormateHeaderModel extends Model
{

  protected $table = 'adm_mst_result_formate_header';
  protected $primaryKey = 'result_formate_header_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by'];   
}