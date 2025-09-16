<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ExamScheduleVenueModel extends Model
{


	protected $table = 'adm_tran_exam_schedule_venue';
	protected $primaryKey = 'exam_schedule_venue_id';
	protected $fillable = [
        'examination_schedule_details_id',
        'venue_id',
        'is_active',
        'created_by',
        'updated_by',
  ];

	//protected $fillable = ['name','code'];

	
}