<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use App\CourseStudentModel;
use App\ClientSettingsValueModel;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;

use App\CoursePageModel;
use App\Course;
use App\Terms;


class CourseProgressController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request, $id)
  {

    $this->data['row'] = Course::find($id);
    $this->data['student_id'] = Auth::user()->id;
    $this->data['cid'] = $id;
    $this->data['title'] = __('adminstaticword.Progress');
    $this->data['custom_js'] = 'progress.js';
    $this->data['tab_content'] = view(view_student.'.course.tabs.progress', $this->data)->render();
    return view(view_student.'.course.form', $this->data);
  }

  public function view_question(Request $request, $id)
  {
    $formHtml = view(view_student.'.course.tabs.view_question')->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('student.course.view_question', ['id', $id])]);
  }

  public function fetch_student_progress(Request $request){


    $quiz_weightage = 0; $quiz_actual_marks = 0; $quiz_full_marks = 0; $quiz_wed_marks = 0;
    $assesment_wedg = 0; $assesment_actual_mrks = 0; $assesment_full_mrks = 0; $assesment_wedg_mrks = 0;
    $exam_wedg = 0; $exam_actual_mrks = 0; $exam_full_mrks = 0; $exam_wedg_mrks = 0;

    $student_id = $request->student_id;
    $course_id = $request->course_id;

    $section_id = CourseStudentModel::where('course_id',$course_id)->where('user_id',$student_id)->first()->section_id;

    $result = array();
    //dd($course_id, $student_id, $section_id);

    $marking_scheme_value = ClientSettingsValueModel::where('client_id', Auth::User()->client_id)->value('marking_scheme_value');

    $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$course_id.','.$student_id.','.$section_id.')');
    //dd($grade_student_data);
    if(isset($grade_student_data) && !empty($grade_student_data)){

      foreach($grade_student_data as $key => $val)
      {
        if($val->nevigate_type =='q')
        {

          $quiz_weightage =$val->weightage; //weightage
          $quiz_actual_marks =$quiz_actual_marks+($val->igd_get_score ? $val->igd_get_score : 0);
          $quiz_full_marks = $quiz_full_marks+$val->igd_total_marks; //full marks

          if($quiz_full_marks > 0){
            $quiz_wed_marks =$quiz_actual_marks*$quiz_weightage/$quiz_full_marks;
          }              

          $result['Quiz']['qw']=$quiz_weightage;
          $result['Quiz']['qaat']=$quiz_actual_marks;
          $result['Quiz']['qwdm']=$quiz_wed_marks;
          $result['Quiz']['qtm']=$quiz_full_marks;

        }

        if($val->nevigate_type =='a')
        {
            $assesment_wedg =$val->weightage; //weightage
            $assesment_actual_mrks =$assesment_actual_mrks+($val->igd_get_score ? $val->igd_get_score :0);   //total mask
            $assesment_full_mrks = $assesment_full_mrks+$val->igd_total_marks; //full marks
            
            
            if($assesment_full_mrks > 0){
              $assesment_wedg_mrks =$assesment_actual_mrks*$assesment_wedg/$assesment_full_mrks;
            }  

            $result['Assesment']['qw']=$assesment_wedg;
            $result['Assesment']['qaat']=$assesment_actual_mrks;
            $result['Assesment']['qwdm']=$assesment_wedg_mrks;
            $result['Assesment']['qtm']=$assesment_full_mrks;

        }

        if($val->nevigate_type =='e')
        {
            $exam_wedg =$val->weightage; //weightage
            $exam_actual_mrks =$exam_actual_mrks+($val->igd_get_score ? $val->igd_get_score :0);   //total mask
            $exam_full_mrks =$exam_full_mrks+$val->igd_total_marks; //full marks
            
            
            if($exam_full_mrks > 0){
              $exam_wedg_mrks =$exam_actual_mrks*$exam_wedg/$exam_full_mrks;
            } 

            $result['Exam']['qw']=$exam_wedg;
            $result['Exam']['qaat']=$exam_actual_mrks;
            $result['Exam']['qwdm']=$exam_wedg_mrks;
            $result['Exam']['qtm']=$exam_full_mrks;

        }
        if($val->nevigate_type =='c')
        {
          $custom_wedg=0;
          $custom_actual_mrks=0;
          $custom_full_mrks=0;
          $custom_wedg_marks = 0;
            $custom_wedg =$val->weightage; //weightage
            $custom_actual_mrks =$val->igd_get_score ? $val->igd_get_score :0;   //total mask
            $custom_full_mrks =$val->igd_total_marks; //full marks
            
            
            if($custom_full_mrks > 0){
              $custom_wedg_marks =$custom_actual_mrks*$custom_wedg/$custom_full_mrks;
            } 

            $result[$val->mc_hader_name]['qw']=$custom_wedg;
            $result[$val->mc_hader_name]['qaat']=$custom_actual_mrks;
            $result[$val->mc_hader_name]['qwdm']=$custom_wedg_marks;
            $result[$val->mc_hader_name]['qtm']=$custom_full_mrks;

        }

        if($val->nevigate_type =='gre')
        {
          $this->data['grade'] = $val->igd_get_score;
        }

      }

    }

      $this->data['grade_summary'] = $result;
      $this->data['grade_student_data'] = $grade_student_data;
      $this->data['marking_scheme_value'] = $marking_scheme_value;
      //dd($this->data['grade_student_data']);

    $formHtml = view(view_student.'.course.tabs.std_progress_ajax', $this->data)->render();
    return \Response::json(['html'=>$formHtml]);
  }
  
       
}
