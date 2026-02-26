<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class UserGenerateId extends Model
{


	protected $table = 'adm_user_generate_id';
	protected $primaryKey = 'id';
  public $timestamps = false;
	protected $fillable = [
        'last_student_id',
        'student_id_prefix',
        'last_user_id',
        'is_active'
  ];
}