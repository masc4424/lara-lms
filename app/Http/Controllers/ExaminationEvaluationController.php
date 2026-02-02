<?php
namespace App\Http\Controllers;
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
use App\RoleModel;
use App\Models\ActivityLog;
use App\Models\ExamScheduleFoilModel;
use App\AssignExamTeacherStudentModel;
use App\AssignExamTeacherModel;
use App\ExaminationQuestionModel;
use App\CourseUser;
use App\AssignExamStudentModel;
use App\ExaminationResultDetailsModel;
use App\Models\FoilRegistrationQuestionPapperModel;
use App\Models\Tab2;
use App\Models\ExaminationResultTabModel;


class ExaminationEvaluationController extends Controller
{
  public function index(Request $request)
  {
    if(!permissionCheck(['evaluation','All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      /*$sql = 'SELECT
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

      $results = DB::select($sql);*/


        $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();

      $results = ExamScheduleFoilModel::select('aet.teacher_id',
          'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
          'tsd.top_sheet_details_id',   
          DB::raw('(SELECT COUNT(ates.assign_exam_student_id) 
              FROM adm_tran_examination ate
              JOIN adm_mst_examination_configuration amec ON ate.exam_configuration_id = amec.examination_configuration_id
              JOIN adm_tran_assign_exam_student ates ON amec.examination_schedule_details_id = ates.examination_schedule_details_id
              WHERE amec.examination_schedule_details_id = esd.examination_schedule_details_id
              AND ates.examination_id = ate.examination_id) as total_foil_student'),
          DB::raw('(SELECT COUNT(DISTINCT ates.assign_exam_student_id) 
              FROM adm_tran_examination ate
              JOIN adm_mst_examination_configuration amec ON ate.exam_configuration_id = amec.examination_configuration_id
              JOIN adm_tran_assign_exam_student ates ON amec.examination_schedule_details_id = ates.examination_schedule_details_id
              WHERE amec.examination_schedule_details_id = esd.examination_schedule_details_id
              AND ates.examination_id = ate.examination_id
              AND ates.attendence_status = "p") as present_student'),
          'v.name as venue_name',
          DB::raw('CONCAT(c.title, " (", c.course_code, ")") as course_name'),
          'adm_tran_exam_schedule_foil.foil_no',
          DB::raw('CONCAT(en.name," (",es.schedule_title,")") as name'),
          DB::raw("DATE_FORMAT(es.start_date, '%d-%m-%Y') as schedule"),
          // DB::raw('"n" as is_active'),
          DB::raw('"" as marks'),
          DB::raw('"" as duration'),
          'aes.examination_id',
        //   'ate.exam_type'
        DB::raw('COALESCE(ate.exam_type, "e") as exam_type')
      )
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'adm_tran_exam_schedule_foil.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'es.examination_name_id')
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')


      
      ->join('adm_tran_exam_schedule_student as ess', function ($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->whereColumn('es.examination_schedule_id', '=', 'ess.examination_schedule_id');
      })

      
      ->join('courses as c',function($join){
        $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
        ->on('c.term_id','es.term_id');
      })
      ->join('adm_tran_venue as v', 'v.venue_id', '=', 'adm_tran_exam_schedule_foil.venue_id')


      ->leftJoin('adm_tran_assign_exam_student as aes', function ($join) {
          $join->on('aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
              ->where('aes.attendence_status', '=', 'p');
      })

      ->leftjoin('adm_tran_assign_exam_teacher_student as aets', function($join){
        $join->on('aets.examination_id','=', 'aes.examination_id')
        ->on('aets.assign_exam_student_id','=', 'aes.assign_exam_student_id');
      })

      ->leftjoin('adm_tran_assign_exam_teacher as aet', function($join){
        $join->on('aet.examination_id','=', 'aets.examination_id')
        ->on('aet.assign_exam_teacher_id','=', 'aets.assign_exam_teacher__id');
      })
      ->leftJoin('adm_tran_examination as ate', 'ate.examination_id', '=', 'aes.examination_id')

      ->leftJoin('adm_tran_top_sheet_details as tsd', function($join) {
        $join->on('tsd.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id');
      })


      ->where('es.client_id', '=', Auth::user()->client_id)
      ->whereNotNull('aes.assign_exam_student_id');

      
      if($loginrole->show_partial_data == 'y')
      {
        $results = $results->where('aet.teacher_id', Auth::user()->id);

      }
    

      $results = $results
        ->groupBy('adm_tran_exam_schedule_foil.exam_schedule_foil_id')
        ->orderBy('adm_tran_exam_schedule_foil.exam_schedule_foil_id', 'desc');

      if($request->sort_by){
        if($request->sort_by == 'date_asc') {
          $results = $results->orderBy('esd.created_at', 'asc');
        } else if($request->sort_by == 'date_dsc') {
          $results = $results->orderBy('esd.created_at', 'desc');
        } else {
          $results = $results->orderBy('esd.created_at', 'desc');
        }
      }
      if($request->input('exam_name')) {
        $results = $results->where('es.schedule_title', 'like', '%' . $request->input('exam_name') . '%');
      }
      if ($request->input('search.value')) {
        $results = $results->get();
      }
      if(permissionCheck(['evaluate', 'All Permission'])){
        $evaluate = true;
      } else{
        $evaluate = false;
      }
      return DataTables::of($results)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($evaluate){
            $buttons = '<div class="dropdown">
                            <button class="btn btn-icon rounded-pill dropdown-toggle hide-arrow" type="button" id="actionMenu'.$row->examination_id.'" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="actionMenu'.$row->examination_id.'">';

            if($evaluate){
                $buttons .= '<li>
                                <a class="dropdown-item" href="'.route("examination.evaluation_details", $row->exam_schedule_foil_id).'">
                                    Evaluate
                                </a>
                            </li>';
            }

            $segregateUrl = route("examination.segregate_details", [
                'exam_type' => $row->exam_type,
                'examination_id' => $row->examination_id
            ]);

            $buttons .= '<li>
                            <a class="dropdown-item" href="'.$segregateUrl.'">
                                Bulk Marks Entry
                            </a>
                        </li>';

            $segregateMarksUrl = route("examination.segregate_marks", [
                'exam_type' => $row->exam_type,
                'examination_id' => $row->examination_id,
                'topsheetId' => $row->top_sheet_details_id
            ]);

            $buttons .= '<li>
                            <a class="dropdown-item" href="'.$segregateMarksUrl.'">Segregate</a>
                        </li>';

            $buttons .= '</ul></div>';

            return $buttons;
        })
        ->rawColumns(['action'])
        ->make(true);
    } else {
      $this->data = [];
      return view(view_admin.'.evaluation.index',$this->data);
    } 
  }
  public function evaluation_details(Request $request, $id)
  {
    if(!permissionCheck(['exam_management','All Permission'])){
      //return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $foilId = $id;
    if($request->ajax()) 
    {
      $teacherId = Auth::User()->id;
      /*$sql = 'SELECT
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
              WHERE `es`.`client_id` = '.Auth::user()->client_id.' AND frqp.exam_schedule_foil_id = '.$foilId.' AND (aes.attendence_status = "p" )';*/

      //$foilId = 1; // Replace this with the actual foil ID

      $results = ExamScheduleFoilModel::select(
          'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
          'v.name as venue_name',
          'c.title as course_name',
          'adm_tran_exam_schedule_foil.foil_no',
          'es.schedule_title',
          'ess.full_name',
          'ess.phone_no',
          'ess.registration_no',
          'ess.exam_schedule_student_id',
          'aes.attendence_status',
          'frqp.foil_registration_question_papper_id',
          'aes.assign_exam_student_id',
          'e.name as exam_paper',
          'qps.name as paper_set',
          'aes.all_question_one_file_upload',
          'aets.paper_checking_status as is_marked'
      )
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'adm_tran_exam_schedule_foil.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
      ->join('adm_tran_exam_schedule_student as ess', function ($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->whereColumn('es.examination_schedule_id', '=', 'ess.examination_schedule_id');
      })
      ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')

      ->join('adm_tran_assign_exam_teacher_student as aets', function($join){
        $join->on('aets.examination_id','=', 'aes.examination_id')
        ->on('aets.assign_exam_student_id','=', 'aes.assign_exam_student_id');
      })

       ->leftjoin('adm_tran_assign_exam_teacher as aet', function($join){
        $join->on('aet.examination_id','=', 'aets.examination_id')
        ->on('aet.assign_exam_teacher_id','=', 'aets.assign_exam_teacher__id');
      })

      ->join('courses as c', 'c.mst_courses_id', '=', 'esd.mst_courses_id')
      ->join('adm_tran_venue as v', 'v.venue_id', '=', 'adm_tran_exam_schedule_foil.venue_id')
      ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aes.examination_id')
      ->join('adm_mst_question_paper_set as qps', 'e.set_name_id', '=', 'qps.question_paper_set_id')
      ->where('es.client_id', Auth::user()->client_id)
      ->where('frqp.exam_schedule_foil_id', $foilId)
      ->where('aes.attendence_status', 'p')
      ->whereNotNull('aes.all_question_one_file_upload')
      ->groupBy(
          'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
          'aes.assign_exam_student_id',
          'frqp.foil_registration_question_papper_id'
      );

      $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
      

      //---------------------//
      //dd($loginrole->dependent_role_id);
      if($loginrole->show_partial_data == 'y')
      {
        $results = $results->where('aet.teacher_id', Auth::user()->id);        
        $results = $results->where('aet.role_id',$loginrole->id);
        $dependent_role_id = $loginrole->dependent_role_id;
        $results = $results->where(function($con) use ($dependent_role_id){
          if($dependent_role_id)
          {
           // $con = $con->where('aes.question_paper_checker_id',$dependent_role_id);
          }
          else
          {
            $con = $con->whereNull('aes.question_paper_checker_id');
          }
         
        });

      } 
      if($loginrole->dependent_role_id)
      {
        //$results = $results->where('aes.question_paper_checker_id',$dependent_role_id);
      }
      //----------------//




      $results->get();

      //$results =  DB::select($sql);
      //dd($results);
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
          if($row->is_marked !='n'){
            return ' <a href="'.route("examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Check Again</button>
                  </a>'; 
          } else{
            return ' <a href="'.route("examination.evaluation_marking",$row->assign_exam_student_id).'" target="_blank">
                      <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                    </a>'; 
          }
        })
        ->rawColumns(['full_name','action'])
        ->make(true);
    } else {
      $this->data['examination_id'] = $foilId;
      $this->data['examination_details'] = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')->join('adm_tran_exam_schedule_foil as esf','esf.examination_schedule_details_id','ec.examination_schedule_details_id')->where('esf.exam_schedule_foil_id',$foilId)->first();
      //dd($this->data['examination_details']);
      return view(view_admin.'.evaluation.details',$this->data);
    } 
  }

  public function checkBulkPapers(Request $request, $exam_type, $id)
  {
      $this->data['id'] = $id;
      
      if(!ExaminationModel::where('examination_id',$id)->exists()) {
          return redirect()->route('admin.index')->withErrors('No examination found from this id');
      }
      
      $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
      // dd($exam_method);

      if($exam_method == 'off')
      {
          // Get teacher_id directly from adm_tran_assign_exam_teacher table
          $assigned_teacher = AssignExamTeacherModel::where('examination_id', $id)
              ->first(['teacher_id', 'assign_exam_teacher_id']);
              
          if(!$assigned_teacher) {
              return redirect()->route('admin.index')->withErrors('No teacher assigned to this examination');
          }
          
          $teacher_id = $assigned_teacher->teacher_id;
          $assign_exam_teacher_id = $assigned_teacher->assign_exam_teacher_id;
          
          $exam_details = ExaminationModel::from('adm_tran_examination as e')
              ->selectRaw("
                  e.examination_id,
                  e.name,
                  e.exam_type,
                  e.status,
                  e.result_publish_type,
                  e.result_process_status,
                  ec.exam_template_type,
                  ec.total_marks,
                  c.title,
                  COUNT(DISTINCT aes.assign_exam_student_id) AS total_student,
                  COUNT(DISTINCT CASE WHEN aes.end_at IS NOT NULL THEN aes.assign_exam_student_id END) AS total_student_give_exam
              ")
              ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
              ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
              ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
              ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
              ->where('e.exam_type', $exam_type)
              ->where('e.client_id', Auth::user()->client_id)
              ->where('e.examination_id', $id)
              ->groupBy('e.examination_id')
              ->first();

          $question_groups = ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
              ->join('adm_mst_examination_configuration as ec', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
              ->join('adm_tran_examination as e', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
              ->where('e.examination_id',$id)
              ->get(['ecd.examination_configuration_details_id','ecd.group_name','ecd.max_attempt_question','ecd.total_number_question']);

          // Check if this is a foil-based examination
          $has_foils = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
              ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
              ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
              ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
              ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
              ->where('es.client_id', Auth::user()->client_id)
              ->where('aes.examination_id', $id)
              ->exists();

          if ($has_foils) {
              // For foil-based offline exams, fetch with marks using raw SQL (similar to online method)
              $students_given_exam_query = collect(DB::select("
                  SELECT
                      ess.full_name as fname,
                      ess.full_name as lname,
                      ess.registration_no as identification_number,
                      NULL as user_img,
                      aes.examination_id,
                      e.exam_configuration_id,
                      ec.total_marks,
                      aes.assign_exam_student_id,
                      eq.question_id,
                      rd.result_details_tab_entry_id,
                      rd.weightage AS marks_obtain,
                      eq.weightage AS question_weightage,
                      v.name as venue_name,
                      c.title as course_name,
                      esf.foil_no,
                      es.schedule_title,
                      ess.phone_no,
                      e.name as exam_paper,
                      qps.name as paper_set,
                      aets.paper_checking_status as is_marked
                  FROM
                      adm_tran_exam_schedule_foil AS esf
                  JOIN adm_tran_examination_schedule_details AS esd ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
                  JOIN adm_tran_examination_schedule AS es ON es.examination_schedule_id = esd.examination_schedule_id
                  JOIN adm_tran_foil_registration_question_papper AS frqp ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
                  JOIN adm_tran_exam_schedule_student AS ess ON ess.registration_no = frqp.registration_no 
                      AND es.examination_schedule_id = ess.examination_schedule_id
                  JOIN adm_tran_assign_exam_student AS aes ON aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
                  JOIN adm_tran_assign_exam_teacher_student AS aets ON aets.examination_id = aes.examination_id 
                      AND aets.assign_exam_student_id = aes.assign_exam_student_id
                  LEFT JOIN adm_tran_assign_exam_teacher AS aet ON aet.examination_id = aets.examination_id 
                      AND aet.assign_exam_teacher_id = aets.assign_exam_teacher__id
                  JOIN courses AS c ON c.mst_courses_id = esd.mst_courses_id
                  JOIN adm_tran_venue AS v ON v.venue_id = esf.venue_id
                  JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                  JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                  JOIN adm_mst_question_paper_set AS qps ON e.set_name_id = qps.question_paper_set_id
                  JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                  LEFT JOIN adm_tran_result_details_tab_entry AS rd ON rd.assign_exam_student_id = aes.assign_exam_student_id
                      AND rd.examination_configuration_details_id = eq.examination_configuration_details_id
                      AND rd.question_id = eq.question_id
                  WHERE es.client_id = :client_id
                      AND aes.examination_id = :exam_id
                      AND aes.attendence_status = 'p'
                      AND aes.all_question_one_file_upload IS NOT NULL
                  GROUP BY
                      aes.assign_exam_student_id,
                      eq.question_id,
                      ess.full_name,
                      ess.registration_no,
                      aes.examination_id,
                      e.exam_configuration_id,
                      ec.total_marks,
                      rd.result_details_tab_entry_id,
                      rd.weightage,
                      eq.weightage,
                      v.name,
                      c.title,
                      esf.foil_no,
                      es.schedule_title,
                      ess.phone_no,
                      e.name,
                      qps.name,
                      aets.paper_checking_status
              ", [
                  'client_id' => Auth::user()->client_id,
                  'exam_id' => $id
              ]));
              // dd($students_given_exam_query);
          } else {
              // For regular offline exams, fetch with marks using raw SQL (similar to online method)
              $students_given_exam_query = collect(DB::select("
                  SELECT
                      u.fname,
                      u.lname,
                      u.identification_number,
                      u.user_img,
                      aes.examination_id,
                      e.exam_configuration_id,
                      ec.total_marks,
                      aes.assign_exam_student_id,
                      eq.question_id,
                      rd.result_details_id,
                      rd.weightage AS marks_obtain,
                      eq.weightage AS question_weightage
                  FROM
                      adm_tran_assign_exam_student AS aes
                  JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                  JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                  JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
                  JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                  LEFT JOIN adm_tran_result_details_tab_entry AS rd ON rd.assign_exam_student_id = aes.assign_exam_student_id
                      AND rd.examination_configuration_details_id = eq.examination_configuration_details_id
                      AND rd.question_id = eq.question_id
                  WHERE aes.examination_id = :exam_id
              ", [
                  'exam_id' => $id
              ]));
          }

          // Process the results the same way as online exams
          $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
              $first = $items->first();
              
              // Handle name display - for foil data, fname contains full_name
              $student_name = isset($first->lname) && !empty($first->lname) && $first->fname !== $first->lname
                  ? $first->fname . ' ' . substr($first->lname, 0, 1)
                  : $first->fname;
                  
              $data = [
                  'assign_exam_student_id' => $first->assign_exam_student_id,
                  'student_id' => $first->identification_number,
                  'student_name' => $student_name,
                  'student_image' => $first->user_img ?? null,
                  'total_question_weightage' => $first->total_marks,
                  'total_marks_obtain' => $items->sum('marks_obtain')
              ];
              // dd($data);
              
              // Add foil-specific data if available
              if (isset($first->venue_name)) {
                  $data['venue_name'] = $first->venue_name;
                  $data['course_name'] = $first->course_name;
                  $data['foil_no'] = $first->foil_no;
                  $data['schedule_title'] = $first->schedule_title;
                  $data['phone_no'] = $first->phone_no;
                  $data['exam_paper'] = $first->exam_paper;
                  $data['paper_set'] = $first->paper_set;
                  $data['is_marked'] = $first->is_marked;
              }
              
              // Add question marks
              foreach ($items->values() as $i => $item) {
                  $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
                  $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
              }
              return $data;
          })->values();

          // Get all questions for this exam
          $questions = ExaminationQuestionModel::where('examination_id', $id)->get();
      }
      
      $this->data['exam_details'] = $exam_details;
      $this->data['question_groups'] = $question_groups;
      $this->data['questions'] = $questions;
      $this->data['students_given_exam'] = $students_given_exam;
      $this->data['teacher_id'] = $teacher_id;
      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) use ($teacher_id) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', $teacher_id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
                      
      $this->data['result_details'] = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
                            ->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();
                            
      return view(view_admin.'.evaluation.check_segrigation',$this->data);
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
                
                // Check exam method first
                $exam_method = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
                    ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assignExamStudentId)
                    ->first(['e.exam_method'])->exam_method;
                
