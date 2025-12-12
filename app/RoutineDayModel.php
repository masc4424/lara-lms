<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class RoutineDayModel extends Model
{
  protected $table = 'adm_tran_routine_day';
  protected $primaryKey = 'routine_day_id';
  protected $fillable = [ 'routine_header_id', 'day_name', 'start_time', 'duration', 'end_time', 'user_id', 'client_id', 'erp_id', 'description', 'is_active', 'created_by', 'created_at', 'updated_by', 'updated_at' ];

}