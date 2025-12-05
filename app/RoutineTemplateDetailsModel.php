<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;


class RoutineTemplateDetailsModel extends Model
{



    protected $table = 'adm_tran_routine_tamplate_details';

    protected $primaryKey = 'routine_tamplate_details_id';

    protected $fillable = [
        'routine_tamplate_header_id',
        'period_name',
        'start_time',
        'duration',
        'end_time',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];
  
}