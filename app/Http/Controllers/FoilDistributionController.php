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

class FoilDistributionController extends Controller
{
  public function index(Request $request)
	{
    if ($request->ajax()) 
    {
      $foil_distribution = TopSheetDetailModel::join('adm_tran_exam_schedule_foil AS esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', 'esf.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'esf.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
        ->join('courses as c', function($join) {
            $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
                  ->on('c.term_id', '=', 'es.term_id');
        })
        ->leftjoin('users as u1', 'u1.id', 'adm_tran_top_sheet_details.evaluator')
        ->leftjoin('users as u2', 'u2.id', 'adm_tran_top_sheet_details.scrutinizer')
        ->leftjoin('users as u3', 'u3.id', 'adm_tran_top_sheet_details.head_examiner')
        ->select(
            'es.schedule_title',
            'c.title as course_name',
            'c.course_code',
            'esf.foil_number',
            'adm_tran_top_sheet_details.top_sheet_details_id',
            'u1.full_name as evaluator',
            'u2.full_name as scrutinizer',
            'u3.full_name as head_examiner',
          );

      if($request->examination_schedule_id)
      {
        $foil_distribution =$foil_distribution->where('es.examination_schedule_id',$request->examination_schedule_id);
      }

      if($request->mst_courses_id)
      {
        $foil_distribution =$foil_distribution->where('c.mst_courses_id',$request->mst_courses_id);
      }

      if($request->course_code) {
        $foil_distribution =$foil_distribution->where('c.course_code','like','%'.$request->course_code.'%');
      }

      if ($request->evaluator) {
        if ($request->evaluator == 'alloted') {
            $foil_distribution = $foil_distribution->whereNotNull('adm_tran_top_sheet_details.evaluator');
        } elseif ($request->evaluator == 'not_alloted') {
            $foil_distribution = $foil_distribution->whereNull('adm_tran_top_sheet_details.evaluator');
        }
      }

      if ($request->scrutinizer) {
        if ($request->scrutinizer == 'alloted') {
          $foil_distribution = $foil_distribution->whereNotNull('adm_tran_top_sheet_details.scrutinizer');
        } elseif ($request->scrutinizer == 'not_alloted') {
            $foil_distribution = $foil_distribution->whereNull('adm_tran_top_sheet_details.scrutinizer');
        }
      }

      if ($request->head_examiner) {
        if ($request->head_examiner == 'alloted') {
          $foil_distribution = $foil_distribution->whereNotNull('adm_tran_top_sheet_details.head_examiner');
        } elseif ($request->head_examiner == 'not_alloted') {
            $foil_distribution = $foil_distribution->whereNull('adm_tran_top_sheet_details.head_examiner');
        }
      }

      if ($request->user_id) {
        $foil_distribution = $foil_distribution->where(function($q) use ($request) {
          $q->where('adm_tran_top_sheet_details.evaluator', $request->user_id)
            ->orWhere('adm_tran_top_sheet_details.scrutinizer', $request->user_id)
            ->orWhere('adm_tran_top_sheet_details.head_examiner', $request->user_id);
        });
      }

      if(permissionCheck(['top_sheet_view','All Permission'])){
        $top_sheet_view = true;
      } else{
        $top_sheet_view = false;
      }
      return DataTables::of($foil_distribution)
        ->addIndexColumn()
        ->addColumn('evaluator', function($row) {
            if($row->evaluator) {
                return $row->evaluator;
            } else {
                return '-';
            }
        })
        ->addColumn('scrutinizer', function($row) {
            if($row->scrutinizer) {
                return $row->scrutinizer;
            } else {
                return '-';
            }
        })
        ->addColumn('head_examiner', function($row) {
            if($row->head_examiner) {
                return $row->head_examiner;
            } else {
                return '-';
            }
        })
        ->addColumn('action', function($row) use($top_sheet_view) {
          $btn = '';
          if($top_sheet_view){
          $btn = '<a href="' . route('top_sheet.view', [$row->top_sheet_details_id]) . '" class="btn btn-sm btn-icon"><i class="text-primary ti ti-eye"></i></a>';
          }
          return $btn;
        })

        ->rawColumns(['evaluator','scrutinizer','head_examiner','action'])
        ->make(true);
    } 
    else 
    {
      $this->data['foil_distribution'] = TopSheetDetailModel::first();
      $this->data['users'] = User::where('client_id', Auth::user()->client_id)->where('user_type','t')->where('is_deleted','n')->get();
      $this->data['schedule_list'] = ExamScheduleModel::where('client_id',Auth::User()->client_id)->get();
      return view(theme_admin.'.foil_distribution.index',$this->data);
    }
	}

  public function bulk_distribution(Request $request) 
  { 
    if ($request->ajax()) 
    {
      $role = $request->get('role');
      $datatable_type = $request->get('datatable_type', 'single');

      if (empty($role)) {
        return DataTables::of(collect([]))->make(true);
      }

      // Base query for all top sheets
      $query = TopSheetDetailModel::join('adm_tran_exam_schedule_foil AS esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', 'esf.exam_schedule_foil_id')
        ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', 'esf.examination_schedule_details_id')
        ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', 'esd.examination_schedule_id')
        ->join('courses as c', function($join) {
            $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
                  ->on('c.term_id', '=', 'es.term_id');
        })
        ->join('adm_trn_course_user as cu', 'cu.course_id', '=', 'c.id')
        ->join('users as u', 'u.id', '=', 'cu.user_id')
        ->select(
            'es.schedule_title', 
            'c.id as course_id', 
            'c.title as course_name', 
            'c.course_code', 
            'esf.foil_number',
            'u.full_name as teacher_name',
            'adm_tran_top_sheet_details.top_sheet_details_id'
        );

      // Filter by role null
      if ($role == 'evaluator') {
          $query->whereNull('adm_tran_top_sheet_details.evaluator');
      } elseif ($role == 'scrutinizer') {
          $query->whereNull('adm_tran_top_sheet_details.scrutinizer');
      } elseif ($role == 'head_examiner') {
          $query->whereNull('adm_tran_top_sheet_details.head_examiner');
      }

      // Apply datatable type specific logic
      if ($datatable_type == 'single') {
        $query->whereIn('c.id', function ($q) {
            $q->select('course_id')
              ->from('adm_trn_course_user')
              ->groupBy('course_id')
              ->havingRaw('COUNT(DISTINCT user_id) = 1');
        })
        ->groupBy('c.id');
      } elseif ($datatable_type == 'multi') {
          $query->whereIn('c.id', function ($q) {
              $q->select('course_id')
                ->from('adm_trn_course_user')
                ->groupBy('course_id')
                ->havingRaw('COUNT(DISTINCT user_id) > 1');
          })
          ->groupBy('c.id');
        } elseif ($datatable_type == 'all') {
          $query->groupBy('c.id');
        }

      return datatables()->of($query)
        ->addColumn('teacher_dropdown', function($row) use ($datatable_type) {
            if ($datatable_type === 'single') {
                return $row->teacher_name ?? '-';
            }

            if ($datatable_type === 'all') {
                $teachers = DB::table('users')
                    ->where('user_type', 't')
                    ->select('id', 'full_name')
                    ->get();
            } else {
                $teachers = DB::table('adm_trn_course_user AS cu')
                    ->join('users AS u', 'u.id', 'cu.user_id')
                    ->where('cu.course_id', $row->course_id)
                    ->select('u.id', 'u.full_name')
                    ->get();
            }

            $html = '<select class="form-select teacher-select teacher-dropdown" 
                            name="teacher_'.$row->top_sheet_details_id.'" 
                            data-id="'.$row->top_sheet_details_id.'">';
            $html .= '<option value="">Select Teacher</option>';
            foreach ($teachers as $teacher) {
                $html .= '<option value="'.$teacher->id.'">'.$teacher->full_name.'</option>';
            }
            $html .= '</select>';

            return $html;
        })
        ->rawColumns(['teacher_dropdown'])
        ->make(true);

    } 
    else { 
      return view(theme_admin.'.foil_distribution.bulk_distribution'); 
    }
  }

  public function bulk_assign_single_teacher(Request $request)
  {
    $request->validate([
      'ids'  => 'required',
      'role' => 'required',
    ]);

    $roleColumn = $request->role;

    $topSheets = TopSheetDetailModel::join('adm_tran_exam_schedule_foil as esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
      ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', function($join) {
          $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
              ->on('c.term_id', '=', 'es.term_id');
      })
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
      ->join('adm_tran_exam_schedule_student as ess', function($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->on('ess.examination_schedule_id', '=', 'es.examination_schedule_id');
      })
      ->where('es.client_id', Auth::user()->client_id)
      ->whereIn('adm_tran_top_sheet_details.top_sheet_details_id', $request->ids)
      ->groupBy('adm_tran_top_sheet_details.top_sheet_details_id')
      ->select(
          'adm_tran_top_sheet_details.*',
          'c.id as course_id',
          'e.examination_id',
          'es.examination_schedule_id',
          DB::raw('GROUP_CONCAT(ess.full_name SEPARATOR ", ") as student_names'),
          DB::raw('GROUP_CONCAT(ess.registration_no SEPARATOR ",") as student_registration_no')
      )
      ->get();


      foreach ($topSheets as $sheet) {
        $user = DB::table('adm_trn_course_user')->where('course_id', $sheet->course_id)->first();

        // top_sheet_details update
        $sheet->$roleColumn = $user->user_id;
        $sheet->save();

        $roleMap = [
          'evaluator'     => 1,
          'scrutinizer'   => 2,
          'head_examiner' => 3,
        ];

        $roleId = $roleMap[$roleColumn];
        
        // adm_tran_assign_exam_teacher data insert
        $assignedTeacher = AssignExamTeacherModel::create([
          'examination_id'        => $sheet->examination_id,
          'teacher_id'            => $user->user_id,
          'exam_schedule_foil_id' => $sheet->exam_schedule_foil_id,
          'role_id'               => $roleId,
          'client_id'             => Auth::User()->client_id,
          'created_by'            => Auth::User()->id,
        ]);

        // Get students for this examination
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
      }

      return response()->json(['message' => 'Bulk foil distribution successful']);
  }

