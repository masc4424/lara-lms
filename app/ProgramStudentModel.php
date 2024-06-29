<?php

namespace App;
use DB;

use Illuminate\Database\Eloquent\Model;

class ProgramStudentModel extends Model
{

    protected $table = 'adm_tran_program_student';
    protected $primaryKey = 'program_student_id';
    protected $fillable = ['program_id','user_id', 'client_id', 'is_active', 'created_by', 'updated_by']; 


    
    public static function studentUnRegistration($student_id)
	{
		$sql = 'DELETE
                t1.*,t4.*
            FROM
                `adm_tran_program_student` AS t1
                JOIN adm_mst_university_program_course as t2 on t2.university_program_id = t1.university_program_id
                JOIN courses as t3 on t3.mst_courses_id = t2.mst_courses_id and t1.term_id= t3.term_id
                left JOIN adm_tran_course_student as t4 on t1.user_id = t4.user_id and t3.id = t4.course_id
            WHERE
                t1.`program_student_id` ='.$student_id.';';

		$is_delete = DB::select($sql);
 
		return true;
 
	}




}


