<?php

namespace App;

use DB;
use Auth;

use Illuminate\Database\Eloquent\Model;

class AssignExamTeacherModel extends Model
{

    protected $table = 'adm_tran_assign_exam_teacher';
    protected $primaryKey = 'assign_exam_teacher_id';

    protected $fillable = [
        'examination_id',
        'teacher_id',
        'exam_schedule_foil_id',
        'role_id',
        'start_time',
        'end_at',
        'schedule_user_type',
        'client_id',
        'erp_id',
        'routine_lesson_plan_session_id',
        'course_structure_content_session_id',
        'created_by',
        'updated_by'
    ];

    public static function getExamTeacherStudentCount($examination_id,$teacher_id=null){

        // dd($teacher_id);
    	$sql = AssignExamTeacherModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher.examination_id')
    	->join('users as u','u.id','adm_tran_assign_exam_teacher.teacher_id')

        ->leftjoin('roles', 'roles.id','adm_tran_assign_exam_teacher.role_id')

    	->leftJoin('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->where('e.examination_id',$examination_id);
       
        
        if($teacher_id)
        {
            // dd(123);
            $sql = $sql->where('aets.assign_exam_teacher__id',$teacher_id);
            // dd($sql);
        }


    	$sql =$sql->groupBy('adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->select('adm_tran_assign_exam_teacher.assign_exam_teacher_id','roles.detail as role_name','u.fname','u.lname','u.email','u.id','aets.assign_exam_teacher_student_id',DB::raw('sum(IF(aets.assign_exam_teacher_student_id,1,0)) as student_count'));

        if($teacher_id)
        {
            $sql = $sql->first();
        }
        else
        {
          $sql =$sql->get();  
        }
    	
    	
    	return $sql;
    }



    public static function deleteAssignTeacherData($assign_exam_teacher_id)
    {
    	//dd($assign_exam_teacher_id);
    	$sql = "delete t1.*,t2.*
		FROM adm_tran_assign_exam_teacher AS t1 
		left join adm_tran_assign_exam_teacher_student as t2 on t1.assign_exam_teacher_id  = t2.assign_exam_teacher__id
		
		WHERE t1.assign_exam_teacher_id  = ".$assign_exam_teacher_id;
		//dd($sql);
		$is_delete = DB::select($sql);

		return true;

    }

    public static function getPreExamAssignedUserCount($examination_id,$teacher_id=null){

    	$sql = AssignExamTeacherModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher.examination_id')
    	->join('users as u','u.id','adm_tran_assign_exam_teacher.teacher_id')

        ->join('roles', 'roles.id','adm_tran_assign_exam_teacher.role_id')

    	->leftJoin('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->where('e.examination_id',$examination_id)

        
        ->where('adm_tran_assign_exam_teacher.schedule_user_type',"qpc");
        
        if($teacher_id)
        {
            $sql = $sql->where('aets.assign_exam_teacher__id',$teacher_id);
        }


    	$sql =$sql->groupBy('adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->select('adm_tran_assign_exam_teacher.assign_exam_teacher_id','roles.name as role_name','u.fname','u.lname','u.email','u.id','aets.assign_exam_teacher_student_id',DB::raw('sum(IF(aets.assign_exam_teacher_student_id,1,0)) as student_count'));

        if($teacher_id)
        {
            $sql = $sql->first();
        }
        else
        {
          $sql =$sql->get();  
        }
    	
    	
    	return $sql;
    }

    public static function getPostExamAssignedUserCount($examination_id,$teacher_id=null){

    	$sql = AssignExamTeacherModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher.examination_id')
    	->join('users as u','u.id','adm_tran_assign_exam_teacher.teacher_id')

        ->join('roles', 'roles.id','adm_tran_assign_exam_teacher.role_id')

    	->leftJoin('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->where('e.examination_id',$examination_id)

        
        ->where('adm_tran_assign_exam_teacher.schedule_user_type',"apc");
        
        if($teacher_id)
        {
            $sql = $sql->where('aets.assign_exam_teacher__id',$teacher_id);
        }


    	$sql =$sql->groupBy('adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->select('adm_tran_assign_exam_teacher.assign_exam_teacher_id','roles.detail as role_name','u.fname','u.lname','u.email','u.id','aets.assign_exam_teacher_student_id',DB::raw('sum(IF(aets.assign_exam_teacher_student_id,1,0)) as student_count'));

        if($teacher_id)
        {
            $sql = $sql->first();
        }
        else
        {
          $sql =$sql->get();  
        }
    	
    	
    	return $sql;
    }

    public static function getPostExamAssignedStudentCount($examination_id,$teacher_id=null){

    	$sql = AssignExamTeacherModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher.examination_id')
    	->join('users as u','u.id','adm_tran_assign_exam_teacher.teacher_id')

        ->join('roles', 'roles.id','adm_tran_assign_exam_teacher.role_id')

    	->leftJoin('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->where('e.examination_id',$examination_id)

        
        ->where('adm_tran_assign_exam_teacher.schedule_user_type',"apc");
        
        if($teacher_id)
        {
            $sql = $sql->where('aets.assign_exam_teacher__id',$teacher_id);
        }


    	$sql =$sql->groupBy('adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->select('adm_tran_assign_exam_teacher.assign_exam_teacher_id','roles.detail as role_name','u.fname','u.lname','u.email','u.id','aets.assign_exam_teacher_student_id',
            DB::raw('sum(IF(aets.assign_exam_teacher_student_id AND (
                (SELECT user_type FROM users WHERE id = (SELECT student_id FROM adm_tran_assign_exam_student WHERE assign_exam_student_id = aets.assign_exam_student_id)) = "s" 
                OR 
                (SELECT student_id FROM adm_tran_assign_exam_student WHERE assign_exam_student_id = aets.assign_exam_student_id) IS NULL
            ),1,0)) as student_count')
        );

        if($teacher_id)
        {
            $sql = $sql->first();
        }
        else
        {
          $sql =$sql->get();  
        }
    	
    	
    	return $sql;
    }


    public static function assignedTeacherDetails($examination_id,$assigned_teacher_id){
        $result = DB::table('adm_tran_assign_exam_teacher')
                ->join('users','users.id','=','adm_tran_assign_exam_teacher.teacher_id')
                ->select('users.id','adm_tran_assign_exam_teacher.teacher_id','adm_tran_assign_exam_teacher.assign_exam_teacher_id','users.full_name')
                ->where(['adm_tran_assign_exam_teacher.assign_exam_teacher_id' => $assigned_teacher_id, 'adm_tran_assign_exam_teacher.examination_id' => $examination_id])->first();
        return $result;
    }


    public static function getPostExamAssignedTeacher($examination_id,$teacher_id=null){

        $assigned_teacher = DB::table('adm_tran_assign_exam_teacher')->where('assign_exam_teacher_id',$teacher_id)->first();
    	$sql = AssignExamTeacherModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_teacher.examination_id')
    	->join('users as u','u.id','adm_tran_assign_exam_teacher.teacher_id')

        ->join('roles', 'roles.id','adm_tran_assign_exam_teacher.role_id')

    	->leftJoin('adm_tran_assign_exam_teacher_student as aets','aets.assign_exam_teacher__id','adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->where('e.examination_id',$examination_id)
        
        ->where('adm_tran_assign_exam_teacher.schedule_user_type',"apc");        
        if($teacher_id)
        {
            $sql = $sql->where('adm_tran_assign_exam_teacher.assign_exam_teacher_id', '!=', $teacher_id);
        }
        $sql = $sql->where('adm_tran_assign_exam_teacher.role_id', $assigned_teacher->role_id);
        $sql = $sql->where('adm_tran_assign_exam_teacher.client_id', Auth::user()->client_id);


    	$sql =$sql->groupBy('adm_tran_assign_exam_teacher.assign_exam_teacher_id')
    	->select('adm_tran_assign_exam_teacher.assign_exam_teacher_id','roles.detail as role_name','u.fname','u.lname','u.email','u.id','aets.assign_exam_teacher_student_id',DB::raw('sum(IF(aets.assign_exam_teacher_student_id,1,0)) as student_count'));      
    	
    	
    	return $sql->get();
    }




}
