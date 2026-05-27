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
use App\AssignExamTeacherModel;
use App\Models\ExamScheduleFoilModel;
use App\ExaminationQuestionModel;
use App\CourseUser;
use App\AssignExamTeacherStudentModel;
use App\AssignExamStudentModel;
use App\Models\Tab2;
use App\Models\ExaminationResultTabModel;
use App\Models\ActivityLog;
use App\QuestionTypeModel;
use App\QuestionModel;
use App\Models\TopSheetDetailModel;
use App\Models\FoilRegistrationQuestionPapperModel;
use Exception;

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
                c.course_name,
                c.course_code as c_code,
                adm_tran_exam_schedule_foil.foil_no,
                CONCAT(en.name," (",es.schedule_title,")") as name,
                en.name as exam_type,
                DATE_FORMAT(es.start_date, \'%d-%m-%Y\') AS schedule,
                "n" as is_active,
                "" as marks,
                "" as duration,
                aes.examination_id,
                tsd.top_sheet_details_id,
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
              JOIN `adm_tran_top_sheet_details` as tsd ON tsd.exam_schedule_foil_id = adm_tran_exam_schedule_foil.exam_schedule_foil_id
              JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
              JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
              JOIN adm_tran_assign_exam_teacher as aet on aet.examination_id = aes.examination_id and aet.teacher_id = '.$teacherId.'
              JOIN adm_tran_examination as ate on ate.examination_id = aes.examination_id
              JOIN adm_mst_courses AS c ON c.mst_courses_id = esd.mst_courses_id
              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.'
              AND (
                  (aet.role_id = 1 AND tsd.evaluation_status IN("r","s"))
                OR (aet.role_id = 2 AND tsd.evaluation_status = "s" AND tsd.scrutinizer_status IN("r","s"))
                OR (aet.role_id = 3 AND tsd.scrutinizer_status = "s" AND  tsd.head_examiner_status IN("r","s"))
                OR (aet.role_id = 4 AND (tsd.top_sheet_type = "rv" OR tsd.evaluation_status = "s") AND tsd.scrutinizer_status IN("r","s"))
                OR (aet.role_id = 5 AND (tsd.top_sheet_type = "rv" OR tsd.scrutinizer_status = "s") AND tsd.head_examiner_status IN("r","s"))
              )
              GROUP by adm_tran_exam_schedule_foil.exam_schedule_foil_id';
      $results = DB::select($sql);
      //dd($results);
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
            $segregateUrl = route("teacher.examination.segregate_details", [
                'exam_type' => $row->aet_exam_type,
                'examination_id' => $row->examination_id,
                'top_sheet_id' => $row->top_sheet_details_id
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

  public function checkBulkPapers_back(Request $request, $exam_type, $id, $topsheetId)
  {

         // Get top sheet details
      $top_sheet_details = TopSheetDetailModel::find($topsheetId)->toArray();




    




      $questions = ExaminationQuestionModel::from('adm_tran_examination_question as eq')
          ->join('adm_tran_examination as e', 'eq.examination_id', '=', 'e.examination_id')
          ->join('adm_mst_examination_configuration as ec', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
          ->join('adm_mst_examination_configuration_details as ecd', 'eq.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
          ->join('adm_tran_foil_registration_question_papper as frqp', function($join) {
              $join->on('frqp.examination_id', '=', 'e.examination_id')
                  ->whereRaw('frqp.foil_registration_question_papper_id = (SELECT MIN(foil_registration_question_papper_id) FROM adm_tran_foil_registration_question_papper WHERE exam_schedule_foil_id = frqp.exam_schedule_foil_id)');
          })
          ->join('adm_tran_top_sheet_details as tsd', 'tsd.exam_schedule_foil_id', '=', 'frqp.exam_schedule_foil_id')
          ->where('tsd.top_sheet_details_id', $topsheetId)
          ->select([
              'eq.*',
              'e.examination_id',
              'e.exam_configuration_id',
              'e.pdf_question_paper',
              'ec.total_marks',
              'ecd.examination_configuration_details_id',
              'ecd.group_name',
              'ecd.max_attempt_question',
              'ecd.total_number_question'
          ])
          ->get();

      $teacher_student = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
          ->join('adm_tran_assign_exam_teacher as aet', function($join) {
              $join->on('aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
                  ->whereColumn('aet.examination_id', 'aets.examination_id');
          })
          ->join('adm_tran_assign_exam_student as aes', function($join) {
              $join->on('aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                  ->whereColumn('aes.examination_id', 'aets.examination_id')
                  ->where('aes.attendence_status', 'p');
          })
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->join('adm_tran_top_sheet_details as tsd', 'tsd.exam_schedule_foil_id', '=', 'aet.exam_schedule_foil_id')
          ->where('tsd.top_sheet_details_id', $topsheetId)
          ->where('aet.teacher_id', Auth::User()->id) 
          ->select([
              'aets.*',
              'aet.role_id',
              'aet.teacher_id',
              'aes.assign_exam_student_id',
              'aes.student_id',
              'u.identification_number',
              'u.full_name',
              'u.fname',
              'u.lname',
              'u.user_img'
          ])
          ->get();



      /*Evelutor*/    

      $results = ExaminationResultTabModel::from('adm_tran_result_details_tab_entry as er')
          ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher_student_id', '=', 'er.assign_exam_teacher_student_id')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
          ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
          ->join('adm_tran_top_sheet_details as tsd', 'tsd.exam_schedule_foil_id', '=', 'aet.exam_schedule_foil_id')
          ->where('tsd.top_sheet_details_id', $topsheetId)
          ->select([
              'er.*',
              'aes.assign_exam_student_id',
              'aets.assign_exam_teacher_student_id',
              'aet.role_id',
              'aet.teacher_id',
              'tsd.evaluator',
              'tsd.evaluator_recept_date',
              'tsd.evaluator_submition_date',
              'tsd.evaluator_reback_date',
              'tsd.evaluator_reback_reason',
              'tsd.evaluation_status'
          ])
          ->get();

      // Group results by role_id
      $results_by_role = [
          'evaluator'     => $results->where('role_id', 1)->values(),
          'scrutinizer'   => $results->where('role_id', 2)->values(),
          'head_examiner' => $results->where('role_id', 3)->values(),
      ];

   

      // Separate evaluator/scrutinizer/head_examiner metadata
      $evaluator = [
          'id'            => $top_sheet_details['evaluator'] ?? null,
          'recept_date'   => $top_sheet_details['evaluator_recept_date'] ?? null,
          'submition_date'=> $top_sheet_details['evaluator_submition_date'] ?? null,
          'reback_date'   => $top_sheet_details['evaluator_reback_date'] ?? null,
          'reback_reason' => $top_sheet_details['evaluator_reback_reason'] ?? null,
          'status'        => $top_sheet_details['evaluation_status'] ?? null,
      ];

      $scrutinizer = [
          'id'            => $top_sheet_details['scrutinizer'] ?? null,
          'recept_date'   => $top_sheet_details['scrutinizer_recept_date'] ?? null,
          'submition_date'=> $top_sheet_details['scrutinizer_submition_date'] ?? null,
          'reback_date'   => $top_sheet_details['scrutinizer_reback_date'] ?? null,
          'reback_reason' => $top_sheet_details['scrutinizer_reback_reason'] ?? null,
          'status'        => $top_sheet_details['scrutinizer_status'] ?? null,
      ];

      $head_examiner = [
          'id'            => $top_sheet_details['head_examiner'] ?? null,
          'recept_date'   => $top_sheet_details['head_examiner_recept_date'] ?? null,
          'submition_date'=> $top_sheet_details['head_examiner_submition_date'] ?? null,
          'reback_date'   => $top_sheet_details['head_examiner_reback_date'] ?? null,
          'reback_reason' => $top_sheet_details['head_examiner_reback_reason'] ?? null,
          'status'        => $top_sheet_details['head_examiner_status'] ?? null,
      ];

      // Prepare results metadata
      $results_meta = [
          'evaluator' => [
              'teacher_id' => $top_sheet_details['evaluator'] ?? null,
              'info'       => $evaluator,
              'results'    => $results_by_role['evaluator'],
          ],
          'scrutinizer' => [
              'teacher_id' => $top_sheet_details['scrutinizer'] ?? null,
              'info'       => $scrutinizer,
              'results'    => $results_by_role['scrutinizer'],
          ],
          'head_examiner' => [
              'teacher_id' => $top_sheet_details['head_examiner'] ?? null,
              'info'       => $head_examiner,
              'results'    => $results_by_role['head_examiner'],
          ],
      ];

      $current_user_id = Auth::User()->id;

      $user_role = AssignExamTeacherModel::where('examination_id', $id)
          ->where('teacher_id', $current_user_id)
          ->first(['role_id', 'assign_exam_teacher_id']);

      $current_role_id = $user_role->role_id ?? null;
      $current_assign_exam_teacher_id = $user_role->assign_exam_teacher_id ?? null;

      $role_map = [1 => 'evaluator', 2 => 'scrutinizer', 3 => 'head_examiner'];
      $current_role_name = $role_map[$current_role_id] ?? null;

      $filtered_results = $current_role_name && isset($results_meta[$current_role_name])
          ? $results_meta[$current_role_name]
          : null;
      
      $first_question = $questions->first();
      $view_question_paper_link = '';
      
      if ($first_question) {
          if (!empty($first_question->pdf_question_paper)) {
              $view_question_paper_link = asset('lms_media/upload_question_paper/' . $first_question->pdf_question_paper);
          } else {
              $view_question_paper_link = route("myexams.questionPaperTemplate", [$first_question->examination_id, 'preview']);
          }
      } else {
          // Fallback if no questions found
          $view_question_paper_link = '#';
      }

      $this->data['questions']        = $questions;
      $this->data['teacher_student']  = $teacher_student;
      $this->data['results']          = $filtered_results;
      $this->data['top_sheet_details']= $top_sheet_details;
      $this->data['current_role_id']  = $current_role_id;
      $this->data['current_role_name']= $current_role_name;
      $this->data['current_assign_exam_teacher_id'] = $current_assign_exam_teacher_id;
      $this->data['view_question_paper_link'] = $view_question_paper_link;

      // dd([
      //     'questions' => $questions,
      //     'teacher_student' => $teacher_student,
      //     'results' => $filtered_results,
      //     'top_sheet_details' => $top_sheet_details,
      //     'current_role_id' => $current_role_id,
      //     'current_role_name' => $current_role_name,
      //     'current_assign_exam_teacher_id' => $current_assign_exam_teacher_id,
      // ]);


      return view(view_teacher.'.evaluation.check_segrigation', $this->data);
  }

  public function checkBulkPapers(Request $request, $exam_type, $id, $topsheetId)
  {
    // Get top sheet details
    $top_sheet_details = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                                            ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                            ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                                            ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                                            ->leftJoin('users as u_e','u_e.id','tsd.evaluator')
                                            ->leftJoin('users as u_sq','u_sq.id','tsd.scrutinizer')
                                            ->leftJoin('users as u_he','u_he.id','tsd.head_examiner')
                                            ->leftJoin('adm_mst_courses as amc', 'amc.mst_courses_id', '=', 'esd.mst_courses_id')
                                            ->where('tsd.top_sheet_details_id', $topsheetId)
                                            ->select([
                                              'tsd.*',
                                              'ec.total_marks',  
                                              'e.examination_id',
                                              'e.exam_configuration_id',
                                              'amc.course_name',
                                              'amc.course_code',
                                              'e.pdf_question_paper'
                                            ])
                                            ->first();

    $questions = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                                    ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                    ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                    ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                                    ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                                    ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
                                    ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
                                    ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                                    ->where('tsd.top_sheet_details_id', $topsheetId)
                                    ->select([
                                      'eq.*',
                                      'e.examination_id',
                                      'e.exam_configuration_id',
                                      'e.pdf_question_paper',
                                      'ec.total_marks',
                                      'ecd.examination_configuration_details_id',
                                      'ecd.group_name',
                                      'ecd.max_attempt_question',
                                      'ecd.total_number_question'
                                    ])
                                    ->orderBy('ecd.examination_configuration_details_id', 'ASC')
                                    ->get();
    /*assign exam  teacher student*/
    $teacher_student_evlutor = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                                                  ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                                  ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                                  ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                                                  ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                                                  ->join('adm_tran_assign_exam_teacher as aet', function($join) {
                                                      $join->on('aet.teacher_id', '=', 'tsd.evaluator')
                                                          ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                                          ->where('aet.role_id',1);
                                                  })
                                                  ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
                                                  ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                                                  ->join('users as u', 'u.id', '=', 'aes.student_id')
                                                  ->where('tsd.top_sheet_details_id', $topsheetId)
                                                  ->select([
                                                    'aets.*',
                                                    'aes.assign_exam_student_id',
                                                    'aes.student_id',
                                                    'u.identification_number',
                                                    'u.full_name',
                                                    'u.fname',
                                                    'u.lname',
                                                    'u.user_img'
                                                  ])
                                                  ->get();

    $results = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                                  ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                  ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                  ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                                  ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                                  ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
                                  ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
                                  ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                                  ->join('adm_tran_assign_exam_teacher as aet', function($join) {
                                      $join->on('aet.teacher_id', '=', 'tsd.evaluator')
                                          ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id');
                                  })
                                  ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
                                  ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                                  ->join('users as u', 'u.id', '=', 'aet.teacher_id')
                                  ->join('users as u_s', 'u_s.id', '=', 'aes.student_id')
                                  ->leftJoin('adm_tran_result_details_tab_entry as rdte', function($join) {
                                      $join->on('rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                                          ->on('rdte.examination_question_id', '=', 'eq.examination_question_id');
                                  })
                                  ->where('tsd.top_sheet_details_id',$topsheetId)
                                  ->select([
                                    'rdte.result_details_tab_entry_id',
                                    'rdte.answer_status',
                                    'rdte.weightage',
                                    'rdte.negative_marks',
                                    'eq.examination_question_id',
                                    'aes.assign_exam_student_id',
                                    'aets.assign_exam_teacher_student_id'
                                  ])
                                  ->get();

    $evaluator_result = array();
    $evaluator_max_weightage = [];
    foreach($results as $key=>$value)
    {
      $evaluator_result[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;
      if (!isset($evaluator_max_weightage[$value->assign_exam_teacher_student_id])) {
        $evaluator_max_weightage[$value->assign_exam_teacher_student_id] = 0;
      }
      $evaluator_max_weightage[$value->assign_exam_teacher_student_id] += ($value->weightage ?? 0);
    }
    
    // foreach($evaluator_result as $studentId => $studentQuestions) {
    //   $grouped = collect($studentQuestions)->groupBy(function($item) use ($questions) {
    //       // Find the examination_configuration_details_id for this question
    //       $question = $questions->firstWhere('examination_question_id', $item->examination_question_id);
    //       return $question ? $question->examination_configuration_details_id : null;
    //   });
    //   $evaluator_max_weightage[$studentId] = $grouped->map(function($sectionResults) {
    //       return $sectionResults->max('weightage') ?? 0;
    //   })->sum();
    // }


   /*End evelutor*/

   /*teacher_student_scutinizer*/

    $teacher_student_scutinizer = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                                                    ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                                    ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                                    ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                                                    ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                                                    ->join('adm_tran_assign_exam_teacher as aet', function($join) {
                                                        $join->on('aet.teacher_id', '=', 'tsd.scrutinizer')
                                                            ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                                            ->where('aet.role_id',2);
                                                    })
                                                    ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
                                                    ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                                                    
                                                    ->join('users as u', 'u.id', '=', 'aes.student_id')
                                                    ->where('tsd.top_sheet_details_id', $topsheetId)
                                                    ->select([
                                                      'aets.*',
                                                      'aes.assign_exam_student_id',
                                                      'aes.student_id',
                                                      'u.identification_number',
                                                      'u.full_name',
                                                      'u.fname',
                                                      'u.lname',
                                                      'u.user_img'
                                                    ])
                                                    ->get();

    $results_scutinizer = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                                            ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                                            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                                            ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                                            ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                                            ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
                                            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
                                            ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                                            ->join('adm_tran_assign_exam_teacher as aet', function($join) {
                                                $join->on('aet.teacher_id', '=', 'tsd.scrutinizer')
                                                    ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id');
                                            })
                                            ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
                                            ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                                            ->join('users as u', 'u.id', '=', 'aet.teacher_id')
                                            ->join('users as u_s', 'u_s.id', '=', 'aes.student_id')
                                            ->leftJoin('adm_tran_result_details_tab_entry as rdte', function($join) {
                                                $join->on('rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                                                    ->on('rdte.examination_question_id', '=', 'eq.examination_question_id');
                                            })
                                            ->where('tsd.top_sheet_details_id',$topsheetId)
                                            ->select([
                                              'rdte.result_details_tab_entry_id',
                                              'rdte.answer_status',
                                              'rdte.weightage',
                                              'rdte.negative_marks',
                                              'eq.examination_question_id',
                                              'aes.assign_exam_student_id',
                                              'aets.assign_exam_teacher_student_id',
                                            ])
                                            ->get();

    //dd($results_scutinizer);

    $scutinizer_result = array();
    $scutinizer_max_weightage = [];                                          
    foreach($results_scutinizer as $key=>$value)
    {
      $scutinizer_result[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;
      if (!isset($scutinizer_max_weightage[$value->assign_exam_teacher_student_id])) {
        $scutinizer_max_weightage[$value->assign_exam_teacher_student_id] = 0;
      }
      $scutinizer_max_weightage[$value->assign_exam_teacher_student_id] += ($value->weightage ?? 0);
    }

    // foreach($results_scutinizer as $key=>$value)
    // {
    //   $scutinizer_result[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;

    // }

    // $scutinizer_max_weightage = [];
    // foreach($scutinizer_result as $studentId => $studentQuestions) {
    //     $grouped = collect($studentQuestions)->groupBy(function($item) use ($questions) {
    //         $question = $questions->firstWhere('examination_question_id', $item->examination_question_id);
    //         return $question ? $question->examination_configuration_details_id : null;
    //     });
        
    //     $scutinizer_max_weightage[$studentId] = $grouped->map(function($sectionResults) {
    //         return $sectionResults->max('weightage') ?? 0;
    //     })->sum();
    // }


   /*End Scutinizer*/

    /*teacher_student_review_scutinizer*/

    $teacher_student_review_scutinizer = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
        ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
        ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as aet', function($join) {
            $join->on('aet.teacher_id', '=', 'tsd.scrutinizer')
                ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                ->where('aet.role_id',4);
        })
        ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
        ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
        
        ->join('users as u', 'u.id', '=', 'aes.student_id')
        ->where('tsd.top_sheet_details_id', $topsheetId)
        ->select([
            'aets.*',
            'aes.assign_exam_student_id',
            'aes.student_id',
            'u.identification_number',
            'u.full_name',
            'u.fname',
            'u.lname',
            'u.user_img'
        ])
        ->get();

    $results_review_scutinizer = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
        ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
        ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
        ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
        ->join('adm_tran_assign_exam_teacher as aet', function($join) {
            $join->on('aet.teacher_id', '=', 'tsd.scrutinizer')
                ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id');
        })
        ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
        ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
        ->join('users as u', 'u.id', '=', 'aet.teacher_id')
        ->join('users as u_s', 'u_s.id', '=', 'aes.student_id')
        ->leftJoin('adm_tran_result_details_tab_entry as rdte', function($join) {
            $join->on('rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                ->on('rdte.examination_question_id', '=', 'eq.examination_question_id');
        })
        ->where('tsd.top_sheet_details_id',$topsheetId)
        ->select([
            'rdte.result_details_tab_entry_id',
            'rdte.answer_status',
            'rdte.weightage',
            'rdte.negative_marks',
            'eq.examination_question_id',
            'aes.assign_exam_student_id',
            'aets.assign_exam_teacher_student_id',
        ])
        ->get();

    //dd($results_review_scutinizer);

    $review_scutinizer_result = array();
    $review_scutinizer_max_weightage = [];                                          
    foreach($results_review_scutinizer as $key=>$value)
    {
      $review_scutinizer_result[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;
      if (!isset($review_scutinizer_max_weightage[$value->assign_exam_teacher_student_id])) {
        $review_scutinizer_max_weightage[$value->assign_exam_teacher_student_id] = 0;
      }
      $review_scutinizer_max_weightage[$value->assign_exam_teacher_student_id] += ($value->weightage ?? 0);
    }

    // dd($review_scutinizer_result);

   /*Head Examiner*/

   $teacher_student_head_examiner = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
    ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
    ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
    ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
    ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
    ->join('adm_tran_assign_exam_teacher as aet', function($join) {
        $join->on('aet.teacher_id', '=', 'tsd.head_examiner')
             ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
             ->where('aet.role_id',3);
    })
    ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
    ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
    
    ->join('users as u', 'u.id', '=', 'aes.student_id')
    ->where('tsd.top_sheet_details_id', $topsheetId)
    ->select([
    'aets.*',
    'aes.assign_exam_student_id',
    'aes.student_id',
    'u.identification_number',
    'u.full_name',
    'u.fname',
    'u.lname',
    'u.user_img'
    ])
    ->get();

    $results_head_examiner = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
    ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
    ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
    ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
    ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
    ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
    ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
    ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
    ->join('adm_tran_assign_exam_teacher as aet', function($join) {
        $join->on('aet.teacher_id', '=', 'tsd.head_examiner')
             ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id');
    })
    ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
    ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
    ->join('users as u', 'u.id', '=', 'aet.teacher_id')
    ->join('users as u_s', 'u_s.id', '=', 'aes.student_id')
    ->leftJoin('adm_tran_result_details_tab_entry as rdte', function($join) {
        $join->on('rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
             ->on('rdte.examination_question_id', '=', 'eq.examination_question_id');
    })
    ->where('tsd.top_sheet_details_id',$topsheetId)
    ->select(
        [
        'rdte.result_details_tab_entry_id',
        'rdte.answer_status',
        'rdte.weightage',
        'rdte.negative_marks',

        'eq.examination_question_id',
        'aes.assign_exam_student_id',
        'aets.assign_exam_teacher_student_id',
        
        ]
    )
    ->get();

    $scutinizer_head_examiner = array();
    $head_examiner_max_weightage = [];

    foreach($results_head_examiner as $key=>$value)
    {
      $scutinizer_head_examiner[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;
      if (!isset($head_examiner_max_weightage[$value->assign_exam_teacher_student_id])) {
        $head_examiner_max_weightage[$value->assign_exam_teacher_student_id] = 0;
      }
      $head_examiner_max_weightage[$value->assign_exam_teacher_student_id] += ($value->weightage ?? 0);
    }

    // foreach($results_head_examiner as $key=>$value)
    // {
    //   $scutinizer_head_examiner[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;

    // }

    // $head_examiner_max_weightage = [];
    // foreach($scutinizer_head_examiner as $studentId => $studentQuestions) {
    //     $grouped = collect($studentQuestions)->groupBy(function($item) use ($questions) {
    //         $question = $questions->firstWhere('examination_question_id', $item->examination_question_id);
    //         return $question ? $question->examination_configuration_details_id : null;
    //     });
        
    //     $head_examiner_max_weightage[$studentId] = $grouped->map(function($sectionResults) {
    //         return $sectionResults->max('weightage') ?? 0;
    //     })->sum();
    // }


   /*End Head Examiner*/

   /*Review Head Examiner*/

    $teacher_student_review_head_examiner = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
        ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
        ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as aet', function($join) {
            $join->on('aet.teacher_id', '=', 'tsd.head_examiner')
                ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                ->where('aet.role_id', 5);
        })
        ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
        ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
        
        ->join('users as u', 'u.id', '=', 'aes.student_id')
        ->where('tsd.top_sheet_details_id', $topsheetId)
        ->select([
        'aets.*',
        'aes.assign_exam_student_id',
        'aes.student_id',
        'u.identification_number',
        'u.full_name',
        'u.fname',
        'u.lname',
        'u.user_img'
        ])
        ->get();

    $results_review_head_examiner = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
        ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
        ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
        ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
        ->join('adm_tran_assign_exam_teacher as aet', function($join) {
            $join->on('aet.teacher_id', '=', 'tsd.head_examiner')
                ->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id');
        })
        ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
        ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
        ->join('users as u', 'u.id', '=', 'aet.teacher_id')
        ->join('users as u_s', 'u_s.id', '=', 'aes.student_id')
        ->leftJoin('adm_tran_result_details_tab_entry as rdte', function($join) {
            $join->on('rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                ->on('rdte.examination_question_id', '=', 'eq.examination_question_id');
        })
        ->where('tsd.top_sheet_details_id',$topsheetId)
        ->select(
            [
            'rdte.result_details_tab_entry_id',
            'rdte.answer_status',
            'rdte.weightage',
            'rdte.negative_marks',

            'eq.examination_question_id',
            'aes.assign_exam_student_id',
            'aets.assign_exam_teacher_student_id',
            
            ]
        )
        ->get();

        // dd($results_review_head_examiner);

    $review_head_examiner = array();
    $review_head_examiner_max_weightage = [];

    foreach($results_review_head_examiner as $key=>$value)
    {
      $review_head_examiner[$value->assign_exam_teacher_student_id][$value->examination_question_id]=$value;
      if (!isset($review_head_examiner_max_weightage[$value->assign_exam_teacher_student_id])) {
        $review_head_examiner_max_weightage[$value->assign_exam_teacher_student_id] = 0;
      }
      $review_head_examiner_max_weightage[$value->assign_exam_teacher_student_id] += ($value->weightage ?? 0);
    }

    /*End Review Head Examiner*/

    $view_question_paper_link = '';
    
    if ($top_sheet_details) {
        if (!empty($top_sheet_details->pdf_question_paper)) {
            $view_question_paper_link = asset('lms_media/upload_question_paper/' . $top_sheet_details->pdf_question_paper);
        } else {
            $view_question_paper_link = route("myexams.questionPaperTemplate", [$top_sheet_details->examination_id, 'preview']);
        }
    } else {
        // Fallback if no questions found
        $view_question_paper_link = '#';
    }

    $calculated_total_marks = 0;
    $groupedQuestions = $questions->groupBy('examination_configuration_details_id');

    foreach ($groupedQuestions as $configDetailsId => $groupQuestions) {
        //$maxAttempt = $groupQuestions->first()->max_attempt_question ?? $groupQuestions->count();
        $maxAttempt = $groupQuestions->count();
        if ($maxAttempt == 0) {
            $maxAttempt = $groupQuestions->count();
        }
        $questionWeightage = $groupQuestions->first()->weightage ?? 0;
        $calculated_total_marks += ($maxAttempt * $questionWeightage);
    }

    $registrationNos = collect($teacher_student_review_scutinizer)->pluck('identification_number')->values()->toArray();
    $examinationId = $top_sheet_details->examination_id ?? null;

    $previousEvaluatorData = DB::table('adm_tran_assign_exam_teacher_student as aets')
        ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
        ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
        ->join('adm_tran_foil_registration_question_papper as frp', 'frp.foil_registration_question_papper_id', '=', 'aes.foil_registration_question_papper_id')
        ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'aet.exam_schedule_foil_id')
        ->join('adm_tran_top_sheet_details as tsd', 'tsd.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
        ->leftJoin('adm_tran_result_details_tab_entry as rdte', 'rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
        ->whereIn('frp.registration_no', $registrationNos)
        ->where('aet.role_id', 1) // evaluator
        ->when($examinationId, function($query, $examinationId) {
            return $query->where('frp.examination_id', $examinationId);
        })
        ->orderBy('frp.foil_registration_question_papper_id', 'desc')
        ->select(
            'frp.*',
            'esf.foil_number',
            'esf.foil_no',
            'tsd.top_sheet_details_id',
            'tsd.evaluator',
            'tsd.scrutinizer',
            'tsd.head_examiner',
            'aets.assign_exam_teacher_student_id',
            'aet.teacher_id as evaluator_id',
            'aes.student_id',
            'rdte.result_details_tab_entry_id',
            'rdte.examination_question_id',
            'rdte.answer_status',
            'rdte.weightage',
            'rdte.negative_marks'
        )  
        ->get()
        ->groupBy('frp.registration_no');
    
    $previous_results = [];
    $previousEvaluatorTotals = [];
    $studentPrevEvaluatorMap = [];

    foreach ($previousEvaluatorData as $registrationNo => $students) {
        foreach ($students as $data) {
            $atsId = $data->assign_exam_teacher_student_id;
            $qId   = $data->examination_question_id;
            $studentId = $data->student_id;

            if ($atsId && $qId) {
                $previous_results[$atsId.'_'.$qId][] = [
                    'weightage' => $data->weightage ?? 0,
                    'answer_status' => $data->answer_status,
                    'negative_marks' => $data->negative_marks,
                ];

                if (!isset($previousEvaluatorTotals[$atsId])) {
                    $previousEvaluatorTotals[$atsId] = 0;
                }
                $previousEvaluatorTotals[$atsId] += $data->weightage ?? 0;

                if (!isset($studentPrevEvaluatorMap[$studentId])) {
                    $studentPrevEvaluatorMap[$studentId] = $atsId;
                }
            }
        }
    }

    $previousEvaluator = DB::table('adm_tran_assign_exam_teacher_student as aets') 
        ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', 'aets.assign_exam_teacher__id') 
        ->join('users as u', 'u.id', 'aet.teacher_id') 
        ->whereIn('aets.assign_exam_teacher_student_id', array_values($studentPrevEvaluatorMap)) 
        ->where('aet.role_id', 1) 
        ->select('u.id','u.full_name')
        ->first();

    $this->data['previousEvaluator'] = $previousEvaluator;
    $this->data['previous_results'] = $previous_results;
    $this->data['previousEvaluatorTotals'] = $previousEvaluatorTotals;
    $this->data['studentPrevEvaluatorMap'] = $studentPrevEvaluatorMap;

    // dd($previous_results, $previousEvaluatorTotals, $studentPrevEvaluatorMap);

    $this->data['calculated_total_marks'] = $calculated_total_marks;
    $this->data['questions']        = $questions;
    $this->data['teacher_student']  = $teacher_student_evlutor;
    $this->data['results']          = $evaluator_result;
    $this->data['view_question_paper_link'] = $view_question_paper_link;
    $this->data['top_sheet_details']=$top_sheet_details;


    $this->data['teacher_student_scutinizer']  = $teacher_student_scutinizer;

    $this->data['results_scutinizer']          = $scutinizer_result;

    $this->data['teacher_student_review_scutinizer']  = $teacher_student_review_scutinizer;

    $this->data['results_review_scutinizer']          = $review_scutinizer_result;


    $this->data['teacher_student_head_examiner']  = $teacher_student_head_examiner;
    $this->data['teacher_student_review_head_examiner'] = $teacher_student_review_head_examiner;

    $this->data['results_head_examiner']          = $scutinizer_head_examiner;

    $this->data['evaluator_max_weightage'] = $evaluator_max_weightage;
    $this->data['scutinizer_max_weightage'] = $scutinizer_max_weightage;
    $this->data['head_examiner_max_weightage'] = $head_examiner_max_weightage;
    $this->data['review_scutinizer_max_weightage'] = $review_scutinizer_max_weightage;
    $this->data['review_head_examiner_max_weightage'] = $review_head_examiner_max_weightage;
    $this->data['results_review_head_examiner'] = $results_review_head_examiner;
    return view(view_teacher.'.evaluation.check_segrigation', $this->data);
  }


  /**
   * Helper method to determine fallback data source for display
   */
  private function getFallbackDataSourceRole($role_id, $current_role_id, $all_assigned_teachers)
  {
      // Only apply fallback logic if user is viewing their own role accordion and role > 1
      if ($role_id == $current_role_id && $current_role_id > 1) {
          if ($current_role_id == 2) {
              // Role 2 shows Role 1 data as fallback
              return 1;
          } elseif ($current_role_id == 3) {
              // Role 3 shows Role 2 data as fallback (or Role 1 if Role 2 doesn't exist)
              return $all_assigned_teachers->get(2) ? 2 : 1;
          }
      }
      
      // Default: show the role's own data
      return $role_id;
  }

    public function marksEdit(Request $request, $student_id = null)
    {
        if ($request->ajax()) {
            $student_data = null;
            $questions = [];
            $question_groups = [];
            $exam_summary = null;
            
            if ($student_id) {
                $assignExamStudentId = $student_id;
                $current_user_id = Auth::User()->id;
                
                // Check exam method first
                $exam_method = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
                    ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assignExamStudentId)
                    ->first(['e.exam_method'])->exam_method;

                    // dd( $exam_method);
                
                // Only proceed if it's offline exam
                if ($exam_method != 'on') {
                    // Get current teacher's role and assign_exam_teacher_id first
                    // $teacher_assignment = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
                    //     ->join('adm_tran_assign_exam_teacher as aet', function($join) use ($current_user_id) {
                    //         $join->on('aet.examination_id', '=', 'e.examination_id')
                    //             ->where('aet.teacher_id', $current_user_id);
                    //     })
                    //     ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assignExamStudentId)
                    //     ->first(['aet.role_id', 'aet.assign_exam_teacher_id', 'e.examination_id']);

                    $teacher_assignment = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
                        ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
                        ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                        ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aets.examination_id')
                        ->where('aets.assign_exam_student_id', $assignExamStudentId)
                        ->where('aet.teacher_id', $current_user_id)
                        ->select([
                            'aet.role_id',
                            'aet.assign_exam_teacher_id',
                            'aets.assign_exam_teacher_student_id',
                            'e.examination_id'
                        ])
                        ->first();

                    if (!$teacher_assignment) {
                        return response()->json(['error' => 'Teacher assignment not found for this examination']);
                    }
                    
                    // Get the current teacher's assign_exam_teacher_student_id
                    $current_teacher_student_assignment = AssignExamTeacherStudentModel::where('assign_exam_student_id', $assignExamStudentId)
                        ->where('examination_id', $teacher_assignment->examination_id)
                        ->where('assign_exam_teacher__id', $teacher_assignment->assign_exam_teacher_id)
                        ->first();
                    
                    if (!$current_teacher_student_assignment) {
                        return response()->json(['error' => 'Instructor-learner assignment not found']);
                    }
                    
                    $current_assign_exam_teacher_student_id = $current_teacher_student_assignment->assign_exam_teacher_student_id;
                    $current_role_id = $teacher_assignment->role_id;
                    
                    // Get exam summary with teacher-specific data
                    $exam_summary = AssignExamStudentModel::fromSub(function ($query) use ($assignExamStudentId, $current_assign_exam_teacher_student_id) {
                        $query->select(
                            'aes.assign_exam_student_id',
                            'e.question_paper_uploaded_file',
                            'aes.all_question_one_file_upload',
                            'aes.annoted_file',
                            'aes.examination_schedule_details_id',
                            'frqp.registration_no',
                            'e.examination_id',
                            'e.exam_type',
                            'e.result_process_status',
                            'e.exam_configuration_id',
                            'ec.exam_template_type',
                            'qps.name AS question_paper_set',
                            'ec.total_marks',
                            DB::raw('SUM(IF(rd.result_details_tab_entry_id, 1, 0)) AS total_checked'),
                            DB::raw('COALESCE(SUM(rd.weightage), 0) AS student_score')
                        )
                        ->from('adm_tran_assign_exam_student AS aes')
                        ->join('adm_tran_examination AS e', 'e.examination_id', '=', 'aes.examination_id')
                        ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                        ->leftJoin('adm_tran_result_details_tab_entry AS rd', function($join) use ($current_assign_exam_teacher_student_id) {
                            $join->on('rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
                                ->where('rd.assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id);
                        })
                        ->join('adm_mst_question_paper_set AS qps', 'qps.question_paper_set_id', '=', 'e.set_name_id')
                        ->join('adm_tran_foil_registration_question_papper AS frqp', 'frqp.foil_registration_question_papper_id', '=', 'aes.foil_registration_question_papper_id')
                        ->where('aes.assign_exam_student_id', $assignExamStudentId)
                        ->groupBy('e.examination_id');
                    }, 't1')
                    ->join('adm_mst_examination_configuration_details AS ecd', 'ecd.examination_configuration_id', '=', 't1.exam_configuration_id')
                    ->leftJoin('courses AS c', 'c.id', '=', 'ecd.course_id')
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
                        'ess.full_name AS student_name',
                        'ess.student_img AS student_img'
                    )
                    ->groupBy(
                        't1.assign_exam_student_id',
                        't1.question_paper_uploaded_file',
                        't1.all_question_one_file_upload',
                        't1.annoted_file',
                        't1.examination_schedule_details_id',
                        't1.registration_no',
                        't1.examination_id',
                        't1.exam_type',
                        't1.result_process_status',
                        't1.exam_configuration_id',
                        't1.exam_template_type',
                        't1.question_paper_set',
                        't1.total_marks',
                        't1.total_checked',
                        't1.student_score',
                        'es.schedule_title',
                        'en.name',
                        'ess.full_name',
                        'ess.student_img'
                    )
                    ->first();

                    if ($exam_summary) {
                        // Get question groups
                        $question_groups = ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
                            ->select(
                                'ecd.examination_configuration_details_id',
                                'ecd.group_name',
                                'ecd.max_attempt_question'
                            )
                            ->join('adm_mst_examination_configuration', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'ecd.examination_configuration_id')
                            ->join('adm_tran_examination', 'adm_tran_examination.exam_configuration_id', '=', 'adm_mst_examination_configuration.examination_configuration_id')
                            ->where('adm_tran_examination.examination_id', $exam_summary->examination_id)
                            ->orderBy('ecd.examination_configuration_details_id')
                            ->get();
                        
                        // Get ALL role assignments for this student to enable fallback
                        $all_role_assignments = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
                            ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
                            ->where('aets.assign_exam_student_id', $assignExamStudentId)
                            ->where('aets.examination_id', $teacher_assignment->examination_id)
                            ->select([
                                'aet.role_id',
                                'aets.assign_exam_teacher_student_id'
                            ])
                            ->get()
                            ->keyBy('role_id');
                        
                        // Determine fallback IDs based on current role
                        $scrutinizer_id = null;
                        $evaluator_id = null;
                        
                        if ($current_role_id == 3) { // Head Examiner
                            $scrutinizer_id = $all_role_assignments->get(2)->assign_exam_teacher_student_id ?? null;
                            $evaluator_id = $all_role_assignments->get(1)->assign_exam_teacher_student_id ?? null;
                        } elseif ($current_role_id == 2) { // Scrutinizer
                            $evaluator_id = $all_role_assignments->get(1)->assign_exam_teacher_student_id ?? null;
                        }
                        // Evaluator (role 1) has no fallback
                        
                        // Build COALESCE expressions dynamically
                        $coalesce_parts_id = ['rd_current.result_details_tab_entry_id'];
                        $coalesce_parts_weightage = ['rd_current.weightage'];
                        
                        if ($scrutinizer_id) {
                            $coalesce_parts_id[] = 'rd_prev1.result_details_tab_entry_id';
                            $coalesce_parts_weightage[] = 'rd_prev1.weightage';
                        }
                        
                        if ($evaluator_id && $current_role_id == 3) {
                            $coalesce_parts_id[] = 'rd_prev2.result_details_tab_entry_id';
                            $coalesce_parts_weightage[] = 'rd_prev2.weightage';
                        } elseif ($evaluator_id && $current_role_id == 2) {
                            // For scrutinizer, evaluator is prev1
                            $coalesce_parts_id[] = 'rd_prev1.result_details_tab_entry_id';
                            $coalesce_parts_weightage[] = 'rd_prev1.weightage';
                        }
                        
                        $coalesce_id_sql = 'COALESCE(' . implode(', ', $coalesce_parts_id) . ') as result_details_tab_entry_id';
                        $coalesce_weightage_sql = 'COALESCE(' . implode(', ', $coalesce_parts_weightage) . ') as student_score';
                        
                        // Build query with conditional joins
                        $questions = ExaminationQuestionModel::from('adm_tran_examination_question as eq')
                            ->select(
                                'eq.examination_question_id',
                                'eq.examination_configuration_details_id',
                                'eq.question_id',
                                DB::raw("CONCAT(qsr.sl_no,'.',COALESCE(CONCAT(qlable.lebel_txt,'.'), ''),eq.off_line_question_sl) AS label_text"),
                                'q.question_txt',
                                'q.question_img',
                                'q.question_type_id',
                                'eq.weightage',
                                'eq.negative_marks',
                                DB::raw($coalesce_id_sql),
                                DB::raw($coalesce_weightage_sql)
                            )
                            ->join('adm_off_line_question_lebel as qlable', 'qlable.off_line_question_lebel_id', '=', 'eq.off_line_question_lebel_id')
                            ->join('adm_off_line_question_sl as qsr', 'qsr.off_line_question_sl_id', '=', 'qlable.off_line_question_sl_id')
                            ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                            // Join current role's marks
                            ->leftJoin('adm_tran_result_details_tab_entry AS rd_current', function ($join) use($assignExamStudentId, $current_assign_exam_teacher_student_id) {
                                $join->on('rd_current.examination_question_id', '=', 'eq.examination_question_id')
                                    ->where('rd_current.assign_exam_student_id', $assignExamStudentId)
                                    ->where('rd_current.assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id);
                            });
                        
                        // Add fallback joins conditionally
                        if ($current_role_id == 3) { // Head Examiner
                            if ($scrutinizer_id) {
                                $questions->leftJoin('adm_tran_result_details_tab_entry AS rd_prev1', function ($join) use($assignExamStudentId, $scrutinizer_id) {
                                    $join->on('rd_prev1.examination_question_id', '=', 'eq.examination_question_id')
                                        ->where('rd_prev1.assign_exam_student_id', $assignExamStudentId)
                                        ->where('rd_prev1.assign_exam_teacher_student_id', $scrutinizer_id);
                                });
                            }
                            
                            if ($evaluator_id) {
                                $questions->leftJoin('adm_tran_result_details_tab_entry AS rd_prev2', function ($join) use($assignExamStudentId, $evaluator_id) {
                                    $join->on('rd_prev2.examination_question_id', '=', 'eq.examination_question_id')
                                        ->where('rd_prev2.assign_exam_student_id', $assignExamStudentId)
                                        ->where('rd_prev2.assign_exam_teacher_student_id', $evaluator_id);
                                });
                            }
                        } elseif ($current_role_id == 2) { // Scrutinizer
                            if ($evaluator_id) {
                                $questions->leftJoin('adm_tran_result_details_tab_entry AS rd_prev1', function ($join) use($assignExamStudentId, $evaluator_id) {
                                    $join->on('rd_prev1.examination_question_id', '=', 'eq.examination_question_id')
                                        ->where('rd_prev1.assign_exam_student_id', $assignExamStudentId)
                                        ->where('rd_prev1.assign_exam_teacher_student_id', $evaluator_id);
                                });
                            }
                        }
                        // Evaluator (role 1) has no fallback joins
                        
                        $questions = $questions
                            ->where('eq.examination_id', $exam_summary->examination_id)
                            ->orderBy('eq.examination_configuration_details_id')
                            ->orderBy('eq.examination_question_id')
                            ->get();

                        // Group questions by section
                        $questions_grouped = collect($questions)->groupBy('examination_configuration_details_id');
                        
                        // Build questions_by_section for the view
                        $questions_by_section = collect();
                        foreach($question_groups as $question_group) {
                            $group_questions = $questions_grouped->get($question_group->examination_configuration_details_id, collect());
                            
                            if($group_questions->count() > 0) {
                                $formatted_questions = $group_questions->map(function($question) use ($question_group) {
                                    return [
                                        'question_id' => $question->question_id,
                                        'examination_question_id' => $question->examination_question_id,
                                        'examination_configuration_details_id' => $question->examination_configuration_details_id,
                                        'question_weightage' => $question->weightage,
                                        'group_name' => $question_group->group_name,
                                        'max_attempt_question' => $question_group->max_attempt_question,
                                        'question_type_id' => $question->question_type_id,
                                        'marks_obtain' => $question->student_score,
                                        'result_details_tab_entry_id' => $question->result_details_tab_entry_id,
                                        'label_text' => $question->label_text
                                    ];
                                });
                                
                                $questions_by_section->put($question_group->group_name, collect($formatted_questions));
                            }
                        }
                        
                        // Calculate student_score based on max-attempt logic (respecting fallback)
                        $calc_student_score = 0;
                        
                        if ($questions_by_section && $questions_by_section->count() > 0) {
                            foreach ($questions_by_section as $section_questions) {
                                $arr = $section_questions->toArray();
                                //$max = $arr[0]['max_attempt_question'] ?? 0;
                                $max = 0;
                                
                                if ($max > 0) {
                                    // Sort by marks obtained (descending) to get highest marks first
                                    usort($arr, function($a, $b) {
                                        return ($b['marks_obtain'] ?? 0) <=> ($a['marks_obtain'] ?? 0);
                                    });
                                    
                                    // Take only top N questions based on max_attempt and sum them
                                    foreach (array_slice($arr, 0, $max) as $q) {
                                        $calc_student_score += floatval($q['marks_obtain'] ?? 0);
                                    }
                                } else {
                                    // If no max_attempt, sum all marks in section
                                    foreach ($arr as $q) {
                                        $calc_student_score += floatval($q['marks_obtain'] ?? 0);
                                    }
                                }
                            }
                        }
                        
                        // Set student_data
                        $student_data = $exam_summary;
                        $student_data->exam_method = $exam_method;
                        $student_data->current_assign_exam_teacher_student_id = $current_assign_exam_teacher_student_id;
                        $student_data->current_role_id = $current_role_id;
                        
                        // Override student_score with correctly calculated value
                        $student_data->student_score = $calc_student_score;
                    }
                } else {
                    return response()->json(['error' => 'This function is only for offline exams']);
                }
            }
            
            // Pass additional variables separately for blade compatibility
            $assign_exam_teacher_student_id = $student_data->current_assign_exam_teacher_student_id ?? null;
            $current_role_id = $student_data->current_role_id ?? null;
            
            $formHtml = view(view_teacher.'.evaluation.marks_edit', compact('student_data', 'questions_by_section', 'assign_exam_teacher_student_id', 'current_role_id'))->render();
            return response()->json([
                'html' => $formHtml,
                'action' => route('teacher.examination.save_marks')
            ]);
        }
        
        return response()->json(['error' => 'Invalid request']);
    }

    public function save_marks_edit(Request $request)
    {
        $teacherId = Auth::User()->id;
        $assign_exam_student_id = $request->assign_exam_student_id;
        $examination_id = $request->examination_id;
        $exam_configuration_id = $request->exam_configuration_id;
        $examination_schedule_details_id = $request->examination_schedule_details_id;
        $registration_no = $request->registration_no;

        // 🔍 DEBUG: Log initial request data
        \Log::info('🔵 Tab2 Debug - Starting marks save process:', [
            'teacher_id' => $teacherId,
            'assign_exam_student_id' => $assign_exam_student_id,
            'examination_id' => $examination_id,
            'exam_configuration_id' => $exam_configuration_id,
            'questions_count' => count($request->questions ?? [])
        ]);

        $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();

        if (!$assign_exam_student) {
            $errorMsg = 'Assign exam learner record not found';
            \Log::error('🔴 Tab2 Debug - ' . $errorMsg, ['assign_exam_student_id' => $assign_exam_student_id]);
            throw new Exception($errorMsg);
        }

        $latest_role = AssignExamTeacherModel::where('teacher_id', $teacherId)->where('examination_id', $examination_id)->orderBy('assign_exam_teacher_id', 'DESC')->first(['role_id', 'assign_exam_teacher_id']);

        $role_id = $latest_role->role_id;

        // 🧩 Get current teacher assignment
        // $current_teacher_assignment = AssignExamTeacherModel::where('examination_id', $examination_id)
        //     ->where('teacher_id', $teacherId)
        //     ->first(['role_id', 'assign_exam_teacher_id']);

        $current_role_id = $request->current_role_id ?? null;
        $current_teacher_assignment = AssignExamTeacherModel::where('examination_id', $examination_id)
            ->where('teacher_id', $teacherId)
            ->where('role_id', $current_role_id)
            ->first(['role_id', 'assign_exam_teacher_id']);

        if (!$current_teacher_assignment) {
            $errorMsg = 'Teacher assignment not found for this examination';
            \Log::error('🔴 Tab2 Debug - ' . $errorMsg, [
                'teacher_id' => $teacherId,
                'current_role_id' => $current_role_id,
                'examination_id' => $examination_id
            ]);
            throw new Exception($errorMsg);
        }

        $current_assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
            ->where('examination_id', $examination_id)
            ->where('assign_exam_teacher__id', $current_teacher_assignment->assign_exam_teacher_id)
            ->first();

        if (!$current_assign_exam_teacher_student) {
            $errorMsg = 'Instructor-learner assignment not found for this examination';
            \Log::error('🔴 Tab2 Debug - ' . $errorMsg, [
                'assign_exam_student_id' => $assign_exam_student_id,
                'assign_exam_teacher_id' => $current_teacher_assignment->assign_exam_teacher_id
            ]);
            throw new Exception($errorMsg);
        }

        $current_assign_exam_teacher_student_id = $current_assign_exam_teacher_student->assign_exam_teacher_student_id;

        // 🔍 DEBUG: Log incoming questions data
        \Log::info('🟡 Tab2 Debug - Incoming questions data:', [
            'raw_questions' => $request->questions,
            'question_ids' => array_column($request->questions ?? [], 'question_id'),
            'examination_question_ids' => array_column($request->questions ?? [], 'examination_question_id')
        ]);

        // 🧭 IMPROVED: Prefill examination_question_id with better error handling
        $question_ids = array_column($request->questions ?? [], 'question_id');
        
        if (empty($question_ids)) {
            $errorMsg = 'No question IDs found in request';
            \Log::error('🔴 Tab2 Debug - ' . $errorMsg);
            throw new Exception($errorMsg);
        }

        \Log::info('🟡 Tab2 Debug - Looking for examination questions in database:', [
            'examination_id' => $examination_id,
            'question_ids' => $question_ids,
            'unique_question_ids_count' => count(array_unique($question_ids))
        ]);

        // Get examination question mapping with detailed logging
        $examQuestions = ExaminationQuestionModel::where('examination_id', $examination_id)
            ->whereIn('question_id', $question_ids)
            ->get(['examination_question_id', 'question_id', 'examination_id']);

        \Log::info('🟡 Tab2 Debug - Examination questions found in database:', [
            'found_records_count' => $examQuestions->count(),
            'found_records' => $examQuestions->toArray()
        ]);

        $examQuestionMap = $examQuestions->pluck('examination_question_id', 'question_id')->toArray();

        \Log::info('🟡 Tab2 Debug - Examination question mapping created:', [
            'map_count' => count($examQuestionMap),
            'examQuestionMap' => $examQuestionMap
        ]);

        // Process questions with detailed logging
        $questions = $request->questions;
        $processed_questions = [];
        
        foreach ($questions as $key => &$q) {
            $question_id = $q['question_id'];
            
            // Log original values
            $original_exam_question_id = $q['examination_question_id'] ?? null;
            $mapped_exam_question_id = $examQuestionMap[$question_id] ?? null;
            
            // Determine final examination_question_id
            if (!empty($original_exam_question_id) && $original_exam_question_id > 0) {
                $final_exam_question_id = $original_exam_question_id;
                $source = 'original_request';
            } elseif (!empty($mapped_exam_question_id)) {
                $final_exam_question_id = $mapped_exam_question_id;
                $source = 'database_mapping';
            } else {
                $final_exam_question_id = null;
                $source = 'not_found';
                \Log::warning('🟠 Tab2 Debug - No examination_question_id found for question:', [
                    'question_id' => $question_id,
                    'examination_id' => $examination_id,
                    'original_value' => $original_exam_question_id,
                    'mapped_value' => $mapped_exam_question_id
                ]);
            }
            
            $q['examination_question_id'] = $final_exam_question_id;
            
            // Store processing details for logging
            $processed_questions[] = [
                'question_id' => $question_id,
                'original_examination_question_id' => $original_exam_question_id,
                'mapped_examination_question_id' => $mapped_exam_question_id,
                'final_examination_question_id' => $final_exam_question_id,
                'source' => $source
            ];
        }
        unset($q); // important for reference cleanup

        \Log::info('🟢 Tab2 Debug - Questions processing summary:', $processed_questions);

        // ✅ Properly merge back into Request
        $request->merge(['questions' => $questions]);

        // 🔍 DEBUG: Log final questions data before database operations
        \Log::info('🔵 Tab2 Debug - Final questions before database operations:', [
            'processed_questions' => $questions,
            'current_assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id
        ]);

        try {
            $processed_count = 0;
            $updated_count = 0;
            $created_count = 0;
            
            foreach ($request->questions as $question) {
                $processed_count++;
                
                // Determine answer status
                if ((int)$question['question_marks'] <= 0) {
                    $answer_status = 'i';
                } elseif ($question['question_marks'] < $question['weightage']) {
                    $answer_status = 'p';
                } else {
                    $answer_status = 'c';
                }

                $insert_inputs = [
                    'assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id,
                    'assign_exam_student_id' => $assign_exam_student_id,
                    'examination_id' => $examination_id,
                    'exam_configuration_id' => $exam_configuration_id,
                    'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                    'student_id' => $assign_exam_student->student_id ?? 0,
                    'question_id' => $question['question_id'],
                    'examination_question_id' => $question['examination_question_id'],
                    'question_type_id' => $question['question_type'],
                    'answer_status' => $answer_status,
                    'weightage' => $question['question_marks'],
                    'created_by' => $teacherId,
                ];

                $update_inputs = [
                    'assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id,
                    'weightage' => $question['question_marks'],
                    'answer_status' => $answer_status,
                    'updated_by' => $teacherId,
                ];

                \Log::info('🟡 Tab2 Debug - Processing question database operation:', [
                    'question_id' => $question['question_id'],
                    'examination_question_id' => $question['examination_question_id'],
                    'question_marks' => $question['question_marks'],
                    'answer_status' => $answer_status
                ]);

                // 🔥 FIXED: Include examination_question_id in the WHERE clause
                $result_object = ExaminationResultTabModel::where('assign_exam_student_id', $assign_exam_student_id)
                    ->where('question_id', $question['question_id'])
                    ->where('examination_question_id', $question['examination_question_id']) // ← THIS IS CRITICAL
                    ->where('assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id);

                if ($result_object->exists()) {
                    $existing_record = $result_object->first();
                    $updateId = $existing_record->result_details_tab_entry_id;
                    
                    \Log::info('🟡 Tab2 Debug - Updating existing record:', [
                        'update_id' => $updateId,
                        'existing_weightage' => $existing_record->weightage,
                        'new_weightage' => $update_inputs['weightage'],
                        'examination_question_id' => $question['examination_question_id']
                    ]);
                    
                    $result_object->update($update_inputs);
                    ActivityLog::create_activity_log('update', 'Result Details', $updateId);
                    $updated_count++;
                } else {
                    \Log::info('🟡 Tab2 Debug - Creating new record:', [
                        'insert_inputs' => $insert_inputs
                    ]);
                    
                    $insertId = ExaminationResultTabModel::insertGetId($insert_inputs);
                    ActivityLog::create_activity_log('create', 'Result Details', $insertId);
                    $created_count++;
                    
                    \Log::info('🟢 Tab2 Debug - New record created:', [
                        'insert_id' => $insertId,
                        'examination_question_id' => $question['examination_question_id']
                    ]);
                }
            }

            \Log::info('🟢 Tab2 Debug - Questions processing completed:', [
                'processed_count' => $processed_count,
                'updated_count' => $updated_count,
                'created_count' => $created_count
            ]);

            // ✅ Update paper checking status
            AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
                ->where('examination_id', $examination_id)
                ->where('assign_exam_teacher__id', $current_teacher_assignment->assign_exam_teacher_id)
                ->update(['paper_checking_status' => $request->action_type]);

            \Log::info('🟢 Tab2 Debug - Paper checking status updated:', [
                'action_type' => $request->action_type
            ]);

            // ✅ Calculate total marks for this teacher - FIXED to include all records
            $total_marks_result = ExaminationResultTabModel::select(DB::raw('SUM(weightage) AS total_marks'))
                ->where('assign_exam_student_id', $assign_exam_student_id)
                ->where('assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id)
                ->first();

            $total_marks = $total_marks_result->total_marks ?? 0;

            \Log::info('🟢 Tab2 Debug - Total marks calculated:', [
                'total_marks' => $total_marks,
                'current_assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id,
                'records_count' => ExaminationResultTabModel::where('assign_exam_student_id', $assign_exam_student_id)
                    ->where('assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id)
                    ->count()
            ]);

            if ($total_marks > 0) {
                if (!$examination_schedule_details_id || $examination_schedule_details_id <= 0) {
                    $examination_schedule_details_id = $assign_exam_student->examination_schedule_details_id ?? null;
                }

                if (!$registration_no) {
                    if ($assign_exam_student->foil_registration_question_papper_id) {
                        $registration_no = FoilRegistrationQuestionPapperModel::where('foil_registration_question_papper_id', $assign_exam_student->foil_registration_question_papper_id)
                            ->value('registration_no');
                    }
                }

                \Log::info('🟡 Tab2 Debug - Preparing Tab2 data:', [
                    'examination_schedule_details_id' => $examination_schedule_details_id,
                    'registration_no' => $registration_no,
                    'total_marks' => $total_marks
                ]);

                if ($examination_schedule_details_id && $registration_no) {
                    $result_final_object = Tab2::where('examination_schedule_details_id', $examination_schedule_details_id)
                        ->where('registration_no', $registration_no)
                        ->where('created_by', $teacherId);

                    $insert_tab2_inputs = [
                        'examination_schedule_details_id' => $examination_schedule_details_id,
                        'registration_no' => $registration_no,
                        'marks_type' => 't',
                        'marks' => $total_marks,
                        'client_id' => Auth::User()->client_id,
                        'created_by' => $teacherId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $update_tab2_inputs = [
                        'marks' => $total_marks,
                        'updated_by' => $teacherId,
                        'updated_at' => now(),
                    ];

                    if ($result_final_object->exists()) {
                        $result_final_object->update($update_tab2_inputs);
                        ActivityLog::create_activity_log('update', 'Tab2 Details', '-100');
                        \Log::info('🟢 Tab2 Debug - Tab2 record updated');
                    } else {
                        $insertId = Tab2::create($insert_tab2_inputs)->tab2_id;
                        ActivityLog::create_activity_log('create', 'Tab2 Details', $insertId);
                        \Log::info('🟢 Tab2 Debug - New Tab2 record created:', ['tab2_id' => $insertId]);
                    }
                } else {
                    \Log::warning('🟠 Tab2 Debug - Missing required data for Tab2:', [
                        'examination_schedule_details_id' => $examination_schedule_details_id,
                        'registration_no' => $registration_no
                    ]);
                }
            }

            \Log::info('🎉 Tab2 Debug - Marks save process completed successfully');

            // ✅ Return JSON for modal
            if ($request->ajax()) {
                return Response::json([
                    'success' => 1, 
                    'message' => 'Marks Updated Successfully', 
                    'reload' => true,
                    'debug' => [
                        'processed' => $processed_count,
                        'updated' => $updated_count,
                        'created' => $created_count,
                        'total_marks' => $total_marks,
                        'records_count' => ExaminationResultTabModel::where('assign_exam_student_id', $assign_exam_student_id)
                            ->where('assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id)
                            ->count()
                    ]
                ]);
            }

            Session::flash('success', trans('flash.Done', ['module' => 'Marks Entry']));
            Session::flash('success_details', trans('flash.CompletedSuccessfully', ['title' => 'Marks Entry']));
            return redirect()->back();

        } catch (Exception $e) {
            \Log::error('🔴 Tab2 Debug - Exception occurred:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'teacher_id' => $teacherId,
                'assign_exam_student_id' => $assign_exam_student_id,
                'examination_id' => $examination_id,
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax()) {
                return Response::json([
                    'success' => 0, 
                    'message' => 'Error occurred while saving marks: ' . $e->getMessage(),
                    'debug_info' => [
                        'teacher_id' => $teacherId,
                        'assign_exam_student_id' => $assign_exam_student_id
                    ]
                ]);
            }

            return redirect()->back()->with('error', 'Error occurred while saving marks: ' . $e->getMessage());
        }
    }

  public function saveRoleMarks_back(Request $request)
  {
      try {
          $examination_id = $request->examination_id;
          $role_id = $request->role_id;
          $marks_data = $request->marks_data;
          $current_user_id = Auth::id();

          // Ensure exam_configuration_id is set
          $exam_config_details_id = $request->exam_configuration_id ?? $request->examination_configuration_details_id;

          \Log::info('SaveRoleMarks - Starting Process', [
              'examination_id' => $examination_id,
              'exam_config_details_id' => $exam_config_details_id,
              'role_id' => $role_id,
              'marks_data_count' => count($marks_data ?? [])
          ]);

          if (!$examination_id || !$role_id || !$marks_data || !is_array($marks_data)) {
              \Log::error('SaveRoleMarks - Invalid input data');
              return response()->json(['status' => false, 'message' => 'Invalid input data provided']);
          }

          // Get teacher assignment
          $assign_exam_teacher = AssignExamTeacherModel::where('examination_id', $examination_id)
              ->where('teacher_id', $current_user_id)
              ->where('role_id', $role_id)
              ->first();

          if (!$assign_exam_teacher) {
              \Log::error('SaveRoleMarks - Teacher assignment not found', [
                  'examination_id' => $examination_id,
                  'teacher_id' => $current_user_id,
                  'role_id' => $role_id
              ]);
              return response()->json(['status' => false, 'message' => 'Teacher assignment not found for this examination and role']);
          }

          DB::beginTransaction();

          $total_saved = 0;
          $total_skipped = 0;
          $zero_marks_processed = 0;
          $detailed_errors = [];

          foreach ($marks_data as $student_data) {
              if (!isset($student_data['assign_exam_student_id']) || !isset($student_data['questions'])) {
                  $total_skipped++;
                  continue;
              }

              $assign_exam_student_id = $student_data['assign_exam_student_id'];

            $assignExamStudent = AssignExamStudentModel::find($assign_exam_student_id);
            if (!$assignExamStudent) {
                $detailed_errors[] = "AssignExamStudent {$assign_exam_student_id} not found";
                $total_skipped++;
                continue;
            }
            $actual_student_id = $assignExamStudent->student_id;

              // Teacher-Student assignment
              $teacher_student_assignment = AssignExamTeacherStudentModel::firstOrCreate(
                  [
                      'examination_id' => $examination_id,
                      'assign_exam_student_id' => $assign_exam_student_id,
                      'assign_exam_teacher__id' => $assign_exam_teacher->assign_exam_teacher_id
                  ],
                  [
                      'paper_checking_status' => 'p',
                      'created_at' => now(),
                      'updated_at' => now()
                  ]
              );

              foreach ($student_data['questions'] as $qData) {
                  $examination_question_id = $qData['question_id'];
                  $marks_obtain = floatval($qData['marks_obtain']);
                  $examination_configuration_details_id = $qData['examination_configuration_details_id'] ?? $exam_config_details_id;

                  if ($marks_obtain === 0.0) {
                      $zero_marks_processed++;
                  }

                  // Fetch actual question
                  $exam_question = ExaminationQuestionModel::find($examination_question_id);
                  if (!$exam_question) {
                      $detailed_errors[] = "Learner {$assign_exam_student_id}: ExaminationQuestion {$examination_question_id} not found";
                      $total_skipped++;
                      continue;
                  }

                  $actual_question_id = $exam_question->question_id;
                  $question_weightage = floatval($exam_question->weightage ?? 0);
                  $question_type_id = QuestionModel::where('question_id', $actual_question_id)
                      ->value('question_type_id') ?? 1;

                  $answer_status = $marks_obtain >= $question_weightage && $question_weightage > 0
                      ? 'c'
                      : ($marks_obtain > 0 ? 'p' : 'i');

                  $saveData = [
                      'assign_exam_teacher_student_id' => $teacher_student_assignment->assign_exam_teacher_student_id,
                      'assign_exam_student_id' => $assign_exam_student_id,
                      'examination_id' => $examination_id,
                      'exam_configuration_id' => $exam_config_details_id ?? 0,
                      'examination_configuration_details_id' => $examination_configuration_details_id,
                      'student_id' => $actual_student_id,
                      'question_id' => $actual_question_id,
                      'examination_question_id' => $examination_question_id,
                      'question_type_id' => $question_type_id,
                      'answer_status' => $answer_status,
                      'weightage' => $marks_obtain,
                      'created_by' => $current_user_id,
                      'updated_by' => $current_user_id,
                      'created_at' => now(),
                      'updated_at' => now()
                  ];

                  $whereData = [
                      'assign_exam_teacher_student_id' => $teacher_student_assignment->assign_exam_teacher_student_id,
                      'assign_exam_student_id' => $assign_exam_student_id,
                      'examination_question_id' => $examination_question_id
                  ];

                  try {
                      ExaminationResultTabModel::updateOrCreate($whereData, $saveData);
                      $total_saved++;
                  } catch (\Exception $e) {
                      \Log::error('SaveRoleMarks - Database Exception', ['error' => $e->getMessage()]);
                      $detailed_errors[] = "Learner {$assign_exam_student_id}, Question {$actual_question_id}: {$e->getMessage()}";
                      $total_skipped++;
                      continue;
                  }
              }

              // Mark student as completed
              $teacher_student_assignment->update(['paper_checking_status' => 'c', 'updated_at' => now()]);
          }

          DB::commit();

          return response()->json([
              'status' => true,
              'message' => "Marks processing completed for Role {$role_id}. Saved: {$total_saved}, Skipped: {$total_skipped}, Zero marks processed: {$zero_marks_processed}",
              'data' => [
                  'total_saved' => $total_saved,
                  'total_skipped' => $total_skipped,
                  'zero_marks_processed' => $zero_marks_processed,
                  'detailed_errors' => $detailed_errors
              ]
          ]);
      } catch (\Exception $e) {
          DB::rollBack();
          \Log::error('SaveRoleMarks - Critical Error', ['error' => $e->getMessage()]);
          return response()->json([
              'status' => false,
              'message' => 'Error saving marks: ' . $e->getMessage()
          ]);
      }
  }

    public function saveRoleMarks(Request $request)
    {
        try {
            $topsheetId = $request->topsheet_id;
            $marks_data = $request->marks_data;
            
            // Decode JSON string if it's a string
            if (is_string($marks_data)) {
                $marks_data = json_decode($marks_data, true);
            }
            
            $current_user_id = Auth::id();

            if (!$topsheetId || !$marks_data || !is_array($marks_data)) {
                return response()->json(['status' => false, 'message' => 'Invalid input data provided']);
            }

            // Get top sheet details to identify role
            $top_sheet_details = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                ->where('tsd.top_sheet_details_id', $topsheetId)
                ->select(['tsd.*'])
                ->first();

            if (!$top_sheet_details) {
                return response()->json(['status' => false, 'message' => 'Top sheet details not found']);
            }

            // Determine role
            $role_id = null;
            $role_name = '';
            
            if ($current_user_id == $top_sheet_details->scrutinizer) {
                $role_id = 2;
                $role_name = 'Scrutinizer';
            } elseif ($current_user_id == $top_sheet_details->head_examiner) {
                $role_id = 3;
                $role_name = 'Head Examiner';
            } else {
                return response()->json(['status' => false, 'message' => 'You are not authorized for this role']);
            }

            DB::beginTransaction();

            // Prepare bulk insert data
            $bulkInsertData = [];
            $timestamp = now();

            // Get examination questions for validation
            $questions = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
                ->join('adm_tran_examination_question as eq', 'eq.examination_id', '=', 'e.examination_id')
                ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
                ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                ->where('tsd.top_sheet_details_id', $topsheetId)
                ->select([
                    'eq.examination_question_id',
                    'eq.question_id',
                    'eq.weightage',
                    'e.examination_id',
                    'e.exam_configuration_id',
                    'ecd.examination_configuration_details_id',
                    'q.question_type_id'
                ])
                ->get()
                ->keyBy('examination_question_id');

            // Get teacher-student assignments based on role
            $teacher_student_query = TopSheetDetailModel::from('adm_tran_top_sheet_details as tsd')
                ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id')
                ->join('adm_tran_assign_exam_teacher as aet', function($join) use ($role_id, $top_sheet_details) {
                    if ($role_id == 2) {
                        $join->on('aet.teacher_id', '=', 'tsd.scrutinizer');
                    } else {
                        $join->on('aet.teacher_id', '=', 'tsd.head_examiner');
                    }
                    $join->on('aet.exam_schedule_foil_id', '=', 'tsd.exam_schedule_foil_id');
                })
                ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id')
                ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                ->where('tsd.top_sheet_details_id', $topsheetId)
                ->select([
                    'aets.assign_exam_teacher_student_id',
                    'aes.assign_exam_student_id',
                    'aes.student_id'
                ])
                ->get()
                ->keyBy('assign_exam_student_id');

            $total_saved = 0;
            $total_skipped = 0;
            $zero_marks_processed = 0;
            $detailed_errors = [];

            // Process marks data
            foreach ($marks_data as $student_data) {
                if (!isset($student_data['assign_exam_student_id']) || !isset($student_data['questions'])) {
                    $total_skipped++;
                    continue;
                }

                $assign_exam_student_id = $student_data['assign_exam_student_id'];
                
                // Get teacher-student assignment
                $teacher_student = $teacher_student_query->get($assign_exam_student_id);
                
                if (!$teacher_student) {
                    $detailed_errors[] = "Instructor-learner assignment not found for Learner {$assign_exam_student_id}";
                    $total_skipped++;
                    continue;
                }

                foreach ($student_data['questions'] as $qData) {
                    $examination_question_id = $qData['question_id'];
                    $marks_obtain = floatval($qData['marks_obtain']);

                    // Get question details
                    $question = $questions->get($examination_question_id);
                    
                    if (!$question) {
                        $detailed_errors[] = "Question {$examination_question_id} not found";
                        $total_skipped++;
                        continue;
                    }

                    if ($marks_obtain === 0.0) {
                        $zero_marks_processed++;
                    }

                    $question_weightage = floatval($question->weightage ?? 0);
                    $answer_status = $marks_obtain >= $question_weightage && $question_weightage > 0
                        ? 'c'
                        : ($marks_obtain > 0 ? 'p' : 'i');

                    $bulkInsertData[] = [
                        'assign_exam_teacher_student_id' => $teacher_student->assign_exam_teacher_student_id,
                        'assign_exam_student_id' => $assign_exam_student_id,
                        'examination_id' => $question->examination_id,
                        'exam_configuration_id' => $question->exam_configuration_id,
                        'examination_configuration_details_id' => $question->examination_configuration_details_id,
                        'student_id' => $teacher_student->student_id,
                        'question_id' => $question->question_id,
                        'examination_question_id' => $examination_question_id,
                        'question_type_id' => $question->question_type_id ?? 1,
                        'answer_status' => $answer_status,
                        'weightage' => $marks_obtain,
                        'negative_marks' => 0,
                        'created_by' => $current_user_id,
                        'updated_by' => $current_user_id,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp
                    ];

                    $total_saved++;
                }

                // Update teacher-student assignment status
                AssignExamTeacherStudentModel::where('assign_exam_teacher_student_id', $teacher_student->assign_exam_teacher_student_id)
                    ->update([
                        'paper_checking_status' => 'c',
                        'updated_at' => $timestamp
                    ]);
            }

            // Single bulk insert/update query
            if (!empty($bulkInsertData)) {
                foreach ($bulkInsertData as $data) {
                    ExaminationResultTabModel::updateOrCreate(
                        [
                            'assign_exam_teacher_student_id' => $data['assign_exam_teacher_student_id'],
                            'assign_exam_student_id' => $data['assign_exam_student_id'],
                            'examination_question_id' => $data['examination_question_id']
                        ],
                        $data
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => "Marks saved successfully for {$role_name}. Saved: {$total_saved}, Skipped: {$total_skipped}",
                'data' => [
                    'role_name' => $role_name,
                    'total_saved' => $total_saved,
                    'total_skipped' => $total_skipped,
                    'zero_marks_processed' => $zero_marks_processed,
                    'detailed_errors' => $detailed_errors
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Error saving marks: ' . $e->getMessage()
            ]);
        }
    }



}