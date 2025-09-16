<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ScheduleAdmitCard extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_schedule_admit_card';
	protected $primaryKey = 'schedule_admit_card_id';

	protected $fillable = [
        'examination_schedule_id',
        'registration_no',
        'admit_card_number',
        'admit_card_no',
        'is_print',
        'is_dispatch',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

}