  public function bulk_assign_multiple_teacher(Request $request)
  {
    $request->validate([
      'ids'  => 'required',
      'role' => 'required',
      'teacher_assignments' => 'required',
    ]);

    $roleColumn = $request->role;
    $teacherAssignments = $request->teacher_assignments;

    $topSheets = TopSheetDetailModel::join('adm_tran_exam_schedule_foil as esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
      ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', function($join) {
          $join->on('c.mst_courses_id', '=', 'esd.mst_courses_id')
              ->on('c.term_id', '=', 'es.term_id');
      })
      ->join('adm_tran_foil_registration_question_papper as frqp', 'frqp.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
      ->join('adm_tran_exam_schedule_student as ess', function($join) {
          $join->on('ess.registration_no', '=', 'frqp.registration_no')
              ->on('ess.examination_schedule_id', '=', 'es.examination_schedule_id');
      })
      ->where('es.client_id', Auth::user()->client_id)
      ->whereIn('adm_tran_top_sheet_details.top_sheet_details_id', $request->ids)
      ->groupBy('adm_tran_top_sheet_details.top_sheet_details_id')
      ->select(
          'adm_tran_top_sheet_details.*',
          'c.id as course_id',
          'e.examination_id',
          'es.examination_schedule_id',
          DB::raw('GROUP_CONCAT(ess.full_name SEPARATOR ", ") as student_names'),
          DB::raw('GROUP_CONCAT(ess.registration_no SEPARATOR ",") as student_registration_no')
      )
      ->get();

    foreach ($topSheets as $sheet) {
      if (!is_null($sheet->$roleColumn)) continue;

      if (isset($teacherAssignments[$sheet->top_sheet_details_id])) {
        $selectedTeacherId = $teacherAssignments[$sheet->top_sheet_details_id]; 
        $teacherExists = DB::table('adm_trn_course_user')->where('course_id', $sheet->course_id)->where('user_id', $selectedTeacherId)->exists();
          
        if ($teacherExists) {
          $sheet->$roleColumn = $selectedTeacherId;
          $sheet->save();

          $roleMap = [
            'evaluator'     => 1,
            'scrutinizer'   => 2,
            'head_examiner' => 3,
          ];

          $roleId = $roleMap[$roleColumn];
          
          // adm_tran_assign_exam_teacher data insert
          $assignedTeacher = AssignExamTeacherModel::create([
            'examination_id'        => $sheet->examination_id,
            'teacher_id'            => $selectedTeacherId,
            'exam_schedule_foil_id' => $sheet->exam_schedule_foil_id,
            'role_id'               => $roleId,
            'client_id'             => Auth::User()->client_id,
            'created_by'            => Auth::User()->id,
          ]);

          // Get students for this examination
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
      
        }
      }
    }

    return response()->json(['message' => 'Bulk foil distribution successful']);
  }

