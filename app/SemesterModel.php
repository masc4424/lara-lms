<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

use App\Course;

class SemesterMode extends Model
{

    protected $table = 'adm_mst_semester';
    protected $primaryKey = 'semester_id';
    protected $fillable = ['name','description', 'client_id', 'academic_group_id', 'academic_struct_id', 'degree_type_id', 'specialization_id_1', 'specialization_id_2', 'specialization_id_3', 'specialization_id_4', 'specialization_id_5', 'specialization_id_6', 'specialization_id_7', 'is_active', 'created_by', 'updated_by']; 


    public Static function getActiveTermsemester($term_id = null)
    {

        $sql = semesterModel::join('courses as c','c.semester_id','adm_mst_semester.semester_id')
                ->join('adm_trn_term as t','t.term_id','c.term_id')
                ->where('c.is_active','y')
                ->where('t.is_active','y')
                ->where('adm_mst_semester.is_active','y')
                ->where('c.client_id',Auth::User()->client_id)
                ->select('adm_mst_semester.semester_id','adm_mst_semester.name','t.term_name as  t_name','t.term_id')

                ->groupBy('adm_mst_semester.semester_id')->groupby('t.term_id')->orderBy('adm_mst_semester.name')->get();
        return $sql;        
    }



    public Static function getClientsemester()
    {
        $client_id = Auth::User()->client_id;
        $result = semesterModel::where('client_id',$client_id)->where('is_active','y')->get();
        return $result;
    }

    public static function getStudentsemesters()
    {
        return Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
        ->join('adm_mst_semester as p','p.semester_id','courses.semester_id')
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.semester_id', 'p.name'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
      
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->groupBy('p.semester_id')
        ->get();
    }


    public static function getTeachersemesters()
    {
        return Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
        ->join('adm_mst_semester as p','p.semester_id','courses.semester_id')
        ->join('users as u','cs.user_id','u.id')
        ->select(['p.semester_id', 'p.name'])
        ->where('courses.client_id', '=' , Auth::User()->client_id)
        ->where('p.client_id', '=' , Auth::User()->client_id)
        ->where('courses.is_active', '=' , 'y')
        ->where('p.is_active', '=' , 'y')
        ->where('cs.user_id', '=' , Auth::User()->id)
        ->get();
    }


    
}