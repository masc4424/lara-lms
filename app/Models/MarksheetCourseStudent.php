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
        'active_course_student_grade_id',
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
        'active_course_student_grade_id',
        'course_id',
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
        ->join('adm_tran_program_student AS ps', 'ps.program_student_id', '=', 'mis.program_student_id')
        ->join('adm_tran_active_course_student_grade AS acsg', 'acsg.student_id', '=', 'ps.user_id')
        ->join('courses AS c', function ($join) {
            $join->on('c.mst_courses_id', '=', 'acsg.mst_course_id')
                  ->on('ps.term_id', '=', 'c.term_id');
        })
        ->join('adm_mst_result_formate_marks_divition as fmd', function ($join){ 
          
          $join->on('fmd.course_id','c.id')
           ->on('fmd.name', '=', 'acsg.name')
           ->on('ps.term_id', '=', 'c.term_id');
        })
        ->leftJoin('adm_tran_marksheet_course_student AS mcs', function ($join) {
            $join->on('mcs.course_id', '=', 'c.id')
                  ->on('mcs.program_student_id', '=', 'ps.program_student_id');
        })
        ->where('mis.marksheet_header_id', $marksheetHeaderId)
        ->whereNull('mcs.marksheet_course_student_id')
        ->select(
            'acsg.active_course_student_grade_id',
            'c.id',
            'ps.program_student_id',
            'acsg.actual_get_score',
            'fmd.credit',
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