  public function bulk_assign_all_teacher(Request $request)
  {
    $request->validate([
      'ids'  => 'required',
      'role' => 'required',
      'teacher_assignments' => 'required',
    ]);

    $roleColumn = $request->role;
    $teacherAssignments = $request->teacher_assignments;

    $topSheets = TopSheetDetailModel::join('adm_tran_exam_schedule_foil as esf', 'adm_tran_top_sheet_details.exam_schedule_foil_id', '=', 'esf.exam_schedule_foil_id')
      ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_details_id', '=', 'esf.examination_schedule_details_id')
      ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
      ->join('adm_tran_examination as e', 'e.exam_configuration_id', '=', 'ec.examination_configuration_id')
      ->whereIn('adm_tran_top_sheet_details.top_sheet_details_id', $request->ids)
      ->select(
          'adm_tran_top_sheet_details.*',
          'es.examination_schedule_id',
          'e.examination_id'
      )
      ->get();

    foreach ($topSheets as $sheet) {
      if (!is_null($sheet->$roleColumn)) continue;

      if (isset($teacherAssignments[$sheet->top_sheet_details_id])) {
        $selectedTeacherId = $teacherAssignments[$sheet->top_sheet_details_id];
        $teacher = User::where('id', $selectedTeacherId)->where('user_type', 't')->first();

        if ($teacher) {
          // Update top_sheet_details
          $sheet->$roleColumn = $selectedTeacherId;
          $sheet->save();

          $roleMap = [
            'evaluator'     => 1,
            'scrutinizer'   => 2,
            'head_examiner' => 3,
          ];

          $roleId = $roleMap[$roleColumn];

          // AssignExamTeacherModel insert
          $assignedTeacher = AssignExamTeacherModel::create([
            'examination_id'        => $sheet->examination_id,
            'teacher_id'            => $selectedTeacherId,
            'exam_schedule_foil_id' => $sheet->exam_schedule_foil_id,
            'role_id'               => $roleId,
            'client_id'             => Auth::User()->client_id,
            'created_by'            => Auth::User()->id,
          ]);

          // Get students for this examination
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
        }
      }
    }

    return response()->json(['message' => 'Bulk foil distribution successful']);
  }
}