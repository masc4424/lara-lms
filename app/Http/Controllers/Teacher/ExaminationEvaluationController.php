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
              JOIN `adm_tran_top_sheet_details` as tsd ON tsd.exam_schedule_foil_id = adm_tran_exam_schedule_foil.exam_schedule_foil_id
              JOIN adm_tran_exam_schedule_student as ess ON ess.registration_no = frqp.registration_no and es.examination_schedule_id = ess.examination_schedule_id 
              JOIN adm_tran_assign_exam_student as aes on aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id and aes.attendence_status ="p"
              JOIN adm_tran_assign_exam_teacher as aet on aet.examination_id = aes.examination_id and aet.teacher_id = '.$teacherId.'
              JOIN adm_tran_examination as ate on ate.examination_id = aes.examination_id
              JOIN courses AS c
              ON c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id

              JOIN adm_tran_venue as v on v.venue_id = adm_tran_exam_schedule_foil.venue_id
              WHERE `es`.`client_id` = '.Auth::user()->client_id.'
              AND (
                  (aet.role_id = 1 AND tsd.evaluation_status IN("r","s"))
                OR (aet.role_id = 2 AND tsd.evaluation_status = "s" AND tsd.scrutinizer_status IN("r","s"))
                OR (aet.role_id = 3 AND tsd.scrutinizer_status = "s" AND  tsd.head_examiner_status IN("r","s"))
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

  // public function checkBulkPapers(Request $request, $exam_type, $id)
  // {
  //     $this->data['id'] = $id;
      
  //     if(!ExaminationModel::where('examination_id',$id)->exists()) {
  //         return redirect()->route('admin.index')->withErrors('No examination found from this id');
  //     }
      
  //     $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
  //     // dd($exam_method);

  //     $current_user_id = Auth::User()->id;
  //     $user_role = AssignExamTeacherModel::where('examination_id', $id)
  //         ->where('teacher_id', $current_user_id)
  //         ->first(['role_id']);
      
  //     $role_id = $user_role ? $user_role->role_id : null;
  //     // dd($role_id);

  //     $this->data['role_id'] = $role_id;

  //     if($exam_method == 'off')
  //     {
  //         // Get teacher_id directly from adm_tran_assign_exam_teacher table
  //         $assigned_teacher = AssignExamTeacherModel::where('examination_id', $id)
  //             ->first(['teacher_id', 'assign_exam_teacher_id']);
              
  //         if(!$assigned_teacher) {
  //             return redirect()->route('admin.index')->withErrors('No teacher assigned to this examination');
  //         }
          
  //         $teacher_id = $assigned_teacher->teacher_id;
  //         $assign_exam_teacher_id = $assigned_teacher->assign_exam_teacher_id;
          
  //         $exam_details = ExaminationModel::from('adm_tran_examination as e')
  //             ->selectRaw("
  //                 e.examination_id,
  //                 e.name,
  //                 e.exam_type,
  //                 e.status,
  //                 e.result_publish_type,
  //                 e.result_process_status,
  //                 ec.exam_template_type,
  //                 ec.total_marks,
  //                 e.pdf_question_paper,
  //                 c.title,
  //                 COUNT(DISTINCT aes.assign_exam_student_id) AS total_student,
  //                 COUNT(DISTINCT CASE WHEN aes.end_at IS NOT NULL THEN aes.assign_exam_student_id END) AS total_student_give_exam
  //             ")
  //             ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
  //             ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
  //             ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
  //             ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
  //             ->where('e.exam_type', $exam_type)
  //             ->where('e.client_id', Auth::user()->client_id)
  //             ->where('e.examination_id', $id)
  //             ->groupBy('e.examination_id')
  //             ->first();

  //         $question_groups = ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
  //             ->join('adm_mst_examination_configuration as ec', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
  //             ->join('adm_tran_examination as e', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
  //             ->where('e.examination_id',$id)
  //             ->get(['ecd.examination_configuration_details_id','ecd.group_name','ecd.max_attempt_question','ecd.total_number_question']);

  //         // Check if this is a foil-based examination
  //         $has_foils = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
  //             ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
  //             ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
  //             ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
  //             ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
  //             ->where('es.client_id', Auth::user()->client_id)
  //             ->where('aes.examination_id', $id)
  //             ->exists();

  //         if ($has_foils) {
  //             // For foil-based offline exams, fetch with marks using raw SQL (similar to online method)
  //             $students_given_exam_query = collect(DB::select("
  //                 SELECT
  //                     ess.full_name as fname,
  //                     ess.full_name as lname,
  //                     ess.registration_no as identification_number,
  //                     NULL as user_img,
  //                     aes.examination_id,
  //                     e.exam_configuration_id,
  //                     ec.total_marks,
  //                     aes.assign_exam_student_id,
  //                     eq.question_id,
  //                     rd.result_details_tab_entry_id,
  //                     rd.weightage AS marks_obtain,
  //                     eq.weightage AS question_weightage,
  //                     v.name as venue_name,
  //                     c.title as course_name,
  //                     esf.foil_no,
  //                     es.schedule_title,
  //                     ess.phone_no,
  //                     e.name as exam_paper,
  //                     qps.name as paper_set,
  //                     aets.paper_checking_status as is_marked
  //                 FROM
  //                     adm_tran_exam_schedule_foil AS esf
  //                 JOIN adm_tran_examination_schedule_details AS esd ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
  //                 JOIN adm_tran_examination_schedule AS es ON es.examination_schedule_id = esd.examination_schedule_id
  //                 JOIN adm_tran_foil_registration_question_papper AS frqp ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
  //                 JOIN adm_tran_exam_schedule_student AS ess ON ess.registration_no = frqp.registration_no 
  //                     AND es.examination_schedule_id = ess.examination_schedule_id
  //                 JOIN adm_tran_assign_exam_student AS aes ON aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
  //                 JOIN adm_tran_assign_exam_teacher_student AS aets ON aets.examination_id = aes.examination_id 
  //                     AND aets.assign_exam_student_id = aes.assign_exam_student_id
  //                 LEFT JOIN adm_tran_assign_exam_teacher AS aet ON aet.examination_id = aets.examination_id 
  //                     AND aet.assign_exam_teacher_id = aets.assign_exam_teacher__id
  //                 JOIN courses AS c ON c.mst_courses_id = esd.mst_courses_id
  //                 JOIN adm_tran_venue AS v ON v.venue_id = esf.venue_id
  //                 JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
  //                 JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
  //                 JOIN adm_mst_question_paper_set AS qps ON e.set_name_id = qps.question_paper_set_id
  //                 JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
  //                 LEFT JOIN adm_tran_result_details_tab_entry AS rd ON rd.assign_exam_student_id = aes.assign_exam_student_id
  //                     AND rd.examination_configuration_details_id = eq.examination_configuration_details_id
  //                     AND rd.question_id = eq.question_id
  //                 WHERE es.client_id = :client_id
  //                     AND aes.examination_id = :exam_id
  //                     AND aes.attendence_status = 'p'
  //                     AND aes.all_question_one_file_upload IS NOT NULL
  //                 GROUP BY
  //                     aes.assign_exam_student_id,
  //                     eq.question_id,
  //                     ess.full_name,
  //                     ess.registration_no,
  //                     aes.examination_id,
  //                     e.exam_configuration_id,
  //                     ec.total_marks,
  //                     rd.result_details_tab_entry_id,
  //                     rd.weightage,
  //                     eq.weightage,
  //                     v.name,
  //                     c.title,
  //                     esf.foil_no,
  //                     es.schedule_title,
  //                     ess.phone_no,
  //                     e.name,
  //                     qps.name,
  //                     aets.paper_checking_status
  //             ", [
  //                 'client_id' => Auth::user()->client_id,
  //                 'exam_id' => $id
  //             ]));
  //             // dd($students_given_exam_query);
  //         } else {
  //             // For regular offline exams, fetch with marks using raw SQL (similar to online method)
  //             $students_given_exam_query = collect(DB::select("
  //                 SELECT
  //                     u.fname,
  //                     u.lname,
  //                     u.identification_number,
  //                     u.user_img,
  //                     aes.examination_id,
  //                     e.exam_configuration_id,
  //                     ec.total_marks,
  //                     aes.assign_exam_student_id,
  //                     eq.question_id,
  //                     rd.result_details_id,
  //                     rd.weightage AS marks_obtain,
  //                     eq.weightage AS question_weightage
  //                 FROM
  //                     adm_tran_assign_exam_student AS aes
  //                 JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
  //                 JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
  //                 JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
  //                 JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
  //                 LEFT JOIN adm_tran_result_details_tab_entry AS rd ON rd.assign_exam_student_id = aes.assign_exam_student_id
  //                     AND rd.examination_configuration_details_id = eq.examination_configuration_details_id
  //                     AND rd.question_id = eq.question_id
  //                 WHERE aes.examination_id = :exam_id
  //             ", [
  //                 'exam_id' => $id
  //             ]));
  //         }

  //         // Process the results the same way as online exams
  //         $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
  //             $first = $items->first();
              
  //             // Handle name display - for foil data, fname contains full_name
  //             $student_name = isset($first->lname) && !empty($first->lname) && $first->fname !== $first->lname
  //                 ? $first->fname . ' ' . substr($first->lname, 0, 1)
  //                 : $first->fname;
                  
  //             $data = [
  //                 'assign_exam_student_id' => $first->assign_exam_student_id,
  //                 'student_id' => $first->identification_number,
  //                 'student_name' => $student_name,
  //                 'student_image' => $first->user_img ?? null,
  //                 'total_question_weightage' => $first->total_marks,
  //                 'total_marks_obtain' => $items->sum('marks_obtain')
  //             ];
  //             // dd($data);
              
  //             // Add foil-specific data if available
  //             if (isset($first->venue_name)) {
  //                 $data['venue_name'] = $first->venue_name;
  //                 $data['course_name'] = $first->course_name;
  //                 $data['foil_no'] = $first->foil_no;
  //                 $data['schedule_title'] = $first->schedule_title;
  //                 $data['phone_no'] = $first->phone_no;
  //                 $data['exam_paper'] = $first->exam_paper;
  //                 $data['paper_set'] = $first->paper_set;
  //                 $data['is_marked'] = $first->is_marked;
  //             }
              
  //             // Add question marks
  //             foreach ($items->values() as $i => $item) {
  //                 $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
  //                 $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
  //             }
  //             return $data;
  //         })->values();

  //         // Get all questions for this exam
  //         $questions = ExaminationQuestionModel::where('examination_id', $id)->get();
  //     }
      
  //     // Generate view question paper link based on pdf_question_paper field
  //     $view_question_paper_link = '';
  //     if (isset($exam_details->pdf_question_paper) && !empty($exam_details->pdf_question_paper)) {
  //         $view_question_paper_link = asset('lms_media/upload_question_paper/' . $exam_details->pdf_question_paper);
  //     } else {
  //         $view_question_paper_link = route("myexams.questionPaperTemplate", [$exam_details->examination_id, 'preview']);
  //     }
      
  //     // dd($view_question_paper_link);

  //     $this->data['exam_details'] = $exam_details;
  //     $this->data['question_groups'] = $question_groups;
  //     $this->data['questions'] = $questions;
  //     $this->data['students_given_exam'] = $students_given_exam;
  //     $this->data['teacher_id'] = $teacher_id;
  //     $this->data['view_question_paper_link'] = $view_question_paper_link;
      
  //     $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
  //                     ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
  //                     ->join('users', 'users.id', '=', 'cu.user_id')
  //                     ->where('cu.client_id', Auth::user()->client_id)
  //                     ->whereIn('cu.course_id', function ($query) use ($teacher_id) {
  //                         $query->select('course_id')
  //                               ->from('adm_trn_course_user')
  //                               ->where('user_id', $teacher_id)
  //                               ->where('client_id', Auth::user()->client_id);
  //                     })
  //                     ->whereNotNull('cu.section_id')
  //                     ->groupBy('cu.section_id', 'sec.name')
  //                     ->select('cu.section_id', 'sec.name')
  //                     ->get();
                      
  //     $this->data['result_details'] = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
  //                           ->where('aets.examination_id',$id)
  //                           ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
  //                           ->first();
                            
  //     return view(view_teacher.'.evaluation.check_segrigation',$this->data);
  // }

    public function checkBulkPapers_back(Request $request, $exam_type, $id)
    {

        $this->data['id'] = $id;
        
        if(!ExaminationModel::where('examination_id',$id)->exists()) {
            return redirect()->route('admin.index')->withErrors('No examination found from this id');
        }
        
        $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
        $current_user_id = Auth::User()->id;
        
        // Get current user's role for this examination
        $user_role = AssignExamTeacherModel::where('examination_id', $id)
            ->where('teacher_id', $current_user_id)
            ->first(['role_id', 'assign_exam_teacher_id']);
        
        $current_role_id = $user_role ? $user_role->role_id : null;
        $current_assign_exam_teacher_id = $user_role ? $user_role->assign_exam_teacher_id : null;
        
        $this->data['current_role_id'] = $current_role_id;
        $this->data['current_assign_exam_teacher_id'] = $current_assign_exam_teacher_id;
        
        // Get all teachers assigned to this exam with their roles (ordered by role_id)
        $all_assigned_teachers = AssignExamTeacherModel::from('adm_tran_assign_exam_teacher as aet')
            ->leftJoin('users as u', 'u.id', '=', 'aet.teacher_id')
            ->where('aet.examination_id', $id)
            ->orderBy('aet.role_id', 'asc')
            ->get([
                'aet.teacher_id', 
                'aet.role_id', 
                'aet.assign_exam_teacher_id',
                'u.fname as teacher_fname',
                'u.lname as teacher_lname'
            ])
            ->keyBy('role_id');
        
        $this->data['all_assigned_teachers'] = $all_assigned_teachers;
        
        // Determine which role accordions to show based on current user's role
        $roles_to_show = [];
        switch($current_role_id) {
            case 1:
                $roles_to_show = [1];
                break;
            case 2:
                $roles_to_show = [1, 2];
                break;
            case 3:
                $roles_to_show = [1, 2, 3];
                break;
            default:
                $roles_to_show = [$current_role_id];
        } 
        
        $this->data['roles_to_show'] = $roles_to_show;
        
        if($exam_method == 'off') {
            // Get exam details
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
                    e.pdf_question_paper,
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

            // Get all questions for this exam
            $questions = ExaminationQuestionModel::where('examination_id', $id)->get();
            // dd($questions);
            // Check if this is a foil-based examination
            $has_foils = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
                ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
                ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
                ->where('es.client_id', Auth::user()->client_id)
                ->where('aes.examination_id', $id)
                ->exists();

            // Get assigned teacher IDs for all roles
            $role_1_teacher_id = $all_assigned_teachers->get(1) ? $all_assigned_teachers->get(1)->assign_exam_teacher_id : null;
            $role_2_teacher_id = $all_assigned_teachers->get(2) ? $all_assigned_teachers->get(2)->assign_exam_teacher_id : null;
            $role_3_teacher_id = $all_assigned_teachers->get(3) ? $all_assigned_teachers->get(3)->assign_exam_teacher_id : null;

            // Single query to fetch all student data for all roles
            if ($has_foils) {
                $all_students_query = collect(DB::select("
                    SELECT DISTINCT
                        ess.full_name as fname,
                        ess.full_name as lname,
                        ess.registration_no as identification_number,
                        NULL as user_img,
                        aes.examination_id,
                        e.exam_configuration_id,
                        ec.total_marks,
                        aes.assign_exam_student_id,
                        eq.question_id,
                        eq.examination_question_id,
                        eq.examination_configuration_details_id,
                        eq.weightage AS question_weightage,
                        v.name as venue_name,
                        c.title as course_name,
                        esf.foil_no,
                        es.schedule_title,
                        ess.phone_no,
                        e.name as exam_paper,
                        qps.name as paper_set,
                        -- Role 1 data
                        rd_role1.result_details_tab_entry_id as role1_result_id,
                        COALESCE(rd_role1.weightage, 0) AS role1_marks_obtain,
                        -- Role 2 data
                        rd_role2.result_details_tab_entry_id as role2_result_id,
                        COALESCE(rd_role2.weightage, rd_role1.weightage, 0) AS role2_marks_obtain,
                        -- Role 3 data
                        rd_role3.result_details_tab_entry_id as role3_result_id,
                        COALESCE(rd_role3.weightage, rd_role2.weightage, rd_role1.weightage, 0) AS role3_marks_obtain
                    FROM
                        adm_tran_exam_schedule_foil AS esf
                    JOIN adm_tran_examination_schedule_details AS esd ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
                    JOIN adm_tran_examination_schedule AS es ON es.examination_schedule_id = esd.examination_schedule_id
                    JOIN adm_tran_foil_registration_question_papper AS frqp ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
                    JOIN adm_tran_exam_schedule_student AS ess ON ess.registration_no = frqp.registration_no 
                        AND es.examination_schedule_id = ess.examination_schedule_id
                    JOIN adm_tran_assign_exam_student AS aes ON aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
                    JOIN courses AS c ON c.mst_courses_id = esd.mst_courses_id
                    JOIN adm_tran_venue AS v ON v.venue_id = esf.venue_id
                    JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                    JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                    JOIN adm_mst_question_paper_set AS qps ON e.set_name_id = qps.question_paper_set_id
                    JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                    
                    -- Role 1 assignments and results
                    LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_role1 ON aets_role1.examination_id = aes.examination_id 
                        AND aets_role1.assign_exam_student_id = aes.assign_exam_student_id
                        AND aets_role1.assign_exam_teacher__id = :role_1_teacher_id
                    LEFT JOIN adm_tran_result_details_tab_entry AS rd_role1 ON rd_role1.assign_exam_student_id = aes.assign_exam_student_id
                        AND rd_role1.examination_configuration_details_id = eq.examination_configuration_details_id
                        AND rd_role1.question_id = eq.question_id
                        and rd_role1.examination_question_id=eq.examination_question_id
                        AND rd_role1.assign_exam_teacher_student_id = aets_role1.assign_exam_teacher_student_id
                    
                    -- Role 2 assignments and results
                    LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_role2 ON aets_role2.examination_id = aes.examination_id 
                        AND aets_role2.assign_exam_student_id = aes.assign_exam_student_id
                        AND aets_role2.assign_exam_teacher__id = :role_2_teacher_id
                    LEFT JOIN adm_tran_result_details_tab_entry AS rd_role2 ON rd_role2.assign_exam_student_id = aes.assign_exam_student_id
                        AND rd_role2.examination_configuration_details_id = eq.examination_configuration_details_id
                        AND rd_role2.question_id = eq.question_id
                        AND rd_role2.assign_exam_teacher_student_id = aets_role2.assign_exam_teacher_student_id
                    
                    -- Role 3 assignments and results
                    LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_role3 ON aets_role3.examination_id = aes.examination_id 
                        AND aets_role3.assign_exam_student_id = aes.assign_exam_student_id
                        AND aets_role3.assign_exam_teacher__id = :role_3_teacher_id
                    LEFT JOIN adm_tran_result_details_tab_entry AS rd_role3 ON rd_role3.assign_exam_student_id = aes.assign_exam_student_id
                        AND rd_role3.examination_configuration_details_id = eq.examination_configuration_details_id
                        AND rd_role3.question_id = eq.question_id
                        AND rd_role3.assign_exam_teacher_student_id = aets_role3.assign_exam_teacher_student_id
                    
                    WHERE es.client_id = :client_id
                        AND aes.examination_id = :exam_id
                        AND aes.attendence_status = 'p'
                ", [
                    'role_1_teacher_id' => $role_1_teacher_id,
                    'role_2_teacher_id' => $role_2_teacher_id,
                    'role_3_teacher_id' => $role_3_teacher_id,
                    'client_id' => Auth::user()->client_id,
                    'exam_id' => $id
                ]));
            } else {
                // Query for regular offline exam
                $all_students_query = collect(DB::select("
                    SELECT DISTINCT
                        u.fname,
                        u.lname,
                        u.identification_number,
                        u.user_img,
                        aes.examination_id,
                        e.exam_configuration_id,
                        ec.total_marks,
                        aes.assign_exam_student_id,
                        eq.question_id,
                        eq.examination_configuration_details_id,
                        eq.weightage AS question_weightage,
                        -- Role 1 data
                        rd_role1.result_details_tab_entry_id as role1_result_id,
                        COALESCE(rd_role1.weightage, 0) AS role1_marks_obtain,
                        -- Role 2 data
                        rd_role2.result_details_tab_entry_id as role2_result_id,
                        COALESCE(rd_role2.weightage, rd_role1.weightage, 0) AS role2_marks_obtain,
                        -- Role 3 data
                        rd_role3.result_details_tab_entry_id as role3_result_id,
                        COALESCE(rd_role3.weightage, rd_role2.weightage, rd_role1.weightage, 0) AS role3_marks_obtain
                    FROM
                        adm_tran_assign_exam_student AS aes
                    JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                    JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                    JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
                    JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                    
                    -- Role 1 assignments and results
                    LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_role1 ON aets_role1.examination_id = aes.examination_id 
                        AND aets_role1.assign_exam_student_id = aes.assign_exam_student_id
                        AND aets_role1.assign_exam_teacher__id = :role_1_teacher_id
                    LEFT JOIN adm_tran_result_details_tab_entry AS rd_role1 ON rd_role1.assign_exam_student_id = aes.assign_exam_student_id
                        AND rd_role1.examination_configuration_details_id = eq.examination_configuration_details_id
                        AND rd_role1.question_id = eq.question_id
                        AND rd_role1.assign_exam_teacher_student_id = aets_role1.assign_exam_teacher_student_id
                    
                    -- Role 2 assignments and results
                    LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_role2 ON aets_role2.examination_id = aes.examination_id 
                        AND aets_role2.assign_exam_student_id = aes.assign_exam_student_id
                        AND aets_role2.assign_exam_teacher__id = :role_2_teacher_id
                    LEFT JOIN adm_tran_result_details_tab_entry AS rd_role2 ON rd_role2.assign_exam_student_id = aes.assign_exam_student_id
                        AND rd_role2.examination_configuration_details_id = eq.examination_configuration_details_id
                        AND rd_role2.question_id = eq.question_id
                        AND rd_role2.assign_exam_teacher_student_id = aets_role2.assign_exam_teacher_student_id
                    
                    -- Role 3 assignments and results
                    LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_role3 ON aets_role3.examination_id = aes.examination_id 
                        AND aets_role3.assign_exam_student_id = aes.assign_exam_student_id
                        AND aets_role3.assign_exam_teacher__id = :role_3_teacher_id
                    LEFT JOIN adm_tran_result_details_tab_entry AS rd_role3 ON rd_role3.assign_exam_student_id = aes.assign_exam_student_id
                        AND rd_role3.examination_configuration_details_id = eq.examination_configuration_details_id
                        AND rd_role3.question_id = eq.question_id
                        AND rd_role3.assign_exam_teacher_student_id = aets_role3.assign_exam_teacher_student_id
                    
                    WHERE aes.examination_id = :exam_id
                ", [
                    'role_1_teacher_id' => $role_1_teacher_id,
                    'role_2_teacher_id' => $role_2_teacher_id,
                    'role_3_teacher_id' => $role_3_teacher_id,
                    'exam_id' => $id
                ]));
            }

            // Process students data for each role from single query result
            $students_by_role = [1 => [], 2 => [], 3 => []];
            
            foreach([1, 2, 3] as $role_id) {
                if (!in_array($role_id, $roles_to_show)) continue;
                
                $students_by_role[$role_id] = $all_students_query->groupBy('assign_exam_student_id')->map(function ($items) use ($role_id, $current_role_id) {
                    $first = $items->first();
                    
                    $student_name = isset($first->lname) && !empty($first->lname) && $first->fname !== $first->lname
                        ? $first->fname . ' ' . substr($first->lname, 0, 1)
                        : $first->fname;
                    
                    // Get marks based on role
                    $marks_field = 'role' . $role_id . '_marks_obtain';
                    $total_marks = $items->sum($marks_field);
                    
                    $data = [
                        'assign_exam_student_id' => $first->assign_exam_student_id,
                        'student_id' => $first->identification_number,
                        'student_name' => $student_name,
                        'student_image' => $first->user_img ?? null,
                        'total_question_weightage' => $first->total_marks,
                        'total_marks_obtain' => $total_marks,
                        'role_id' => $role_id,
                        'can_edit' => ($role_id == $current_role_id),
                        'show_save_button' => ($current_role_id > 1 && $role_id == $current_role_id)
                    ];
                    
                    // Add foil-specific data if available
                    if (isset($first->venue_name)) {
                        $data['venue_name'] = $first->venue_name;
                        $data['course_name'] = $first->course_name;
                        $data['foil_no'] = $first->foil_no;
                        $data['schedule_title'] = $first->schedule_title;
                        $data['phone_no'] = $first->phone_no;
                        $data['exam_paper'] = $first->exam_paper;
                        $data['paper_set'] = $first->paper_set;
                    }
                    
                    // Add question marks for this role
                    foreach ($items->values() as $item) {
                        $data["question_weightage_" . $item->examination_question_id] = $item->question_weightage ?? 0;
                        $data["marks_obtain_" . $item->examination_question_id] = $item->{$marks_field} ?? 0;
                        $data["examination_configuration_details_id_" . $item->examination_question_id] = $item->examination_configuration_details_id ?? null;
                    }
                    
                    return $data;
                })->values();
            }
        }
        
        // Rest of the method remains the same...
        $view_question_paper_link = '';
        if (isset($exam_details->pdf_question_paper) && !empty($exam_details->pdf_question_paper)) {
            $view_question_paper_link = asset('lms_media/upload_question_paper/' . $exam_details->pdf_question_paper);
        } else {
            $view_question_paper_link = route("myexams.questionPaperTemplate", [$exam_details->examination_id, 'preview']);
        }

        $this->data['exam_details'] = $exam_details;
        $this->data['question_groups'] = $question_groups;
        $this->data['questions'] = $questions;
        $this->data['students_by_role'] = $students_by_role;
        $this->data['view_question_paper_link'] = $view_question_paper_link;
        
        $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                        ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                        ->join('users', 'users.id', '=', 'cu.user_id')
                        ->where('cu.client_id', Auth::user()->client_id)
                        ->whereIn('cu.course_id', function ($query) use ($current_user_id) {
                            $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', $current_user_id)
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
                            
        return view(view_teacher.'.evaluation.check_segrigation',$this->data);
    }

     public function checkBulkPapers(Request $request, $exam_type, $id)
    {

        $this->data['id'] = $id;
        
        if(!ExaminationModel::where('examination_id',$id)->exists()) {
            return redirect()->route('admin.index')->withErrors('No examination found from this id');
        }
        
        $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
        $current_user_id = Auth::User()->id;
        
        // Get current user's role for this examination
        $user_role = AssignExamTeacherModel::where('examination_id', $id)
            ->where('teacher_id', $current_user_id)
            ->first(['role_id', 'assign_exam_teacher_id']);
        
        $current_role_id = $user_role ? $user_role->role_id : null;
        $current_assign_exam_teacher_id = $user_role ? $user_role->assign_exam_teacher_id : null;
        
        $this->data['current_role_id'] = $current_role_id;
        $this->data['current_assign_exam_teacher_id'] = $current_assign_exam_teacher_id;
        
        // Get all teachers assigned to this exam with their roles (ordered by role_id)
        $all_assigned_teachers = AssignExamTeacherModel::from('adm_tran_assign_exam_teacher as aet')
            ->leftJoin('users as u', 'u.id', '=', 'aet.teacher_id')
            ->where('aet.examination_id', $id)
            ->orderBy('aet.role_id', 'asc')
            ->get([
                'aet.teacher_id', 
                'aet.role_id', 
                'aet.assign_exam_teacher_id',
                'u.fname as teacher_fname',
                'u.lname as teacher_lname'
            ])
            ->keyBy('role_id');
        
        $this->data['all_assigned_teachers'] = $all_assigned_teachers;
        
        // Determine which role accordions to show based on current user's role
        $roles_to_show = [];
        switch($current_role_id) {
            case 1:
                $roles_to_show = [1];
                break;
            case 2:
                $roles_to_show = [1, 2];
                break;
            case 3:
                $roles_to_show = [1, 2, 3];
                break;
            default:
                $roles_to_show = [$current_role_id];
        } 
        
        $this->data['roles_to_show'] = $roles_to_show;
        
        if($exam_method == 'off') {
            // Get exam details (same as before)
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
                    e.pdf_question_paper,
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

            // Get all questions for this exam
            $questions = ExaminationQuestionModel::where('examination_id', $id)->get();
            
            // Check if this is a foil-based examination
            $has_foils = ExamScheduleFoilModel::from('adm_tran_exam_schedule_foil as esf')
                ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
                ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
                ->where('es.client_id', Auth::user()->client_id)
                ->where('aes.examination_id', $id)
                ->exists();

            // Get students data for each role
            $students_by_role = [];
            
            foreach($roles_to_show as $role_id) {
                $assigned_teacher = $all_assigned_teachers->get($role_id);
                if (!$assigned_teacher) continue;
                
                $teacher_id = $assigned_teacher->teacher_id;
                $assign_exam_teacher_id = $assigned_teacher->assign_exam_teacher_id;
                
                // DISPLAY LOGIC: Determine fallback data source
                $display_data_source_role = $this->getFallbackDataSourceRole($role_id, $current_role_id, $all_assigned_teachers);
                $display_source_teacher = $all_assigned_teachers->get($display_data_source_role);
                $display_source_assign_exam_teacher_id = $display_source_teacher ? $display_source_teacher->assign_exam_teacher_id : $assign_exam_teacher_id;
                
                if ($has_foils) {
                    // Query for foil-based data with fallback display logic
                    $students_given_exam_query = collect(DB::select("
                        SELECT DISTINCT
                            ess.full_name as fname,
                            ess.full_name as lname,
                            ess.registration_no as identification_number,
                            NULL as user_img,
                            aes.examination_id,
                            e.exam_configuration_id,
                            ec.total_marks,
                            aes.assign_exam_student_id,
                            eq.question_id,
                            eq.examination_configuration_details_id,
                            COALESCE(rd_current.result_details_tab_entry_id, rd_fallback.result_details_tab_entry_id) as result_details_tab_entry_id,
                            COALESCE(rd_current.weightage, rd_fallback.weightage, 0) AS marks_obtain,
                            eq.weightage AS question_weightage,
                            v.name as venue_name,
                            c.title as course_name,
                            esf.foil_no,
                            es.schedule_title,
                            ess.phone_no,
                            e.name as exam_paper,
                            qps.name as paper_set,
                            CASE 
                                WHEN rd_current.result_details_tab_entry_id IS NOT NULL THEN 'current'
                                WHEN rd_fallback.result_details_tab_entry_id IS NOT NULL THEN 'fallback'
                                ELSE 'none'
                            END as data_source_type,
                            tsd.evaluation_status,
                            tsd.scrutinizer_status,
                            tsd.head_examiner_status
                        FROM
                            adm_tran_exam_schedule_foil AS esf
                        JOIN adm_tran_examination_schedule_details AS esd ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
                        JOIN adm_tran_examination_schedule AS es ON es.examination_schedule_id = esd.examination_schedule_id
                        JOIN adm_tran_foil_registration_question_papper AS frqp ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
                        JOIN adm_tran_exam_schedule_student AS ess ON ess.registration_no = frqp.registration_no 
                            AND es.examination_schedule_id = ess.examination_schedule_id
                        JOIN adm_tran_assign_exam_student AS aes ON aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
                        JOIN adm_tran_top_sheet_details as tsd ON tsd.exam_schedule_foil_id = esf.exam_schedule_foil_id
                        
                        -- Current role assignment
                        LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_current ON aets_current.examination_id = aes.examination_id 
                            AND aets_current.assign_exam_student_id = aes.assign_exam_student_id
                            AND aets_current.assign_exam_teacher__id = :assign_exam_teacher_id
                        
                        -- Fallback role assignment  
                        LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_fallback ON aets_fallback.examination_id = aes.examination_id 
                            AND aets_fallback.assign_exam_student_id = aes.assign_exam_student_id
                            AND aets_fallback.assign_exam_teacher__id = :display_source_assign_exam_teacher_id
                        
                        JOIN courses AS c ON c.mst_courses_id = esd.mst_courses_id
                        JOIN adm_tran_venue AS v ON v.venue_id = esf.venue_id
                        JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                        JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                        JOIN adm_mst_question_paper_set AS qps ON e.set_name_id = qps.question_paper_set_id
                        JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                        
                        -- Results from current role
                        LEFT JOIN adm_tran_result_details_tab_entry AS rd_current ON rd_current.assign_exam_student_id = aes.assign_exam_student_id
                            AND rd_current.examination_configuration_details_id = eq.examination_configuration_details_id
                            AND rd_current.question_id = eq.question_id
                            AND rd_current.assign_exam_teacher_student_id = aets_current.assign_exam_teacher_student_id
                        
                        -- Results from fallback role
                        LEFT JOIN adm_tran_result_details_tab_entry AS rd_fallback ON rd_fallback.assign_exam_student_id = aes.assign_exam_student_id
                            AND rd_fallback.examination_configuration_details_id = eq.examination_configuration_details_id
                            AND rd_fallback.question_id = eq.question_id
                            AND rd_fallback.assign_exam_teacher_student_id = aets_fallback.assign_exam_teacher_student_id
                        
                        WHERE es.client_id = :client_id
                            AND aes.examination_id = :exam_id
                            AND aes.attendence_status = 'p'
                            -- AND aes.all_question_one_file_upload IS NOT NULL
                    ", [
                        'assign_exam_teacher_id' => $assign_exam_teacher_id,
                        'display_source_assign_exam_teacher_id' => $display_source_assign_exam_teacher_id,
                        'client_id' => Auth::user()->client_id,
                        'exam_id' => $id
                    ]));
                } else {
                    // Query for regular offline exam with fallback display logic
                    $students_given_exam_query = collect(DB::select("
                        SELECT DISTINCT
                            u.fname,
                            u.lname,
                            u.identification_number,
                            u.user_img,
                            aes.examination_id,
                            e.exam_configuration_id,
                            ec.total_marks,
                            aes.assign_exam_student_id,
                            eq.question_id,
                            eq.examination_configuration_details_id,
                            COALESCE(rd_current.result_details_tab_entry_id, rd_fallback.result_details_tab_entry_id) as result_details_tab_entry_id,
                            COALESCE(rd_current.weightage, rd_fallback.weightage, 0) AS marks_obtain,
                            eq.weightage AS question_weightage,
                            CASE 
                                WHEN rd_current.result_details_tab_entry_id IS NOT NULL THEN 'current'
                                WHEN rd_fallback.result_details_tab_entry_id IS NOT NULL THEN 'fallback'
                                ELSE 'none'
                            END as data_source_type
                        FROM
                            adm_tran_assign_exam_student AS aes
                        JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
                        JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
                        JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
                        JOIN adm_tran_examination_question AS eq ON eq.examination_id = aes.examination_id
                        
                        -- Current role assignment
                        LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_current ON aets_current.examination_id = aes.examination_id 
                            AND aets_current.assign_exam_student_id = aes.assign_exam_student_id
                            AND aets_current.assign_exam_teacher__id = :assign_exam_teacher_id
                        
                        -- Fallback role assignment
                        LEFT JOIN adm_tran_assign_exam_teacher_student AS aets_fallback ON aets_fallback.examination_id = aes.examination_id 
                            AND aets_fallback.assign_exam_student_id = aes.assign_exam_student_id
                            AND aets_fallback.assign_exam_teacher__id = :display_source_assign_exam_teacher_id
                        
                        -- Results from current role
                        LEFT JOIN adm_tran_result_details_tab_entry AS rd_current ON rd_current.assign_exam_student_id = aes.assign_exam_student_id
                            AND rd_current.examination_configuration_details_id = eq.examination_configuration_details_id
                            AND rd_current.question_id = eq.question_id
                            AND rd_current.assign_exam_teacher_student_id = aets_current.assign_exam_teacher_student_id
                        
                        -- Results from fallback role
                        LEFT JOIN adm_tran_result_details_tab_entry AS rd_fallback ON rd_fallback.assign_exam_student_id = aes.assign_exam_student_id
                            AND rd_fallback.examination_configuration_details_id = eq.examination_configuration_details_id
                            AND rd_fallback.question_id = eq.question_id
                            AND rd_fallback.assign_exam_teacher_student_id = aets_fallback.assign_exam_teacher_student_id
                        
                        WHERE aes.examination_id = :exam_id
                    ", [
                        'assign_exam_teacher_id' => $assign_exam_teacher_id,
                        'display_source_assign_exam_teacher_id' => $display_source_assign_exam_teacher_id,
                        'exam_id' => $id
                    ]));
                }

                // Process the results (same logic as before)

                $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) use ($role_id, $current_role_id) {
                    $first = $items->first();
                    
                    $student_name = isset($first->lname) && !empty($first->lname) && $first->fname !== $first->lname
                        ? $first->fname . ' ' . substr($first->lname, 0, 1)
                        : $first->fname;
                        
                    $data = [
                        'assign_exam_student_id' => $first->assign_exam_student_id,
                        'student_id' => $first->identification_number,
                        'student_name' => $student_name,
                        'student_image' => $first->user_img ?? null,
                        'total_question_weightage' => $first->total_marks,
                        'total_marks_obtain' => $items->sum('marks_obtain'),
                        'role_id' => $role_id,
                        'can_edit' => ($role_id == $current_role_id),
                        'show_save_button' => ($current_role_id > 1 && $role_id == $current_role_id),
                        'data_source_type' => $first->data_source_type
                    ];
                    
                    // Add foil-specific data if available
                    if (isset($first->venue_name)) {
                        $data['venue_name'] = $first->venue_name;
                        $data['course_name'] = $first->course_name;
                        $data['foil_no'] = $first->foil_no;
                        $data['evaluation_status'] = $first->evaluation_status;
                        $data['scrutinizer_status'] = $first->scrutinizer_status;
                        $data['head_examiner_status'] = $first->head_examiner_status;
                        $data['schedule_title'] = $first->schedule_title;
                        $data['phone_no'] = $first->phone_no;
                        $data['exam_paper'] = $first->exam_paper;
                        $data['paper_set'] = $first->paper_set;
                    }
                    
                    // Add question marks with data source tracking
                    foreach ($items->values() as $i => $item) {
                        $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
                        $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
                        $data["examination_configuration_details_id_" . $item->question_id] = $item->examination_configuration_details_id ?? null;
                        $data["data_source_type_" . $item->question_id] = $item->data_source_type ?? 'none';
                    }
                    return $data;
                })->values();


                
                $students_by_role[$role_id] = $students_given_exam;
            }
        }
        
        // Rest of the method remains the same...
        $view_question_paper_link = '';
        if (isset($exam_details->pdf_question_paper) && !empty($exam_details->pdf_question_paper)) {
            $view_question_paper_link = asset('lms_media/upload_question_paper/' . $exam_details->pdf_question_paper);
        } else {
            $view_question_paper_link = route("myexams.questionPaperTemplate", [$exam_details->examination_id, 'preview']);
        }

        $this->data['exam_details'] = $exam_details;
        $this->data['question_groups'] = $question_groups;
        $this->data['questions'] = $questions;
        $this->data['students_by_role'] = $students_by_role;
        $this->data['view_question_paper_link'] = $view_question_paper_link;
        
        $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                        ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                        ->join('users', 'users.id', '=', 'cu.user_id')
                        ->where('cu.client_id', Auth::user()->client_id)
                        ->whereIn('cu.course_id', function ($query) use ($current_user_id) {
                            $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', $current_user_id)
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
                            
        return view(view_teacher.'.evaluation.check_segrigation',$this->data);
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
                
                // Only proceed if it's offline exam
                if ($exam_method != 'on') {
                    // FIXED: Get current teacher's role and assign_exam_teacher_id first
                    $teacher_assignment = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
                        ->join('adm_tran_assign_exam_teacher as aet', function($join) use ($current_user_id) {
                            $join->on('aet.examination_id', '=', 'e.examination_id')
                                ->where('aet.teacher_id', $current_user_id);
                        })
                        ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assignExamStudentId)
                        ->first(['aet.role_id', 'aet.assign_exam_teacher_id', 'e.examination_id']);
                    
                    if (!$teacher_assignment) {
                        return response()->json(['error' => 'Teacher assignment not found for this examination']);
                    }
                    
                    // FIXED: Get the current teacher's assign_exam_teacher_student_id
                    $current_teacher_student_assignment = AssignExamTeacherStudentModel::where('assign_exam_student_id', $assignExamStudentId)
                        ->where('examination_id', $teacher_assignment->examination_id)
                        ->where('assign_exam_teacher__id', $teacher_assignment->assign_exam_teacher_id)
                        ->first();
                    
                    if (!$current_teacher_student_assignment) {
                        return response()->json(['error' => 'Teacher-student assignment not found']);
                    }
                    
                    $current_assign_exam_teacher_student_id = $current_teacher_student_assignment->assign_exam_teacher_student_id;
                    
                    // Get exam summary - FIXED: Include teacher-specific data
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
                        // FIXED: Join results with teacher-specific assignment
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
                    ->first();

                    if ($exam_summary) {
                        // Get question groups (same as before)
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
                        
                        // FIXED: Get questions with teacher-specific results and ensure unique questions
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
                            // FIXED: Join results with teacher-specific assignment using examination_question_id
                            ->leftJoin('adm_tran_result_details_tab_entry AS rd', function ($join) use($exam_summary, $current_assign_exam_teacher_student_id) {
                                $join->on('rd.examination_question_id', '=', 'eq.examination_question_id') // Changed from question_id to examination_question_id
                                    ->where('rd.assign_exam_student_id', $exam_summary->assign_exam_student_id)
                                    ->where('rd.assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id);
                            })
                            ->where('eq.examination_id', $exam_summary->examination_id)
                            ->orderBy('eq.examination_question_id') // Add ordering to ensure consistent results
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
                        $student_data->current_assign_exam_teacher_student_id = $current_assign_exam_teacher_student_id;
                        
                        // FIXED: Convert questions to the format expected by the view (questions_by_section)
                        // Use examination_question_id as unique identifier instead of question_id
                        $questions_by_section = collect();
                        foreach($question_groups_with_questions as $question_group) {
                            if(count($question_group->questions) > 0) {
                                $group_questions = collect();
                                foreach($question_group->questions as $question) {
                                    $group_questions->push([
                                        'question_id' => $question->examination_question_id, // Use examination_question_id for uniqueness
                                        'examination_configuration_details_id' => $question->examination_configuration_details_id,
                                        'question_weightage' => $question->weightage,
                                        'group_name' => $question_group->group_name,
                                        'max_attempt_question' => $question_group->max_attempt_question,
                                        'question_type_id' => $question->question_type_id,
                                        'marks_obtain' => $question->student_score,
                                        'result_details_tab_entry_id' => $question->question_checked ? 1 : null,
                                        'base_question_id' => $question->question_id, // Keep original question_id for reference
                                        'label_text' => $question->label_text // Add label for debugging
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
            
            $formHtml = view(view_teacher.'.evaluation.marks_edit', compact('student_data', 'questions_by_section'))->render();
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
      $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
      
      // Get current teacher's role and assign_exam_teacher_id
      $current_teacher_assignment = AssignExamTeacherModel::where('examination_id', $examination_id)
          ->where('teacher_id', $teacherId)
          ->first(['role_id', 'assign_exam_teacher_id']);
      
      if (!$current_teacher_assignment) {
          throw new Exception('Teacher assignment not found for this examination');
      }
      
      // Get the assign_exam_teacher_student_id for this specific teacher-student combination
      $current_assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
          ->where('examination_id', $examination_id)
          ->where('assign_exam_teacher__id', $current_teacher_assignment->assign_exam_teacher_id)
          ->first();
      
      if (!$current_assign_exam_teacher_student) {
          throw new Exception('Teacher-student assignment not found for this examination');
      }
      
      $current_assign_exam_teacher_student_id = $current_assign_exam_teacher_student->assign_exam_teacher_student_id;
      
      // Add debugging logs
      \Log::info('Tab2 Debug - Input Values:', [
          'examination_schedule_details_id' => $examination_schedule_details_id,
          'registration_no' => $registration_no,
          'assign_exam_student_id' => $assign_exam_student_id,
          'current_assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id,
          'teacher_id' => $teacherId,
          'role_id' => $current_teacher_assignment->role_id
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
                  'assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id,
                  'assign_exam_student_id' => $assign_exam_student_id,
                  'examination_id' => $examination_id,
                  'exam_configuration_id' => $exam_configuration_id,
                  'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                  'student_id' => $assign_exam_student->student_id ? $assign_exam_student->student_id : 0,
                  'question_id' =>ExaminationQuestionModel::find($question['question_id'])->question_id,
                  'examination_question_id' => $question['question_id'],
                  'question_type_id' => $question['question_type'],
                  'answer_status' => $answer_status,
                  'weightage' => $question['question_marks'],
                  'created_by' => $teacherId
              ];
              
              $update_inputs = [
                  'assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id,
                  'weightage' => $question['question_marks'],
                  'answer_status' => $answer_status,
                  'updated_by' => $teacherId
              ];
              
              // FIXED: Include assign_exam_teacher_student_id in WHERE clause for teacher-specific results
              $result_object = ExaminationResultTabModel::where('assign_exam_student_id', $assign_exam_student_id)
                  ->where('question_id', $question['question_id'])
                  ->where('assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id);
              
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
          AssignExamTeacherStudentModel::where('assign_exam_student_id',$assign_exam_student_id)
              ->where('examination_id',$examination_id)
              ->where('assign_exam_teacher__id', $current_teacher_assignment->assign_exam_teacher_id)
              ->update(['paper_checking_status'=>$request->action_type]);
          
          // Debug: Check if marks are being calculated correctly for this specific teacher
          $total_marks_result = ExaminationResultTabModel::select(DB::raw('SUM(weightage) AS total_marks'))
                          ->where('assign_exam_student_id',$assign_exam_student_id)
                          ->where('assign_exam_teacher_student_id', $current_assign_exam_teacher_student_id)
                          ->first();
          
          $total_marks = $total_marks_result ? $total_marks_result->total_marks : 0;
          
          \Log::info('Tab2 Debug - Total Marks:', [
              'total_marks' => $total_marks,
              'total_marks_result' => $total_marks_result,
              'teacher_id' => $teacherId,
              'assign_exam_teacher_student_id' => $current_assign_exam_teacher_student_id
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
                  // UPDATED: Include teacher-specific identifier in Tab2 lookup
                  // This ensures each teacher's final marks are stored separately
                  $result_final_object = Tab2::where('examination_schedule_details_id',$examination_schedule_details_id)
                                          ->where('registration_no',$registration_no)
                                          ->where('created_by', $teacherId); // Add teacher-specific condition
                  
                  \Log::info('Tab2 Debug - Checking existing record:', [
                      'exists' => $result_final_object->exists(),
                      'examination_schedule_details_id' => $examination_schedule_details_id,
                      'registration_no' => $registration_no,
                      'teacher_id' => $teacherId
                  ]);
                  
                  $insert_tab2_inputs = [
                      'examination_schedule_details_id' => $examination_schedule_details_id,
                      'registration_no' => $registration_no,
                      'marks_type' => 't',
                      'marks' => $total_marks,
                      'client_id' => Auth::User()->client_id,
                      'created_by' => $teacherId,
                      'created_at' => now(),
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
                  'total_marks' => $total_marks,
                  'teacher_id' => $teacherId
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
              'file' => $e->getFile(),
              'teacher_id' => $teacherId,
              'assign_exam_student_id' => $assign_exam_student_id
          ]);
          
          if($request->ajax()) 
          {
              return Response::json(['success' => 0, 'message' => 'Error occurred while saving marks: ' . $e->getMessage()]);
          }
          return redirect()->back()->with('error', 'Error occurred while saving marks: ' . $e->getMessage());
      }
  }

        public function saveRoleMarks(Request $request)
        {
            try {
                $examination_id = $request->examination_id;
                $exam_config_details_id = $request->examination_configuration_details_id;
                $role_id = $request->role_id;
                $marks_data = $request->marks_data; // Array of student marks
                
                $current_user_id = Auth::User()->id;
                
                // Get current user's assign_exam_teacher_id for the current role
                $assign_exam_teacher = AssignExamTeacherModel::where('examination_id', $examination_id)
                    ->where('teacher_id', $current_user_id)
                    ->where('role_id', $role_id)
                    ->first();
                    
                if (!$assign_exam_teacher) {
                    return response()->json(['status' => false, 'message' => 'Teacher assignment not found']);
                }
                
                // Get all assigned teachers to determine previous role
                $all_assigned_teachers = AssignExamTeacherModel::where('examination_id', $examination_id)
                    ->orderBy('role_id', 'asc')
                    ->get()
                    ->keyBy('role_id');
                
                // Determine previous role ID for validation
                $previous_role_id = null;
                if ($role_id == 2) {
                    $previous_role_id = 1;
                } elseif ($role_id == 3) {
                    $previous_role_id = $all_assigned_teachers->get(2) ? 2 : 1;
                }
                
                DB::beginTransaction();
                
                foreach ($marks_data as $student_data) {
                    $assign_exam_student_id = $student_data['assign_exam_student_id'];
                    
                    // First, ensure the student is assigned to this teacher role
                    $assign_exam_teacher_student = AssignExamTeacherStudentModel::firstOrCreate([
                        'examination_id' => $examination_id,
                        'assign_exam_student_id' => $assign_exam_student_id,
                        'assign_exam_teacher__id' => $assign_exam_teacher->assign_exam_teacher_id
                    ], [
                        'paper_checking_status' => 'p', // pending
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    foreach ($student_data['questions'] as $question_data) {
                        $question_id = $question_data['question_id'];
                        $marks_obtain = $question_data['marks_obtain'];
                        $examination_configuration_details_id = $question_data['examination_configuration_details_id'];
                        
                        // Get question_type_id from QuestionTypeModel
                        $question_type = QuestionModel::where('question_id', $question_id)->first();
                        $question_type_id = $question_type ? $question_type->question_type_id : null;
                        
                        // Validate against previous role if role > 1
                        if ($previous_role_id && $all_assigned_teachers->get($previous_role_id)) {
                            $previous_teacher = $all_assigned_teachers->get($previous_role_id);
                            
                            // Get previous role's teacher-student assignment
                            $previous_teacher_student = AssignExamTeacherStudentModel::where('examination_id', $examination_id)
                                ->where('assign_exam_student_id', $assign_exam_student_id)
                                ->where('assign_exam_teacher__id', $previous_teacher->assign_exam_teacher_id)
                                ->first();
                            
                            if ($previous_teacher_student) {
                                // Check if previous role has the same marks for this question
                                $previous_result = ExaminationResultTabModel::where('assign_exam_student_id', $assign_exam_student_id)
                                    ->where('question_id', $question_id)
                                    ->where('examination_configuration_details_id', $examination_configuration_details_id)
                                    ->where('assign_exam_teacher_student_id', $previous_teacher_student->assign_exam_teacher_student_id)
                                    ->first();
                                
                                // Only save if previous role has the same weightage (marks)
                                if (!$previous_result || $previous_result->weightage != $marks_obtain) {
                                    // Skip saving this question as it doesn't match previous role's data
                                    continue;
                                }
                            } else {
                                // Previous role hasn't evaluated this student, skip
                                continue;
                            }
                        }
                        
                        // Save marks for the current user's role
                        // This creates a new entry specific to the current teacher's role
                        ExaminationResultTabModel::updateOrCreate([
                            'assign_exam_student_id' => $assign_exam_student_id,
                            'question_id' => $question_id,
                            'examination_configuration_details_id' => $exam_config_details_id,
                            'assign_exam_teacher_student_id' => $assign_exam_teacher_student->assign_exam_teacher_student_id
                        ], [
                            'examination_id' => $examination_id,
                            'examination_configuration_details_id' => $exam_config_details_id,
                            'answer_status' => 'p',
                            'weightage' => $marks_obtain,
                            'question_type_id' => $question_type_id, // Added question_type_id
                            'created_by' => Auth::User()->id,
                            'created_at' => now(),
                            'updated_by' => Auth::User()->id,
                            'updated_at' => now()
                        ]);
                    }
                    
                    // Update the teacher-student assignment status
                    $assign_exam_teacher_student->update([
                        'paper_checking_status' => 'c', // completed
                        'updated_at' => now()
                    ]);
                }
                
                DB::commit();
                
                return response()->json([
                    'status' => true, 
                    'message' => 'Marks saved successfully for Role ' . $role_id
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Save Role Marks Error: ' . $e->getMessage(), [
                    'examination_id' => $request->examination_id,
                    'role_id' => $request->role_id,
                    'user_id' => Auth::User()->id,
                    'trace' => $e->getTraceAsString()
                ]);
                
                return response()->json([
                    'status' => false, 
                    'message' => 'Error saving marks: ' . $e->getMessage()
                ]);
            }
        }
}