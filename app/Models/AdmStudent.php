<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class AdmStudent extends Model
{


	protected $table = 'adm_student';
	protected $primaryKey = 'student_id';
  public $timestamps = false;
	protected $fillable = [
        'user_id',
        'system_generte_id'
  ];
}	