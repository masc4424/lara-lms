<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\common\Utils;

use DataTables;
use Validator;
use DB;
use Auth;
use Redirect;
use Session;

class AssignmentExamController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request)
  {
    if ($request->ajax()) {
      $results = DB::table('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          e.start_time,
          e.end_at,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam,
          SUM(IF(q.question_type_id = 6, 1, 0)) AS des_question
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
          $join->on('aes1.examination_id', '=', 'e.examination_id')
              ->whereNotNull('aes1.start_time');
      })
      ->leftJoin('adm_tran_question as q', function ($join) {
          $join->on('q.question_id', '=', 'eq.question_id')
              ->where('q.question_type_id', '=', 6);
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->groupBy('e.examination_id');

      $examinations = DB::table(DB::raw("({$results->toSql()}) as t1"))
      ->mergeBindings($results) // Ensures bindings are carried over
      ->leftJoin('adm_tran_assign_exam_teacher_student as aets', 'aets.examination_id', '=', 't1.examination_id')
      ->selectRaw('
          t1.*,
          SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish
      ')
      ->groupBy('t1.examination_id')
      ->get();
      return DataTables::of($examinations)
              ->addIndexColumn()
              ->addColumn('examination_name', function($row){
                return '<div class="d-flex flex-column">
                          <span class="fw-medium">'.$row->name.'</span>
                          <small class="text-muted">'.$row->title.'</small>
                        </div>';
              })
              ->addColumn('schedule_exam', function($row){
                $btn = '<a class="btn btn-secondary btn-sm" href="javascript:void(0)">'. __('adminstaticword.Schedule').' '.__('adminstaticword.Now').'</a>';
                if($row->total_student) {
                  $btn = (($row->start_time && $row->end_at) ? '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>' : '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="'.$row->examination_id.'" data-action="'.route('course_contain_exam_setup.schedule_exam').'" data-title="'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'">'. __('adminstaticword.Schedule') .' '. __('adminstaticword.Now') .'</a>');
                }
                return $btn;
              })
              ->addColumn('result_status', function($row){
                if($row->result_process_status == 'c') {
                  return '<span class="badge bg-label-success">Published</span>';
                }
                else if($row->result_process_status == 'p') {
                  return '<span class="badge bg-label-warning">In Progress</span>';
                }
                else {
                  return '<span class="badge bg-label-danger">Unpublished</span>';
                }
              })
              ->addColumn('action', function($row){
              	$btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="'.route('teacher.assignments.student_summary', $row->examination_id).'" class="dropdown-item">View Submissions</a>';
                                if ($row->result_process_status != 'c' && 
                                  now() > $row->end_at && 
                                  $row->total_student_give_exam > 0 && 
                                  $row->total_student_result_publish == $row->total_student_give_exam) {
                                  
                                  $btn .= '<div class="dropdown-divider"></div>
                                          <a href="javascript:void(0);" class="dropdown-item publish-result" 
                                              data-action="'.route('teacher.assignments.publish_result').'" 
                                              data-exam-id="'.$row->examination_id.'" 
                                              data-total-student-give-exam="'.$row->total_student_give_exam.'" 
                                              data-total-student-result-publish="'.$row->total_student_result_publish.'">
                                              Publish Result
                                          </a>';
                                }
                    $btn .= '</div>
                          </div>';
                return $btn;
              })
              ->rawColumns(['examination_name','schedule_exam','result_status','action'])
              ->make(true);
    } else {
      $this->data = [];
      return view(theme_teacher.'.assignments.index', $this->data);
    }
  }

  public function studentSummary(Request $request,$id)
  {
    if ($request->ajax()) {
      try
      {
        sleep(1);
        $examinations = DB::select("
        SELECT 
        t1.*,
        CONCAT(SUM(rd.weightage),'/',t1.total_marks) as marks
        FROM 
        (
          SELECT
        tc_al.assign_exam_teacher_student_id
        ,tc_al.assign_exam_student_id
        ,CONCAT(u.fname,' ',if(u.mname,CONCAT(u.mname,' '),''),u.lname) as name
          ,u.email
          ,tc_al.paper_checking_status as is_active
          ,'-' as ranking
          ,t_s_status.marks as total_marks
          ,aes.end_at    
      FROM
          adm_tran_assign_exam_teacher_student AS tc_al
          JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = tc_al.assign_exam_student_id
          JOIN users as u on u.id = aes.student_id
      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              adm_tran_examination.start_time AS SCHEDULE,
              ec.total_marks AS marks,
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
              et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id." 
          GROUP BY
              adm_tran_examination.examination_id
          HAVING
              adm_tran_examination.examination_id = ".$id." 
      ) AS t_s_status
      ON
          t_s_status.examination_id = tc_al.examination_id
      WHERE
          tc_al.examination_id = ".$id.") as t1 
        LEFT JOIN adm_tran_result_details as rd ON rd.assign_exam_student_id = t1.assign_exam_student_id
        GROUP BY t1.assign_exam_student_id
        ORDER BY t1.is_active DESC
      ;"         
    );
    return DataTables::of($examinations)
      ->addIndexColumn()
      ->addColumn('name', function($row) {
        return '<div class="d-flex flex-column">
                  <span class="emp_name text-truncate">'.$row->name.'</span>
                  <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                </div>';
      })
      ->addColumn('is_active', function($row){
        if($row->is_active == 'n')
        {
          if($row->end_at)
          {
            $btn = '<span class="badge bg-label-warning">Unmarked</span>';
          }
          else
          {
            $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
          }
        }
        elseif($row->is_active == 'p')
        {
          $btn = '<span class="badge bg-label-success">In Progress</span>';
        }
        else
        {
          $btn = '<span class="badge bg-label-success">Marked</span>';
        } 
        return $btn;
      })
      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {
          if($row->end_at)
          {
            $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
            <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
            </a>';
          }
          else
          {
            $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
          }
        }
        elseif($row->is_active == 'p')
        {
          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
          <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
          </a>';
        }
        else
        {
          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['name','is_active','action'])
      ->make(true);
    }
    catch(Exception $e)
    {
      return null;
    }
    } 
    else 
    {
      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = DB::table('adm_tran_examination as e')
        ->selectRaw("
          e.examination_id,
          e.name,
          e.start_time,
          e.end_at,
          e.status,
          e.result_publish_type,
          e.result_process_status,
          ec.total_marks,
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();
      //dd($this->data['exam_details']);
      $this->data['result_details'] =  DB::table('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();
      return view(theme_teacher.'.assignments.student_exam',$this->data);
    }  

  }

  public function publishResult(Request $request)
  {
    DB::beginTransaction();
    try {
        $examination_id = $request->examination_id;
        $examination_details = DB::table('adm_tran_examination')->where('examination_id',$examination_id)->first();
        $update_inputs = [
          'result_process_status' => 'c',
          'updated_by' => Auth::User()->id
        ];
        DB::table('adm_tran_examination')->where('examination_id',$examination_id)->update($update_inputs);
        DB::commit();
        if($request->ajax()) 
        {
          return \Response::json(['status' => 'true', 'success'=> 'Result Published', 'success_details'=> 'Result Published for '.$examination_details->name]);
        }
        else
        {
          Session::flash('success','Result Published');
          Session::flash('success_details','Result Published for '.$examination_details->name);
          return redirect()->route('teacher.assignments.student_summary',$examination_id);
        }
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  }
}
