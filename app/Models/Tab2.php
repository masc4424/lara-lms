<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class Tab2 extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_tab2';
	protected $primaryKey = 'tab2_id';

  protected $fillable = [
        'examination_schedule_details_id',
        'registration_no',
        'marks_type',
        'marks',
        'client_id',
        'erp_id',
        'is_active',
        'ready_for_result',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

	
}