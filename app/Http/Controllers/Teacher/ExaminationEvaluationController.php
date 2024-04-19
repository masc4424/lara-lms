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
    $examination_details =  DB::table('adm_tran_assign_exam_student as aes')
                  ->join('users as u', 'u.id', '=', 'aes.student_id')
                  ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aes.examination_id')
                  ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'aes.examination_id')
                  ->join('adm_mst_examination_configuration as ec', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                  ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                  ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'ec.examination_schedule_id')
                  ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'ec.examination_schedule_details_id')
                  ->join('courses as c', 'c.id', '=', 'esd.courses_id')
                  ->join('adm_mst_question_paper_set as qps', 'qps.question_paper_set_id', '=', 'e.set_name_id')
                  ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
                  ->join('adm_tran_assign_exam_teacher as et', function($join) use ($teacherId) {
                    $join->on('et.examination_id', '=', 'e.examination_id');
                      //->where('et.teacher_id', '=', $teacherId);
                  })
                  ->where('aes.assign_exam_student_id', $assignExamStudentId)
                  ->select([
                    'aes.assign_exam_student_id',
                    'aes.all_question_one_file_upload',
                    'aes.is_result_publish',
                    'aes.student_id',
                    'ec.exam_template_type',
                    'en.name as examination_name',
                    'es.schedule_title',
                    'c.title as course_name',
                    'qps.name as question_paper_set',
                    'u.full_name as student_name',
                    'u.user_img as student_img',
                    DB::raw('if(ecd.question_marks,ecd.question_marks*ecd.max_attempt_question,sum(COALESCE(eq.weightage))) as total_marks'),
                    'ecd.max_attempt_question as total_question'
                  ])
                  ->first();
                  //dd($examination_details);
    $examination_question_groups = StudentExaminationModel::get_examination_question_group(12);
    $examination_questions = StudentExaminationModel::prepare_examination_questions($examination_details->student_id,$assignExamStudentId);
    $this->data['examination_details'] = $examination_details;
    $this->data['examination_id'] = $assignExamStudentId;
    return view(view_teacher.'.evaluation.marking',$this->data);
  }
}