<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;


class RoutineTemplateHeaderModel extends Model
{



    protected $table = 'adm_tran_routine_tamplate_header';

    protected $primaryKey = 'routine_tamplate_header_id';

    protected $fillable = [
        'name',
        'client_id',
        'erp_id',
        'is_active',
        'sun',
        'mon',
        'tue',
        'wed',
        'thu',
        'fri',
        'sat',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];
  
}