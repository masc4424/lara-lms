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
            // if(isset($request->examination_id) && !empty($request->examination_id)) {
            //     $search_param['examination_id'] = $request->examination_id;
            // } 
            // if(isset($request->exam_type) && !empty($request->exam_type)) {
            //     $search_param['exam_type'] = $request->exam_type;
            // } 
            // if(isset($request->exam_status) && !empty($request->exam_status)) {
            //     $search_param['exam_status'] = $request->exam_status;
            // }        
            $student_exams = StudentExaminationModel::get_student_examination_for_task($student_id,$search_param);
            
            //dd($student_exams);

   /*   $sql  = "


        SELECT
      ec.examination_configuration_id,
      adm_tran_examination.examination_id,
      `adm_tran_examination`.`name`,

      `adm_tran_examination`.`exam_type`,
      `adm_tran_examination`.`start_time`,
      adm_tran_examination.start_time AS schedule,
      CASE 
      when t_s_status._status='n' THEN 'n'
      when t_s_status._status='c' THEN 'c'
      ELSE 'p' END AS is_active,
      SUM(ec.total_marks) AS marks,
      SUM(ec.duration) AS duration
      FROM
          `adm_tran_examination`
      JOIN adm_mst_examination_configuration AS ec
      ON
          ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
      JOIN adm_mst_examination_configuration_details AS ecd
      ON
          ecd.examination_configuration_id = ec.examination_configuration_id
      JOIN adm_tran_assign_exam_teacher AS et
      ON
          et.examination_id = adm_tran_examination.examination_id 
           AND et.student_id = ".Auth::User()->id."
      JOIN(SELECT
              tc_al.examination_id,
              GROUP_CONCAT(
                  DISTINCT `paper_checking_status` SEPARATOR ', '
              ) AS _status
      FROM
          `adm_tran_assign_exam_teacher_student` AS tc_al
      GROUP BY
          tc_al.examination_id
          ) AS t_s_status
      ON
          t_s_status.examination_id = adm_tran_examination.examination_id";
                
      $sql .= " WHERE DATE(adm_tran_examination.start_time) = CURDATE()";
      if($request->exam_name)
      {
        $examName = $request->exam_name;
        $sql .= " WHERE adm_tran_examination.name LIKE '%$examName%' AND adm_tran_examination.name IS NOT NULL";
      }

      $sql .= " GROUP BY adm_tran_examination.examination_id";

$examinations = DB::select($sql);
  */
    return DataTables::of($student_exams)
      ->addIndexColumn()

        ->addColumn('end_date', function($row){

          

                    if($row->exam_type == 'e'){
                        $btn = date("d/m/Y",strtotime($row->end_at));
                    } else if($row->exam_type == 'q'){
                       $btn = date("d/m/Y",strtotime($row->end_date));
                    } else if($row->exam_type == 'a'){
                        $btn = date("d/m/Y",strtotime($row->end_date));
                    }
     

        return $btn;
      })

      ->addColumn('action', function($row){
        $exam_type = '';
                    if($row->exam_type == 'e'){
                        $exam_type = 'Examination';
                    } else if($row->exam_type == 'q'){
                        $exam_type = 'Quiz';
                    } else if($row->exam_type == 'a'){
                        $exam_type = 'Assignment';
                    }
        
        $action = 'N/A';
                    if($row->exam_scheduled_status == 'yet_to_start'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start '.$exam_type.'</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'resume_exam'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Resume '.$exam_type.'</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'expired'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-danger waves-effect waves-light btn-sm">Expired</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'upcoming'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-info waves-effect waves-light btn-sm">Upcoming</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'completed'){
                        if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                            if($row->exam_review_by_student=='y')
                            {

                                $action = '<div class="text-right mt-0 d-flex gap-2">
                                <a href="'.route("myexams.result", $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                                <a id="view-exam-paper" href="'.route('myexams.view_exam_paper', $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="View Exam Paper">View '.$exam_type.' Paper</a>
                            </div>';

                            }
                            else
                            {

                                $action = '<div class="text-right mt-0 ">
                                <a href="'.route("myexams.result",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                            </div>';

                            }
                            
                        } else {
                            $action = '<div class="text-right mt-0 ">
                                <button type="button" class="btn btn-warning waves-effect waves-light btn-sm">Not yet published</button>
                            </div>';
                        }
                    } else {
                            $action = '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start '.$exam_type.'</button></div></form>';
                    }

                    return $action;
          
          return $btn;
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