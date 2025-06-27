<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class SectionModel extends Model
{

    protected $table = 'adm_mst_section';
    protected $primaryKey = 'section_id';
    protected $fillable = ['name','description', 'client_id', 'academic_struct_id', 'is_active', 'created_by', 'updated_by','is_default']; 



    public Static function getClientSection()
    {
        $client_id = Auth::User()->client_id;

        $result = SectionModel::where('client_id',$client_id)->where('is_active','y')->get();

        return $result;

    }

    public static function courseSection($course_id = null,$teacher_id=null,$parentChildAccountwithnull=[])
    {
      $course_section = DB::table('adm_trn_course_user as cu')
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
      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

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
        return SectionModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('section_id')->section_id;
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

    public static function insertSectionData($sectionInsertId)
    {
      DB::statement("INSERT INTO adm_mst_section (
          erp_id,
          academic_struct_id,
          name,
          client_id,
          created_by
      )
      SELECT 
          t1.erp_id,
          t1.academic_struct_id,
          t1.name,
          t1.client_id,
          t1.created_by
      FROM adm_mst_section as t1
      WHERE t1.section_id = " . $sectionInsertId . "
      ");
    }
}