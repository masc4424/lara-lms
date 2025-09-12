<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class ExamScheduleStudent extends Model
{


	protected $table = 'adm_tran_exam_schedule_student';
	protected $primaryKey = 'exam_schedule_student_id';

  public $timestamps = false; 
  protected $fillable = [
        'examination_schedule_id',
        'registration_no',
        'is_lms_student',
        'migration_name',
        'full_name',
        'father_name',
        'mother_name',
        'phone_no',
        'pincode',
        'state_id',
        'district_id',
        'city_id',
        'university_program_id',
        'program_id',
        'sub_1',
        'sub_2',
        'sub_3',
        'sub_4',
        'sub_5',
        'sub_6',
        'sub_7',
        'sub_8',
        'sub_9',
        'sub_10',
        'student_dob',
        'university_program_name',
        'semester_name',
        'gender',
        'address',
        'student_img',
        'sub_11',
        'sub_12',
        'sub_13',
        'sub_14',
        'sub_15',
        'sub_16',
        'sub_17',
        'sub_18',
        'sub_19',
        'sub_20',
        'is_active',
        'created_by',
    ];

	
}