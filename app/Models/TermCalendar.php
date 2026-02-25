<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Auth;

class TermCalendar extends Model
{
  protected $table = 'adm_tran_term_calender';
  protected $primaryKey = 'term_calender_id';
  protected $fillable = [ 'term_id','program_id', 'category_calender_activity_id', 'start_time', 'end_time', 'client_id','description', 'is_active', 'erp_id' ];


}
