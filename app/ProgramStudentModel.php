<?php

namespace App;
use DB;

use Illuminate\Database\Eloquent\Model;

class ProgramStudentModel extends Model
{

    protected $table = 'adm_tran_program_student';
    protected $primaryKey = 'program_student_id';
     protected $fillable = [
        'academic_struct_id',
        'university_program_id',
        'user_id',
        'term_id',
        'program_id',
        'section_id',
        'roll_no',
        'promote_from',
        'client_id',
        'erp_id',
        'is_active',
        'is_delete',
        'created_by',
        'updated_by',
        'section_id_2',
        'section_id_3',
    ];

    
    public static function studentUnRegistration($student_id)
	{
        // dd($student_id);

        $student_user_result = DB::table('adm_tran_program_student')->where('program_student_id', $student_id)->select('user_id', 'university_program_id')->first();
        // dd($student_user_result);

        $previous_term = DB::table('adm_tran_program_student as ps')
            ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
            ->select('ps.*', 't.*') // Select all columns from both tables
            ->where('ps.user_id', $student_user_result->user_id)
            ->where('ps.university_program_id', $student_user_result->university_program_id)
            ->orderByDesc('t.term_id')
            ->skip(1) // Skip the first result
            ->take(1) // Take only one result
            ->first();
        // dd($previous_term);

        if(!empty($previous_term))
        {
            $sql = 'DELETE
                    t1.*,t4.*
                FROM
                    `adm_tran_program_student` AS t1
                    JOIN adm_mst_university_program_course as t2 on t2.university_program_id = t1.university_program_id
                    JOIN courses as t3 on t3.mst_courses_id = t2.mst_courses_id and t1.term_id= t3.term_id
                    left JOIN adm_tran_course_student as t4 on t1.user_id = t4.user_id and t3.id = t4.course_id AND t1.term_id = t4.term_id
                WHERE
                    t1.`program_student_id` ='.$student_id.';
                    DELETE
                    t1.*

                    FROM
                    `adm_tran_program_student` AS t1

                WHERE
                    t1.`program_student_id` ='.$student_id.'
                    ;';

            $is_delete = DB::select($sql);


            $uodateRecord = DB::table('adm_tran_program_student')->where(['user_id' => $student_user_result->user_id, 'university_program_id' => $student_user_result->university_program_id, 'term_id' => $previous_term->term_id])->update(['is_active' => 'y']);


        }    

		
 
		return true;
 
	}




}


