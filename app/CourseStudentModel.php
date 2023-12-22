<?php

namespace App;

use Auth;
use DB;


use Illuminate\Database\Eloquent\Model;

class CourseStudentModel extends Model
{

    protected $table = 'adm_tran_course_student';
    protected $primaryKey = 'course_student_id';
    protected $fillable = ['course_id', 'section_id', 'user_id', 'term_id', 'client_id', 'is_active', 'created_by', 'updated_by']; 



    public static function insertStudentCourse($user_id=null,$program_id=null,$term_id=null)
    {

    
    	DB::statement("

    		INSERT into adm_tran_course_student(course_id,user_id,term_id,client_id,created_by) 
				SELECT
				    p.*
				FROM
				    (
				    SELECT
				        pc.course_id,
				        ".$user_id." AS user_id,
				        ".$term_id." AS term_id,
				        ".Auth::User()->client_id." AS client_id,
				        ".Auth::User()->id." as created_by
				    FROM
				        `adm_mst_program` AS p
				    JOIN adm_tran_program_course AS pc
				    ON
				        pc.program_id = p.program_id AND pc.client_id = ".Auth::User()->client_id." AND pc.is_mandatory = 'y' AND pc.is_active = 'y'
				    WHERE
				        p.program_id = ".$program_id."
				) AS p
				LEFT JOIN adm_tran_course_student AS cs
				ON
				    cs.course_id = p.course_id AND cs.user_id = p.user_id 
				WHERE
				    cs.course_student_id IS NULL;


    		");


			return true;  	

    }

    public static function deleteStudentCourse($user_id=null,$program_id=null,$term_id=null)
    {
    	DB::statement("

				delete
				    cs.*
				FROM
				    (
				    SELECT
				        pc.course_id,
				        ".$user_id." AS user_id,
				        ".$term_id." AS term_id,
				        ".Auth::User()->client_id." AS client_id,
				        ".Auth::User()->id." as created_by
				    FROM
				        `adm_mst_program` AS p
				    JOIN adm_tran_program_course AS pc
				    ON
				        pc.program_id = p.program_id AND pc.client_id = ".Auth::User()->client_id." AND pc.is_mandatory = 'y' AND pc.is_active = 'y'
				    WHERE
				        p.program_id = ".$program_id."
				) AS p
				LEFT JOIN adm_tran_course_student AS cs
				ON
				    cs.course_id = p.course_id AND cs.user_id = p.user_id 
				WHERE
				    cs.course_student_id IS not NULL;


    		");


			return true;  	

    }



}


