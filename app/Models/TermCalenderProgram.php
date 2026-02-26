<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


use DB;

class TermCalenderProgram extends Model
{


	protected $table = 'adm_tran_term_calender_program';
  protected $primaryKey = 'calender_program_id';

  protected $fillable = [
    'term_calender_id',
    'university_program_id',
    'client_id',
    'is_active',
    'created_by',
    'updated_by',
    'erp_id',
  ];

}
	