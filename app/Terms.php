<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;
use App\CommonModel;

class Terms extends Model
{
  protected $table = 'adm_trn_term';
  protected $primaryKey = 'term_id';
  protected $fillable = [
        'ordering_key',
        'academic_group_id',
        'academic_struct_id',
        'term_serial_id',
        'term_name',
        'referral_term_id',
        'semester_type_id',
        'start_date',
        'end_date',
        'client_id',
        'is_active',
        'term_type',
        'is_admission',
        'is_department_specific',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'erp_id'
    ];
    protected $appends = ['expires_on', 'start_on'];

  public static function getClientTerms($client_id=null)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $sql = new Terms();  
    $sql = $sql->where('client_id',Auth::User()->client_id);

    $sql = $sql->where('is_active','y');
    if(!empty($parentChildAccount))
    {
      $sql = $sql->whereIn('academic_struct_id',$parentChildAccount);
    }
    return $sql->get();      
  }

  public static function getActiveTermsWithActiveCourses($client_id = null)
  {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $clientId = $client_id ?? Auth::User()->client_id;

      $query = Terms::select('adm_trn_term.*')
          ->join('courses', 'courses.term_id', '=', 'adm_trn_term.term_id')
          ->where('adm_trn_term.client_id', $clientId)
          ->where('adm_trn_term.is_active', 'y')
          ->where('courses.is_active', 'y');

      if (!empty($parentChildAccount)) {
          $query->whereIn('adm_trn_term.academic_struct_id', $parentChildAccount);
      }

      return $query->distinct()->get();
  }

  public static function getTermsWithActiveCourses($client_id = null)
  {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $clientId = $client_id ?? Auth::User()->client_id;

      $query = Terms::select('adm_trn_term.*')
          ->join('courses', 'courses.term_id', '=', 'adm_trn_term.term_id')
          ->where('adm_trn_term.client_id', $clientId)
          ->where('courses.is_active', 'y');

      if (!empty($parentChildAccount)) {
          $query->whereIn('adm_trn_term.academic_struct_id', $parentChildAccount);
      }

      return $query->distinct()->get();
  }

  public static function getActiveCourseRelatedTerms()
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $sql = new Terms(); 
    $sql = $sql->join('courses','courses.term_id','adm_trn_term.term_id')
              ->where('adm_trn_term.client_id',Auth::User()->client_id)
              ->where('adm_trn_term.is_active','y');
    if(!empty($parentChildAccount))
    {
      $sql = $sql->whereIn('adm_trn_term.academic_struct_id',$parentChildAccount);
    }
    $sql = $sql->orderBy('adm_trn_term.term_id','DESC');
    $sql = $sql->groupBy('courses.term_id');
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

  public function getStartOnAttribute()
  {
    return \Carbon\Carbon::createFromFormat('Y-m-d', $this->start_date)->format('d-M-Y');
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
      return Course::join('adm_trn_term as t','t.term_id','courses.term_id')
                    ->select(['t.term_id', 't.term_name'])
                    ->where('courses.client_id', '=' , Auth::User()->client_id)
                    ->where('t.client_id', '=' , Auth::User()->client_id)
                    ->where('t.is_active', '=' , 'y')
                    ->groupBy('t.term_id')
                    ->get();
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
    $sql=$sql->orderBy('courses.term_id','DESC');

    $sql = $sql->groupBy('courses.term_id');
    $result = $sql->get();
    return $result;
  }

  public static function autoAssignActiveCourse($term_id,$client_id,$user_id)
  {
    $result = DB::statement("INSERT INTO `courses`(`mst_courses_id`,`is_elective_course`,`course_type_id`,`award_id`,`term_id`,`program_id`,`client_id`,`academic_group_id`,`academic_struct_id`,`course_template_header_id`,`language_id`,`course_code`,`title`,`short_detail`,`detail`,`course_credits`,`featured`,`slug`,`type`,`duration`,`created_by`,`duration_type`,`have_theory_marks`,`theory_marks`,`have_practical_marks`,`practical_marks`,`have_viva_marks`,`viva_marks`,`have_internal_marks`,`internal_marks`,`l`,`p`,`t`,`is_active`)SELECT c.`mst_courses_id`,c.`is_elective_course`,c.`course_type_id`,c.`award_id`,t.`term_id`,p.`program_id`,c.`client_id`,c.`academic_group_id`,c.`academic_struct_id`,c.`course_template_header_id`,c.`language_id`,c.`course_code`,c.`name`,c.`short_detail`,c.`detail`,c.`course_credits`,c.`featured`,c.`slug`,c.`type`,c.`duration`," .$user_id." as created_by,c.`duration_type`,c.`have_theory_marks`,c.`theory_marks`,c.`have_practical_marks`,c.`practical_marks`,c.`have_viva_marks`,c.`viva_marks`,c.`have_internal_marks`,c.`internal_marks`,c.`l`,c.`p`,c.`t`,c.`is_active` FROM `adm_trn_term` AS t
            JOIN adm_mst_program AS p ON t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id JOIN adm_mst_university_program_course_semester AS upcs ON upcs.program_id = p.program_id AND upcs.is_active = 'y'

            JOIN adm_mst_university_program_course AS upcs ON upc.university_program_course_id = p.university_program_course_id AND upc.is_active = 'y' 

            JOIN adm_mst_courses AS c ON c.mst_courses_id = upc.mst_courses_id
                left JOIN courses as cc on cc.mst_courses_id = c.mst_courses_id and cc.program_id = p.program_id and t.term_id = cc.term_id WHERE t.`term_id` = ".$term_id." and t.`client_id` = ".$client_id." and cc.id is  null GROUP BY upc.mst_courses_id;
      ");
    return $result;
  }

  public static function getActiveTerms()
  {
    $result = DB::table('adm_trn_term')->select('term_name','term_id','start_date','end_date')->where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->orderBy('ordering_key', 'desc')->count() ? DB::table('adm_trn_term')->select('term_name','term_id','start_date','end_date')->where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->orderBy('ordering_key', 'desc')->first() : [];
    return $result;
  }

  public static function getTermsByLoggedInUser()
  {
      return Course::join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
                  ->join('adm_trn_term as t', 't.term_id', 'cu.term_id')
                  ->select(['t.term_id', 't.term_name'])
                  ->where('cu.user_id', Auth::User()->id)
                  ->where('t.client_id', Auth::User()->client_id)
                  ->where('t.is_active', 'y')
                  ->groupBy('t.term_id')
                  ->get();
  }

  public static function getTermIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      if(Terms::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return Terms::where('client_id',$client_id)->where('erp_id',$erp_id)->first('term_id')->term_id;
      }
    }
    return NULL;
  }

  public static function insertTermByErpId($insert_data) 
  {
    Terms::insert($insert_data);
  }
  
  public static function updateTermByErpId($update_data,$update_by) 
  {
    Terms::where([
        'client_id' => $update_by['client_id'],
        'erp_id' => $update_by['erp_id']
      ])->update(
      [
        'term_name'           => $update_data['term_name'],
        'semester_type_id'    => $update_data['semester_type_id'],
        'academic_group_id'   => $update_data['academic_group_id'],
        'academic_struct_id'  => $update_data['academic_struct_id'],
        'start_date'          => $update_data['start_date'],
        'end_date'            => $update_data['end_date'],
        'updated_by'          => $update_data['updated_by']
      ]
    );
  }

  

}
