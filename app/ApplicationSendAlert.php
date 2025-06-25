<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ApplicationSendAlert extends Model
{
    protected $table = 'adm_tran_send_application_alert';
    protected $primaryKey = 'send_application_alert_id ';
    protected $fillable = ['examination_schedule_application_id','send_alert', 'start_date', 'end_date','created_at','updated_at']; 
}