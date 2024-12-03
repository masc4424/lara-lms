<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class StudentExaminationMatchingOptionFinalModel extends Model
{


    protected $table = 'adm_tran_student_examination_matching_option_final';
    protected $primaryKey = 'student_examination_matching_option_id';





    protected $fillable = [
        'assign_exam_student_id'
    ]; 


  
}
