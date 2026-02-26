<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;
use App\Course;

class UniversityProgramModel extends Model
{

    protected $table = 'adm_mst_university_program';
    protected $primaryKey = 'university_program_id';
    protected $fillable = ['name','description', 'client_id', 'academic_group_id', 'academic_struct_id', 'degree_type_id', 'is_active', 'created_by', 'updated_by','award_id','code','duration']; 


    public Static function getActiveTermProgram($term_id = null)
    {

        $sql = UniversityProgramModel::join('courses as c','c.university_program_id','adm_mst_university_program.university_program_id')
                ->join('adm_trn_term as t','t.term_id','c.term_id')
                ->where('c.is_active','y')
                ->where('t.is_active','y')
                ->where('adm_mst_university_program.is_active','y')
                ->where('c.client_id',Auth::User()->client_id)
                ->select('adm_mst_university_program.university_program_id','adm_mst_university_program.name','t.term_name as  t_name','t.term_id')

                ->groupBy('adm_mst_university_program.university_program_id')->groupby('t.term_id')->orderBy('adm_mst_university_program.name')->get();
        return $sql;        
    }



    public Static function getClientProgram($parentChildAccount=NULL)
    {
        $client_id = Auth::User()->client_id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $result = UniversityProgramModel::join('adm_tran_academic_struct as acs','acs.academic_struct_id','adm_mst_university_program.academic_struct_id')

        ->where('adm_mst_university_program.client_id',$client_id)->where('adm_mst_university_program.is_active','y');
        if(!empty($parentChildAccount))
        {
        $result = $result->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
        }
        $result = $result->select('adm_mst_university_program.*','acs.name as dept_name')->get();
        return $result;
    }

    public static function getStudentPrograms()
    {
        return Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
        ->join('adm_mst_university_program_course as pc','pc.mst_courses_id','courses.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'pc.university_program_course_id')

        ->join('adm_mst_university_program as p','p.university_program_id','pc.university_program_id')
        ->join('adm_tran_program_student as ps', function($join) {
            $join->on('ps.user_id', '=', 'cs.user_id')
                 ->on('p.university_program_id', '=', 'ps.university_program_id')
                 ->on('courses.term_id', '=', 'ps.term_id')
                 ->on('upcs.program_id','ps.program_id')
                 ->where('ps.user_id', '=', Auth::User()->id);
        })
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.university_program_id', 'p.name', 'p.code'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
      
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->groupBy('p.university_program_id')
        ->get();
    }


    public static function getTeacherPrograms()
    {
        return Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
        ->join('adm_mst_university_program as p','p.university_program_id','courses.university_program_id')
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.university_program_id', 'p.name'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
        ->where('p.client_id', '=' , Auth::User()->client_id)
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->get();
    }

    public static function getCourseByProgram($university_program_id){
        $sql = DB::table('adm_mst_university_program_course as upc');
        $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
        $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');
        $sql = $sql->where('upc.university_program_id', $university_program_id);
        $sql = $sql->select('mc.mst_courses_id', 'mc.course_name','c.id as course_id', 'c.course_code as course_code');
        $result = $sql->get();

        return $result;

    }

    public static function getProgramIdByErpId($erp_id,$client_id)
    {
      if(!empty($erp_id)) {
        if(UniversityProgramModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
          return UniversityProgramModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('university_program_id')->university_program_id;
        }
      }
      return NULL;
    }

    public static function insertProgramByErpId($insert_data) 
    {
      UniversityProgramModel::insert($insert_data);
    }
    
    public static function updateProgramByErpId($update_data,$update_by) 
    {
      UniversityProgramModel::where([
          'client_id' => $update_by['client_id'],
          'erp_id' => $update_by['erp_id']
        ])->update(
        [
          'name'        => $update_data['name'],
          'code'        => $update_data['code'],
          'academic_struct_id' => $update_data['academic_struct_id'],
          'degree_type_id' => $update_data['degree_type_id'],
          'award_id' => $update_data['award_id'],
          'duration' => $update_data['duration'],
          'is_active'   => $update_data['is_active'],
          'updated_by'  => $update_data['updated_by']
        ]
      );
    }


    
}