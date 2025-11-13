<?php

namespace App\Models;
use DB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksheetCourseStudent extends Model
{

  protected $table = 'adm_tran_marksheet_course_student';
  protected $primaryKey = 'marksheet_course_student_id';

    protected $fillable = [
        'course_student_grade_id',
        'course_id',
        'program_student_id',
        'actual_get_score',
        'credit_score',
        'grade_point',
        'name',
        'data_origin',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by'
    ];


  public static function insertMarksheetCourseStudent($marksheetHeaderId)
  {

    DB::table('adm_tran_marksheet_course_student')->insertUsing
    (
      [
        'course_student_grade_id',
        'mst_course_id',
        'program_student_id',
        'actual_get_score',
        'grade_point',
        'credit_score',
        'name',
        'data_origin',
        'client_id',
        'created_by'
      ],
      $sql =  DB::table('adm_tran_marksheet_ind_student AS mis')
        ->join('adm_tran_course_student_grade AS acsg', function ($join){ 
            $join->on('acsg.student_id', '=', 'mis.user_id')
                 ->on('mis.univeristy_program_id', 'acsg.univeristy_program_id')
                 ->on('mis.program_id', 'acsg.program_id')
                 ->where('acsg.is_publish', 'y')
                  ->where('acsg.is_active','y')
                  ->where('acsg.process_status','f')
                  ->where('acsg.is_cencle_result','n');
          })
        ->leftJoin('adm_tran_marksheet_course_student AS mcs', function ($join) {
            $join->on('mcs.mst_course_id', '=', 'mc.mst_courses_id')
                  ->on('mcs.student_id', '=', 'mc.student_id')
                  ->on('mcs.program_student_id', '=', 'ps.program_student_id');
        })
        ->where('mis.marksheet_header_id', $marksheetHeaderId)
        
        ->whereNull('mcs.marksheet_course_student_id')
        ->select(
            'acsg.course_student_grade_id',
            'c.id',
            'ps.program_student_id',
            'acsg.actual_get_score',
            'acsg.credit_score',
            'c.course_credits',
            'acsg.name',
            'acsg.data_origin',
            'mis.client_id',
            'mis.created_by'
        )
    );
    $result = $sql->get();
    return $result;
  }
}

