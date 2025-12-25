<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\User;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;

use App\ExaminationModel;
use App\QuestionModel;
use App\AssignExamTeacherStudentModel;
use App\AssignExamTeacherStudentMarksModel;
use App\StudentExaminationModel;



class MytaskController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

  public function index(Request $request)
  {
    // if(!permissionCheck(['exam_management','All Permission'])){
    //   return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    // }
    if ($request->ajax()) {

            $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
            $current_datetime = strtotime(date('Y-m-d H:i:s')); $search_param = array();
        
            $student_exams = StudentExaminationModel::get_student_examination_for_task($student_id,$search_param);
        return DataTables::of($student_exams)
                            ->addIndexColumn()
                            ->addColumn('end_date', function($row){
                              if($row->exam_type == 'e'){
                                  $btn = date("d/m/Y",strtotime($row->end_time));
                              } else if($row->exam_type == 'q'){
                                 $btn = date("d/m/Y",strtotime($row->end_time));
                              } else if($row->exam_type == 'a'){
                                  $btn = date("d/m/Y",strtotime($row->end_time));
                              }
                            return $btn;
                          })
                          ->addColumn('action', function($row){

                            $action = 
                            // <div class="d-inline-block">
                        // <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        // <div class="dropdown-menu dropdown-menu-end m-0">';
                              $exam_type = '';
                              if($row->exam_type == 'e'){
                                  $exam_type = 'Examination';
                              } else if($row->exam_type == 'q'){
                                  $exam_type = 'Quiz';
                              } else if($row->exam_type == 'a'){
                                  $exam_type = 'Assignment';
                              }
        
                              //$action = 'N/A';
                              if($row->exam_scheduled_status == 'yet_to_start')
                              {
                                  $action .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary btn-sm">Start '.$exam_type.'</button></div></form>';
                              }
                              else if($row->exam_scheduled_status == 'resume_exam')
                              {
                                  $action .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary btn-sm">Resume '.$exam_type.'</button></div></form>';
                              }
                              else if($row->exam_scheduled_status == 'expired')
                              {
                                $action .= '<button type="button" class="btn btn-secondary btn-sm" disabled>Start Exam</button>';
                                // $action .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#">'.csrf_field().'<div class="text-right mt-0"><span class="dropdown-item text-black disabled">Expired</span></div></form>';
                              }
                              else if($row->exam_scheduled_status == 'upcoming')
                              {
                                $action .= '<button type="button" class="btn btn-secondary btn-sm" disabled>Start Exam</button>';
                                //   $action .= '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><span  name="processed_examination" class="dropdown-item text-black disabled">Upcoming</span></div></form>';
                              }
                              else if ($row->exam_scheduled_status == 'completed') {
                                if ($row->result_publish_type == 'i' || $row->result_process_status == 'c') {
                                    if ($row->exam_type == 'a') {
                                        if ($row->exam_review_by_student == 'y') {
                                            $action = '<div class="text-right mt-0 d-flex gap-2">
                                                <a href="' . route("myassignment.result", $row->assign_exam_student_id) . '" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result">
                                                    <i class="fa fa-id-card-o"></i> Show Result
                                                </a>
                                                <a id="view-exam-paper" href="' . route('myexams.view_exam_paper', $row->assign_exam_student_id) . '" class="btn btn-primary waves-effect waves-light btn-sm" title="View Assignment Paper">
                                                    View Assignment Paper
                                                </a>
                                            </div>';
                                        } else {
                                            $action = '<div class="text-right mt-0">
                                                <a href="' . route("myassignment.result", $row->assign_exam_student_id) . '" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result">
                                                    <i class="fa fa-id-card-o"></i> Show Result
                                                </a>
                                            </div>';
                                        }
                                    } else {
                                        if ($row->exam_review_by_student == 'y') {
                                            $action = '<div class="text-right mt-0 gap-2">
                                                <a href="' . route("myexams.result", $row->assign_exam_student_id) . '" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result">
                                                    <i class="fa fa-id-card-o"></i> Show Result
                                                </a>
                                                <a id="view-exam-paper" href="' . route('myexams.view_exam_paper', $row->assign_exam_student_id) . '" class="btn btn-info waves-effect waves-light btn-sm" title="View Exam Paper">
                                                    View ' . $exam_type . ' Paper
                                                </a>
                                            </div>';
                                        } else {
                                            $action = '<div class="text-right mt-0">
                                                <a href="' . route("myexams.result", $row->assign_exam_student_id) . '" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result">
                                                    <i class="fa fa-id-card-o"></i> Show Result
                                                </a>
                                            </div>';
                                        }
                                    }
                                } else {
                                    $action = '<div class="text-right mt-0">
                                        <button type="button" class="btn btn-secondary waves-effect waves-light btn-sm">Not yet published</button>
                                    </div>';
                                }
                              }
                            
                              else
                              {
                                      $action .= '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary btn-sm">Start '.$exam_type.'</button></div></form>';
                              }

                              $action.=    '</div>';
                    //   </div>';

                    return $action;
          
          //return $btn;
      })

      // ->addColumn('status', function($row){

      //    $btn = ' <a class="badge  bg-label-success" href="#">Done</a>';
      //    //$btn = ' <a class="badge  bg-label-danger" href="#">Not done</a>';
          
      //     return $btn;
      // })

      ->addColumn('exam_type', function($row){
        $exam_type = 'N/A';
                    if($row->exam_type == 'e'){
                        $exam_type = 'Examination';
                    } else if($row->exam_type == 'q'){
                        $exam_type = 'Quiz';
                    } else if($row->exam_type == 'a'){
                        $exam_type = 'Assignment';
                    }
                    

                    return $exam_type;
      })
      ->addColumn('start_time', function($row){

          $btn = date("d/m/Y",strtotime($row->start_time));
     

        return $btn;
      })

       ->rawColumns(['duration','marks','action','exam_type','end_date','status'])
      ->make(true);
    } 
    else 
    {

      $this->data['courses'] = Course::all();
      return view(view_student.'.mytask.index',$this->data);
    }  
  }


}