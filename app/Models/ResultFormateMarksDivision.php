<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class ResultFormateMarksDivision extends Model
{
  protected $table = 'adm_mst_result_formate_marks_divition'; 
  protected $primaryKey = 'result_formate_marks_divition_id'; 
  protected $fillable = ['result_formate_header_id','course_id','marks_from','marks_to','name','credit','description','is_fail','client_id','is_active','created_by','updated_by'];


}