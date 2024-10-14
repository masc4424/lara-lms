<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProgramExistingStudentModel extends Model
{

    protected $table = 'adm_tran_program_existing_student';
    protected $primaryKey = 'program_existing_student_id';
    protected $fillable = ['university_program_id','user_id', 'term_id', 'program_id', 'section_id', 'roll_no', 'promote_from','client_id','is_active','created_by','created_at','updated_by','updated_at','section_id_2','section_id_3','application_status']; 

    public function program()
    {
        return $this->belongsTo(ProgramModel::class, 'program_id');
    }

    public function universityProgram()
    {
        return $this->belongsTo(UniversityProgramModel::class, 'university_program_id');
    }

    public function term()
    {
        return $this->belongsTo(Terms::class, 'term_id');
    }
}


