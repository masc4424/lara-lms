<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class HolyDayCalendar extends Model
{
  protected $table = 'adm_tran_holy_day_calendar';
  protected $primaryKey = 'holy_day_calendar_id';
  protected $fillable = [ 'client_id', 'name', 'holy_type_id', 'start_day', 'end_day' ];
  protected $appends = ['expires_on'];

  

}
