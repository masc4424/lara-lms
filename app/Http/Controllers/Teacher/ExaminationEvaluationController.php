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
use App\StudentExaminationModel;
use App\ExaminationConfigurationDetailsModel;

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
      $sql = 'SELECT
                adm_tran_exam_schedule_foil.exam_schedule_foil_id,
                count(adm_tran_exam_schedule_foil.exam_schedule_foil_id) as total_foil_student,
                count(aes.assign_exam_student_id) as present_student,
                v.name as venue_name,
                c.title as course_name,
                adm_tran_exam_schedule_foil.foil_no,
                CONCAT(en.name," (",es.schedule_title,")") as name,
                es.start_date as schedule,
                "n" as is_active,
                "" as marks,
                "" as duration
              FROM
                `adm_tran_exam_schedule_foil`
              JOIN `adm_tran_examination_schedule_details` AS `esd`
              ON
                  `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
              JOIN `adm_tran_examination_schedule` AS `es`
              ON
                  `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
              JOIN `adm_mst_examination_name` AS `en`
              ON
                  `en`.`examination_name_id` = `es`.`examination_name_id`

              JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
              ON
                  `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
              JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
              LEFT JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
              JOIN courses as c on c.id = esd.courses_id 
              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.'
              GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id';
      $results = DB::select($sql);
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('action', function($row){
          return ' <a href="'.route("teacher.examination.evaluation_details",$row->exam_schedule_foil_id).'">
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
    $foilId = $id;
    if($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      $sql = 'SELECT
                adm_tran_exam_schedule_foil.exam_schedule_foil_id
                ,v.name as venue_name
                ,c.title as course_name
                ,adm_tran_exam_schedule_foil.foil_no
                ,es.schedule_title
                ,ess.full_name
                ,ess.phone_no
                ,ess.registration_no
                ,ess.exam_schedule_student_id
                ,aes.attendence_status
                ,frqp.foil_registration_question_papper_id
                ,aes.assign_exam_student_id
                ,e.name as exam_paper
                ,qps.name as paper_set
                ,aes.all_question_one_file_upload
                ,"n" as is_marked
              FROM
                  `adm_tran_exam_schedule_foil` 
              JOIN `adm_tran_examination_schedule_details` AS `esd`
              ON
                  `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
              JOIN `adm_tran_examination_schedule` AS `es`
              ON
                  `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
              JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
              ON
                  `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
              JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
              JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
              JOIN courses as c on c.id = esd.courses_id 
              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              JOIN adm_tran_examination as e on e.examination_id = aes.examination_id
              JOIN adm_mst_question_paper_set as qps on e.set_name_id = qps.question_paper_set_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foilId.' AND (aes.attendence_status = "p" )';
      $results =  DB::select($sql);
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('full_name', function($row){
          $shortname = strtoupper(substr($row->full_name, 0, 1));
          $image_path = Avatar::create($shortname)->toBase64();
          return '<div class="d-flex justify-content-start align-items-center user-name">
                          <div class="avatar-wrapper">
                            <div class="avatar me-2">
                              <img src="'.$image_path.'" alt="Avatar" class="rounded-circle">
                            </div>
                          </div>
                          <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">'.$row->full_name.'</span>
                            <small class="emp_post text-truncate text-muted">'.$row->registration_no.'</small>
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
      $this->data['examination_id'] = $foilId;
      $this->data['examination_details'] = ExaminationModel::where('examination_id',$foilId)->first();
      return view(view_teacher.'.evaluation.details',$this->data);
    } 
  }
  public function evaluation_marking(Request $request, $id)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $teacherId = Auth::User()->id;
    $assignExamStudentId = $id;
    $exam_summary = DB::table(function ($query) use($assignExamStudentId) {
                  $query->select(
                          'aes.assign_exam_student_id',
                          'aes.all_question_one_file_upload',
                          'aes.examination_schedule_details_id',
                          'frqp.registration_no',
                          'e.examination_id',
                          'e.exam_configuration_id',
                          'qps.name AS question_paper_set',
                          'ec.total_marks',
                          DB::raw('SUM(IF(rd.result_details_id, 1, 0)) AS total_checked'),
                          DB::raw('COALESCE(SUM(rd.weightage), 0) AS student_score')
                      )
                      ->from('adm_tran_assign_exam_student AS aes')
                      ->join('adm_tran_examination AS e', 'e.examination_id', '=', 'aes.examination_id')
                      ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                      ->leftJoin('adm_tran_result_details AS rd', 'rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
                      ->join('adm_mst_question_paper_set AS qps', 'qps.question_paper_set_id', '=', 'e.set_name_id')
                      ->join('adm_tran_foil_registration_question_papper AS frqp', 'frqp.foil_registration_question_papper_id', '=', 'aes.foil_registration_question_papper_id')
                      ->where('aes.assign_exam_student_id', '=', $assignExamStudentId)
                      ->groupBy('e.examination_id');
              }, 't1')
              ->join('adm_mst_examination_configuration_details AS ecd', 'ecd.examination_configuration_id', '=', 't1.exam_configuration_id')
              ->join('courses AS c', 'c.id', '=', 'ecd.course_id')
              ->join('adm_tran_examination_schedule_details AS esd', 'esd.examination_schedule_details_id', '=', 't1.examination_schedule_details_id')
              ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
              ->join('adm_mst_examination_name AS en', 'en.examination_name_id', '=', 'es.examination_name_id')
              ->join('adm_tran_exam_schedule_student AS ess', function ($join) {
                  $join->on('ess.examination_schedule_id', '=', 'es.examination_schedule_id')
                      ->on('ess.registration_no', '=', 't1.registration_no');
              })
              ->select(
                  't1.*',
                  DB::raw('SUM(ecd.max_attempt_question) AS total_question'),
                  DB::raw('GROUP_CONCAT(DISTINCT c.title) AS course_name'),
                  'es.schedule_title',
                  'en.name AS examination_name',
                  'ess.full_name AS student_name'
              )
              ->first();
    //dd($exam_summary);
    $question_groups = DB::table('adm_mst_examination_configuration_details as ecd')
                                    ->select(
                                      'ecd.examination_configuration_details_id',
                                      'ecd.group_name',
                                      'ecd.max_attempt_question'
                                    )
                                    ->join('adm_mst_examination_configuration', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'ecd.examination_configuration_id')
                                    ->join('adm_tran_examination', 'adm_tran_examination.exam_configuration_id', '=', 'adm_mst_examination_configuration.examination_configuration_id')
                                    ->where('adm_tran_examination.examination_id', $exam_summary->examination_id)
                                    ->get();
    $questions = DB::table('adm_tran_examination_question as eq')
                                    ->select(
                                      'eq.examination_question_id',
                                      'eq.examination_configuration_details_id',
                                      'eq.question_id',
                                      DB::raw("CONCAT(qsr.sl_no,'.',COALESCE(CONCAT(qlable.lebel_txt,'.'), ''),eq.off_line_question_sl) AS label_text"),
                                      'q.question_txt',
                                      'q.question_type_id',
                                      'eq.weightage',
                                      'eq.negative_marks',
                                      DB::raw('IF(rd.result_details_id, 1, 0) AS question_checked'),
                                      'rd.weightage as student_score'
                                    )
                                    ->join('adm_off_line_question_lebel as qlable', 'qlable.off_line_question_lebel_id', '=', 'eq.off_line_question_lebel_id')
                                    ->join('adm_off_line_question_sl as qsr', 'qsr.off_line_question_sl_id', '=', 'qlable.off_line_question_sl_id')
                                    ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                                    ->leftJoin('adm_tran_result_details AS rd', function ($join) use($exam_summary) {
                                      $join->on('rd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
                                          ->on('rd.question_id', '=', 'eq.question_id')
                                          ->where('rd.assign_exam_student_id', $exam_summary->assign_exam_student_id);
                                    })
                                    ->where('eq.examination_id', $exam_summary->examination_id)
                                    ->get();
    //dd($questions);
    $serial_questions = [];
    foreach($question_groups as $question_group)
    {
      foreach($questions as $question)
      {
        if($question->examination_configuration_details_id == $question_group->examination_configuration_details_id)
        {
          $question_group->questions[] = $question;
          $serial_questions[] = $question;
        }
      }
    }
    //dd($serial_questions);
    $this->data['exam_summary'] = $exam_summary;
    $this->data['question_groups'] = $question_groups;
    $this->data['questions'] = $serial_questions;
    $this->data['assignExamStudentId'] = $assignExamStudentId;
    return view(view_teacher.'.evaluation.marking',$this->data);
  }
  public function save_evaluation(Request $request)
  {
    $teacherId = Auth::User()->id;
    $assign_exam_student_id = $request->assign_exam_student_id;
    $examination_id = $request->examination_id;
    $exam_configuration_id = $request->exam_configuration_id;
    try {
      foreach($request->questions as $question)
      {
        $insert_inputs = [
          'assign_exam_student_id' => $assign_exam_student_id,
          'examination_id' => $examination_id,
          'exam_configuration_id' => $exam_configuration_id,
          'examination_configuration_details_id' => $question['examination_configuration_details_id'],
          'question_id' => $question['question_id'],
          'question_type_id' => $question['question_type'],
          'weightage' => $question['question_marks'],
          'created_by' => $teacherId
        ];
        $update_inputs = [
          'weightage' => $question['question_marks'],
          'updated_by' => $teacherId
        ];
        $result_object = DB::table('adm_tran_result_details')->where('assign_exam_student_id',$assign_exam_student_id)->where('question_id',$question['question_id']);
        if($result_object->exists())
        {
          $result_object->update($update_inputs);
        }
        else
        {
          if($question['question_marks'])
          {
            DB::table('adm_tran_result_details')->insert($insert_inputs);
          }
        }
      }
      $data['success'] = 1;
      $data['message'] = 'Successfully Answered';
      if ($request->ajax()) 
      {
      }
      else
      {
        Session::flash('success',trans('flash.Done',['module'=>__('adminstaticword.Evaluation')]));
        Session::flash('success_details',trans('flash.CompletedSuccessfully',['title'=> __('adminstaticword.Evaluation')]));
        return redirect()->route('teacher.examination.evaluation_marking',$assign_exam_student_id);
      }
      return Response::json($data);
    }
    catch(Exception $e)
    {
      return null;
    }
  }
}