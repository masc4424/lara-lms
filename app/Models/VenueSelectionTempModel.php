<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class VenueSelectionTempModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_tran_venu_selection_temp';
	protected $primaryKey = 'venu_selection_temp_id';

	protected $fillable = ['examination_schedule_details_id','exam_schedule_venue_id','examination_schedule_applicnt_course_id','transaction_id','is_auto_add_other_unallocated_paper','oparation_value'];

	
}