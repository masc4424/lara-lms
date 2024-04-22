<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ExamScheduleVenueModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_exam_schedule_venue';
	protected $primaryKey = 'exam_schedule_venue_id';

	//protected $fillable = ['name','code'];

	
}