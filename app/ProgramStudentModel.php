<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProgramStudentModel extends Model
{

    protected $table = 'adm_tran_program_student';
    protected $primaryKey = 'program_student_id';
    protected $fillable = ['program_id','user_id', 'client_id', 'is_active', 'created_by', 'updated_by']; 


    





}


