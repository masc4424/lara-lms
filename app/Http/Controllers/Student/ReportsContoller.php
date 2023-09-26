<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Auth;

use App\Course;

class ReportsContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function exam_report()
    {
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
      $courses = Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
                        ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                        ->leftJoin('users as u','cu.user_id','u.id')
                        ->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                        ->groupBy('courses.id')
                        ->where('courses.client_id', '=' , Auth::User()->client_id)
                        ->where('cs.user_id', '=' , Auth::User()->id);
      $this->data['courses'] = $courses->get();
      if(!empty($request->id)) {
        $courseId = (int)$request->id;
      } else {
        if($courses->count()>0) {
          $courseId = $courses->first()->id;
        } else {
          $courseId = NULL;
        }
      }
      $this->data['course_id'] = $courseId;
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

}