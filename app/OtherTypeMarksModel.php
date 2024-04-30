<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class OtherTypeMarksModel extends Model
{

	protected $table = 'adm_tran_others_type_marks';
	protected $primaryKey = 'others_type_marks_id';

}