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

use App\Models\StudentCertification;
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
    $courseStudent = CourseStudentModel::where('course_id', $id)->where('user_id', Auth::User()->id)->first();
    $this->data['certificate'] = null;

    if ($courseStudent) {
      $certificate = StudentCertification::where('course_student_id', $courseStudent->course_student_id)->where('is_publish', 'y')->first();
      if ($certificate) {
        $this->data['certificate'] = $certificate;
      }
    }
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

  public function fetch_student_progress_Back(Request $request){


    $quiz_weightage = 0; $quiz_actual_marks = 0; $quiz_full_marks = 0; $quiz_wed_marks = 0;
    $assesment_wedg = 0; $assesment_actual_mrks = 0; $assesment_full_mrks = 0; $assesment_wedg_mrks = 0;
    $exam_wedg = 0; $exam_actual_mrks = 0; $exam_full_mrks = 0; $exam_wedg_mrks = 0;

    $student_id = $request->student_id;
    $course_id = $request->course_id;

    $section_id = CourseStudentModel::where('course_id',$course_id)->where('user_id',$student_id)->first()->section_id;

    $result = array();
    //dd($course_id, $student_id, $section_id);

    $marking_scheme_value = ClientSettingsValueModel::where('client_id', Auth::User()->client_id)->value('marking_scheme_value');

    // $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$course_id.','.$student_id.','.$section_id.')');
    // //dd($grade_student_data);
    // if(isset($grade_student_data) && !empty($grade_student_data)){

    //   foreach($grade_student_data as $key => $val)
    //   {
    //     if($val->nevigate_type =='q')
    //     {

    //       $quiz_weightage =$val->weightage; //weightage
    //       $quiz_actual_marks =$quiz_actual_marks+($val->igd_get_score ? $val->igd_get_score : 0);
    //       $quiz_full_marks = $quiz_full_marks+$val->igd_total_marks; //full marks

    //       if($quiz_full_marks > 0){
    //         $quiz_wed_marks =$quiz_actual_marks*$quiz_weightage/$quiz_full_marks;
    //       }              

    //       $result['Quiz']['qw']=$quiz_weightage;
    //       $result['Quiz']['qaat']=$quiz_actual_marks;
    //       $result['Quiz']['qwdm']=$quiz_wed_marks;
    //       $result['Quiz']['qtm']=$quiz_full_marks;

    //     }

    //     if($val->nevigate_type =='a')
    //     {
    //         $assesment_wedg =$val->weightage; //weightage
    //         $assesment_actual_mrks =$assesment_actual_mrks+($val->igd_get_score ? $val->igd_get_score :0);   //total mask
    //         $assesment_full_mrks = $assesment_full_mrks+$val->igd_total_marks; //full marks
            
            
    //         if($assesment_full_mrks > 0){
    //           $assesment_wedg_mrks =$assesment_actual_mrks*$assesment_wedg/$assesment_full_mrks;
    //         }  

    //         $result['Assesment']['qw']=$assesment_wedg;
    //         $result['Assesment']['qaat']=$assesment_actual_mrks;
    //         $result['Assesment']['qwdm']=$assesment_wedg_mrks;
    //         $result['Assesment']['qtm']=$assesment_full_mrks;

    //     }

    //     if($val->nevigate_type =='e')
    //     {
    //         $exam_wedg =$val->weightage; //weightage
    //         $exam_actual_mrks =$exam_actual_mrks+($val->igd_get_score ? $val->igd_get_score :0);   //total mask
    //         $exam_full_mrks =$exam_full_mrks+$val->igd_total_marks; //full marks
            
            
    //         if($exam_full_mrks > 0){
    //           $exam_wedg_mrks =$exam_actual_mrks*$exam_wedg/$exam_full_mrks;
    //         } 

    //         $result['Exam']['qw']=$exam_wedg;
    //         $result['Exam']['qaat']=$exam_actual_mrks;
    //         $result['Exam']['qwdm']=$exam_wedg_mrks;
    //         $result['Exam']['qtm']=$exam_full_mrks;

    //     }
    //     if($val->nevigate_type =='c')
    //     {
    //       $custom_wedg=0;
    //       $custom_actual_mrks=0;
    //       $custom_full_mrks=0;
    //       $custom_wedg_marks = 0;
    //         $custom_wedg =$val->weightage; //weightage
    //         $custom_actual_mrks =$val->igd_get_score ? $val->igd_get_score :0;   //total mask
    //         $custom_full_mrks =$val->igd_total_marks; //full marks
            
            
    //         if($custom_full_mrks > 0){
    //           $custom_wedg_marks =$custom_actual_mrks*$custom_wedg/$custom_full_mrks;
    //         } 

    //         $result[$val->mc_hader_name]['qw']=$custom_wedg;
    //         $result[$val->mc_hader_name]['qaat']=$custom_actual_mrks;
    //         $result[$val->mc_hader_name]['qwdm']=$custom_wedg_marks;
    //         $result[$val->mc_hader_name]['qtm']=$custom_full_mrks;

    //     }

    //     if($val->nevigate_type =='gre')
    //     {
    //       $this->data['grade'] = $val->igd_get_score;
    //     }

    //   }

    // }
    $grade_student_data = CourseStudentModel::query()
      ->select([
          'adm_tran_course_student.course_student_id',
          'adm_tran_course_student.course_id',
          'adm_tran_course_student.user_id as student_id',
          'adm_tran_course_student.section_id',
          'courses.mst_courses_id',
          'adm_mst_courses.course_name',
          'adm_mst_gc_marking_scheme_header.name as marking_scheme_name',
          'adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id',
          'adm_tran_gc_marking_scheme.nevigate_type',
          'adm_tran_gc_marking_scheme.weightage',
          'adm_tran_gc_marking_scheme.custom_name',
          'adm_mst_ind_student_custom_marking_scheme_val.get_score'
      ])
      ->join('courses', 'courses.id', '=', 'adm_tran_course_student.course_id')
      ->join('adm_mst_courses', 'adm_mst_courses.mst_courses_id', '=', 'courses.mst_courses_id')
      ->join('adm_gc_marking_scheme_mst_course', 'adm_gc_marking_scheme_mst_course.mst_course_id', '=', 'adm_mst_courses.mst_courses_id')
      ->join('adm_mst_gc_marking_scheme_header', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id', '=', 'adm_gc_marking_scheme_mst_course.gc_marking_scheme_header_id')
      ->join('adm_tran_gc_marking_scheme', 'adm_tran_gc_marking_scheme.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
      ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val', function ($join) {
          $join->on('adm_mst_ind_student_custom_marking_scheme_val.tran_gc_marking_scheme_id', '=', 'adm_tran_gc_marking_scheme.tran_gc_marking_scheme_id')
              ->on('adm_mst_ind_student_custom_marking_scheme_val.student_id', '=', 'adm_tran_course_student.user_id')
              ->on('adm_mst_ind_student_custom_marking_scheme_val.course_id', '=', 'adm_tran_course_student.course_id')
              ->where('adm_mst_ind_student_custom_marking_scheme_val.is_show_for_student', '=', 'y');
      })
      ->where('adm_tran_course_student.course_id', $course_id)
      ->where('adm_tran_course_student.user_id', $student_id)
      ->get();

    $result = [];
    foreach ($grade_student_data as $row) {
        if (!empty($row->custom_name)) {
            $result[] = [
                'assessment_type' => $row->custom_name,
                'total_marks' => $row->weightage,
                'marks_obtained'  => $row->get_score ?? 'N/A',
            ];
        }

    }

      $this->data['grade_summary'] = $result;
      $this->data['grade_student_data'] = $grade_student_data;
      $this->data['marking_scheme_value'] = $marking_scheme_value;
      //dd($this->data['grade_student_data']);

    $formHtml = view(view_student.'.course.tabs.std_progress_ajax', $this->data)->render();
    return \Response::json(['html'=>$formHtml]);
  }

  public function fetch_student_progress(Request $request){

    $student_id = $request->student_id;
    $course_id = $request->course_id;

    $studentGrade = CourseStudentModel::from('adm_tran_course_student as cs')                        
    ->join('courses as c', 'c.id', 'cs.course_id')
    ->join('users as u', 'u.id', 'cs.user_id')    
    ->Join('adm_tran_program_student as ps', function($join) {
    $join->on('ps.user_id', 'cs.user_id')
    ->on('c.term_id', 'ps.term_id');
    })
    ->Join('adm_tran_course_student_grade as sg','sg.student_id','cs.user_id')

    ->where('cs.client_id', Auth::User()->client_id)
    ->where('sg.process_status','f')
    ->groupBy('cs.user_id')->select('sg.*','u.full_name','u.email');
    if($request->course_id){
      $studentGrade = $studentGrade->where('cs.course_id', $request->course_id);
    };
    if($request->student_id){
      $studentGrade = $studentGrade->where('sg.student_id', $request->student_id);
    };
    $studentGrade = $studentGrade->first();
    $this->data['studentGrade'] = $studentGrade;
    //dd($studentGrade);
    

    $formHtml = view(view_student.'.course.tabs.std_progress_ajax', $this->data)->render();
    return \Response::json(['html'=>$formHtml]);
  }
  
       
}
