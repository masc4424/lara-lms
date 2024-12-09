<?php

namespace App\Http\Controllers\Teacher;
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



      $sql  = "


        SELECT
      ec.examination_configuration_id,
      ec.end_date,
      adm_tran_examination.examination_id,
      `adm_tran_examination`.`name`,

      `adm_tran_examination`.`exam_type`,
      `adm_tran_examination`.`end_at`,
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
           AND et.teacher_id = ".Auth::User()->id."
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
          
        $sql .= " WHERE `adm_tran_examination`.`is_active` = 'y'";      
     // $sql .= " WHERE DATE(adm_tran_examination.start_time) <= CURDATE()";
      if($request->exam_name)
      {
        $examName = $request->exam_name;
        $sql .= " AND adm_tran_examination.name LIKE '%".$examName."%' AND adm_tran_examination.name IS NOT NULL";
      }

      $sql .= " GROUP BY adm_tran_examination.examination_id";

$examinations = DB::select($sql);

    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        $currentDateTime = new \DateTime();
        
        if($row->is_active == 'n')
        {
          if(($row->exam_type == 'a') || ($row->exam_type == 'q'))
          {
            // $targetDateTime = new \DateTime($row->end_date);
            // if ($currentDateTime < $targetDateTime) {
            // $btn = ' <a href="#"><button type="button" class="badge btn btn-label-secondary waves-effect waves-light">Check Paper</button></a>';
            // }
            // else
            // {
              $btn = '<a href="'.route("teacher.examination.student_summary_from_mytask",$row->examination_id).'"><button type="button" class="badge btn btn-warning waves-effect waves-light">Check Paper</button></a>';
            //}
          }
          else
          {
            $btn = ' <a href="'.route("teacher.examination.student_summary_from_mytask",$row->examination_id).'"><button type="button" class="badge btn btn-warning waves-effect waves-light">Check Paper</button></a>';
          }

        }
        elseif($row->is_active == 'p')
        {


          $btn = ' <a href="'.route("teacher.examination.student_summary_from_mytask",$row->examination_id).'">

          <button type="button" class="badge btn btn-primary  waves-effect waves-light">Check Now</button>

          </a>';


        }
        else
        {

          $btn = ' <a href="'.route("teacher.examination.student_summary_from_mytask",$row->examination_id).'">

          <button type="button" class="badge btn btn-info waves-effect waves-light">View Result</button>

          </a>';
        }


      /*   $btn = ' <a class="btn btn-primary waves-effect waves-light form-open" href="#">

          Mark Now

          </a>'; */
          
          return $btn;
      })

      // ->addColumn('status', function($row){

      //    $btn = ' <a class="badge  bg-label-success" href="#">Done</a>';
      //    //$btn = ' <a class="badge  bg-label-danger" href="#">Not done</a>';
          
      //     return $btn;
      // })

      ->addColumn('exam_type', function($row){
        if($row->exam_type == 'e')
        {
          $btn = 'Exam';
        }
        elseif($row->exam_type == 'q')
        {
          $btn = 'Quiz';
        }
        elseif($row->exam_type == 'a')
        {
          $btn = 'Assignment';
        }

        return $btn;
      })
      ->addColumn('end_date', function($row){
          if($row->exam_type == 'e')
          {
            $btn = date("d/m/Y",strtotime($row->end_at));
          }
          elseif($row->exam_type == 'q')
          {
            $btn = date("d/m/Y",strtotime($row->end_date));
          }
          elseif($row->exam_type == 'a')
          {
            $btn = date("d/m/Y",strtotime($row->end_date));
          }

        return $btn;
      })

       ->rawColumns(['duration','marks','action','exam_type','end_date','status'])
      ->make(true);
    } 
    else 
    {

      $this->data['courses'] = Course::all();
      return view(view_teacher.'.mytask.index',$this->data);
    }  
  }


}