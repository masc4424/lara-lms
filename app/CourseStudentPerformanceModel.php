<?php

namespace App;

use Auth;
use DB;

use Illuminate\Database\Eloquent\Model;

class CourseStudentPerformanceModel extends Model
{
    protected $table = 'adm_tran_course_student_performance';
    protected $primaryKey = 'course_student_performance_id';

    public Static function addCourseContentPerformanceData($course_id, $course_structure_content_session_id)
    {
        $course_student = DB::table('adm_tran_course_student')
                            ->where('course_id', $course_id)
                            ->where('user_id', Auth::User()->id);
        if($course_student->count()>0) {
            $course_student_row = $course_student->first('section_id');
            $course_performance = CourseStudentPerformanceModel::where('course_structure_content_session_id', $course_structure_content_session_id)
                                            ->where('course_id', $course_id)
                                            ->where('student_id', Auth::User()->id);
            if(!$course_performance->exists()) {
                $input_data = array(
                    'course_structure_content_session_id' => $course_structure_content_session_id,
                    'course_id' => $course_id,
                    'section_id' => $course_student_row->section_id,
                    'student_id' => Auth::User()->id,
                    'performance_percentage' => 100,
                    'created_by' => Auth::User()->id
                );
                CourseStudentPerformanceModel::insert($input_data);
            } else {
                $input_data = array(
                    'updated_by' => Auth::User()->id
                );
                $course_performance->update($input_data);
            }
        }
    }
}
