<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;

use App\Course;
use App\ProgramModel;
use App\Terms;

class ReportsContoller extends Controller
{
    
    /**
     * Display Exam Report
     *
     * @return \Illuminate\Http\Response
     */
    public function exam_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      $this->data['exam_id'] = isset($request->exam_id) ? $request->exam_id : NULL;

      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();
      $chartData = array(
        'analysisChart' => array(
          'labels' => ['Correct 50%', 'Incorrect 10%', 'Not Attempted 40%'],
          'series' => [50, 10, 40],
          'correctValue' => 50
        ),
        'accuracyChart' => array(
          'series' => [78],
        ),
        'percentileChart' => array(
          'series' => [92],
        )
      );
      $this->data['chartData'] = json_encode($chartData);
      return view(view_student.'.reports.exam', $this->data);
    }

    public function course_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();

      $chartData = array(
        'lineChart' => array(
          'maxMark' => 400,
          'xLabels' => ['Exam 01', 'Exam 02', 'Exam 03', 'Quiz 01', 'Quiz 02', 'Exam 04', 'Exam 05'],
          'highestMarks' => ['285', '260', '270', '250', '290', '245', '156'],
          'myMarks' => ['85', '60', '240', '50', '90', '45', '56'],
        ),
        'analysisChart' => array(
          'labels' => ['Correct 50%', 'Incorrect 10%', 'Not Attempted 40%'],
          'series' => [50, 10, 40],
          'correctValue' => 50
        ),
        'accuracyChart' => array(
          'series' => [78],
        ),
        'percentileChart' => array(
          'series' => [92],
        )
      );
      $this->data['chartData'] = json_encode($chartData);
      return view(view_student.'.reports.course', $this->data);
    }

    public function exam_leaderboard_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();
      return view(view_student.'.reports.exam_leaderboard', $this->data);
    }

    public function term_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();

      return view(view_student.'.reports.term', $this->data);
    }

    public function attendance_report(Request $request)
    {
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      
      $this->data['programs'] = ProgramModel::getStudentPrograms();
      $this->data['terms'] = Terms::getStudentTerms();
      
      return view(view_student.'.reports.attendance', $this->data);
    }

}