<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Auth;
use Session;
use DB;
use DataTables;
use Avatar;
use App\RoleModel;
use App\ExaminationModel;
use App\StudentExaminationModel;
use App\StudentExaminationFinalModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherStudentModel;
use App\Models\ActivityLog;
use App\ExaminationQuestionModel;
use App\ExaminationResultDetailsModel;
use App\Models\ExaminationResultTabModel;
use App\Models\Tab2;
use App\Helpers\ImageHelper;

class ExaminationMarkingController extends Controller
{
  public function evaluation_marking(Request $request, $id)
  {
    // dd(123);
    if(!permissionCheck(['exam_management','All Permission'])){
      //return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['download_complete_answer_file'] = '';
    $teacherId = Auth::User()->id;
    $assignExamStudentId = $id;
    ExaminationModel::checkGrammer($assignExamStudentId);
    $exam_method = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')->where('adm_tran_assign_exam_student.assign_exam_student_id',$assignExamStudentId)->first('e.exam_method')->exam_method;
    // dd($exam_method);
    if($exam_method == 'on') {
      // dd(123);
      $exam_summary = AssignExamStudentModel::fromSub(function ($query) use ($assignExamStudentId) {
        $query->select(
            'us.full_name as student_name',
            'us.user_img as student_img',
            'c.name as course_title',
            'e.examination_id',
            'e.exam_configuration_id',
            'e.name as exam_name',
            'e.name as examination_name',
            'e.exam_type',
            'e.result_process_status',
            'ec.exam_template_type',
            'ec.total_marks',
            'ec.question_type',
            'ec.answer_sheet',
            'aes.assign_exam_student_id',
            'aes.is_upload_one_pdf',
            'aes.is_process_image_to_pdf',
            'e.question_paper_uploaded_file',
            'aes.all_question_one_file_upload',
            'aes.annoted_file',
            'aets.assign_exam_teacher_student_id',
            'aes.all_question_one_comment',
            DB::raw("'Assessment' AS schedule_title"),
            DB::raw("'0' AS examination_schedule_details_id"),
            DB::raw("'Set 1' AS question_paper_set"),
            DB::raw("'0' AS registration_no"),
            DB::raw('SUM(IF(rd.result_details_tab_entry_id, 1, 0)) AS total_checked'),
            DB::raw('COALESCE(SUM(rd.weightage), 0) AS student_score')
        )
        ->from('adm_tran_assign_exam_teacher_student AS aets')
        ->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','aets.assign_exam_student_id')
        ->join('adm_tran_assign_exam_teacher as aet','aet.assign_exam_teacher_id','aets.assign_exam_teacher__id')
        ->join('adm_tran_examination as e','e.examination_id','aets.examination_id')
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'e.examination_name_id')
        ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
        ->join('users as ut','ut.id','aet.teacher_id')
        ->join('users as us','us.id','aes.student_id')
        ->leftJoin('adm_tran_result_details_tab_entry AS rd', 'rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
        ->where('aes.assign_exam_student_id', '=', $assignExamStudentId);
    }, 't1')
    ->join('adm_mst_examination_configuration_details AS ecd', 'ecd.examination_configuration_id', '=', 't1.exam_configuration_id')
    ->leftJoin('courses AS c', 'c.id', '=', 'ecd.course_id')
    ->select(
        't1.*',
        DB::raw('SUM(ecd.max_attempt_question) AS total_question'),
        DB::raw('GROUP_CONCAT(DISTINCT c.title) AS course_name')
    )
    ->first();
    // dd($exam_summary);


      $question_groups =  ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
            ->join('adm_tran_examination_question as eq', 'eq.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
            ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
            ->join('adm_mst_examination_configuration', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'ecd.examination_configuration_id')
            ->join('adm_tran_examination', 'adm_tran_examination.exam_configuration_id', '=', 'adm_mst_examination_configuration.examination_configuration_id')
            ->whereIN('q.question_type_id', [6,12])
            ->where('adm_tran_examination.examination_id', $exam_summary->examination_id)
            ->groupBy('ecd.examination_configuration_details_id')
            ->select(
              'ecd.examination_configuration_details_id',
              'ecd.group_name',
              'ecd.max_attempt_question'
            )
            ->get();
            $student_exam_exists = StudentExaminationModel::where('assign_exam_student_id', $exam_summary->assign_exam_student_id)
          ->exists();
          // dd($question_groups);
          // dd($student_exam_exists);
      
    
      if ($student_exam_exists) {
        $questions = StudentExaminationModel::from('adm_tran_student_examination as se');
      } else {
        $questions = StudentExaminationFinalModel::from('adm_tran_student_examination_final as se');
      }

      
      
      $questions = $questions
        ->join('adm_tran_examination_question AS eq', function ($join) use($exam_summary) {
          $join->on('se.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
            ->on('se.question_id', '=', 'eq.question_id')
            ->where('se.assign_exam_student_id', $exam_summary->assign_exam_student_id);
        })
        ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
        ->leftJoin('adm_tran_result_details_tab_entry AS rd', function ($join) use($exam_summary) {
          $join->on('rd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
              ->on('rd.question_id', '=', 'eq.question_id')
              ->where('rd.assign_exam_student_id', $exam_summary->assign_exam_student_id);
        })
        ->leftjoin('adm_tran_student_examination_ai_respone as ai_re','se.student_examination_id','ai_re.student_examination_id')
        ->where('eq.examination_id', $exam_summary->examination_id)
        ->whereIN('q.question_type_id', [6,12])
        ->orderBy('se.sequence_number')
        ->select(
          'eq.examination_question_id',
          'eq.examination_configuration_details_id',
          'eq.question_id',
          'se.sequence_number as label_text',
          'q.question_txt',
          'q.question_img',
          'q.question_type_id',
          'eq.weightage',
          'se.desc_ans1',
          'se.desc_ans2',
          'ai_re.coloured_original_ans1',
          'ai_re.coloured_predicted_ans1',
          'eq.negative_marks',
          DB::raw('IF(rd.result_details_tab_entry_id, 1, 0) AS question_checked'),
          'rd.weightage as student_score'
        )
        ->get();
      // dd($questions);
    } else {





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
        ->where('aes.assign_exam_student_id', '=', $assignExamStudentId)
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
    }

    $serial_questions = [];
    $question_groups_array = $question_groups->toArray(); // convert collection to array

    foreach ($question_groups_array as &$question_group) {
        $question_group['questions'] = []; // initialize
        foreach ($questions as $question) {
            if ($question->examination_configuration_details_id == $question_group['examination_configuration_details_id']) {
                $question_group['questions'][] = $question;
                $serial_questions[] = $question;
            }
        }
    }


    $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assignExamStudentId)->first();
        
    $examination_id = $assign_exam_student_details->examination_id;

    $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
        ->leftJoin('adm_tran_student_exam_answer_sheet as seas', function($join) use($assignExamStudentId) {
            $join->on('seas.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
                 ->where('seas.assign_exam_student_id', '=', $assignExamStudentId)
                 ->where('seas.is_active', '=', 'y');
        })
        ->where('adm_tran_examination.examination_id', $examination_id)
        ->select(
            'ecd.group_name', 
            'ecd.examination_configuration_details_id', 
            'ecd.examination_configuration_id',
            'seas.document_name',
            'seas.student_exam_answer_sheet_id'
        )
        ->get();
    
        $exam_and_userdetails = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
        ->join('adm_tran_examination as e', 'aes.examination_id', '=', 'e.examination_id')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->join('users as u', 'u.id', '=', 'aes.student_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
        ->where('aes.assign_exam_student_id', $assignExamStudentId)
        ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
        ->select(
            'e.name as exam_name',
            'u.full_name',
            'u.user_img',
            'c.title',
            'elps.start_time',
            'e.duration',
            'e.examination_id'
        )
        ->first();

        foreach($examination_group as $group) {
          $group->download_url = '';
          $group->file_type = '';
          $group->file_name = '';
          
          if (!empty($group->document_name)) {
              if (ImageHelper::file_exists_check('student_exam_answer_sheet/'.$group->document_name)) {
                  $filePath = $group->document_name;
                  $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                  
                  $group->download_url = ImageHelper::file_get_path('student_exam_answer_sheet/'.$filePath) ;
                  $group->file_type = $fileExtension;
                  
                  switch ($fileExtension) {
                      case 'pdf':
                          $group->file_name = $group->group_name . ' Answer Sheet (PDF)';
                          break;
                      case 'png':
                      case 'jpg':
                      case 'jpeg':
                      case 'svg':
                          $group->file_name = $group->group_name . ' Answer Sheet (Image)';
                          break;
                      case 'docx':
                          $group->file_name = $group->group_name . ' Answer Sheet (Word)';
                          break;
                      case 'xlsx':
                          $group->file_name = $group->group_name . ' Answer Sheet (Excel)';
                          break;
                      case 'ppt':
                          $group->file_name = $group->group_name . ' Answer Sheet (PowerPoint)';
                          break;
                      default:
                          $group->file_name = $group->group_name . ' Answer Sheet';
                          break;
                  }
              }
          }
      }
    
    $this->data['exam_and_userdetails'] = $exam_and_userdetails;
    $this->data['examination_group'] = $examination_group;
    $this->data['exam_summary'] = $exam_summary;
    $this->data['exam_method'] = $exam_method;
    $this->data['question_file'] = '';
    $this->data['pdf_file'] = '';
    $this->data['img_file'] = '';
    $this->data['docx_file'] = '';
    $this->data['xlsx_file'] = '';
    $this->data['ppt_file'] = '';

    if(!empty($exam_summary->question_paper_uploaded_file)){
      if(ImageHelper::file_exists_check($exam_summary->question_paper_uploaded_file)){
        $this->data['question_file'] = URL::to('/'). ImageHelper::file_get_path('/'.$exam_summary->question_paper_uploaded_file);
      }
    }
    if(!empty($exam_summary->annoted_file)){
      if(ImageHelper::file_exists_check('student_ans_files/'.$exam_summary->annoted_file)){

        $filePath =  $exam_summary->annoted_file;
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $answerfilePath = $exam_summary->all_question_one_file_upload;

        $this->data['download_complete_answer_file'] =  ImageHelper::file_get_path('student_ans_files/'.$answerfilePath);

        switch ($fileExtension) {
          case 'pdf':
              $this->data['pdf_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'png':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpeg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'svg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'docx':
              $this->data['docx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'xlsx':
              $this->data['xlsx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'ppt':
              $this->data['ppt_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
        }
       // $this->data['pdf_file'] = AWS_PATH_SHOW . '/student_ans_files/' . $filePath;

        //$this->data['pdf_file'] = URL::to('/').AWS_PATH_SHOW.'/'.$exam_summary->annoted_file;
      }
    }
    
      else if (!empty($exam_summary->all_question_one_file_upload)) {
        if(ImageHelper::file_exists_check('student_ans_files/'.$exam_summary->all_question_one_file_upload)){

        $filePath =  $exam_summary->all_question_one_file_upload;
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $this->data['download_complete_answer_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
        // dd($this->data['download_complete_answer_file']);
        switch ($fileExtension) {
          case 'pdf':
              $this->data['pdf_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'png':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpeg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'svg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'docx':
              $this->data['docx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'xlsx':
              $this->data['xlsx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'ppt':
              $this->data['ppt_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
        }
        
        //$this->data['pdf_file'] = AWS_PATH_SHOW . '/student_ans_files/' . $filePath;
        }
        //dd(        $this->data['pdf_file']);
      }
      //dd($serial_questions);
    // $this->data['question_groups'] = $question_groups;
    // $this->data['questions'] = $serial_questions;

    $this->data['question_groups'] = $question_groups_array;
    $this->data['questions'] = $serial_questions;
    $this->data['exam_template_type'] = $exam_summary->exam_template_type;

    $this->data['assignExamStudentId'] = $assignExamStudentId;
    if(url()->current() != url()->previous())
    {
      Session::put('exam_marking_back_url',url()->previous());
    }
    $exam_marking_back_url = Session::get('exam_marking_back_url');
    if(!empty($exam_marking_back_url)) {
      $this->data['back_route'] = $exam_marking_back_url;
    } else {
      $this->data['back_route'] = route('admin.index');
    }
    
    // if(url()->current() == url()->previous()) {
    //   if (Auth::user()->user_type == 't') {
    //     $data = DB::table('adm_tran_assign_exam_teacher_student')
    //         ->where('assign_exam_teacher_student_id', $exam_summary->examination_id)
    //         ->first();
    //     if ($data) {
    //       $exam_type_ = ($exam_summary->exam_type=='a') ? 'teacher.assignments.student_summary' : 'teacher.examination.student_summary';
    //       $this->data['back_route'] = route($exam_type_, ['id' => $data->assign_exam_teacher_student_id]);
    //     } else {
    //       $exam_type_ = ($exam_summary->exam_type=='a') ? 'teacher.assignments' : 'teacher.examination.index';
    //       $this->data['back_route'] = route($exam_type_);
    //     }
    //   }
    //   else {
    //     $this->data['back_route'] = route('admin.index');
    //   }
    // } else {
    //   $this->data['back_route'] = url()->previous();
    // }

    
    if($request->ajax()) 
    {
      $formHtml = view('evaluation.marking_popup',$this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('examination.save_evaluation')]);
    }
    else
    {
      //dd($this->data);
      return view('evaluation.marking',$this->data);
    }
  }
  // public function save_evaluation(Request $request)
  // {
  //   $teacherId = Auth::User()->id;
  //   $assign_exam_student_id = $request->assign_exam_student_id;
  //   $examination_id = $request->examination_id;
  //   $exam_configuration_id = $request->exam_configuration_id;
  //   $examination_schedule_details_id = $request->examination_schedule_details_id;
  //   $registration_no = $request->registration_no;
  //   $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();

  //   // Get assign_exam_teacher_student_id
  //   $assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_student_id',$assign_exam_student_id)
  //                                                               ->where('examination_id',$examination_id)
  //                                                               ->first();
  //   $assign_exam_teacher_student_id = $assign_exam_teacher_student ? $assign_exam_teacher_student->assign_exam_teacher_student_id : 0;

  //   try {
  //     foreach($request->questions as $question)
  //     {
  //       if((int)$question['question_marks']<=0) {
  //         $answer_status = 'i';
  //       } else if($question['question_marks']<$question['weightage']) {
  //         $answer_status = 'p';
  //       } else {
  //         $answer_status = 'c';
  //       }
  //       $insert_inputs = [
  //         'assign_exam_teacher_student_id' => $assign_exam_teacher_student_id,
  //         'assign_exam_student_id' => $assign_exam_student_id,
  //         'examination_id' => $examination_id,
  //         'exam_configuration_id' => $exam_configuration_id,
  //         'examination_configuration_details_id' => $question['examination_configuration_details_id'],
  //         'student_id' => $assign_exam_student->student_id ? $assign_exam_student->student_id : 0,
  //         'question_id' => $question['question_id'],
  //         'question_type_id' => $question['question_type'],
  //         'answer_status' => $answer_status,
  //         'weightage' => $question['question_marks'],
  //         'created_by' => $teacherId
  //       ];
  //       $update_inputs = [
  //         'weightage' => $question['question_marks'],
  //         'answer_status' => $answer_status,
  //         'updated_by' => $teacherId
  //       ];
  //       $result_object = ExaminationResultTabModel::where('assign_exam_student_id',$assign_exam_student_id)->where('question_id',$question['question_id']);
  //       if($result_object->exists())
  //       {
  //         $updateId = $result_object->first()->result_details_id;
  //         $result_object->update($update_inputs);
  //         ActivityLog::create_activity_log('update', 'Result Details', $updateId);
  //       }
  //       else
  //       {
  //         $insertId = ExaminationResultTabModel::insertGetId($insert_inputs);
          
  //         ActivityLog::create_activity_log('create', 'Result Details', $insertId); 
  //       }
  //     }
  //     /*update status :  p = Partial Complete, c = Complete*/
  //     AssignExamTeacherStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->where('examination_id',$examination_id)->update(['paper_checking_status'=>$request->action_type]);
  //     $total_marks = ExaminationResultTabModel::select(DB::raw('SUM(weightage) AS total_marks'))
  //                      ->where('assign_exam_student_id',$assign_exam_student_id)->first('total_marks')->total_marks;
  //     if($total_marks)
  //     {
  //       $result_final_object = Tab2::where('examination_schedule_details_id',$examination_schedule_details_id)
  //                                ->where('registration_no',$registration_no);
  //       $insert_tab2_inputs = [
  //         'examination_schedule_details_id' => $examination_schedule_details_id,
  //         'registration_no' => $registration_no,
  //         'marks_type' => 't',
  //         'marks' => $total_marks,
  //         'client_id' => Auth::User()->client_id,
  //         'created_by' => $teacherId
  //       ];
  //       $update_tab2_inputs = [
  //         'marks' => $total_marks,
  //         'updated_by' => $teacherId
  //       ];
  //       if($result_final_object->exists())
  //       {
  //         $result_final_object->update($update_tab2_inputs);
  //         ActivityLog::create_activity_log('update', 'Tab2 Details', '-100');

  //       }
  //       else if($examination_schedule_details_id > 0)
  //       {
  //         $insertId = Tab2::insertGetId($insert_tab2_inputs);
  //         ActivityLog::create_activity_log('create', 'Tab2 Details', $insertId); 
  //       }
  //     }        
  //     $exam_marking_back_url = Session::get('exam_marking_back_url');
  //     if($request->ajax()) 
  //     {
  //       $data['success'] = 1;
  //       $data['message'] = 'Marks Updated Successfully';
  //       $data['redirect_url'] = $exam_marking_back_url;
  //     }
  //     else
  //     {
  //       Session::flash('success',trans('flash.Done',['module'=>__('adminstaticword.Evaluation')]));
  //       Session::flash('success_details',trans('flash.CompletedSuccessfully',['title'=> __('adminstaticword.Evaluation')]));
  //       if($exam_marking_back_url) {
  //         return redirect($exam_marking_back_url);
  //       }
  //       return redirect()->route('examination.evaluation_marking',$assign_exam_student_id);
  //     }
  //     return Response::json($data);
  //   }
  //   catch(Exception $e)
  //   {
  //     return null;
  //   }
  // }

  public function save_evaluation(Request $request)
  {
    $teacherId = Auth::user()->id;
    $assign_exam_student_id = $request->assign_exam_student_id;
    $examination_id = $request->examination_id;
    $exam_configuration_id = $request->exam_configuration_id;
    $examination_schedule_details_id = $request->examination_schedule_details_id;
    $registration_no = $request->registration_no;

    $assign_exam_student = AssignExamStudentModel::find($assign_exam_student_id);
    $assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
        ->where('examination_id', $examination_id)
        ->first();

    $assign_exam_teacher_student_id = $assign_exam_teacher_student->assign_exam_teacher_student_id ?? 0;

    try {
      $questions = $request->questions;

      $examQuestions = ExaminationQuestionModel::where('examination_id', $examination_id)
        ->whereIn('question_id', array_column($questions, 'question_id'))
        ->orderBy('question_id')
        ->get(['question_id', 'examination_configuration_details_id', 'examination_question_id']);

      $examQuestionMap = [];
      foreach ($examQuestions as $eq) {
        $examQuestionMap[$eq->question_id][] = $eq->examination_question_id;
      }

      foreach ($questions as $k => $q) {
        $qid = $q['question_id'];

        if (empty($q['examination_question_id']) && !empty($examQuestionMap[$qid])) {
          $questions[$k]['examination_question_id'] = array_shift($examQuestionMap[$qid]);
        }

        $questions[$k]['question_marks'] = is_numeric($q['question_marks']) ? $q['question_marks'] : 0;
      }

      $questions = array_values($questions); // re-index

      $updated_count = 0;
      $inserted_count = 0;

      foreach ($questions as $question) {
        $marks = floatval($question['question_marks']);
        $weightage = floatval($question['weightage']);

        if ($marks <= 0) {
          $answer_status = 'i';
        } elseif ($marks < $weightage) {
          $answer_status = 'p';
        } else {
          $answer_status = 'c';
        }

        $update_inputs = [
          'weightage' => $marks,
          'answer_status' => $answer_status,
          'updated_by' => $teacherId
        ];

        $result_object = ExaminationResultTabModel::where('assign_exam_teacher_student_id', $assign_exam_teacher_student_id)
          ->where('assign_exam_student_id', $assign_exam_student_id)
          ->where('examination_id', $examination_id)
          ->where('exam_configuration_id', $exam_configuration_id)
          ->where('examination_configuration_details_id', $question['examination_configuration_details_id'])
          ->where('question_id', $question['question_id'])
          ->where('examination_question_id', $question['examination_question_id']);

          if ($result_object->exists()) {
            $existing_record = $result_object->first();
            $updateId = $existing_record->result_details_tab_entry_id;

            $result_object->update($update_inputs);
            ActivityLog::create_activity_log('update', 'Result Details', $updateId);
            $updated_count++;
          } else {
              $insert_inputs = [
                'assign_exam_teacher_student_id' => $assign_exam_teacher_student_id,
                'assign_exam_student_id' => $assign_exam_student_id,
                'examination_id' => $examination_id,
                'exam_configuration_id' => $exam_configuration_id,
                'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                'student_id' => $assign_exam_student->student_id,
                'question_id' => $question['question_id'],
                'examination_question_id' => $question['examination_question_id'],
                'question_type_id' => $question['question_type'],
                'answer_status' => $answer_status,
                'weightage' => $marks,
                'created_by' => $teacherId,
            ];

            $insertId = ExaminationResultTabModel::insertGetId($insert_inputs);
            ActivityLog::create_activity_log('create', 'Result Details', $insertId);
            $inserted_count++;
          }
      }

      AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->where('examination_id', $examination_id)->update(['paper_checking_status' => $request->action_type]);

      $exam_marking_back_url = Session::get('exam_marking_back_url');

      return $request->ajax()
        ? response()->json(['success' => 1, 'message' => "Marks Updated Successfully. Inserted: $inserted_count, Updated: $updated_count", 'redirect_url' => $exam_marking_back_url])
        : redirect($exam_marking_back_url ?? route('examination.evaluation_marking', $assign_exam_student_id))
            ->with('success', "Marks Updated Successfully. Inserted: $inserted_count, Updated: $updated_count");

    } catch (Exception $e) {
        \Log::error('Save Evaluation Error: ' . $e->getMessage());
        return response()->json(['success' => 0, 'message' => 'Something went wrong']);
    }
  }

  public function upload_annotation(Request $request)
  {
    $teacherId = Auth::User()->id;
    $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
    $userRoleId = $loginrole->id;
    $assign_exam_student_id = $request->assign_exam_student_id;
    $annoted_file = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first(['annoted_file'])->annoted_file;
    $newFileName = 'annotation_S'.$teacherId.time();
    if($request->file('pdfFile')) {
      $file = $request->file('pdfFile');
      $filename = ImageHelper::file_upload($file,'student_ans_files',$annoted_file);

      
      //Update DB Data
      $update_data = array(
        'annoted_file' => $filename,
        'question_paper_checker_id' => $userRoleId,
        'updated_by' => $teacherId
      );
      //Update Query
      AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update($update_data);
      echo 1;
      ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);

    }
  }
}