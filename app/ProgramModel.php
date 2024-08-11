<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

use App\Course;
use App\Models\UniversityProgramCourseModel;
use App\CommonModel;

class ProgramModel extends Model
{

    protected $table = 'adm_mst_program';
    protected $primaryKey = 'program_id';
    protected $fillable = ['name','semester_type_id','description', 'client_id', 'academic_group_id', 'academic_struct_id', 'degree_type_id', 'specialization_id_1', 'specialization_id_2', 'specialization_id_3', 'specialization_id_4', 'specialization_id_5', 'specialization_id_6', 'specialization_id_7', 'is_active', 'created_by', 'updated_by','promote_from_id']; 


    public Static function getActiveTermProgram($term_id = null)
    {

        $sql = ProgramModel::join('courses as c','c.program_id','adm_mst_program.program_id')
                ->join('adm_trn_term as t','t.term_id','c.term_id')
                ->where('c.is_active','y')
                ->where('t.is_active','y')
                ->where('adm_mst_program.is_active','y')
                ->where('c.client_id',Auth::User()->client_id)
                ->select('adm_mst_program.program_id','adm_mst_program.name','t.term_name as  t_name','t.term_id')

                ->groupBy('adm_mst_program.program_id')->groupby('t.term_id')->orderBy('adm_mst_program.name')->get();
        return $sql;        
    }



    public Static function getClientProgram()
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $client_id = Auth::User()->client_id;

        $result = ProgramModel::where('client_id',$client_id)->where('is_active','y');
        // if(!empty($parentChildAccount))
        // {
        //     $result = $result->whereIn('academic_struct_id',$parentChildAccount);
        // }

        $result = $result->get();
        return $result;
    }

    public static function getClientProgramWithTermProgram($term_id,$programId=null)
    {
        $client_id = Auth::User()->client_id;

        $result = UniversityProgramCourseModel::join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','adm_mst_university_program_course.university_program_course_id')
        ->join('courses as c','c.mst_courses_id','adm_mst_university_program_course.mst_courses_id')
        ->join('adm_mst_program as p','p.program_id','upcs.program_id')
        ->where('p.client_id',$client_id)
        ->where('p.is_active','y')
        ->where('c.term_id',$term_id);
        /*if($programId=='reg')
        {
            $result = $result->join('adm_trn_temp_student_registrations','adm_trn_temp_student_registrations.university_program_id','adm_mst_university_program_course.university_program_id');
        }*/
        if($programId!='reg' && $programId!= null)
        {
            $result = $result->where('adm_mst_university_program_course.university_program_id',$programId);
        }

        $result = $result->select('p.*');


        $result = $result->groupBy('p.program_id')->orderBy('p.program_id', 'asc')->get();
        return $result; 

    }

    public static function getClientProgramWithTermProgramReg($term_id,$programId=null)
    {
        $client_id = Auth::User()->client_id;

        $result = UniversityProgramCourseModel::join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','adm_mst_university_program_course.university_program_course_id')
      
        ->join('adm_mst_program as p','p.program_id','upcs.program_id')
        ->where('p.client_id',$client_id)
        ->where('p.is_active','y');
       
        $result = $result->where('adm_mst_university_program_course.university_program_id',$programId);
      
      
        $result = $result->select('p.*');


        $result = $result->groupBy('p.program_id')->orderBy('p.program_id', 'asc')->get();

      
        return $result; 

    }

    public static function getStudentPrograms()
    {
        return Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
        ->join('adm_mst_program as p','p.program_id','courses.program_id')
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.program_id', 'p.name'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
      
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->groupBy('p.program_id')
        ->get();
    }


    public static function getTeacherPrograms()
    {
        return Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
        ->join('adm_mst_program as p','p.program_id','courses.program_id')
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.program_id', 'p.name'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
        ->where('p.client_id', '=' , Auth::User()->client_id)
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->get();
    }


    
}