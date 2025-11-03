<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleRoomAllotedStudentModel extends Model
{
  protected $table = 'adm_tran_exam_schedule_room_alloted_student';
  protected $primaryKey = 'exam_schedule_room_alloted_student_id';
  protected $fillable = [
    'exam_schedule_room_allocation_id',
    'examination_schedule_application_id',
    'registration_no',
    'client_id',
    'created_by',
    'updated_by',
  ];
  
  public static function getPreAllocateStudents($examination_schedule_details_id,$from_roll_number, $total_students)
  {
    return DB::table('adm_tran_examination_schedule_details as esd')
              ->join('adm_tran_examination_schedule_application as esa', function($join) {
                  $join->on('esa.examination_schedule_id', '=', 'esd.examination_schedule_id')
                      ->where('esa.is_approved', '=', 'y')
                      ->where('esa.application_status', '=', 'c');
              })
              ->join('adm_tran_examination_schedule_applicnt_course as esac', function($join) {
                  $join->on('esac.examination_schedule_application_id', '=', 'esa.examination_schedule_application_id')
                      ->on('esac.mst_courses_id', '=', 'esd.mst_courses_id');
              })
              ->leftJoin('adm_tran_exam_schedule_room_allocation as esra', 'esra.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
              ->leftJoin('adm_tran_exam_schedule_room_alloted_student as esras', function($join) {
                $join->on('esra.exam_schedule_room_allocation_id', '=', 'esras.exam_schedule_room_allocation_id')
                      ->on('esa.examination_schedule_application_id', '=', 'esras.examination_schedule_application_id')
                      ->on('esa.registration_no', '=', 'esras.registration_no');
              })
              ->where('esd.examination_schedule_details_id', $examination_schedule_details_id)
              //between roll number range
              ->where('esa.registration_no', '>=', $from_roll_number)
              ->whereNull('esras.exam_schedule_room_alloted_student_id')
              ->orderBy('esa.registration_no', 'asc')
              ->select('esa.examination_schedule_application_id', 'esa.registration_no')
              ->get();
  }

  public static function allocateStudents($examination_schedule_details_id,$exam_schedule_room_allocation_id, $from_roll_number, $total_students, $client_id, $created_by)
  {
    DB::statement("INSERT INTO adm_tran_exam_schedule_room_alloted_student(
			exam_schedule_room_allocation_id,
			examination_schedule_application_id,
			registration_no,
			client_id,
			created_by
		)
    SELECT 
      $exam_schedule_room_allocation_id,
      esa.examination_schedule_application_id,
      esa.registration_no,
      $client_id,
      $created_by
    FROM
      adm_tran_examination_schedule_details as esd
      JOIN adm_tran_examination_schedule_application as esa 
        ON esa.examination_schedule_id = esd.examination_schedule_id
        AND esa.is_approved = 'y'
        AND esa.application_status = 'c'
      JOIN adm_tran_examination_schedule_applicnt_course as esac
        ON esac.examination_schedule_application_id = esa.examination_schedule_application_id
        AND esac.mst_courses_id = esd.mst_courses_id
      LEFT JOIN adm_tran_exam_schedule_room_allocation as esra
        ON esra.examination_schedule_details_id = esd.examination_schedule_details_id
      LEFT JOIN adm_tran_exam_schedule_room_alloted_student as esras
        ON esra.exam_schedule_room_allocation_id = esras.exam_schedule_room_allocation_id
        AND esa.examination_schedule_application_id = esras.examination_schedule_application_id
        AND esa.registration_no = esras.registration_no
      WHERE esd.examination_schedule_details_id = $examination_schedule_details_id
        AND esa.registration_no >= 'S$from_roll_number'
        AND esras.exam_schedule_room_alloted_student_id IS NULL
      GROUP BY esa.registration_no
      ORDER BY esa.registration_no ASC limit $total_students");
  }
}