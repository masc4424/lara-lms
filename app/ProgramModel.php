<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

use App\Course;

class ProgramModel extends Model
{

    protected $table = 'adm_mst_program';
    protected $primaryKey = 'program_id';
    protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 



    public Static function getClientProgram()
    {
        $client_id = Auth::User()->client_id;
        $result = ProgramModel::where('client_id',$client_id)->where('is_active','y')->get();
        return $result;
    }

    public static function getStudentPrograms()
    {
        return Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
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