                // Only proceed if it's offline exam
                if ($exam_method != 'on') {
                    // Get exam summary (same structure as evaluation_marking for offline)
                    $exam_summary = AssignExamStudentModel::fromSub(function ($query) use ($assignExamStudentId) {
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
                    ->leftJoin('adm_tran_result_details_tab_entry AS rd', 'rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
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
                ->first();

                    if ($exam_summary) {
                        // Get question groups (same as evaluation_marking for offline)
                        $question_groups = ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
                            ->select(
                                'ecd.examination_configuration_details_id',
                                'ecd.group_name',
                                'ecd.max_attempt_question'
                            )
                            ->join('adm_mst_examination_configuration', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'ecd.examination_configuration_id')
                            ->join('adm_tran_examination', 'adm_tran_examination.exam_configuration_id', '=', 'adm_mst_examination_configuration.examination_configuration_id')
                            ->where('adm_tran_examination.examination_id', $exam_summary->examination_id)
                            ->get();
                        
                        // Get questions (same structure as evaluation_marking for offline)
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
                                DB::raw("'' AS desc_ans1, '' AS desc_ans2,'' as coloured_original_ans1,'' AS coloured_predicted_ans1"),
                                'eq.negative_marks',
                                DB::raw('IF(rd.result_details_tab_entry_id, 1, 0) AS question_checked'),
                                'rd.weightage as student_score'
                            )
                            ->join('adm_off_line_question_lebel as qlable', 'qlable.off_line_question_lebel_id', '=', 'eq.off_line_question_lebel_id')
                            ->join('adm_off_line_question_sl as qsr', 'qsr.off_line_question_sl_id', '=', 'qlable.off_line_question_sl_id')
                            ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                            ->leftJoin('adm_tran_result_details_tab_entry AS rd', function ($join) use($exam_summary) {
                                $join->on('rd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
                                    ->on('rd.question_id', '=', 'eq.question_id')
                                    ->where('rd.assign_exam_student_id', $exam_summary->assign_exam_student_id);
                            })
                            ->where('eq.examination_id', $exam_summary->examination_id)
                            ->get();

                        // Group questions by examination_configuration_details_id using Laravel collections
                        $questions_grouped = collect($questions)->groupBy('examination_configuration_details_id');
                        $serial_questions = [];

                        // Create a new collection for question groups with their questions
                        $question_groups_with_questions = $question_groups->map(function($question_group) use ($questions_grouped, &$serial_questions) {
                            $group_questions = $questions_grouped->get($question_group->examination_configuration_details_id, collect());
                            
                            // Add to serial questions (keep as objects)
                            $serial_questions = array_merge($serial_questions, $group_questions->all());
                            
                            // Return group data with questions (keep as objects)
                            return (object)[
                                'examination_configuration_details_id' => $question_group->examination_configuration_details_id,
                                'group_name' => $question_group->group_name,
                                'max_attempt_question' => $question_group->max_attempt_question,
                                'questions' => $group_questions->all()
                            ];
                        });

                        // Set student_data to be compatible with the view
                        $student_data = $exam_summary;
                        $student_data->exam_method = $exam_method;
                        
                        // Convert questions to the format expected by the view (questions_by_section)
                        $questions_by_section = collect();
                        foreach($question_groups_with_questions as $question_group) {
                            if(count($question_group->questions) > 0) {
                                $group_questions = collect();
                                foreach($question_group->questions as $question) {
                                    $group_questions->push([
                                        'question_id' => $question->question_id,
                                        'examination_configuration_details_id' => $question->examination_configuration_details_id,
                                        'question_weightage' => $question->weightage,
                                        'group_name' => $question_group->group_name,
                                        'max_attempt_question' => $question_group->max_attempt_question,
                                        'question_type_id' => $question->question_type_id,
                                        'marks_obtain' => $question->student_score,
                                        'result_details_tab_entry_id' => $question->question_checked ? 1 : null
                                    ]);
                                }
                                $questions_by_section->put($question_group->group_name, $group_questions);
                            }
                        }
                    }
                } else {
                    // For online exams, return error or empty data
                    return response()->json(['error' => 'This function is only for offline exams']);
                }
            }
            
            $formHtml = view(view_admin.'.evaluation.marks_edit', compact('student_data', 'questions_by_section'))->render();
            return response()->json([
                'html' => $formHtml,
                'action' => route('examination.save_marks')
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
        $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
        
        // Get assign_exam_teacher_student_id
        $assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_student_id',$assign_exam_student_id)
                                                                ->where('examination_id',$examination_id)
                                                                ->first();
        $assign_exam_teacher_student_id = $assign_exam_teacher_student ? $assign_exam_teacher_student->assign_exam_teacher_student_id : 0;
        
        // Add debugging logs
        \Log::info('Tab2 Debug - Input Values:', [
            'examination_schedule_details_id' => $examination_schedule_details_id,
            'registration_no' => $registration_no,
            'assign_exam_student_id' => $assign_exam_student_id,
            'assign_exam_teacher_student_id' => $assign_exam_teacher_student_id
        ]);
        
        try {
            foreach($request->questions as $question)
            {
                if((int)$question['question_marks']<=0) {
                    $answer_status = 'i';
                } else if($question['question_marks']<$question['weightage']) {
                    $answer_status = 'p';
                } else {
                    $answer_status = 'c';
                }
                
                $insert_inputs = [
                    'assign_exam_teacher_student_id' => $assign_exam_teacher_student_id,
                    'assign_exam_student_id' => $assign_exam_student_id,
                    'examination_id' => $examination_id,
                    'exam_configuration_id' => $exam_configuration_id,
                    'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                    'student_id' => $assign_exam_student->student_id ? $assign_exam_student->student_id : 0,
                    'question_id' => $question['question_id'],
                    'question_type_id' => $question['question_type'],
                    'answer_status' => $answer_status,
                    'weightage' => $question['question_marks'],
                    'created_by' => $teacherId
                ];
                
                $update_inputs = [
                    'assign_exam_teacher_student_id' => $assign_exam_teacher_student_id,
                    'weightage' => $question['question_marks'],
                    'answer_status' => $answer_status,
                    'updated_by' => $teacherId
                ];
                
                $result_object = ExaminationResultTabModel::where('assign_exam_student_id',$assign_exam_student_id)->where('question_id',$question['question_id']);
                
                if($result_object->exists())
                {
                    $updateId = $result_object->first()->result_details_tab_entry_id;
                    $result_object->update($update_inputs);
                    ActivityLog::create_activity_log('update', 'Result Details', $updateId);
                }
                else
                {
                    $insertId = ExaminationResultTabModel::insertGetId($insert_inputs);
                    ActivityLog::create_activity_log('create', 'Result Details', $insertId); 
                }
            }
            
            /*update status :  p = Partial Complete, c = Complete*/
            AssignExamTeacherStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->where('examination_id',$examination_id)->update(['paper_checking_status'=>$request->action_type]);
            
            // Debug: Check if marks are being calculated correctly
            $total_marks_result = ExaminationResultTabModel::select(DB::raw('SUM(weightage) AS total_marks'))
                            ->where('assign_exam_student_id',$assign_exam_student_id)
                            ->first();
            
            $total_marks = $total_marks_result ? $total_marks_result->total_marks : 0;
            
            \Log::info('Tab2 Debug - Total Marks:', [
                'total_marks' => $total_marks,
                'total_marks_result' => $total_marks_result
            ]);
            
            // ISSUE 1: Check if $total_marks is null or 0
            if($total_marks && $total_marks > 0) // Added > 0 condition
            {
                // ISSUE 2: Check if examination_schedule_details_id is valid
                if(!$examination_schedule_details_id || $examination_schedule_details_id <= 0) {
                    \Log::error('Tab2 Debug - Invalid examination_schedule_details_id:', [
                        'examination_schedule_details_id' => $examination_schedule_details_id
                    ]);
                    
                    // Try to get examination_schedule_details_id from assign_exam_student table
                    $examination_schedule_details_id = $assign_exam_student->examination_schedule_details_id ?? null;
                    
                    \Log::info('Tab2 Debug - Retrieved from assign_exam_student:', [
                        'examination_schedule_details_id' => $examination_schedule_details_id
                    ]);
                }
                
                // ISSUE 3: Check if registration_no is valid
                if(!$registration_no) {
                    \Log::error('Tab2 Debug - Missing registration_no');
                    
                    // Try to get registration_no from foil_registration_question_papper
                    if($assign_exam_student->foil_registration_question_papper_id) {
                        $foil_data = FoilRegistrationQuestionPapperModel::where('foil_registration_question_papper_id', $assign_exam_student->foil_registration_question_papper_id)
                                    ->first(['registration_no']);
                        $registration_no = $foil_data->registration_no ?? null;
                        
                        \Log::info('Tab2 Debug - Retrieved registration_no from foil:', [
                            'registration_no' => $registration_no
                        ]);
                    }
                }
                
                // Check if we have valid data before proceeding
                if($examination_schedule_details_id && $examination_schedule_details_id > 0 && $registration_no) {
                    $result_final_object = Tab2::where('examination_schedule_details_id',$examination_schedule_details_id)
                                            ->where('registration_no',$registration_no);
                    
                    \Log::info('Tab2 Debug - Checking existing record:', [
                        'exists' => $result_final_object->exists(),
                        'examination_schedule_details_id' => $examination_schedule_details_id,
                        'registration_no' => $registration_no
                    ]);
                    
                    $insert_tab2_inputs = [
                        'examination_schedule_details_id' => $examination_schedule_details_id,
                        'registration_no' => $registration_no,
                        'marks_type' => 't',
                        'marks' => $total_marks,
                        'client_id' => Auth::User()->client_id,
                        'created_by' => $teacherId,
                        'created_at' => now(), // Add timestamps
                        'updated_at' => now()
                    ];
                    
                    $update_tab2_inputs = [
                        'marks' => $total_marks,
                        'updated_by' => $teacherId,
                        'updated_at' => now()
                    ];
                    
                    if($result_final_object->exists())
                    {
                        $result_final_object->update($update_tab2_inputs);
                        ActivityLog::create_activity_log('update', 'Tab2 Details', '-100');
                        \Log::info('Tab2 Debug - Updated existing record');
                    }
                    else
                    {
                        $insertId = Tab2::create($insert_tab2_inputs)->tab2_id;

                        ActivityLog::create_activity_log('create', 'Tab2 Details', $insertId);
                        \Log::info('Tab2 Debug - Inserted new record:', ['insertId' => $insertId]);
                    }
                } else {
                    \Log::error('Tab2 Debug - Missing required data:', [
                        'examination_schedule_details_id' => $examination_schedule_details_id,
                        'registration_no' => $registration_no
                    ]);
                }
            } else {
                \Log::error('Tab2 Debug - Total marks is 0 or null:', [
                    'total_marks' => $total_marks
                ]);
            }
            
            // Always return JSON response for modal
            if($request->ajax()) 
            {
                $data['success'] = 1;
                $data['message'] = 'Marks Updated Successfully';
                $data['reload'] = true; // Flag to reload the page or refresh data
                return Response::json($data);
            }
            else
            {
                Session::flash('success',trans('flash.Done',['module'=>'Marks Edit']));
                Session::flash('success_details',trans('flash.CompletedSuccessfully',['title'=> 'Marks Edit']));
                return redirect()->back();
            }
        }
        catch(Exception $e)
        {
            \Log::error('Tab2 Debug - Exception:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            if($request->ajax()) 
            {
                return Response::json(['success' => 0, 'message' => 'Error occurred while saving marks: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', 'Error occurred while saving marks: ' . $e->getMessage());
        }
    }
}