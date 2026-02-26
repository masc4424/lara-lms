<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ShedulePaperAllotHodModel extends Model
{

	//use HasTranslations;

	protected $table = 'shedule_paper_allot_hod';
	protected $primaryKey = 'shedule_paper_allot_hod_id';

	protected $fillable = ['shedule_paper_allot_hod_id','user_id','examination_schedule_details_id','client_id','is_active','created_by','created_at','updated_at','updated_by'];

	
}