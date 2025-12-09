<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

use App\CommonModel;

class SectionModel extends Model
{

    protected $table = 'adm_mst_section';
    protected $primaryKey = 'section_id';
    protected $fillable = ['name','description', 'client_id', 'academic_struct_id', 'is_active', 'created_by', 'updated_by','is_default', 'manual_order']; 



    public Static function getClientSection()
    {
        $client_id = Auth::User()->client_id;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $result = SectionModel::where('client_id',$client_id)->where('is_active','y');

        if(!empty($parentChildAccount))
      {
        $result = $result->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }

      $result = $result->get();

        return $result;

    }

    public static function courseSection($course_id = null,$teacher_id=null,$parentChildAccountwithnull=[])
    {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      
      /*$course_section = DB::table('adm_trn_course_user as cu')
                          ->join('adm_mst_section as s','s.section_id','cu.section_id');
                          if($course_id)
                          {
                            $course_section = $course_section->where('cu.course_id',$course_id);
                          }
                          if($teacher_id)
                          {
                            $course_section = $course_section->where('cu.user_id',$teacher_id); 
                          }
                          if(!empty($parentChildAccountwithnull))
                          {
                            $course_section = $course_section->where(function($con) use($parentChildAccountwithnull){
                              $con->whereIn('s.academic_struct_id',$parentChildAccountwithnull)->orWhereNull('s.academic_struct_id');
                            });
                          }
      $course_section =$course_section->groupBy('cu.section_id')
                                      ->select(['cu.section_id','s.name'])
                                      ->orderBy('cu.section_id')
                                      ->get();
      return  $course_section;

      */
      
      
      $course_sections = DB::table('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name as university_name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as name',
            // DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            // 't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccountwithnull))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
       // ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
       
      ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');

              if(!empty($parentChildAccount))
              {
                $join->whereIn('up.academic_struct_id',$parentChildAccount);
              } 
        })
        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('t1.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)

        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        });

        if($course_id)
        {
          $course_sections = $course_sections->where('cu.course_id', $course_id);
        }
        if($teacher_id)
        {
          $course_sections = $course_sections->where('cu.user_id',$teacher_id); 
        }
        else
        {
          $course_sections = $course_sections->where(function($q) {
            $q->where('users.status', 1)
              ->orWhereNull('cu.user_id');
          });
        }

        
        $course_sections = $course_sections->groupBy('cu.section_id', 'cu.university_program_id')
        ->orderBy('cu.section_id')
        ->get();

        return  $course_sections;



    }

    public static function sectionTeacher($course_id=null,$section_id=null)
    {
        $course_users = DB::table('adm_trn_course_user as cu')
        ->join('users','users.id','cu.user_id')
        ->where('cu.client_id',Auth::user()->client_id)
        ->where('cu.course_id',$course_id)
        ->where('cu.section_id',$section_id)
        ->groupBy('users.id')
        ->select(['users.id','users.full_name'])->selectRaw("concat(users.fname,' ',if(users.mname,users.mname,''),if(users.lname,users.lname,'')) as name")->get();

        return $course_users;

    }

    public static function getSectionListByCourse($course_id = null){
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $section = DB::table('adm_trn_course_user as cu');
        $section = $section->join('adm_mst_section', 'cu.section_id','adm_mst_section.section_id');
        
        $section = $section->where('cu.course_id', $course_id);
        $section = $section->where('cu.user_id', Auth::user()->id);
        
        $section = $section->groupBy('adm_mst_section.section_id');
        $section = $section->select('adm_mst_section.name','adm_mst_section.section_id')->get();
        return $section;
    }

    public static function getSectionIdByErpId($erp_id,$client_id)
    {
      if(!empty($erp_id)) {
        if(SectionModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
          return SectionModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('section_id')->section_id;
        }
      }
      return NULL;
    }

    public static function getSectionNameByErpId($erp_id,$client_id)
    {
      if(!empty($erp_id)) {
        if(SectionModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
          return SectionModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('name')->name;
        }
      }
      return NULL;
    }

    public static function updateSectionByErpId($update_data,$update_by) 
    {
      SectionModel::where([
        'client_id' => $update_by['client_id'],
        'erp_id' => $update_by['erp_id']
      ])->update(
      [
        'name'                => $update_data['name'],
        'academic_struct_id'  => $update_data['academic_struct_id'],
        'updated_by'          => $update_data['updated_by']
      ]
      );
    }

    public static function insertSectionByErpId($insert_data) 
    {
      SectionModel::insert($insert_data);
    }

    public static function programSectionConCatData($course_id = null){
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $course_sections = DB::table('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            //'up.name as university_name',
            'cu.course_user_id',
            'cu.section_id',
            //'sec.name as name',
            DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"),
            //DB::raw("CONCAT( COALESCE(up.name, '') , ' : ', sec.name) AS name"),
            DB::raw("CASE 
            WHEN up.name IS NULL OR up.name = '' 
            THEN sec.name 
            ELSE CONCAT(up.name, ' : ', sec.name) 
         END AS name"),
             //DB::raw("CONCAT(sec.section_id, ',', up.university_program_id)  AS section_id"),
            // DB::raw("CONCAT(sec.name, ' : ', up.name)  AS name"),
            // 't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        //->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')

                
        ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
          $join->on('up.university_program_id', '=', 'cu.university_program_id');
            if(!empty($parentChildAccount))
            {
              $join->whereIn('up.academic_struct_id',$parentChildAccount);
            } 
        })

        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('t1.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id);

        if($course_id)
        {
          $course_sections = $course_sections->where('cu.course_id', $course_id);
        }

        $course_sections = $course_sections->where(function($con){

          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        });
        
        $course_sections = $course_sections->where(function($q) {
            $q = $q->where('users.status', 1);
            if(Auth::user()->user_type == 't'){
              $q->where('cu.user_id', Auth::user()->id);
            } else {
              $q->orWhereNull('cu.user_id');
            }
              
        });

        
        $section = $course_sections->groupBy('cu.section_id', 'cu.university_program_id')->get();

        //dd($section);
        //$section = $section->pluck('name','section_id')->all();

        return $section;

    }


    public static function programSection($course_id = null){
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $course_sections = DB::table('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as section_name',
            'users.role',
            DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        //->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')

        ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');
              if(!empty($parentChildAccount))
              {
                $join->whereIn('up.academic_struct_id',$parentChildAccount);
              } 
        })

        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('cu.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id);

        if($course_id)
        {
          $course_sections = $course_sections->where('cu.course_id', $course_id);
        }
        $course_sections = $course_sections->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        });
        $course_sections = $course_sections->where(function($q) {
            $q = $q->where('users.status', 1);
            if(Auth::user()->user_type == 't'){
              $q->where('cu.user_id', Auth::user()->id);
            } else {
              $q->orWhereNull('cu.user_id');
            }
              
        });

        $course_sections->groupBy('cu.section_id', 'cu.university_program_id');
        $course_sections = $course_sections = $course_sections->get();

        return $course_sections;
    }


    public static function getCourseWiseSection($course_id){
      
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        
        $course = SectionModel::join('adm_trn_course_user as cs','cs.section_id','adm_mst_section.section_id')
                              ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','adm_mst_section.academic_struct_id')
                              ->where('adm_mst_section.is_program_section','n')
                              ->where('adm_mst_section.client_id', Auth::user()->client_id)
                              ->where('cs.course_id', $course_id)
                              ->where('cs.client_id', Auth::User()->client_id)
                              ->where('adm_mst_section.is_active', 'y');
                              if(!empty($parentChildAccount))
                              {
                                $course = $course->where(function($con) use($parentChildAccount){
                                  $con->whereIn('ast.academic_struct_id',$parentChildAccount)
                                                   ->orWhereNull('ast.academic_struct_id');
                                });
                              }
                              if( Auth::User()->user_type == 't')
                              {
                                $course =  $course->where('cs.user_id', Auth::User()->id);  
                              }

                                            
        $course =  $course->select('adm_mst_section.name','adm_mst_section.section_id')->get();
       // dd($course);
        return $course;
    }
    


}