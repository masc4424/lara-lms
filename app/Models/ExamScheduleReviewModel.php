<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleReviewModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_review';

  protected $primaryKey = 'examination_schedule_review_id';
  protected $fillable = [
        'examination_schedule_id',
        'start_date',
        'end_date',
        'application_end_date',
        'publish_date',
        'degree_type_id',
        'schedule_review_dec',
        'schedule_review_pdf',
        'academic_struct_id',
        'is_result_process',
        'ready_for_result_process',
        'result_process_status',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

  public static function getReviewScheduleList(){
    $result = ExamScheduleReviewModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get(['examination_schedule_review_id']);
    return $result;
  }


  public static function getReviewSheduleDetailsList($schedule_id, $course_id = null)
  {


      $result = ExamScheduleReviewModel::select(
        DB::raw("CONCAT(adm_mst_courses.title, ' (', adm_mst_courses.course_code, ')') as title"),
        DB::raw("CONCAT(adm_mst_courses.course_name, ' (', adm_mst_courses.course_code, ')') as course_name"),
        'adm_mst_courses.mst_courses_id as course_id',
        'adm_mst_university_program.university_program_id as u_program_id',
        DB::raw("CONCAT(adm_mst_university_program.name, ' (', adm_mst_university_program.code, ')') as program_name"),
        'adm_tran_academic_struct.academic_struct_id as dept_id',
        'adm_tran_academic_struct.name as dept_name',
        'adm_mst_program.program_id as semester_id',
        'adm_mst_program.name as semester',
        'adm_tran_examination_schedule_review.*'
    )
    ->join('adm_tran_examination_schedule_details_review', 'adm_tran_examination_schedule_details_review.examination_schedule_review_id', '=', 'adm_tran_examination_schedule_review.examination_schedule_review_id')
    ->join('adm_mst_courses', 'adm_mst_courses.mst_courses_id', '=', 'adm_tran_examination_schedule_details_review.mst_courses_id')
    
    ->join('adm_mst_university_program_course', 'adm_mst_university_program_course.mst_courses_id', '=', 'adm_mst_courses.mst_courses_id')
    ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','adm_mst_university_program_course.university_program_course_id')
    ->join('adm_mst_university_program', 'adm_mst_university_program.university_program_id', '=', 'adm_mst_university_program_course.university_program_id')

    ->join('adm_mst_program', 'adm_mst_program.program_id','upcs.program_id')

    ->join('adm_tran_academic_struct', 'adm_tran_academic_struct.academic_struct_id', '=', 'adm_mst_university_program.academic_struct_id')
    ->where('adm_tran_examination_schedule_review.examination_schedule_review_id', $schedule_id)
    ->get();

    return $result;
  }

  public static function getReviewScheduleDetailsHierarchy($array)
  {
    // GLOBAL COUNT of every course_id across ENTIRE dataset
    $globalCourseCount = $array->groupBy('course_id')->map->count();

    // BUILD HIERARCHY
    return $array->groupBy('dept_name')->map(function ($schedule) use ($globalCourseCount) {
        $first = $schedule->first();
        return [
          'department_id'   => $first->dept_id,
          'department_name' => $first->dept_name,
          'program_list' => $schedule->groupBy('program_name')->map(function ($program) use ($globalCourseCount) {
            $firstProgram = $program->first();
            return [
              'program_id'      => $firstProgram->u_program_id,
              'program_name'    => $firstProgram->program_name,
              'semester_list' => $program->groupBy('semester')->map(function ($semester) use ($globalCourseCount) {
                $firstSemester = $semester->first();
                $sem_courses  = $semester->pluck('course_id');
                // SEMESTER-WISE duplicate count (global duplicates)
                // Count courses that appear MORE THAN ONCE in entire dataset
                $semester_duplicate_count = $sem_courses->sum(function ($cid) use ($globalCourseCount) {
                  return $globalCourseCount[$cid] > 1 ? 1 : 0;
                });
                return [
                  'semester_id'   => $firstSemester->semester_id,
                  'semester_name' => $firstSemester->semester,
                  // 1) Semester-level duplicate count
                  'semester_duplicate_count' => $semester_duplicate_count,
                  // 2) Course-level duplicate count
                  'course_list' => $semester->map(function ($course) use ($globalCourseCount) {
                    return [
                      'course_id'   => $course->course_id,
                      'course_name' => $course->course_name,
                      // GLOBAL duplicate count for this course
                      // (Occurs outside this specific semester)
                      'course_duplicate_count' => max(0, $globalCourseCount[$course->course_id] - 1),
                    ];
                  })->values(),
                ];
              })->values()
            ];
          })->values()
        ];

    });
  }


  // public static function getReviewExamSheduleResultProcessStudent($schedule_id,$exam_schedule_student_id=null)
  // {
  //   $resultMarks = DB::table('adm_tran_examination_schedule_details_total_result_marks as esdtrm')
  //   ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esdtrm.examination_schedule_details_id')
  //   ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
  //   ->join('adm_tran_exam_schedule_student as ess','ess.registration_no','esdtrm.registration_no')
  //   ->where('es.examination_schedule_id', $schedule_id);



  //   if($exam_schedule_student_id)
  //   {
  //     $resultMarks = $resultMarks->where('ess.exam_schedule_student_id',$exam_schedule_student_id); 
  //   }

  //   $resultMarks= $resultMarks->groupBy('esdtrm.registration_no')
  //   ->select('esdtrm.*','ess.full_name','ess.father_name')
  //   ->get();

  //   return $resultMarks;

  // }


}