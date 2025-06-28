<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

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

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $client_id = Auth::User()->client_id;

        $results = DB::table('courses as c');

        if(Auth::User()->user_type == 't')
        {
            $results = $results->join('adm_trn_course_user as cu',function($join){
                $join->on('cu.course_id','c.id')
                ->where('cu.user_id',Auth::User()->id);
            });
        }

        $results = $results->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'c.term_id')
        ->where('c.client_id', $client_id);

        if(!empty($parentChildAccount))
        {
            $results = $results->whereIn('c.academic_struct_id',$parentChildAccount);
        }

        $results = $results->where('c.is_active', 'y')
        ->where('t.is_active', 'y')
        ->groupBy('c.term_id', 'p.program_id')
        ->orderBy('t.term_id', 'desc')
        ->orderBy('p.program_id', 'asc')
        ->select('p.program_id', 'p.name', 't.term_id', DB::raw('t.term_name as t_name'))
        ->get();
        return $results;        
    }



    public Static function getClientProgram($id=NULL)
    {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $client_id = Auth::User()->client_id;
      $result = ProgramModel::where('client_id',$client_id)->where('is_active','y');
      if($id) {
        $program_details = DB::table('adm_mst_university_program')->where('client_id',Auth::User()->client_id)->where('university_program_id',$id)->first();
        $duration = $program_details->duration;
        $result = $result->where('program_id','<=', $duration)->orderBy('program_id','asc');
      }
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

    public static function getSemesterIdByErpId($erp_id,$client_id)
    {
      if(!empty($erp_id)) {
        return ProgramModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('program_id')->program_id;
      }
      return NULL;
    }

    public static function updateTermCategoryByErpId($update_data,$update_by) 
    {
        ProgramModel::where([
        'client_id' => $update_by['client_id'],
        'erp_id' => $update_by['erp_id']
        ])->update(
        [
        'name'                => $update_data['name'],
        'semester_type_id'    => $update_data['semester_type_id'],
        'updated_by'          => $update_data['updated_by']
        ]
        );
    }

    public static function insertTermCategoryByErpId($insert_data) 
    {
        ProgramModel::insert($insert_data);
    }
    
    public static function insertTermCategoryData($TermCategoryInsertId)
    {
      DB::statement("INSERT INTO adm_mst_program (
          erp_id,
          semester_type_id,
          name,
          promote_from_id,
          client_id,
          created_by
      )
      SELECT 
          t1.erp_id,
          t1.semester_type_id,
          t1.name,
          t1.promote_from_id,
          t1.client_id,
          t1.created_by
      FROM adm_mst_program as t1
      WHERE t1.program_id = " . $TermCategoryInsertId . "
      ");
    }
}