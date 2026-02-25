<?php
namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;
use App\Models\Api\CourseModel;
use App\CommonModel;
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
        $result = UniversityProgramModel::where('client_id',$client_id)->where('is_active','y');
        if(!empty($parentChildAccount))
        {
        $result = $result->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
        }
        $result = $result->get();
        return $result;
    }

    public static function getStudentPrograms()
    {
        return CourseModel::join('adm_tran_course_student as cs','cs.course_id','courses.id')
        ->join('adm_mst_university_program as p','p.university_program_id','courses.university_program_id')
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.university_program_id', 'p.name'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
      
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->groupBy('p.university_program_id')
        ->get();
    }




    public static function getTeacherPrograms($term_id = null)
    {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);        
        $programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')        
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('c.term_id', '=' , $term_id);

        if(!empty($parentChildAccount))
        {
            $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
        }
        $programs = $programs->groupBy('adm_mst_university_program.university_program_id')
        ->select('adm_mst_university_program.name as program_name','adm_mst_university_program.university_program_id as program_id')->get();

        return $programs;

    }

    public static function getCourseByProgram($university_program_id){
        $sql = DB::table('adm_mst_university_program_course as upc');
        $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
        $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');
        $sql = $sql->where('upc.university_program_id', $university_program_id);
        $sql = $sql->select('mc.mst_courses_id', 'mc.course_name','c.id as course_id');
        $result = $sql->get();

        return $result;

    }
    public static function getSemesterByTerm($term_id = null){
        //dd($term_id);
        $semesters = Course::join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
        ->join('adm_mst_program as p','p.program_id','upcs.program_id')->where('courses.term_id', $term_id)->where('p.is_active','y')->groupBy('p.program_id');
        $semesters = $semesters->select('p.name as semester_name','p.program_id as semester_id')->get();
        return $semesters;
    }


    
}