<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;

class Terms extends Model
{
  protected $table = 'adm_trn_term';
  protected $primaryKey = 'term_id';
  protected $fillable = [ 'client_id', 'semester_type_id','academic_group_id', 'academic_struct_id', 'term_serial_id', 'term_name', 'start_date', 'end_date', 'is_active' ];
  protected $appends = ['expires_on'];

  public static function getClientTerms($client_id=null)
  {
    $sql = new Terms();  
    $sql = $sql->where('client_id',Auth::User()->client_id);
    $sql = $sql->where('is_active','y');
    return $sql->get();      
  }

  public static function getClientTermsCount($client_id=null)
  {
    $sql = new Terms();
    $sql = $sql->where('client_id',Auth::User()->client_id);
    $sql = $sql->where('is_active','y');
    return $sql->count();
      
  }

  public function getExpiresOnAttribute()
  {
    return \Carbon\Carbon::createFromFormat('Y-m-d', $this->end_date)->format('d-M-Y');
  }

  public static function getUserTerms($user_type)
  {
    if($user_type == 's') 
    {
      return Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
                    ->join('adm_trn_term as t','t.term_id','courses.term_id')
                    ->join('users as u','cs.user_id','u.id')
                    ->select(['t.term_id', 't.term_name'])
                    ->where('courses.client_id', '=' , Auth::User()->client_id)
                    ->where('t.client_id', '=' , Auth::User()->client_id)
                    ->where('courses.is_active', '=' , 'y')
                    ->where('t.is_active', '=' , 'y')
                    ->where('cs.user_id', '=' , Auth::User()->id)
                    ->groupBy('t.term_id')
                    ->get();
    } 
    else if($user_type == 't') 
    {
      return Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
                    ->join('adm_trn_term as t','t.term_id','cs.term_id')
                    ->join('users as u','cs.user_id','u.id')
                    ->select(['t.term_id', 't.term_name'])
                    // ->where('courses.client_id', '=' , Auth::User()->client_id)
                    // ->where('t.client_id', '=' , Auth::User()->client_id)
                    // ->where('courses.is_active', '=' , 'y')
                    // ->where('t.is_active', '=' , 'y')
                    ->where('cs.user_id', '=' , Auth::User()->id)
                    ->groupBy('t.term_id')
                    ->get();
    } else {
      $sql = new Terms();
      return $sql->where('client_id', '=' , Auth::User()->client_id)
									->get(['term_id','term_name']);
    }

    
  }

  public static function getProgramTerms($program_id = null)
  {
    $sql = DB::table('courses')->select('adm_trn_term.term_id','adm_trn_term.term_name'); 

    $sql->join('adm_trn_term', 'adm_trn_term.term_id','courses.term_id');
    $sql = $sql->where('courses.client_id',Auth::User()->client_id);
    $sql = $sql->where('courses.program_id',$program_id);
    $sql = $sql->groupBy('courses.term_id');
    $result = $sql->get();
    return $result;
  }

  public static function getUniversityProgramTerms($university_program_id = null)
  {
    $sql = DB::table('courses')->select('adm_trn_term.term_id','adm_trn_term.term_name'); 
    $sql->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id'); 
    $sql->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id'); 

    $sql->join('adm_trn_term', 'adm_trn_term.term_id','courses.term_id');
    $sql = $sql->where('courses.client_id',Auth::User()->client_id);
    $sql = $sql->where('up.university_program_id',$university_program_id);
    $sql = $sql->groupBy('courses.term_id');
    $result = $sql->get();
    return $result;
  }

  

}
