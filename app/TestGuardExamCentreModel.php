<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use DB;
use Auth;

class TestGuardExamCentreModel extends Model
{
	// use HasTranslations;
    

	protected $table = 'adm_test_gurd_exam_center';
	protected $primaryKey = 'gurd_exam_center_id';

	protected $fillable = [
		'gurd_exam_center_id',
		'academic_struct_id',
		'examination_id',
		'client_id',
		'created_by',
		'updated_by'
];
	
	
}