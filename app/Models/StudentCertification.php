<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class StudentCertification extends Model
{
  protected $table = 'adm_mst_ind_student_certification';
  protected $primaryKey = 'ind_student_certification_id';

  protected $fillable = [
    'program_student_id',
    'course_user_id',
    'is_publish',
    'publish_date',
    'client_id',
    'is_active',
    'created_by',
    'updated_by',
  ];

  public static function getProgramsData()
  {
    $programs = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'isc.program_student_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
      ->select(
          'up.university_program_id as program_id',
          DB::raw("CONCAT(up.name, ' (', up.code, ')') AS program_name"),
          DB::raw('COUNT(ps.program_student_id) as number_of_students'),
          'isc.is_publish'
      )
      ->whereNotNull('isc.program_student_id')
      ->whereNull('isc.course_student_id')
      ->groupBy('up.university_program_id', 'up.name', 'isc.is_publish')
      ->orderBy('up.name')
      ->get();

    $result = $programs->map(function ($program) {
      return [
        'details' => [
          'program_id'       => $program->program_id,
          'name'             => $program->program_name,
          'is_publish'       => $program->is_publish,
          'number_students'  => $program->number_of_students,
        ],
        'meta' => [
          'status_text' => $program->is_publish === 'y' ? 'Published' : 'Unpublished',
          'label'       => strtoupper(substr($program->program_name, 0, 3)),
        ],
      ];
    });

    return $result;
  }

  public static function getCoursesData()
  {
    $courses = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
      ->join('courses as c', 'c.id', '=', 'cs.course_id')
      ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
      ->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'mc.result_formate_header_id')
      ->select(
          'c.id as course_id',
          DB::raw("CONCAT(c.title, ' (', c.course_code, ')') as course_title"),
          DB::raw('COUNT(isc.course_student_id) as number_of_students'),
          DB::raw("MIN(isc.is_publish) as is_publish"),
          'rfh.name as result_formate_name',
          'rfh.result_formate_header_id'
      )
      ->whereNull('isc.program_student_id')
      ->whereNotNull('isc.course_student_id')
      ->groupBy('c.id', 'c.title', 'rfh.name', 'rfh.result_formate_header_id')
      ->orderBy('c.title')
      ->get();

    $result = $courses->map(function ($course) {
      return [
        'details' => [
            'course_id'        => $course->course_id,
            'title'            => $course->course_title,
            'is_publish'       => $course->is_publish,
            'number_students'  => $course->number_of_students,
            'result_formate'   => $course->result_formate_name,
            'result_formate_id'=> $course->result_formate_header_id,
        ],
        'status' => [
          'status_text' => $course->is_publish === 'y' ? 'Published' : 'Unpublished',
          'label'       => strtoupper(substr($course->course_title, 0, 3)),
        ],
      ];
    });

    return $result;
  }

}
