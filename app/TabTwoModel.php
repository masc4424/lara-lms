<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class TabTwoModel extends Model
{

	protected $table = 'adm_tran_tab2';
	protected $primaryKey = 'tab2_id';

	protected $fillable = [
        'examination_schedule_details_id',
        'registration_no',
        'marks_type',
        'marks',
        'ready_for_result',
        'client_id',
        'created_by',
    ];

}