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
    if(!permissionCheck(['teacher_evaluation','All Permission'])){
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
                en.name as exam_type,
                es.start_date as schedule,
                "n" as is_active,
                "" as marks,
                "" as duration,
                aes.examination_id,
                ate.exam_type as aet_exam_type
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
              JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
              JOIN adm_tran_assign_exam_teacher as aet on aet.examination_id = aes.examination_id and aet.teacher_id = '.$teacherId.'
              JOIN adm_tran_examination as ate on ate.examination_id = aes.examination_id
              JOIN courses AS c
              ON c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id

              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.'
              GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id';
      // dd($sql);
      $results = DB::select($sql);
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('action', function($row){
            $buttons = '<div class="dropdown">
                            <button class="btn btn-icon rounded-pill dropdown-toggle hide-arrow" type="button" id="actionMenu'.$row->exam_schedule_foil_id.'" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="actionMenu'.$row->exam_schedule_foil_id.'">';

            // Evaluate button with permission check
            if (permissionCheck(['teacher_evuluation_list_evuluate_button','All Permission'])) {
                $buttons .= '<li>
                                <a class="dropdown-item" href="'.route("teacher.examination.evaluation_details", $row->exam_schedule_foil_id).'">
                                    Evaluate
                                </a>
                            </li>';
            }

            // Segregate button
            $segregateUrl = route("examination.segregate_details", [
                'exam_type' => $row->aet_exam_type,
                'examination_id' => $row->examination_id
            ]);

            $buttons .= '<li>
                            <a class="dropdown-item" href="'.$segregateUrl.'">
                                Segregate
                            </a>
                        </li>';

            $buttons .= '</ul></div>';

            return $buttons;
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
    // dd(123);
    if(!permissionCheck(['teacher_evuluation_list_evuluate_button','All Permission'])){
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
                ,aets.paper_checking_status as is_marked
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
              JOIN adm_tran_assign_exam_teacher_student AS aets ON aets.examination_id = aes.examination_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
              JOIN courses AS c ON c.mst_courses_id = esd.mst_courses_id 
              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              JOIN adm_tran_examination as e on e.examination_id = aes.examination_id
              JOIN adm_mst_question_paper_set as qps on e.set_name_id = qps.question_paper_set_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foilId.' AND (aes.attendence_status = "p" )
              GROUP BY aes.assign_exam_student_id';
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
          return ' <a href="'.route("examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>'; 
        })
        ->rawColumns(['full_name','action'])
        ->make(true);
    } else {
      $this->data['examination_id'] = $foilId;
      $this->data['examination_details'] = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')->join('adm_tran_exam_schedule_foil as esf','esf.examination_schedule_details_id','ec.examination_schedule_details_id')->where('esf.exam_schedule_foil_id',$foilId)->first();
      return view(view_teacher.'.evaluation.details',$this->data);
    } 
  }
}