<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SemesterStudentModel extends Model
{

    protected $table = 'adm_tran_semester_student';
    protected $primaryKey = 'semester_student_id';
    protected $fillable = ['semester_id','user_id', 'client_id', 'is_active', 'created_by', 'updated_by']; 
}


