<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;

class StudentExaminationOptionFinalModel extends Model
{


    protected $table = 'adm_tran_student_examination_option_final';
    protected $primaryKey = 'student_examination_id';





    protected $fillable = [
        'assign_exam_student_id'
    ]; 


  
}
