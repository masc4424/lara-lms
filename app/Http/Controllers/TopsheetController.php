<?php

namespace App\Http\Controllers;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Validator;
use DataTables;
use App\Setting;

use App\common\Utils;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChancellorExport;
use App\QuestionPaperMasterModel;
use App\User;


use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;

use App\ExaminationNameModel;
use Carbon\Carbon;
use App\Models\TopSheetDetailModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleDetailsModel;
use App\Models\ActivityLog;
use App\Models\ExamScheduleFoilModel;
use App\Models\FoilRegistrationQuestionPapperModel;
use App\AssignExamTeacherModel;
use App\AssignExamTeacherStudentModel;
use App\Models\ExamScheduleStudent;
use App\ClientModel;

class TopsheetController extends Controller
{
  public function index(Request $request)
	{
    $this->data['segment'] = request()->segment(2);
    
    if ($request->ajax()) 
    {
      $top_sheet = TopSheetDetailModel::join('adm_tran_exam_schedule_foil AS esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', 'esf.exam_schedule_foil_id')
       ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'esf.examination_schedule_details_id')
       ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
       ->join('adm_mst_courses as c','c.mst_courses_id', '=', 'esd.mst_courses_id')
       ->leftjoin('users as u1', 'u1.id', 'adm_tran_top_sheet_details.evaluator')
       ->leftjoin('users as u2', 'u2.id', 'adm_tran_top_sheet_details.scrutinizer')
       ->leftjoin('users as u3', 'u3.id', 'adm_tran_top_sheet_details.head_examiner')
       ->select(
          'es.schedule_title',
          'es.final_role_of_paper_checker',
          'c.course_name',
          'c.course_code',
          'esf.foil_number',
          'adm_tran_top_sheet_details.*',
          'u1.full_name as evaluator',
          'u2.full_name as scrutinizer',
          'u3.full_name as head_examiner',
        );

      if($request->examination_schedule_id)
      {
        $top_sheet =$top_sheet->where('es.examination_schedule_id',$request->examination_schedule_id);
      }

      if($request->mst_courses_id)
      {
        $top_sheet =$top_sheet->where('c.mst_courses_id',$request->mst_courses_id);
      }

      if($request->course_code) {
        $top_sheet =$top_sheet->where('c.course_code','like','%'.$request->course_code.'%');
      }

      if($request->evaluation_status!='')
      {
        $top_sheet = $top_sheet->where('adm_tran_top_sheet_details.evaluation_status',$request->evaluation_status);
      }

      if($request->scrutinizer_status!='')
      {
        $top_sheet = $top_sheet->where('adm_tran_top_sheet_details.scrutinizer_status',$request->scrutinizer_status);
      }

      if($request->head_examiner_status!='')
      {
        $top_sheet = $top_sheet->where('adm_tran_top_sheet_details.head_examiner_status',$request->head_examiner_status);
      }

      if($this->data['segment'] == "review")
      {
        $top_sheet =$top_sheet->where('adm_tran_top_sheet_details.top_sheet_type','like','%rv%');
      } else {
        $top_sheet =$top_sheet->where('adm_tran_top_sheet_details.top_sheet_type','like','%rg%');
      }

      if(permissionCheck(['top_sheet_view','All Permission'])){
        $top_sheet_view = true;
      } else{
        $top_sheet_view = false;
      }
      
      return DataTables::of($top_sheet)
        ->addIndexColumn()
        ->addColumn('evaluator', function($row) {
            if($row->evaluator) {
                return $row->evaluator;
            } else {
                return '<a href="javascript:void(0);" class="btn btn-sm btn-primary waves-effect waves-light form-open" 
                            data-action="' . route('top_sheet.add_evaluator', $row->top_sheet_details_id) . '" 
                            data-title="' . __('adminstaticword.Add') . ' '. __('adminstaticword.Evaluator') .'">
                            ' . __('adminstaticword.Add') . '
                        </a>';
            }
        })
        ->addColumn('scrutinizer', function ($row) {
            if ($row->scrutinizer) {
                return $row->scrutinizer;
            } else {
              if ($row->is_active === 'n') {
                return '<button class="btn btn-sm btn-primary waves-effect waves-light" disabled>'.__('adminstaticword.Add').'</button>';
              } else{
                  if ($row->top_sheet_type === 'rv') {
                    $action = route('top_sheet.add_review_scrutinizer', $row->top_sheet_details_id);
                  } else {
                    $action = route('top_sheet.add_scrutinizer', $row->top_sheet_details_id);
                  }

                  return '<a href="javascript:void(0);" class="btn btn-sm btn-primary waves-effect waves-light form-open" data-action="' . $action . '"
                            data-title="' . __('adminstaticword.Add') . ' ' . __('adminstaticword.scrutinizer') . '">
                            ' . __('adminstaticword.Add') . '
                          </a>';
                }
              }
            })
        ->addColumn('head_examiner', function($row) {
            if($row->head_examiner) {
              return $row->head_examiner;
            } else {
              if ($row->is_active === 'n') {
                return '<button class="btn btn-sm btn-primary waves-effect waves-light" disabled>'.__('adminstaticword.Add').'</button>';
              } else{
                  if ($row->top_sheet_type === 'rv') {
                    $action = route('top_sheet.add_review_head_examiner', $row->top_sheet_details_id);
                  } else {
                    $action = route('top_sheet.add_head_examiner', $row->top_sheet_details_id);
                  }
                  return '<a href="javascript:void(0);" class="btn btn-sm btn-primary waves-effect waves-light form-open" data-action="' . $action . '"
                            data-title="' . __('adminstaticword.Add') . ' '. __('adminstaticword.hoe') .'">
                            ' . __('adminstaticword.Add') . '
                        </a>';
              }
            }
        })
        ->addColumn('evaluator_recept_date', function($row) {
          $btn = '';
          if ($row->evaluator_recept_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->evaluator_recept_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->evaluator_recept_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('evaluator_submition_date', function($row) {
          $btn = '';
          if ($row->evaluator_submition_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->evaluator_submition_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->evaluator_submition_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('evaluator_reback_date', function($row) {
          $btn = '';
          if ($row->evaluator_reback_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->evaluator_reback_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->evaluator_reback_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('scrutinizer_recept_date', function($row) {
          $btn = '';
          if ($row->scrutinizer_recept_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->scrutinizer_recept_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->scrutinizer_recept_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('scrutinizer_submition_date', function($row) {
          $btn = '';
          if ($row->scrutinizer_submition_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->scrutinizer_submition_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->scrutinizer_submition_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('scrutinizer_reback_date', function($row) {
          $btn = '';
          if ($row->scrutinizer_reback_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->scrutinizer_reback_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->scrutinizer_reback_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('head_examiner_recept_date', function($row) {
          $btn = '';
          if ($row->head_examiner_recept_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->head_examiner_recept_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->head_examiner_recept_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('head_examiner_submition_date', function($row) {
          $btn = '';
          if ($row->head_examiner_submition_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->head_examiner_submition_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->head_examiner_submition_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('head_examiner_reback_date', function($row) {
          $btn = '';
          if ($row->head_examiner_reback_date) {
              $btn = '<div>' . date("d-M-Y", strtotime($row->head_examiner_reback_date)) . '</div>
                      <div>' . date("h:i A", strtotime($row->head_examiner_reback_date)) . '</div>';
          }
          return $btn;
        })
        ->addColumn('download_foil', function($row){
            $btn = '<a href="'.route("top_sheet.foil_download", ['top_sheet_details_id' => $row->top_sheet_details_id]).'" class="btn btn-sm btn-success" title="'.__('adminstaticword.Print').'"><i class="ti ti-printer"></i></a>';
            return $btn;
        })
        ->addColumn('action', function($row) use($top_sheet_view) {
          $btn = '';
          if($top_sheet_view){
          $btn = '<a href="' . route('top_sheet.view', [$row->top_sheet_details_id]) . '" class="btn btn-sm btn-icon"><i class="text-primary ti ti-eye"></i></a>';
          }
          return $btn;
        })

        ->rawColumns(['evaluator','scrutinizer','head_examiner','evaluator_recept_date','evaluator_submition_date','evaluator_reback_date','scrutinizer_recept_date','scrutinizer_submition_date','scrutinizer_reback_date','head_examiner_recept_date','head_examiner_submition_date','head_examiner_reback_date','evaluation_status', 'scrutiny_status', 'hoe_status', 'action', 'download_foil'])
        ->make(true);
    } 
    else 
    {
      $this->data['final_role_of_paper_checker'] = ExamScheduleModel::where('client_id', Auth::user()->client_id)->value('final_role_of_paper_checker');
      $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::User()->client_id)->get();
      return view(theme_admin.'.top_sheet.index',$this->data);
    }
	}

  public function view(Request $request, $top_sheet_details_id)
  {
    $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
    $foil_id = $topSheetDetail->exam_schedule_foil_id;

    // Insert only if records don't already exist - using INSERT IGNORE or checking before insert
    DB::statement("
      INSERT INTO `adm_tran_assign_exam_student`(
          `examination_schedule_details_id`,
          `attendence_status`,
          `venue_id`,
          `examination_id`,
          `student_id`,
          `foil_registration_question_papper_id`,
          `client_id`,
          `created_by`
      )
      SELECT
          esf.`examination_schedule_details_id`,
          'p' as `attendence_status`,
          esf.`venue_id`,
          frqp.`examination_id`,
          u.id as `student_id`,
          frqp.`foil_registration_question_papper_id`,
          u.`client_id`,
          frqp.`created_by`
      FROM
          `adm_tran_exam_schedule_foil` AS esf
      JOIN adm_tran_examination_schedule_details AS esd
          ON esd.examination_schedule_details_id = esf.examination_schedule_details_id
      JOIN adm_tran_examination_schedule AS es
          ON es.examination_schedule_id = esd.examination_schedule_id
      JOIN adm_tran_foil_registration_question_papper AS frqp
          ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
      JOIN users as u 
          ON u.identification_number = frqp.registration_no 
          AND u.client_id = es.client_id
      WHERE
          esf.exam_schedule_foil_id = ".$foil_id."
          AND NOT EXISTS (
              SELECT 1 
              FROM adm_tran_assign_exam_student as aes2
              WHERE aes2.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
          );
    ");

    if ($request->ajax()) 
    {
      $result = ExamScheduleFoilModel::select(
        'adm_tran_exam_schedule_foil.exam_schedule_foil_id',
        'v.name as venue_name',
        'c.course_name',
        'adm_tran_exam_schedule_foil.foil_no',
        'es.schedule_title',
        'ess.full_name as student_name',
        'aes.attendence_status as attendance',
        'frqp.foil_registration_question_papper_id',
        'esd.examination_schedule_details_id'
      )
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'adm_tran_exam_schedule_foil.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
      ->join('adm_tran_exam_schedule_student as ess', function($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->on('ess.examination_schedule_id', '=', 'es.examination_schedule_id');
      })
      ->join('adm_mst_courses as c', 'c.mst_courses_id', '=', 'esd.mst_courses_id')
      // ->join('courses as c', function($join) {
      //     $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
      //         ->on('c.term_id', '=', 'es.term_id');
      // })
      ->join('adm_tran_venue as v', 'v.venue_id', '=', 'adm_tran_exam_schedule_foil.venue_id')
      ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
      ->where('es.client_id', Auth::user()->client_id)
      ->where('frqp.exam_schedule_foil_id', $foil_id)
      ->groupBy('ess.registration_no', 'frqp.foil_registration_question_papper_id')
      ->orderBy('ess.registration_no')
      ->get();

      return DataTables::of($result)
        ->addIndexColumn()
        ->addColumn('action', function($row) {        
            $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

            $attendance = strtolower($row->attendance ?? 'i');
            $btn .= '<a href="javascript:;" class="dropdown-item change-status" 
                      data-id="'.$row->foil_registration_question_papper_id.'" 
                      data-action="'.route('top_sheet.markIndiStudentAttendance').'" 
                      data-inverse-status="'.($attendance === 'p' ? "a" : "p").'">
                      Mark as '.($attendance === 'p' ? 'Absent' : 'Present').'</a>';

            $btn .= '</div></div>';
            return $btn;     
        })
        ->rawColumns(['action'])
        ->make(true);
    } else {
        $top_sheet = TopSheetDetailModel::join('adm_tran_exam_schedule_foil AS esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', 'esf.exam_schedule_foil_id')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
          ->join('adm_mst_courses as c', 'c.mst_courses_id', 'esd.mst_courses_id')
          ->leftJoin('users as u1', 'u1.id', 'adm_tran_top_sheet_details.evaluator')
          ->leftJoin('users as u2', 'u2.id', 'adm_tran_top_sheet_details.scrutinizer')
          ->leftJoin('users as u3', 'u3.id', 'adm_tran_top_sheet_details.head_examiner')
          ->select(
              'es.schedule_title',
              'es.final_role_of_paper_checker',
              'c.course_name',
              'c.course_code',
              'u1.full_name as evaluator_name',
              'u1.email as evaluator_email',
              'u2.full_name as scrutinizer_name',
              'u2.email as scrutinizer_email',
              'u3.full_name as head_examiner_name',
              'u3.email as head_examiner_email',
              'adm_tran_top_sheet_details.*'
          )
          ->where('adm_tran_top_sheet_details.top_sheet_details_id', $top_sheet_details_id)
          ->firstOrFail();

        $top_sheets = TopSheetDetailModel::join('adm_tran_exam_schedule_foil AS esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', 'esf.exam_schedule_foil_id')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
          ->join('adm_mst_courses as c', 'c.mst_courses_id', 'esd.mst_courses_id')
          ->leftJoin('users as u1', 'u1.id', 'adm_tran_top_sheet_details.evaluator')
          ->leftJoin('users as u2', 'u2.id', 'adm_tran_top_sheet_details.scrutinizer')
          ->leftJoin('users as u3', 'u3.id', 'adm_tran_top_sheet_details.head_examiner')
          ->select(
              'es.schedule_title',
              'c.course_name',
              'c.course_code',
              'u1.full_name as evaluator_name',
              'u1.email as evaluator_email',
              'u2.full_name as scrutinizer_name',
              'u2.email as scrutinizer_email',
              'u3.full_name as head_examiner_name',
              'u3.email as head_examiner_email',
              'adm_tran_top_sheet_details.*'
          )
          ->where('adm_tran_top_sheet_details.exam_schedule_foil_id', $foil_id)
          ->get();

        $this->data['depends_on_evaluation_for_scrutiny'] = $top_sheet->top_sheet_type !== 'rv';

        $absentCount = DB::table('adm_tran_assign_exam_student')
          ->where('client_id', Auth::user()->client_id)
          ->where('attendence_status', 'a')
          ->whereIn('examination_schedule_details_id', function($q) use ($foil_id) {
              $q->select('examination_schedule_details_id')
                ->from('adm_tran_exam_schedule_foil')
                ->where('exam_schedule_foil_id', $foil_id);
          })
          ->count();

        $presentCount = DB::table('adm_tran_assign_exam_student')
          ->where('client_id', Auth::user()->client_id)
          ->where('attendence_status', 'p')
          ->whereIn('examination_schedule_details_id', function($q) use ($foil_id) {
              $q->select('examination_schedule_details_id')
                ->from('adm_tran_exam_schedule_foil')
                ->where('exam_schedule_foil_id', $foil_id);
          })
          ->count();
        
        $this->data['top_sheet_list'] = $top_sheets;
        $this->data['absent_count'] = $absentCount;
        $this->data['present_count'] = $presentCount;
        $this->data['top_sheet'] = $top_sheet;
        $last_active_sheet = $top_sheets->where('is_active', 'y')->last();
        $evaluation_details_completed = false;
        if ($last_active_sheet) {
          $evaluation_details_completed = $last_active_sheet->evaluator && $last_active_sheet->evaluator_recept_date && $last_active_sheet->evaluator_submition_date;
        }
        $this->data['evaluation_details_completed'] = $evaluation_details_completed;
        // dd($this->data['evaluation_details_completed']);
        // $this->data['evaluation_details_completed'] = $top_sheet->evaluator && $top_sheet->evaluator_recept_date && $top_sheet->evaluator_expected_submition_date && $top_sheet->evaluator_submition_date;
        
        $scrutiny_details_completed = false;
        if ($last_active_sheet) {
          $scrutiny_details_completed = $last_active_sheet->scrutinizer && $last_active_sheet->scrutinizer_recept_date && $last_active_sheet->scrutinizer_submition_date;
        }
        // $this->data['scrutiny_details_completed']   = $top_sheet->scrutinizer && $top_sheet->scrutinizer_recept_date && $top_sheet->scrutinizer_submition_date;
        $this->data['scrutiny_details_completed'] = $scrutiny_details_completed;
        $this->data['order'] = 0;
        $exam_paper = ExamScheduleFoilModel::getExamPaperByFoil($foil_id);
        $this->data['exam_paper'] = $exam_paper;
        $this->data['foil_id'] = $foil_id;
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;

        $evaluation_button_disabled = false;
        $scrutiny_button_disabled = false;
        $head_examiner_button_disabled = false;
        
        foreach ($top_sheets as $sheet) {
          $scrutiny_disabled = false;
          if ($sheet->top_sheet_type === 'rg' && !$evaluation_details_completed) {
            $scrutiny_disabled = true;
          }
          
          $scrutiny_buttons_disabled[$sheet->top_sheet_details_id] = $scrutiny_disabled;
          $head_examiner_disabled = !$scrutiny_details_completed;
          $head_examiner_buttons_disabled[$sheet->top_sheet_details_id] = $head_examiner_disabled;
        }

        $this->data['evaluation_button_disabled'] = $evaluation_button_disabled;
        $this->data['scrutiny_button_disabled'] = $scrutiny_button_disabled;
        $this->data['head_examiner_button_disabled'] = $head_examiner_button_disabled;

        return view(theme_admin.'.top_sheet.view', $this->data);
    }
  }

  public function markIndiStudentAttendance(Request $request)
  {
    if ($request->isMethod('post')) {      
      $foil_registration_question_papper_id = $request->input('foil_registration_question_papper_id');
      $attendence_status = $request->input('attendence_status');
      $foilRegistration = FoilRegistrationQuestionPapperModel::where('foil_registration_question_papper_id', $foil_registration_question_papper_id)->first(['exam_schedule_foil_id', 'examination_id']);

      if (!$foilRegistration) {
        return response()->json(['errors' => "Foil registration not found!"]);
      }

      $exam_schedule_foil_id = $foilRegistration->exam_schedule_foil_id;
      $examination_id = $foilRegistration->examination_id;

      $scheduleDetails = ExamScheduleFoilModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->first(['examination_schedule_details_id']);

      if (!$scheduleDetails) {
        return response()->json(['errors' => "Schedule details not found!"]);
      }

      try {
        DB::beginTransaction();

        $existingRecord = AssignExamStudentModel::where('foil_registration_question_papper_id', $foil_registration_question_papper_id)->first();

        if ($existingRecord) {
          // Update existing record
          $existingRecord->attendence_status = $attendence_status;
          $existingRecord->updated_by = Auth::user()->id;
          $existingRecord->save();

          ActivityLog::create_activity_log('update', 'Assign Exam Student Attendance', $existingRecord->assign_exam_student_id);
        } else {
            // Insert new record
            $data = [
              'foil_registration_question_papper_id' => $foil_registration_question_papper_id,
              'examination_id' => $examination_id,
              'examination_schedule_details_id' => $scheduleDetails->examination_schedule_details_id,
              'attendence_status' => $attendence_status,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
            ];

            $insertId = AssignExamStudentModel::insertGetId($data);
            ActivityLog::create_activity_log('create', 'Assign Exam Student Attendance', $insertId);

            if (empty($examination_id)) {
              FoilRegistrationQuestionPapperModel::where('foil_registration_question_papper_id', $foil_registration_question_papper_id)
                ->update([
                    'examination_id' => $examination_id,
                    'updated_by' => Auth::user()->id
                ]);

              ActivityLog::create_activity_log('update', 'Foil Registration Question Paper', $foil_registration_question_papper_id);
            }
          }

          DB::commit();

          if ($request->ajax()) {
            $msg = ($attendence_status == "p") ? "Present marked successfully." : "Absent marked successfully.";
            return response()->json(['success' => $msg]);
          } else {
              return redirect()->back()->with('success', 'Attendance marked successfully.');
          }

      } catch (\Throwable $e) { 
          dd($e);
          DB::rollback();
          return response()->json(['errors' => "Some error occurred. Please try again!"]);
      }
    }
  }

  public function updateDetail(Request $request)
  {
    if ($request->ajax()) {
      $validated = $request->validate([
        'top_sheet_details_id'                  => 'required',
        'section'                               => 'required',
        'evaluator_recept_date'                 => 'nullable',
        'evaluator_expected_submition_date'     => 'nullable',
        'evaluator_submition_date'              => 'nullable',
        'evaluator_reback_date'                 => 'nullable',
        'evaluation_status'                     => 'nullable',
        'scrutinizer_recept_date'               => 'nullable',
        'scrutinizer_expected_submition_date'   => 'nullable',
        'scrutinizer_submition_date'            => 'nullable',
        'scrutinizer_reback_date'               => 'nullable',
        'scrutinizer_status'                    => 'nullable',
        'head_examiner_recept_date'             => 'nullable',
        'head_examiner_expected_submition_date' => 'nullable',
        'head_examiner_submition_date'          => 'nullable',
        'head_examiner_reback_date'             => 'nullable',
        'head_examiner_status'                  => 'nullable',
      ]);

      DB::beginTransaction();
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($validated['top_sheet_details_id']);

        if ($validated['section'] === 'evaluation') {
          if ($request->evaluation_status === 's' && empty($validated['evaluator_submition_date'])) {
            DB::rollBack();
            return response()->json([
              'status' => 'error',
              'message' => 'Marks for all students have not been entered yet, so you can not submit.'
            ], 422);
          }
        }

        if ($validated['section'] === 'evaluation' && $request->has('evaluator_submition_date') && !empty($validated['evaluator_submition_date']) && $request->has('evaluation_status') && $request->evaluation_status === 's') {
          
          $examination_id = DB::table('adm_tran_top_sheet_details')
            ->join('adm_tran_exam_schedule_foil', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
            ->join('adm_mst_examination_configuration', 'adm_tran_exam_schedule_foil.examination_schedule_details_id', '=', 'adm_mst_examination_configuration.examination_schedule_details_id')
            ->join('adm_tran_examination', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
            ->where('adm_tran_top_sheet_details.top_sheet_details_id', $validated['top_sheet_details_id'])
            ->value('adm_tran_examination.examination_id');

          if ($examination_id) {
            $evaluator_id = $topSheetDetail->evaluator;
            
            if ($evaluator_id) {
              $totalQuestions = DB::table('adm_tran_examination_question')->where('examination_id', $examination_id)->count('examination_question_id');
              $totalStudents = DB::table('adm_tran_assign_exam_student')->where('examination_id', $examination_id)->count('assign_exam_student_id');
              $expectedResult = $totalStudents * $totalQuestions;
              // $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->where('created_by', $evaluator_id)->count('result_details_tab_entry_id');
              $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $evaluator_id)->where('role_id', 1)->value('assign_exam_teacher_id');
              $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
              $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');

              // Check if all marks are entered
              if ($expectedResult != $actualResultCount) {
                DB::rollBack();
                return response()->json([
                  'status' => 'error',
                  'message' => 'Marks for all students have not been entered yet, so you can not submit.'
                ], 422);
              }
            }
          }
        }

        if ($validated['section'] === 'evaluation' && $request->has('evaluation_status') && $request->evaluation_status === 'rb' && $topSheetDetail->evaluation_status !== 'rb') {
          if (!empty($validated['evaluator_reback_date'])) {
            $topSheetDetail->evaluator_reback_date = Carbon::createFromFormat('d-m-Y H:i', $validated['evaluator_reback_date'])->format('Y-m-d H:i:s');
          }
          $topSheetDetail->evaluation_status = 'rb';
          $topSheetDetail->is_active = 'n';
          $topSheetDetail->save();

          $newRecord = $topSheetDetail->replicate();
          $newRecord->evaluator = null;
          $newRecord->evaluator_recept_date = null;
          $newRecord->evaluator_expected_submition_date = null;
          $newRecord->evaluator_submition_date = null;
          $newRecord->evaluator_reback_date = null;
          $newRecord->evaluator_reback_reason = null;
          $newRecord->is_active = 'y';
          $newRecord->evaluation_status = 'i';
          $newRecord->created_by = Auth::user()->id;
          $newRecord->save();

          DB::commit();
          return response()->json(['status' => 'success', 'message' => 'Evaluator reback processed']);
        }

        if ($validated['section'] === 'scrutiny') {
          if ($request->scrutinizer_status === 's' && empty($validated['scrutinizer_submition_date'])) {
            DB::rollBack();
            return response()->json([
              'status' => 'error',
              'message' => 'Marks for all students have not been entered yet, so you can not submit.'
            ], 422);
          }
        }

        // if ($validated['section'] === 'scrutiny' && $request->has('scrutinizer_submition_date') && !empty($validated['scrutinizer_submition_date']) && $request->has('scrutinizer_status') && $request->scrutinizer_status === 's') {
          
        //   $examination_id = DB::table('adm_tran_top_sheet_details')
        //     ->join('adm_tran_exam_schedule_foil', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
        //     ->join('adm_mst_examination_configuration', 'adm_tran_exam_schedule_foil.examination_schedule_details_id', '=', 'adm_mst_examination_configuration.examination_schedule_details_id')
        //     ->join('adm_tran_examination', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        //     ->where('adm_tran_top_sheet_details.top_sheet_details_id', $validated['top_sheet_details_id'])
        //     ->value('adm_tran_examination.examination_id');

        //   if ($examination_id) {
        //     $scrutinizer_id = $topSheetDetail->scrutinizer;
            
        //     if ($scrutinizer_id) {
        //       $totalQuestions = DB::table('adm_tran_examination_question')->where('examination_id', $examination_id)->count('examination_question_id');
        //       $totalStudents = DB::table('adm_tran_assign_exam_student')->where('examination_id', $examination_id)->count('assign_exam_student_id');
        //       $expectedResult = $totalStudents * $totalQuestions;
        //       // $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->where('created_by', $scrutinizer_id)->count('result_details_tab_entry_id');
        //       $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $scrutinizer_id)->where('role_id', 2)->value('assign_exam_teacher_id');
        //       $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
        //       $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');

        //       // Check if all marks are entered
        //       if ($expectedResult != $actualResultCount) {
        //         DB::rollBack();
        //         return response()->json([
        //           'status' => 'error',
        //           'message' => 'Marks for all students have not been entered yet, so you can not submit.'
        //         ], 422);
        //       }
        //     }
        //   }
        // }

        if ($validated['section'] === 'scrutiny' && $request->has('scrutinizer_submition_date') && !empty($validated['scrutinizer_submition_date']) && $request->has('scrutinizer_status') && $request->scrutinizer_status === 's') {
          $examination_id = DB::table('adm_tran_top_sheet_details')
            ->join('adm_tran_exam_schedule_foil', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
            ->join('adm_mst_examination_configuration', 'adm_tran_exam_schedule_foil.examination_schedule_details_id', '=', 'adm_mst_examination_configuration.examination_schedule_details_id')
            ->join('adm_tran_examination', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
            ->where('adm_tran_top_sheet_details.top_sheet_details_id', $validated['top_sheet_details_id'])
            ->value('adm_tran_examination.examination_id');

          if ($examination_id) {
            $scrutinizer_id = $topSheetDetail->scrutinizer;

            if ($scrutinizer_id) {
              $totalQuestions = DB::table('adm_tran_examination_question')->where('examination_id', $examination_id)->count('examination_question_id');
              if ($topSheetDetail->top_sheet_type === 'rv') {
                $review_assign_students = DB::table('adm_tran_assign_exam_student as aes')
                  ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.foil_registration_question_papper_id', '=', 'aes.foil_registration_question_papper_id')
                  ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'frqp.exam_schedule_foil_id')
                  ->join('adm_tran_examination_schedule_review_application as esra', 'esra.student_id', '=', 'aes.student_id')
                  ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
                  ->where('esra.is_approved', 'y')
                  ->pluck('aes.assign_exam_student_id');

                $totalStudents = $review_assign_students->count();
                $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $scrutinizer_id)->where('role_id', 4)->value('assign_exam_teacher_id');
                $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
                $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');
                $incompleteCount = DB::table('adm_tran_assign_exam_teacher_student')->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->where('paper_checking_status', '!=', 'c')->count();

                if ($incompleteCount > 0) {
                  DB::rollBack();
                  return response()->json([
                    'status'  => 'error',
                    'message' => 'Marks for all students have not been entered yet, so you can not submit.'
                  ], 422);
                }
              } else {
                $totalStudents = DB::table('adm_tran_assign_exam_student')->where('examination_id', $examination_id)->count('assign_exam_student_id');
                $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $scrutinizer_id)->where('role_id', 2)->value('assign_exam_teacher_id');
                $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
                $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');

                $expectedResult = $totalStudents * $totalQuestions;

                if ($expectedResult != $actualResultCount) {
                  DB::rollBack();
                  return response()->json([
                    'status'  => 'error',
                    'message' => 'Marks for all students have not been entered yet, so you can not submit.'
                  ], 422);
                }
              }
            }
          }
        }

        if ($validated['section'] === 'scrutiny' && $request->has('scrutinizer_status') && $request->scrutinizer_status === 'rb' && $topSheetDetail->scrutinizer_status !== 'rb') {   
          if (!empty($validated['scrutinizer_reback_date'])) {
            $topSheetDetail->scrutinizer_reback_date = Carbon::createFromFormat('d-m-Y H:i', $validated['scrutinizer_reback_date'])->format('Y-m-d H:i:s');
          }
          $topSheetDetail->scrutinizer_status = 'rb';
          $topSheetDetail->is_active = 'n';
          $topSheetDetail->save();

          $newRecord = $topSheetDetail->replicate();
          $newRecord->scrutinizer = null;
          $newRecord->scrutinizer_recept_date = null;
          $newRecord->scrutinizer_expected_submition_date = null;
          $newRecord->scrutinizer_submition_date = null;
          $newRecord->scrutinizer_reback_date = null;
          $newRecord->scrutinizer_reback_reason = null;
          $newRecord->is_active = 'y';
          $newRecord->scrutinizer_status = 'i';
          $newRecord->created_by = Auth::user()->id;
          $newRecord->save();

          DB::commit();
          return response()->json(['status' => 'success', 'message' => 'Scrutinizer reback processed']);
        }

        if ($validated['section'] === 'head_examiner') {
          if ($request->head_examiner_status === 's' && empty($validated['head_examiner_submition_date'])) {
            DB::rollBack();
            return response()->json([
              'status' => 'error',
              'message' => 'Marks for all students have not been entered yet, so you can not submit.'
            ], 422);
          }
        }

        // if ($validated['section'] === 'head_examiner' && $request->has('head_examiner_submition_date') && !empty($validated['head_examiner_submition_date']) && $request->has('head_examiner_status') && $request->head_examiner_status === 's') {

        //   $examination_id = DB::table('adm_tran_top_sheet_details')
        //     ->join('adm_tran_exam_schedule_foil', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
        //     ->join('adm_mst_examination_configuration', 'adm_tran_exam_schedule_foil.examination_schedule_details_id', '=', 'adm_mst_examination_configuration.examination_schedule_details_id')
        //     ->join('adm_tran_examination', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        //     ->where('adm_tran_top_sheet_details.top_sheet_details_id', $validated['top_sheet_details_id'])
        //     ->value('adm_tran_examination.examination_id');

        //   if ($examination_id) {
        //     $head_examiner_id = $topSheetDetail->head_examiner;
            
        //     if ($head_examiner_id) {
        //       $totalQuestions = DB::table('adm_tran_examination_question')->where('examination_id', $examination_id)->count('examination_question_id');
        //       $totalStudents = DB::table('adm_tran_assign_exam_student')->where('examination_id', $examination_id)->count('assign_exam_student_id');
        //       $expectedResult = $totalStudents * $totalQuestions;
        //       // $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->where('created_by', $head_examiner_id)->count('result_details_tab_entry_id');

        //       $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $head_examiner_id)->where('role_id', 3)->value('assign_exam_teacher_id');
        //       $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
        //       $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');

        //       // Check if all marks are entered
        //       if ($expectedResult != $actualResultCount) {
        //         DB::rollBack();
        //         return response()->json([
        //           'status' => 'error',
        //           'message' => 'Marks for all students have not been entered yet, so you can not submit.'
        //         ], 422);
        //       }
        //     }
        //   }
        // }

        if ($validated['section'] === 'head_examiner' && $request->has('head_examiner_submition_date') && !empty($validated['head_examiner_submition_date']) && $request->has('head_examiner_status') && $request->head_examiner_status === 's') {

          $examination_id = DB::table('adm_tran_top_sheet_details')
            ->join('adm_tran_exam_schedule_foil', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'adm_tran_exam_schedule_foil.exam_schedule_foil_id')
            ->join('adm_mst_examination_configuration', 'adm_tran_exam_schedule_foil.examination_schedule_details_id', '=', 'adm_mst_examination_configuration.examination_schedule_details_id')
            ->join('adm_tran_examination', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
            ->where('adm_tran_top_sheet_details.top_sheet_details_id', $validated['top_sheet_details_id'])
            ->value('adm_tran_examination.examination_id');

          if ($examination_id) {
            $head_examiner_id = $topSheetDetail->head_examiner;
            
            if ($head_examiner_id) {
              $totalQuestions = DB::table('adm_tran_examination_question')->where('examination_id', $examination_id)->count('examination_question_id');
              if ($topSheetDetail->top_sheet_type === 'rv') {
                $review_assign_students = DB::table('adm_tran_assign_exam_student as aes')
                  ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.foil_registration_question_papper_id', '=', 'aes.foil_registration_question_papper_id')
                  ->join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', '=', 'frqp.exam_schedule_foil_id')
                  ->join('adm_tran_examination_schedule_review_application as esra', 'esra.student_id', '=', 'aes.student_id')
                  ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
                  ->where('esra.is_approved', 'y')
                  ->pluck('aes.assign_exam_student_id');

                $totalStudents = $review_assign_students->count();
                $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $head_examiner_id)->where('role_id', 4)->value('assign_exam_teacher_id');
                $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
                $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');
                $incompleteCount = DB::table('adm_tran_assign_exam_teacher_student')->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->where('paper_checking_status', '!=', 'c')->count();

                if ($incompleteCount > 0) {
                  DB::rollBack();
                  return response()->json([
                    'status'  => 'error',
                    'message' => 'Marks for all students have not been entered yet, so you can not submit.'
                  ], 422);
                }
              } else {
                  $totalStudents = DB::table('adm_tran_assign_exam_student')->where('examination_id', $examination_id)->count('assign_exam_student_id');
                  $assignTeacherId = DB::table('adm_tran_assign_exam_teacher')->where('examination_id', $examination_id)->where('teacher_id', $head_examiner_id)->where('role_id', 3)->value('assign_exam_teacher_id');
                  $teacherStudentIds = DB::table('adm_tran_assign_exam_teacher_student')->where('examination_id', $examination_id)->where('assign_exam_teacher__id', $assignTeacherId)->pluck('assign_exam_teacher_student_id');
                  $actualResultCount = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $examination_id)->whereIn('assign_exam_teacher_student_id', $teacherStudentIds)->count('result_details_tab_entry_id');

                  $expectedResult = $totalStudents * $totalQuestions;
                  
                  // Check if all marks are entered
                  if ($expectedResult != $actualResultCount) {
                    DB::rollBack();
                    return response()->json([
                      'status' => 'error',
                      'message' => 'Marks for all students have not been entered yet, so you can not submit.'
                    ], 422);
                  }
              }
            }
          }
        }

        if ($validated['section'] === 'head_examiner' && $request->has('head_examiner_status') && $request->head_examiner_status === 'rb' && $topSheetDetail->head_examiner_status !== 'rb') {
          if (!empty($validated['head_examiner_reback_date'])) {
            $topSheetDetail->head_examiner_reback_date = Carbon::createFromFormat('d-m-Y H:i', $validated['head_examiner_reback_date'])->format('Y-m-d H:i:s');
          }
          $topSheetDetail->head_examiner_status = 'rb';
          $topSheetDetail->is_active = 'n';
          $topSheetDetail->save();

          $newRecord = $topSheetDetail->replicate();
          $newRecord->head_examiner = null;
          $newRecord->head_examiner_recept_date = null;
          $newRecord->head_examiner_expected_submition_date = null;
          $newRecord->head_examiner_submition_date = null;
          $newRecord->head_examiner_reback_date = null;
          $newRecord->head_examiner_reback_reason = null;
          $newRecord->is_active = 'y';
          $newRecord->head_examiner_status = 'i';
          $newRecord->created_by = Auth::user()->id;
          $newRecord->save();

          DB::commit();
          return response()->json(['status' => 'success','message' => 'Head examiner reback processed']);
        }
        
        $fields = [];
        $hasChanges = false;

        if ($validated['section'] === 'evaluation') {
          $newReceptDate = !empty($validated['evaluator_recept_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['evaluator_recept_date'])->format('Y-m-d H:i:s') : null;
          $newExpectedSubmitDate = !empty($validated['evaluator_expected_submition_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['evaluator_expected_submition_date'])->format('Y-m-d H:i:s') : null;
          $newSubmitionDate = !empty($validated['evaluator_submition_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['evaluator_submition_date'])->format('Y-m-d H:i:s') : null;
          $newRebackDate = !empty($validated['evaluator_reback_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['evaluator_reback_date'])->format('Y-m-d H:i:s') : null;
          $newStatus = $validated['evaluation_status'] ?? 'i';

          if ($topSheetDetail->evaluator_recept_date != $newReceptDate || $topSheetDetail->evaluator_expected_submition_date != $newExpectedSubmitDate || $topSheetDetail->evaluator_submition_date != $newSubmitionDate || $topSheetDetail->evaluator_reback_date != $newRebackDate || $topSheetDetail->evaluation_status != $newStatus) {
            $hasChanges = true;
            $fields['evaluator_recept_date'] = $newReceptDate;
            $fields['evaluator_expected_submition_date'] = $newExpectedSubmitDate;
            $fields['evaluator_submition_date'] = $newSubmitionDate;
            $fields['evaluator_reback_date'] = $newRebackDate;
            $fields['evaluation_status'] = $newStatus;
          }
        }
        elseif ($validated['section'] === 'scrutiny') {
          $newReceptDate = !empty($validated['scrutinizer_recept_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['scrutinizer_recept_date'])->format('Y-m-d H:i:s') : null;
          $newExpectedSubmitDate = !empty($validated['scrutinizer_expected_submition_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['scrutinizer_expected_submition_date'])->format('Y-m-d H:i:s') : null;
          $newSubmitionDate = !empty($validated['scrutinizer_submition_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['scrutinizer_submition_date'])->format('Y-m-d H:i:s') : null;
          $newRebackDate = !empty($validated['scrutinizer_reback_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['scrutinizer_reback_date'])->format('Y-m-d H:i:s') : null;
          $newStatus = $validated['scrutinizer_status'] ?? 'i';

          if ($topSheetDetail->scrutinizer_recept_date != $newReceptDate || $topSheetDetail->scrutinizer_expected_submition_date != $newExpectedSubmitDate || $topSheetDetail->scrutinizer_submition_date != $newSubmitionDate || $topSheetDetail->scrutinizer_reback_date != $newRebackDate || $topSheetDetail->scrutinizer_status != $newStatus) {
            $hasChanges = true;
            $fields['scrutinizer_recept_date'] = $newReceptDate;
            $fields['scrutinizer_expected_submition_date'] = $newExpectedSubmitDate;
            $fields['scrutinizer_submition_date'] = $newSubmitionDate;
            $fields['scrutinizer_reback_date'] = $newRebackDate;
            $fields['scrutinizer_status'] = $newStatus;
          }
        }
        elseif ($validated['section'] === 'head_examiner') {
          $newReceptDate = !empty($validated['head_examiner_recept_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['head_examiner_recept_date'])->format('Y-m-d H:i:s') : null;
          $newExpectedSubmitDate = !empty($validated['head_examiner_expected_submition_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['head_examiner_expected_submition_date'])->format('Y-m-d H:i:s') : null;
          $newSubmitionDate = !empty($validated['head_examiner_submition_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['head_examiner_submition_date'])->format('Y-m-d H:i:s') : null;
          $newRebackDate = !empty($validated['head_examiner_reback_date'] ?? null) ? Carbon::createFromFormat('d-m-Y H:i', $validated['head_examiner_reback_date'])->format('Y-m-d H:i:s') : null;
          $newStatus = $validated['head_examiner_status'] ?? 'i';

          // Check if any field has changed
          if ($topSheetDetail->head_examiner_recept_date != $newReceptDate || $topSheetDetail->head_examiner_expected_submition_date != $newExpectedSubmitDate || $topSheetDetail->head_examiner_submition_date != $newSubmitionDate || $topSheetDetail->head_examiner_reback_date != $newRebackDate || $topSheetDetail->head_examiner_status != $newStatus) {
            $hasChanges = true;
            $fields['head_examiner_recept_date'] = $newReceptDate;
            $fields['head_examiner_expected_submition_date'] = $newExpectedSubmitDate;
            $fields['head_examiner_submition_date'] = $newSubmitionDate;
            $fields['head_examiner_reback_date'] = $newRebackDate;
            $fields['head_examiner_status'] = $newStatus;
          }
        }

        if (!$hasChanges) {
          DB::rollBack();
          
          $messages = [
            'evaluation' => 'No changes made to Evaluation Details.',
            'scrutiny' => 'No changes made to Scrutiny Details.',
            'head_examiner' => 'No changes made to Head Examiner Details.'
          ];
          
          $message = $messages[$validated['section']] ?? 'No changes detected.';
          return response()->json(['status' => 'no_change', 'message' => $message]);
        }

        $fields['created_by'] = Auth::id();
        $topSheetDetail->update($fields);

        DB::commit();
        return response()->json(['status' => 'success','message' => 'Top Sheet details updated successfully.']);
      } catch (\Exception $e) {
          DB::rollBack();
          return response()->json(['status' => 'error','message' => $e->getMessage()], 500);
      }
    }

    return response()->json(['status' => 'error', 'message' => 'Invalid request'], 400);
  }

  public function add_evaluator_back(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'evaluator' => 'nullable',
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      }

      DB::beginTransaction();
      try {
        // Top sheet fetch
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);

        // dd($topSheetDetail);
        // Update evaluator
        $topSheetDetail->update([
          'evaluator'  => $request->evaluator,
          'updated_by' => Auth::id(),
        ]);

        ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);

        // Get examination_id from joins
        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
          ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
          ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
          ->select('es.examination_schedule_id', 'e.examination_id')
          ->first();

          // dd($exam);
        
                    // Insert students into adm_tran_assign_exam_student if not exists
        $existingStudents = DB::table('adm_tran_assign_exam_student as aes')
            ->join('adm_tran_foil_registration_question_papper as frqp', function($join) use ($topSheetDetail) {
                $join->on('aes.foil_registration_question_papper_id', '=', 'frqp.foil_registration_question_papper_id')
                      ->where('frqp.exam_schedule_foil_id', '=', $topSheetDetail->exam_schedule_foil_id);
            })
            ->where('aes.examination_id', $exam->examination_id)
            ->pluck('aes.student_id');

        $studentsToInsert = DB::table('adm_tran_exam_schedule_foil as esf')
            ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
            ->join('users as u', 'u.identification_number', '=', 'frqp.registration_no')
            ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
            ->whereNotIn('u.id', $existingStudents)
            ->select([
                'esf.examination_schedule_details_id',
                DB::raw("'p' as attendence_status"),
                'esf.venue_id',
                DB::raw($exam->examination_id . ' as examination_id'),
                'u.id as student_id',
                'frqp.foil_registration_question_papper_id',
                'u.client_id',
                'frqp.created_by'
            ])
            ->get();

        if ($studentsToInsert->isNotEmpty()) {
            DB::table('adm_tran_assign_exam_student')->insert($studentsToInsert->toArray());
        }

        // AssignExamTeacherModel insert
        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $exam->examination_id,
          'teacher_id'            => $request->evaluator,
          'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
          'role_id'               => 1, // evaluator
          'client_id'             => Auth::user()->client_id,
          'created_by'            => Auth::id(),
        ]);

        // AssignExamTeacherStudentModel insert for students
        DB::statement(
          "INSERT INTO `adm_tran_assign_exam_teacher_student`(
            `examination_id`,
            `assign_exam_teacher__id`,
            `assign_exam_student_id`,
            `client_id`,
            `created_by`
        )
        SELECT
            aet.examination_id,
            aet.assign_exam_teacher_id,
            aes.assign_exam_student_id,
            aet.client_id,
            aet.created_by
        FROM
            `adm_tran_assign_exam_teacher` AS aet
        JOIN adm_tran_exam_schedule_foil AS esf
        ON
            esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
        JOIN adm_tran_foil_registration_question_papper AS frqp
        ON
            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
        JOIN users AS u
        ON
            u.identification_number = frqp.registration_no
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
        LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
        ON
            aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
        WHERE
            aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;");

        DB::commit();

        return response()->json([
          'status'       => true,
          'redirect_url' => route('top_sheet'),
          'success'      => trans('flash.Added', ['module' => __('adminstaticword.Evaluator')]),
          'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
        ]);
      } catch (\Exception $e) {
          DB::rollback();
          return response()->json(['status' => false, 'message' => $e->getMessage()]);
      }
    } else {
        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type', 't')->where('is_deleted', 'n')->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;

        $formHtml = view(theme_admin.'.top_sheet.evaluator_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_evaluator',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function add_scrutinizer_back(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'scrutinizer' => 'nullable',
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      }

      DB::beginTransaction();
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);

        $topSheetDetail->update([
          'scrutinizer'   => $request->scrutinizer,
          'updated_by'    => Auth::id(),
        ]);

        ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);

        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
          ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
          ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
          ->select('es.examination_schedule_id', 'e.examination_id')
          ->first();

        if (!$exam) {
          DB::rollback();
          return response()->json([
            'status' => false,
            'message' => 'Exam not found for this top sheet.'
          ]);
        }

        // AssignExamTeacherModel insert
        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $exam->examination_id,
          'teacher_id'            => $request->scrutinizer,
          'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
          'role_id'               => 2, // scrutinizer
          'client_id'             => Auth::user()->client_id,
          'created_by'            => Auth::id(),
        ]);

        // AssignExamTeacherStudentModel insert for students
        DB::statement(
          "INSERT INTO `adm_tran_assign_exam_teacher_student`(
            `examination_id`,
            `assign_exam_teacher__id`,
            `assign_exam_student_id`,
            `client_id`,
            `created_by`
        )
        SELECT
            aet.examination_id,
            aet.assign_exam_teacher_id,
            aes.assign_exam_student_id,
            aet.client_id,
            aet.created_by
        FROM
            `adm_tran_assign_exam_teacher` AS aet
        JOIN adm_tran_exam_schedule_foil AS esf
        ON
            esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
        JOIN adm_tran_foil_registration_question_papper AS frqp
        ON
            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
        JOIN users AS u
        ON
            u.identification_number = frqp.registration_no
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
        LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
        ON
            aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
        WHERE
            aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;");

        DB::commit();

        return response()->json([
          'status'       => true,
          'redirect_url' => route('top_sheet'),
          'success'      => trans('flash.Added', ['module' => __('adminstaticword.scrutinizer')]),
          'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
        ]);
      } catch (Exception $e) {
          DB::rollback();
          return response()->json(['status' => false, 'message' => $e->getMessage()]);
      }
    } else {
        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;

        $formHtml = view(theme_admin.'.top_sheet.scrutinizer_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_scrutinizer',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function add_head_examiner_back(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $rule = [
        'head_examiner' => 'nullable',
      ];

      $validator = Validator::make($request->all(), $rule);

      if ($validator->fails()) {
          return response()->json(['errors' => $validator->errors()]);
      } else {
          DB::beginTransaction();
          try {
            $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);

            $topSheetDetail->update([
              'head_examiner' => $request->head_examiner,
              'updated_by'    => Auth::id(),
            ]);

            ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);

            $exam = DB::table('adm_tran_exam_schedule_foil as esf')
              ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
              ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
              ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
              ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
              ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
              ->select('es.examination_schedule_id', 'e.examination_id')
              ->first();

            if (!$exam) {
              DB::rollback();
              return response()->json([
                'status' => false,
                'message' => 'Exam not found for this top sheet.'
              ]);
            }

            // AssignExamTeacherModel insert
            $assignedTeacher = AssignExamTeacherModel::create([
              'examination_id'        => $exam->examination_id,
              'teacher_id'            => $request->head_examiner,
              'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
              'role_id'               => 3, // head_examiner
              'client_id'             => Auth::user()->client_id,
              'created_by'            => Auth::id(),
            ]);

            // AssignExamTeacherStudentModel insert for students
            DB::statement(
              "INSERT INTO `adm_tran_assign_exam_teacher_student`(
                `examination_id`,
                `assign_exam_teacher__id`,
                `assign_exam_student_id`,
                `client_id`,
                `created_by`
            )
            SELECT
                aet.examination_id,
                aet.assign_exam_teacher_id,
                aes.assign_exam_student_id,
                aet.client_id,
                aet.created_by
            FROM
                `adm_tran_assign_exam_teacher` AS aet
            JOIN adm_tran_exam_schedule_foil AS esf
            ON
                esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
            JOIN adm_tran_foil_registration_question_papper AS frqp
            ON
                frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
            JOIN users AS u
            ON
                u.identification_number = frqp.registration_no
            JOIN adm_tran_assign_exam_student AS aes
            ON
                aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
            LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
            ON
                aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
            WHERE
                aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;");

            DB::commit();

            return response()->json([
              'status'       => true,
              'redirect_url' => route('top_sheet'),
              'success'      => trans('flash.Added', ['module' => __('adminstaticword.hoe')]),
              'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
            ]);
          } catch (Exception $e) {
              DB::rollback();
              return response()->json(['status' => false, 'message' => $e->getMessage()]);
          }
      }
    } else {
        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;

        $formHtml = view(theme_admin.'.top_sheet.head_examiner_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_head_examiner',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function add_evaluator(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'evaluator' => 'nullable',
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      }

      DB::beginTransaction();
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        $previousActiveRecords = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'y')->get();
        
        foreach ($previousActiveRecords as $prevRecord) {
          if ($prevRecord->evaluator != null) {
            // Get previous evaluator's assign_exam_teacher records
            $prevTeacherRecords = AssignExamTeacherModel::where('teacher_id', $prevRecord->evaluator)->where('role_id', 1)->where('exam_schedule_foil_id', $exam_schedule_foil_id)->get();

            foreach ($prevTeacherRecords as $prevTeacher) {
              // Get all result entries for previous evaluator
              $prevResults = DB::table('adm_tran_assign_exam_teacher_student as aets')
                ->join('adm_tran_result_details_tab_entry as rdte', 'rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                ->where('aets.assign_exam_teacher__id', $prevTeacher->assign_exam_teacher_id)
                ->select('rdte.*')
                ->get();
            }
          }
        }
        $topSheetDetail->update([
          'evaluator'  => $request->evaluator,
          'updated_by' => Auth::id(),
        ]);

        ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);

        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
            ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
            ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
            ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
            ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
            ->select('es.examination_schedule_id', 'e.examination_id')
            ->first();

        if (!$exam) {
          DB::rollback();
          return response()->json([
            'status' => false,
            'message' => 'Exam not found for this top sheet.'
          ]);
        }

        // Insert students into adm_tran_assign_exam_student if not exists
        AssignExamStudentModel::insertMissingStudents(
          $topSheetDetail->exam_schedule_foil_id,
          $exam->examination_id
        );

        // AssignExamTeacherModel insert
        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $exam->examination_id,
          'teacher_id'            => $request->evaluator,
          'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
          'role_id'               => 1, // evaluator
          'client_id'             => Auth::user()->client_id,
          'created_by'            => Auth::id(),
        ]);

        // AssignExamTeacherStudentModel insert for students
        DB::statement(
          "INSERT INTO `adm_tran_assign_exam_teacher_student`(
            `examination_id`,
            `assign_exam_teacher__id`,
            `assign_exam_student_id`,
            `client_id`,
            `created_by`
          )
          SELECT
            aet.examination_id,
            aet.assign_exam_teacher_id,
            aes.assign_exam_student_id,
            aet.client_id,
            aet.created_by
          FROM
            `adm_tran_assign_exam_teacher` AS aet
          JOIN adm_tran_exam_schedule_foil AS esf
          ON
            esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
          JOIN adm_tran_foil_registration_question_papper AS frqp
          ON
            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
          JOIN users AS u
          ON
            u.identification_number = frqp.registration_no
          JOIN adm_tran_assign_exam_student AS aes
          ON
            aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
          LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
          ON
            aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
          WHERE
            aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;"
        );

        $previousEvaluator = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)
          ->where('is_active', 'n')
          ->where('evaluator', '!=', null)
          ->orderBy('updated_at', 'desc')
          ->first();

          if ($previousEvaluator) {
            TopSheetDetailModel::copyResultData($exam_schedule_foil_id, $previousEvaluator->evaluator, $request->evaluator, 1);
          }

        DB::commit();

        return response()->json([
          'status'       => true,
          'redirect_url' => url()->previous(),
          'success'      => trans('flash.Added', ['module' => __('adminstaticword.Evaluator')]),
          'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
        ]);
      } catch (\Exception $e) {
          DB::rollback();
          return response()->json(['status' => false, 'message' => $e->getMessage()]);
      }
    } else {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        $already_assigned_evaluator_ids = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('top_sheet_details_id', '!=', $top_sheet_details_id)->whereNotNull('evaluator')->pluck('evaluator')->toArray();

        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->whereNotIn('id', $already_assigned_evaluator_ids)->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;
        $this->data['selected_evaluator']   = $topSheetDetail->evaluator;

        $formHtml = view(theme_admin.'.top_sheet.evaluator_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_evaluator',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function add_scrutinizer(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'scrutinizer' => 'nullable',
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      }

      DB::beginTransaction();
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        $previousActiveRecords = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'y')->get();
        
        foreach ($previousActiveRecords as $prevRecord) {
          if ($prevRecord->scrutinizer != null) {
            // Get previous scrutinizer's assign_exam_teacher records
            $prevTeacherRecords = AssignExamTeacherModel::where('teacher_id', $prevRecord->scrutinizer)->where('role_id', 2)->where('exam_schedule_foil_id', $exam_schedule_foil_id)->get();

            foreach ($prevTeacherRecords as $prevTeacher) {
              // Get all result entries for previous evaluator
              $prevResults = DB::table('adm_tran_assign_exam_teacher_student as aets')
                ->join('adm_tran_result_details_tab_entry as rdte', 'rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                ->where('aets.assign_exam_teacher__id', $prevTeacher->assign_exam_teacher_id)
                ->select('rdte.*')
                ->get();
            }
          }
        }
        $topSheetDetail->update([
          'scrutinizer'   => $request->scrutinizer,
          'updated_by'    => Auth::id(),
        ]);

        ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);
        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
          ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
          ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
          ->select('es.examination_schedule_id', 'e.examination_id')
          ->first();

        if (!$exam) {
          DB::rollback();
          return response()->json([
            'status' => false,
            'message' => 'Exam not found for this top sheet.'
          ]);
        }

        // Insert students into adm_tran_assign_exam_student if not exists
        AssignExamStudentModel::insertMissingStudents(
          $topSheetDetail->exam_schedule_foil_id,
          $exam->examination_id
        );

        // AssignExamTeacherModel insert
        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $exam->examination_id,
          'teacher_id'            => $request->scrutinizer,
          'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
          'role_id'               => 2, // scrutinizer
          'client_id'             => Auth::user()->client_id,
          'created_by'            => Auth::id(),
        ]);

        // AssignExamTeacherStudentModel insert for students
        DB::statement(
          "INSERT INTO `adm_tran_assign_exam_teacher_student`(
            `examination_id`,
            `assign_exam_teacher__id`,
            `assign_exam_student_id`,
            `client_id`,
            `created_by`
          )
          SELECT
            aet.examination_id,
            aet.assign_exam_teacher_id,
            aes.assign_exam_student_id,
            aet.client_id,
            aet.created_by
          FROM
            `adm_tran_assign_exam_teacher` AS aet
          JOIN adm_tran_exam_schedule_foil AS esf
          ON
            esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
          JOIN adm_tran_foil_registration_question_papper AS frqp
          ON
            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
          JOIN users AS u
          ON
            u.identification_number = frqp.registration_no
          JOIN adm_tran_assign_exam_student AS aes
          ON
            aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
          LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
          ON
            aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
          WHERE
            aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;"
        );

        $previousScrutinizer = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'n')->where('scrutinizer', '!=', null)->orderBy('updated_at', 'desc')->first();

        if ($previousScrutinizer) {
          TopSheetDetailModel::copyResultData($exam_schedule_foil_id, $previousScrutinizer->scrutinizer, $request->scrutinizer, 2);
        }

        DB::commit();

        return response()->json([
          'status'       => true,
          'redirect_url' => url()->previous(),
          'success'      => trans('flash.Added', ['module' => __('adminstaticword.scrutinizer')]),
          'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
        ]);
      } catch (Exception $e) {
          DB::rollback();
          return response()->json(['status' => false, 'message' => $e->getMessage()]);
      }
    } else {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        $already_assigned_scrutinizer_ids = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('top_sheet_details_id', '!=', $top_sheet_details_id)->whereNotNull('scrutinizer')->pluck('scrutinizer')->toArray();

        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->whereNotIn('id', $already_assigned_scrutinizer_ids)->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;
        $this->data['selected_scrutinizer'] = $topSheetDetail->scrutinizer;

        $formHtml = view(theme_admin.'.top_sheet.scrutinizer_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_scrutinizer',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function add_head_examiner(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $rule = [
        'head_examiner' => 'nullable',
      ];

      $validator = Validator::make($request->all(), $rule);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      } else {
          DB::beginTransaction();
          try {
            $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
            $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
            $previousActiveRecords = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'y')->get();
            
            foreach ($previousActiveRecords as $prevRecord) {
              if ($prevRecord->head_examiner != null) {
                // Get previous scrutinizer's assign_exam_teacher records
                $prevTeacherRecords = AssignExamTeacherModel::where('teacher_id', $prevRecord->head_examiner)->where('role_id', 3)->where('exam_schedule_foil_id', $exam_schedule_foil_id)->get();

                foreach ($prevTeacherRecords as $prevTeacher) {
                  // Get all result entries for previous evaluator
                  $prevResults = DB::table('adm_tran_assign_exam_teacher_student as aets')
                    ->join('adm_tran_result_details_tab_entry as rdte', 'rdte.assign_exam_teacher_student_id', '=', 'aets.assign_exam_teacher_student_id')
                    ->where('aets.assign_exam_teacher__id', $prevTeacher->assign_exam_teacher_id)
                    ->select('rdte.*')
                    ->get();
                }
              }
            }
            $topSheetDetail->update([
              'head_examiner' => $request->head_examiner,
              'updated_by'    => Auth::id(),
            ]);

            ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);

            $exam = DB::table('adm_tran_exam_schedule_foil as esf')
              ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
              ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
              ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
              ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
              ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
              ->select('es.examination_schedule_id', 'e.examination_id')
              ->first();

            if (!$exam) {
              DB::rollback();
              return response()->json([
                'status' => false,
                'message' => 'Exam not found for this top sheet.'
              ]);
            }

            // Insert students into adm_tran_assign_exam_student if not exists
            AssignExamStudentModel::insertMissingStudents(
              $topSheetDetail->exam_schedule_foil_id,
              $exam->examination_id
            );

            // AssignExamTeacherModel insert
            $assignedTeacher = AssignExamTeacherModel::create([
              'examination_id'        => $exam->examination_id,
              'teacher_id'            => $request->head_examiner,
              'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
              'role_id'               => 3, // head_examiner
              'client_id'             => Auth::user()->client_id,
              'created_by'            => Auth::id(),
            ]);

            // AssignExamTeacherStudentModel insert for students
            DB::statement(
              "INSERT INTO `adm_tran_assign_exam_teacher_student`(
                `examination_id`,
                `assign_exam_teacher__id`,
                `assign_exam_student_id`,
                `client_id`,
                `created_by`
              )
              SELECT
                aet.examination_id,
                aet.assign_exam_teacher_id,
                aes.assign_exam_student_id,
                aet.client_id,
                aet.created_by
              FROM
                `adm_tran_assign_exam_teacher` AS aet
              JOIN adm_tran_exam_schedule_foil AS esf
              ON
                esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
              JOIN adm_tran_foil_registration_question_papper AS frqp
              ON
                frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
              JOIN users AS u
              ON
                u.identification_number = frqp.registration_no
              JOIN adm_tran_assign_exam_student AS aes
              ON
                aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
              LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
              ON
                aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
              WHERE
                aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;"
            );

            $previousHoe = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'n')->where('head_examiner', '!=', null)->orderBy('updated_at', 'desc')->first();

            if ($previousHoe) {
              TopSheetDetailModel::copyResultData($exam_schedule_foil_id, $previousHoe->head_examiner, $request->head_examiner, 3);
            }

            DB::commit();

            return response()->json([
              'status'       => true,
              'redirect_url' => url()->previous(),
              'success'      => trans('flash.Added', ['module' => __('adminstaticword.hoe')]),
              'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
            ]);
          } catch (Exception $e) {
              DB::rollback();
              return response()->json(['status' => false, 'message' => $e->getMessage()]);
          }
      }
    } else {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        $already_assigned_head_examiner_ids = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('top_sheet_details_id', '!=', $top_sheet_details_id)->whereNotNull('head_examiner')->pluck('head_examiner')->toArray();

        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->whereNotIn('id', $already_assigned_head_examiner_ids)->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;
        $this->data['selected_hoe'] = $topSheetDetail->head_examiner;

        $formHtml = view(theme_admin.'.top_sheet.head_examiner_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_head_examiner',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function add_review_scrutinizer(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'scrutinizer' => 'nullable',
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      }

      DB::beginTransaction();
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;

        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', 'esd.examination_schedule_details_id')
          ->join('adm_tran_examination as e', 'e.exam_configuration_id', 'ec.examination_configuration_id')
          ->where('esf.exam_schedule_foil_id', $exam_schedule_foil_id)
          ->select('es.examination_schedule_id', 'e.examination_id')
          ->first();

        if (!$exam) {
          DB::rollback();
          return response()->json(['status' => false, 'message' => 'Exam not found for this top sheet.']);
        }

        AssignExamStudentModel::insertMissingStudents($exam_schedule_foil_id, $exam->examination_id);

        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $exam->examination_id,
          'teacher_id'            => $request->scrutinizer,
          'exam_schedule_foil_id' => $exam_schedule_foil_id,
          'role_id'               => 4, // review scrutinizer
          'client_id'             => Auth::user()->client_id,
          'created_by'            => Auth::id(),
        ]);

        DB::statement("
          INSERT INTO adm_tran_assign_exam_teacher_student(
            examination_id,
            assign_exam_teacher__id,
            assign_exam_student_id,
            client_id,
            created_by
          )
          SELECT
            aet.examination_id,
            aet.assign_exam_teacher_id,
            aes.assign_exam_student_id,
            aet.client_id,
            aet.created_by
          FROM adm_tran_assign_exam_teacher aet
          JOIN adm_tran_exam_schedule_foil esf ON esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
          JOIN adm_tran_foil_registration_question_papper frqp ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
          JOIN users u ON u.identification_number = frqp.registration_no
          JOIN adm_tran_assign_exam_student aes ON aes.student_id = u.id
            AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
          LEFT JOIN adm_tran_assign_exam_teacher_student aets ON aets.assign_exam_teacher__id = aet.assign_exam_teacher_id
            AND aets.assign_exam_student_id = aes.assign_exam_student_id
          WHERE aet.assign_exam_teacher_id = {$assignedTeacher->assign_exam_teacher_id}
            AND aets.assign_exam_teacher_student_id IS NULL
        ");

        $topSheetDetail->update([
          'scrutinizer' => $request->scrutinizer,
          'updated_by'  => Auth::id(),
        ]);

        ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);

        $previousScrutinizer = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'n')->where('scrutinizer', '!=', null)->orderBy('updated_at', 'desc')->first();
        if ($previousScrutinizer) {
          TopSheetDetailModel::copyResultData($exam_schedule_foil_id, $previousScrutinizer->scrutinizer, $request->scrutinizer, 4);

          DB::commit();

          return response()->json([
            'status'       => true,
            'success'      => trans('flash.Added', ['module' => __('adminstaticword.scrutinizer')]),
            'redirect_url' => url()->previous(),
          ]);
        }

        $registrationNos = DB::table('adm_tran_foil_registration_question_papper')->where('exam_schedule_foil_id', $exam_schedule_foil_id)->pluck('registration_no')->toArray();

        $oldTeacherStudentIds = DB::table('adm_tran_foil_registration_question_papper as frqp')
          ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', 'frqp.foil_registration_question_papper_id')
          ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_student_id', 'aes.assign_exam_student_id')
          ->whereIn('frqp.registration_no', $registrationNos)
          ->where('aets.paper_checking_status', 'c')
          ->pluck('aets.assign_exam_teacher_student_id')
          ->toArray();

        $previousResults = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $exam->examination_id)->whereIn('assign_exam_teacher_student_id', $oldTeacherStudentIds)->get();

        $newAETSMap = DB::table('adm_tran_assign_exam_teacher_student as aets')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', 'aets.assign_exam_student_id')
          ->where('aets.assign_exam_teacher__id', $assignedTeacher->assign_exam_teacher_id)
          ->pluck('aets.assign_exam_teacher_student_id', 'aes.student_id')
          ->toArray();

        $newAESMap = DB::table('adm_tran_assign_exam_student')->where('examination_id', $exam->examination_id)->pluck('assign_exam_student_id', 'student_id')->toArray();

        $insertRows = [];

        foreach ($previousResults as $row) {
          if (!isset($newAETSMap[$row->student_id]) || !isset($newAESMap[$row->student_id])) {
            continue;
          }

          $insertRows[] = [
            'assign_exam_teacher_student_id'       => $newAETSMap[$row->student_id],
            'assign_exam_student_id'               => $newAESMap[$row->student_id],
            'examination_id'                       => $row->examination_id,
            'exam_configuration_id'                => $row->exam_configuration_id,
            'examination_configuration_details_id' => $row->examination_configuration_details_id,
            'student_id'                           => $row->student_id,
            'question_id'                          => $row->question_id,
            'examination_question_id'              => $row->examination_question_id,
            'question_type_id'                     => $row->question_type_id,
            'answer_status'                        => $row->answer_status,
            'weightage'                            => $row->weightage,
            'negative_marks'                       => $row->negative_marks,
            'status'                               => $row->status,
            'created_by'                           => Auth::id()
          ];
        }

        if (!empty($insertRows)) {
          DB::table('adm_tran_result_details_tab_entry')->insert($insertRows);
        }

        DB::commit();

        return response()->json([
          'status'       => true,
          'success'      => trans('flash.Added', ['module' => __('adminstaticword.scrutinizer')]),
          'redirect_url' => url()->previous(),
        ]);
      } catch (Exception $e) {
          DB::rollback();
          return response()->json(['status'  => false, 'message' => $e->getMessage()]);
      }
    } else {
      $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
      $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
      $already_assigned_review_scrutinizer_ids = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('top_sheet_details_id', '!=', $top_sheet_details_id)->whereNotNull('scrutinizer')->pluck('scrutinizer')->toArray();

      $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->whereNotIn('id', $already_assigned_review_scrutinizer_ids)->get();        
      $this->data['top_sheet_details_id'] = $top_sheet_details_id;
      $this->data['selected_scrutinizer'] = $topSheetDetail->scrutinizer;
      $formHtml = view(theme_admin . '.top_sheet.scrutinizer_form', $this->data)->render();
      return response()->json([
        'html'   => $formHtml,
        'action' => route('top_sheet.add_review_scrutinizer', ['top_sheet_details_id' => $top_sheet_details_id])
      ]);
    }
  }

  public function add_review_head_examiner(Request $request, $top_sheet_details_id)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'head_examiner' => 'nullable',
      ]);

      if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
      }

      DB::beginTransaction();
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        
        $exam = DB::table('adm_tran_exam_schedule_foil as esf')
          ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
          ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
          ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
          ->where('esf.exam_schedule_foil_id', $topSheetDetail->exam_schedule_foil_id)
          ->select('es.examination_schedule_id', 'e.examination_id')
          ->first();

        if (!$exam) {
          DB::rollback();
          return response()->json([
            'status' => false,
            'message' => 'Exam not found for this top sheet.'
          ]);
        }

        // Insert students into adm_tran_assign_exam_student if not exists
        AssignExamStudentModel::insertMissingStudents($topSheetDetail->exam_schedule_foil_id, $exam->examination_id);

        // AssignExamTeacherModel insert
        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $exam->examination_id,
          'teacher_id'            => $request->head_examiner,
          'exam_schedule_foil_id' => $topSheetDetail->exam_schedule_foil_id,
          'role_id'               => 5, // review head_examiner
          'client_id'             => Auth::user()->client_id,
          'created_by'            => Auth::id(),
        ]);

        // AssignExamTeacherStudentModel insert for students
        DB::statement(
          "INSERT INTO `adm_tran_assign_exam_teacher_student`(
            `examination_id`,
            `assign_exam_teacher__id`,
            `assign_exam_student_id`,
            `client_id`,
            `created_by`
          )
          SELECT
            aet.examination_id,
            aet.assign_exam_teacher_id,
            aes.assign_exam_student_id,
            aet.client_id,
            aet.created_by
          FROM
            `adm_tran_assign_exam_teacher` AS aet
          JOIN adm_tran_exam_schedule_foil AS esf
          ON
            esf.exam_schedule_foil_id = aet.exam_schedule_foil_id
          JOIN adm_tran_foil_registration_question_papper AS frqp
          ON
            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
          JOIN users AS u
          ON
            u.identification_number = frqp.registration_no
          JOIN adm_tran_assign_exam_student AS aes
          ON
            aes.student_id = u.id AND aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id
          LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
          ON
            aets.examination_id = aet.examination_id AND aets.assign_exam_teacher__id = aet.assign_exam_teacher_id AND aets.assign_exam_student_id = aes.assign_exam_student_id
          WHERE
            aet.assign_exam_teacher_id = ".$assignedTeacher->assign_exam_teacher_id." AND aets.assign_exam_teacher_student_id IS NULL;"
        );
        
        $topSheetDetail->update([
          'head_examiner' => $request->head_examiner,
          'updated_by'    => Auth::id(),
        ]);

        ActivityLog::create_activity_log('update', 'User', $topSheetDetail->top_sheet_details_id);
        
        $previousHoe = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('is_active', 'n')->where('head_examiner', '!=', null)->orderBy('updated_at', 'desc')->first();
        if ($previousHoe) {
          TopSheetDetailModel::copyResultData($exam_schedule_foil_id, $previousHoe->head_examiner, $request->head_examiner, 5);
          DB::commit();

          return response()->json([
            'status'       => true,
            'redirect_url' => url()->previous(),
            'success'      => trans('flash.Added', ['module' => __('adminstaticword.hoe')]),
            'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
          ]);
        }

        $registrationNos = DB::table('adm_tran_foil_registration_question_papper')->where('exam_schedule_foil_id', $exam_schedule_foil_id)->pluck('registration_no')->toArray();

        $oldTeacherStudentIds = DB::table('adm_tran_foil_registration_question_papper as frqp')
          ->join('adm_tran_assign_exam_student as aes', 'aes.foil_registration_question_papper_id', 'frqp.foil_registration_question_papper_id')
          ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_student_id', 'aes.assign_exam_student_id')
          ->whereIn('frqp.registration_no', $registrationNos)
          ->where('aets.paper_checking_status', 'c')
          ->pluck('aets.assign_exam_teacher_student_id')
          ->toArray();

        // $previousResults = DB::table('adm_tran_result_details_tab_entry')->where('examination_id', $exam->examination_id)->whereIn('assign_exam_teacher_student_id', $oldTeacherStudentIds)->get();

        $previousResults = DB::table('adm_tran_result_details_tab_entry as r')
          ->join('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_teacher_student_id', '=', 'r.assign_exam_teacher_student_id')
          ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
          ->where('r.examination_id', $exam->examination_id)
          ->whereIn('r.assign_exam_teacher_student_id', $oldTeacherStudentIds)
          ->where('aet.role_id', 4)
          ->whereRaw('aet.assign_exam_teacher_id = (
              SELECT MAX(aet2.assign_exam_teacher_id)
              FROM adm_tran_assign_exam_teacher as aet2
              WHERE aet2.role_id = 4
                AND aet2.examination_id = aet.examination_id
          )')
          ->select('r.*')
          ->get();

        $newAETSMap = DB::table('adm_tran_assign_exam_teacher_student as aets')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', 'aets.assign_exam_student_id')
          ->where('aets.assign_exam_teacher__id', $assignedTeacher->assign_exam_teacher_id)
          ->pluck('aets.assign_exam_teacher_student_id', 'aes.student_id')
          ->toArray();

        $newAESMap = DB::table('adm_tran_assign_exam_student')->where('examination_id', $exam->examination_id)->pluck('assign_exam_student_id', 'student_id')->toArray();

        $insertRows = [];

        foreach ($previousResults as $row) {
          if (!isset($newAETSMap[$row->student_id]) || !isset($newAESMap[$row->student_id])) {
            continue;
          }

          $insertRows[] = [
            'assign_exam_teacher_student_id'       => $newAETSMap[$row->student_id],
            'assign_exam_student_id'               => $newAESMap[$row->student_id],
            'examination_id'                       => $row->examination_id,
            'exam_configuration_id'                => $row->exam_configuration_id,
            'examination_configuration_details_id' => $row->examination_configuration_details_id,
            'student_id'                           => $row->student_id,
            'question_id'                          => $row->question_id,
            'examination_question_id'              => $row->examination_question_id,
            'question_type_id'                     => $row->question_type_id,
            'answer_status'                        => $row->answer_status,
            'weightage'                            => $row->weightage,
            'negative_marks'                       => $row->negative_marks,
            'status'                               => $row->status,
            'created_by'                           => Auth::id()
          ];
        }

        if (!empty($insertRows)) {
          DB::table('adm_tran_result_details_tab_entry')->insert($insertRows);
        }

        DB::commit();

        return response()->json([
          'status'       => true,
          'redirect_url' => url()->previous(),
          'success'      => trans('flash.Added', ['module' => __('adminstaticword.hoe')]),
          'success_details' => trans('flash.AddedSuccessfully', ['title' => 'User']),
        ]);
      } catch (Exception $e) {
          DB::rollback();
          return response()->json(['status' => false, 'message' => $e->getMessage()]);
      }  
    } else {
        $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
        $exam_schedule_foil_id = $topSheetDetail->exam_schedule_foil_id;
        $already_assigned_head_examiner_ids = TopSheetDetailModel::where('exam_schedule_foil_id', $exam_schedule_foil_id)->where('top_sheet_details_id', '!=', $top_sheet_details_id)->whereNotNull('head_examiner')->pluck('head_examiner')->toArray();

        $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->whereNotIn('id', $already_assigned_head_examiner_ids)->get();
        $this->data['top_sheet_details_id'] = $top_sheet_details_id;
        $this->data['selected_hoe'] = $topSheetDetail->head_examiner;

        $formHtml = view(theme_admin.'.top_sheet.head_examiner_form', $this->data)->render();
        return response()->json([
          'html'   => $formHtml,
          'action' => route('top_sheet.add_review_head_examiner',['top_sheet_details_id' => $top_sheet_details_id]),
        ]);
    }
  }

  public function foil_download(Request $request, $top_sheet_details_id)
  { 
    $topSheetDetail = TopSheetDetailModel::findOrFail($top_sheet_details_id);
    $foil_id = $topSheetDetail->exam_schedule_foil_id;

    $studentSchedule = TopSheetDetailModel::join('adm_tran_exam_schedule_foil as esf', 'esf.exam_schedule_foil_id', 'adm_tran_top_sheet_details.exam_schedule_foil_id')
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
      ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'esd.mst_courses_id')
      ->leftjoin('adm_tran_examination_schedule_university_program as esup', 'esup.examination_schedule_id', 'esd.examination_schedule_id')
      ->leftJoin('adm_mst_university_program as up','up.university_program_id', 'esup.university_program_id')
      ->leftjoin('adm_tran_examination_schedule_program_or_semester as esps', 'esps.examination_schedule_id', 'esd.examination_schedule_id')
      ->leftJoin('adm_mst_program as p','p.program_id', 'esps.program_id')
      ->select('esd.examination_schedule_id', 'up.name as program_name', 'p.name as semester_name', 'mc.mst_courses_id', 'mc.course_code', 'mc.course_name')
      ->where('adm_tran_top_sheet_details.top_sheet_details_id', $top_sheet_details_id)
      ->first();

   

    $this->data['student'] = $studentSchedule;
        
    // dd($this->data['student']);

    $this->data['client_details'] = ClientModel::find(Auth::User()->client_id);
    $this->data['title'] = __('adminstaticword.Admit').' '.__('adminstaticword.Card').' '.__('adminstaticword.Print');

    return view(theme_admin.'.top_sheet.foil_template', $this->data);
  }

  public function getTopSheetDetail(Request $request)
  {
    if ($request->ajax()) {
      try {
        $topSheetDetail = TopSheetDetailModel::findOrFail($request->top_sheet_details_id);
        
        return response()->json([
          'evaluation_status' => $topSheetDetail->evaluation_status,
          'scrutinizer_status' => $topSheetDetail->scrutinizer_status,
          'head_examiner_status' => $topSheetDetail->head_examiner_status,
          'evaluator_submition_date' => $topSheetDetail->evaluator_submition_date,
          'scrutinizer_submition_date' => $topSheetDetail->scrutinizer_submition_date,
          'head_examiner_submition_date' => $topSheetDetail->head_examiner_submition_date,
        ]);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
    }
    
    return response()->json(['error' => 'Invalid request'], 400);
  }
}