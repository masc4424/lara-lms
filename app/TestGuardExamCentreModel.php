<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use DB;
use Auth;

class TestGuardExamCentreModel extends Model
{
	use HasTranslations;
    

	protected $table = 'adm_test_gurd_exam_center';
	protected $primaryKey = 'gurd_exam_center_id';
	
	
}