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
use Avatar;
use App\ExaminationModel;

class ExaminationEvaluationController extends Controller
{
  public function index(Request $request)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      $results = DB::table('adm_tran_examination as e')
      ->select([
          'ec.examination_configuration_id',
          'e.examination_id',
          'e.name',
          'e.start_time as schedule',
          DB::raw("CASE 
                      WHEN t_s_status._status = 'n' THEN 'n'
                      WHEN t_s_status._status = 'c' THEN 'c'
                      ELSE 'p' 
                  END AS is_active"),
          DB::raw('SUM(ec.total_marks) AS marks'),
          DB::raw('SUM(ec.duration) AS duration')
      ])
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('adm_tran_assign_exam_teacher as et', function($join) use ($teacherId) {
          $join->on('et.examination_id', '=', 'e.examination_id');
              //->where('et.teacher_id', '=', $teacherId);
      })
      ->joinSub(function($query) {
          $query->select('tc_al.examination_id', DB::raw("GROUP_CONCAT(DISTINCT `paper_checking_status` SEPARATOR ', ') AS _status"))
                ->from('adm_tran_assign_exam_teacher_student as tc_al')
                ->groupBy('tc_al.examination_id');
      }, 't_s_status', 't_s_status.examination_id', '=', 'e.examination_id')
      ->groupBy('e.examination_id')
      ->get();
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('action', function($row){
          return ' <a href="'.route("teacher.examination.evaluation_details",$row->examination_id).'">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Evaluate</button>
                  </a>'; 
        })
        ->rawColumns(['action'])
        ->make(true);
    } else {
      $this->data = [];
      return view(view_teacher.'.evaluation.index',$this->data);
    } 
  }
  public function evaluation_details(Request $request, $id)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $examinationId = $id;
    if($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      $results =  DB::table('adm_tran_assign_exam_student as aes')
                    ->select([
                        'aes.assign_exam_student_id',
                        'aes.student_id',
                        'u.full_name',
                        'u.user_img',
                        'aes.is_result_publish'
                    ])
                    ->join('users as u', 'u.id', '=', 'aes.student_id')
                    ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aes.examination_id')
                    ->join('adm_tran_assign_exam_teacher as et', function($join) use ($teacherId) {
                      $join->on('et.examination_id', '=', 'e.examination_id');
                        //->where('et.teacher_id', '=', $teacherId);
                    })
                    ->where('aes.examination_id',$examinationId)
                    ->get();
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('full_name', function($row){
          if(!empty($row->user_img) && file_exists(AWS_PATH.'/profile_img/'.$row->user_img)) {
            $image_path = AWS_PATH_SHOW.'/profile_img/'.$row->user_img;
          } else {
            $shortname = strtoupper(substr($row->full_name, 0, 1));
            $image_path = Avatar::create($shortname)->toBase64();
          }
          return '<div class="d-flex justify-content-start align-items-center user-name">
                          <div class="avatar-wrapper">
                            <div class="avatar me-2">
                              <img src="'.$image_path.'" alt="Avatar" class="rounded-circle">
                            </div>
                          </div>
                          <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">'.$row->full_name.'</span>
                            <small class="emp_post text-truncate text-muted">STU-3301</small>
                          </div>
                        </div>';
        })
        ->addColumn('action', function($row){
          return ' <a href="'.route("teacher.examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>'; 
        })
        ->rawColumns(['full_name','action'])
        ->make(true);
    } else {
      $this->data['examination_id'] = $examinationId;
      $this->data['examination_details'] = ExaminationModel::where('examination_id',$examinationId)->first();
      return view(view_teacher.'.evaluation.details',$this->data);
    } 
  }
  public function evaluation_marking(Request $request, $id)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $examinationId = $id;
    if($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      $results =  DB::table('adm_tran_assign_exam_student as aes')
                    ->select([
                        'aes.assign_exam_student_id',
                        'aes.student_id',
                        'u.full_name',
                        'u.user_img',
                        'aes.is_result_publish'
                    ])
                    ->join('users as u', 'u.id', '=', 'aes.student_id')
                    ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aes.examination_id')
                    ->join('adm_tran_assign_exam_teacher as et', function($join) use ($teacherId) {
                      $join->on('et.examination_id', '=', 'e.examination_id');
                        //->where('et.teacher_id', '=', $teacherId);
                    })
                    ->where('aes.examination_id',$examinationId)
                    ->get();
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('full_name', function($row){
          if(!empty($row->user_img) && file_exists(AWS_PATH.'/profile_img/'.$row->user_img)) {
            $image_path = AWS_PATH_SHOW.'/profile_img/'.$row->user_img;
          } else {
            $shortname = strtoupper(substr($row->full_name, 0, 1));
            $image_path = Avatar::create($shortname)->toBase64();
          }
          return '<div class="d-flex justify-content-start align-items-center user-name">
                          <div class="avatar-wrapper">
                            <div class="avatar me-2">
                              <img src="'.$image_path.'" alt="Avatar" class="rounded-circle">
                            </div>
                          </div>
                          <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">'.$row->full_name.'</span>
                            <small class="emp_post text-truncate text-muted">STU-3301</small>
                          </div>
                        </div>';
        })
        ->addColumn('action', function($row){
          return ' <a href="'.route("teacher.examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>'; 
        })
        ->rawColumns(['full_name','action'])
        ->make(true);
    } else {
      $this->data['examination_id'] = $examinationId;
      $this->data['examination_details'] = ExaminationModel::where('examination_id',$examinationId)->first();
      return view(view_teacher.'.evaluation.marking',$this->data);
    } 
  }
}