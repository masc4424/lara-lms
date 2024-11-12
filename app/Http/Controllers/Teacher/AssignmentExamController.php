<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DataTables;
use Validator;
use DB;
use Auth;
use Redirect;

use App\ExaminationConfigurationModel;
use App\ExaminationNameModel;
use App\Course;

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
      $examinations = DB::table('adm_tran_examination as e')
                        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
                        ->join('adm_mst_examination_configuration_details as ecd','ecd.examination_configuration_id','ec.examination_configuration_id')
                        ->join('courses as c','c.id','ecd.course_id')
                        ->join('adm_tran_assign_exam_teacher as aet','aet.examination_id','e.examination_id')
                        ->join('users','users.id','aet.teacher_id')
                        ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
                        ->leftJoin('adm_tran_examination_question as eq','eq.examination_id','e.examination_id')
                        ->leftJoin('adm_tran_assign_exam_student as aes1',function($join){
                          $join->on('aes1.examination_id','e.examination_id')
                          ->whereNotNull('aes1.start_time');
                        })
                        ->leftJoin('adm_tran_question as q',function($join){
                          $join->on('q.question_id','eq.question_id')
                          ->where('q.question_type_id',6);
                        })
                        ->groupBy('e.examination_id')
                        ->where('e.exam_type','a')
                        ->where('aet.teacher_id',Auth::User()->id)
                        ->where('e.client_id',Auth::User()->client_id);

      $examinations = $examinations->select(
        'e.examination_id',
        'e.name',
        'e.start_time',
        'e.end_at',
        'e.status',
        'e.result_publish_type',
        'e.result_process_status',
        'ec.total_marks',
        'c.title'
       )
      ->selectRaw('
        COUNT(DISTINCT aes.student_id) as total_student,
        COUNT(DISTINCT aes1.student_id) as total_student_give_exam,
        SUM(if(q.question_type_id=6,1,0)) as des_question'
      );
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
                else if($row->result_publish_type == 'pd') {
                  return '<span class="badge bg-label-danger">3 days left</span>';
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
                                <a href="javascript:void(0);" class="dropdown-item">Publish Result</a>
                                <div class="dropdown-divider"></div>
                                <a href="javascript:void(0);" class="dropdown-item">View Submissions</a>
                                <div class="dropdown-divider"></div>
                                <a href="javascript:void(0);" class="dropdown-item">Edit</a>
                                <div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->examination_id.'" data-title="'.$row->name.'" action="'.route("course_contain_exam_setup.delete",$row->examination_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>
                            </div>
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
  
  public function create(Request $request, $cid=NULL, $ccid=NULL)
  {
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    $this->data['course_list'] = Course::getInfo();
    if(!empty($cid) && !empty($ccid)) {
      $this->data['route_create'] = route('teacher.assignments.create',[$cid,$ccid]);
    } else {
      $this->data['route_create'] = route('teacher.assignments.create');
    }
    return view(theme_teacher.'.assignments.create',$this->data);
  }
}
