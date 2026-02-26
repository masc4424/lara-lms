<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaScheduleModel extends Model
{
    protected $table = 'adm_tran_rapa_schedule';
	protected $primaryKey = 'rapa_schedule_id';

    protected $fillable = [
        'name',
        'application_start_on',
        'application_end_at',
        'exam_start_date',
        'exam_end_date',
        'portfolia_up_date_on',
        'portfolia_cl_date_on',
        'sop_up_date_on',
        'sop_cl_date_on',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'
    ];
}
