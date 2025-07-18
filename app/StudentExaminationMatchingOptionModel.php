<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class StudentExaminationMatchingOptionModel extends Model
{


    protected $table = 'adm_tran_student_examination_matching_option';
    protected $primaryKey = 'student_examination_matching_option_id';





    protected $fillable = [
        'assign_exam_student_id'
    ]; 


  
}
