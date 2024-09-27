<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;
use DB;

class AIfaceAttendanceModel extends Model
{
	protected $table = 'adm_tran_temp_ai_face_attendances';
  public static function getClassRecognizedStudents($routine_id)
  {
    return  DB::table('adm_tran_course_student')
              ->join('adm_tran_routine as r',function($join) use($routine_id) {
                $join->on('r.course_id','adm_tran_course_student.course_id')
                    ->on('r.section_id','adm_tran_course_student.section_id')
                    ->where('r.routine_id',$routine_id);
              })
              ->join('adm_mst_section as s','s.section_id','adm_tran_course_student.section_id')
              ->join('courses as c','c.id','r.course_id')
              ->join('users as u','u.id','adm_tran_course_student.user_id')
              ->leftJoin('adm_tran_program_student as ps',function($join){
                $join->on('ps.user_id','adm_tran_course_student.user_id')
                  ->on('ps.term_id','c.term_id');
              })
              ->leftJoin('adm_tran_temp_ai_face_attendances as aifa',function($join) use($routine_id){
                $join->on('aifa.ext_img_id','adm_tran_course_student.user_id')
                     ->where('aifa.class_id',$routine_id);
              })
              ->leftjoin('adm_mst_program as p','p.program_id','ps.program_id')
              ->groupBy('adm_tran_course_student.user_id')
              ->orderBy('adm_tran_course_student.user_id')
              ->select(
                'adm_tran_course_student.user_id',
                'u.full_name',
                'u.user_img',
                'u.identification_number',
                'p.name as semester_name',
                's.name as section_name',
                DB::raw("
                    CASE 
                        WHEN aifa.is_present = 'true' THEN 'Present'
                        ELSE 'Absent'
                    END as attendence_type
                "),
                'aifa.recognized',
                'aifa.unrecognized'
              )
              ->get();
  }
  public static function getClassUnRecognizedStudents($routine_id,$recognizedStudentsIds)
  {
    return  DB::table('adm_tran_temp_ai_face_attendances as aifa')
              ->leftJoin('adm_tran_routine as r','r.routine_id','aifa.class_id')
              ->leftJoin('adm_tran_course_student as cs','cs.user_id','aifa.ext_img_id')
              ->leftJoin('users as u','u.id','aifa.ext_img_id')
              ->leftJoin('adm_mst_section as s','s.section_id','cs.section_id')
              ->leftJoin('courses as c','c.id','r.course_id')
              ->leftJoin('adm_tran_program_student as ps',function($join){
                $join->on('ps.user_id','aifa.ext_img_id')
                  ->on('ps.term_id','c.term_id');
              })
              ->leftjoin('adm_mst_program as p','p.program_id','ps.program_id')
              ->whereNotIn('aifa.ext_img_id',$recognizedStudentsIds)
              ->groupBy('u.id')
              ->orderBy('aifa.ext_img_id')
              ->select(
                DB::raw("u.id as user_id"),
                'u.full_name',
                'u.user_img',
                'u.identification_number',
                'p.name as semester_name',
                's.name as section_name',
                DB::raw("'Absent' as attendence_type"),
                'aifa.recognized',
                'aifa.unrecognized'
                )
              ->get();
  }
}


