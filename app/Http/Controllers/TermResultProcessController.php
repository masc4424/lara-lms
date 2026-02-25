<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DataTables;
use DB;
use Auth;
use Validator;
use App\common\Utils;
use Session;
use App\CommonModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Models\ExamScheduleModel;
use App\Models\SelectedUserResultProcess;
use App\Models\ActiveCourseStudentGrade;
use App\AcademicStructModel;
class TermResultProcessController extends Controller
{
  public function result_process(Request $request, $term_id)
  {
    $this->data['term_id'] = $term_id;
    $rand_number = rand();

    DB::select('call user_selection_result_process('.$term_id.','.$rand_number.')');

    if ($request->ajax()) {
      try {
        $status = ActiveCourseStudentGrade::leftJoin('adm_tran_selected_user_result_process as surp', function ($join) {
          $join->on('surp.term_id', '=', 'adm_tran_course_student_grade.term_id')
                ->on('surp.mst_course_id', '=', 'adm_tran_course_student_grade.mst_course_id')
                ->on('surp.student_id', '=', 'adm_tran_course_student_grade.student_id')
                ->where('surp.result_process_type', 'ac');
          })
          ->where('adm_tran_course_student_grade.term_id', $term_id)
          // ->selectRaw('
          //   COUNT(adm_tran_course_student_grade.active_course_student_grade_id) as total_acsg,
          //   SUM(CASE WHEN surp.selected_user_result_process_id IS NULL THEN 1 ELSE 0 END) as total_surp,
          //   SUM(CASE WHEN adm_tran_course_student_grade.is_publish = "y" THEN 1 ELSE 0 END) as publish,
          //   SUM(CASE WHEN adm_tran_course_student_grade.process_status = "f" THEN 1 ELSE 0 END) as finalize
          // ')
          ->selectRaw('
                COUNT(DISTINCT adm_tran_course_student_grade.student_id) as total_acsg,
                COUNT(DISTINCT CASE WHEN adm_tran_course_student_grade.process_status = "p" THEN adm_tran_course_student_grade.student_id END) as total_surp,
                COUNT(DISTINCT CASE WHEN adm_tran_course_student_grade.is_publish = "y" THEN adm_tran_course_student_grade.student_id END) as publish,
                COUNT(DISTINCT CASE WHEN adm_tran_course_student_grade.process_status = "f" THEN adm_tran_course_student_grade.student_id END) as finalize,
                "ac" as result_process_type
            ')
            ->groupBy('surp.result_process_type')
            ->first();

        $data = [
          [
            'process_name' => 'Academic Result Process',
            'total_acsg' => $status->total_acsg ?? 0,
            'total_surp' => $status->total_surp ?? 0,
            'finalize' => $status->finalize ?? 0,
            'publish' => $status->publish ?? 0,
            
          ],
          [
            'process_name' => 'Review Result Process',
            'total_acsg' => $status->total_acsg ?? 0,
            'total_surp' => $status->total_surp ?? 0,
            'finalize' => $status->finalize ?? 0,
            'publish' => $status->publish ?? 0,
          ]
        ];

        return DataTables::of($data)
          ->addIndexColumn()
          
          // ->addColumn('status', function($row) use ($status) {
          //     if ($status->total_surp > 0) {
          //       return '<span class="badge bg-label-info">' . __('adminstaticword.Inprocessed') . '</span>';
          //     } elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->finalize == $status->total_acsg) {
          //         return '<span class="badge bg-label-primary">' . __('adminstaticword.Finalized') . '</span>';
          //     } elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->publish == $status->total_acsg) {
          //         return '<span class="badge bg-label-success">' . __('adminstaticword.Published') . '</span>';
          //     } else {
          //         return '<span class="badge bg-label-warning">' . __('adminstaticword.ProvisionalResultProcessed') . '</span>';
          //     }
          // })
          // ->addColumn('action', function($row) use ($status, $term_id) {
          //     if ($status->total_surp > 0) $currentStatus = 'i';
          //     elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->finalize == $status->total_acsg) $currentStatus = 'f';
          //     elseif ($status->total_acsg > 0 && $status->total_surp == 0 && $status->publish == $status->total_acsg) $currentStatus = 'p';
          //     else $currentStatus = 'prf';

          //     $btn = '<div class="d-inline-block">
          //             <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow"
          //             data-bs-toggle="dropdown" aria-expanded="false">
          //             <i class="text-primary ti ti-dots-vertical"></i>
          //             </a>
          //             <div class="dropdown-menu dropdown-menu-end m-0">';
              
          //     if ($currentStatus === 'i') {
          //         $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.ProvisionalResultProcess') . '</a>';
          //     } elseif ($currentStatus === 'prf') {
          //         $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.Finalize') . '</a>';
          //         $btn .= '<div class="dropdown-divider"></div>';
          //         $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.RollBack') . '</a>';
          //     } elseif ($currentStatus === 'f') {
          //         $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.Publish') . '</a>';
          //         $btn .= '<div class="dropdown-divider"></div>';
          //         $btn .= '<a href="javascript:void(0)" class="dropdown-item" data-id="' . $term_id . '" data-action="">' . __('adminstaticword.RollBack') . '</a>';
          //     } elseif ($currentStatus === 'p') {
          //         $btn .= '';
          //     }

          //     $btn .= '</div></div>';
          //     return $btn;
          // })
          ->rawColumns([])
          ->make(true);

      } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
      }

    } else {
      $this->data['dt_ajax_url_prrp'] = route('terms.provisitionalResultListAjax', $term_id);
      $this->data['dt_ajax_url_frp'] = route('terms.finalizeResultListAjax', $term_id);
      $this->data['dt_ajax_url_parp'] = route('terms.partiallyResultListAjax', $term_id);
      $this->data['dt_ajax_url_twrp'] = route('terms.termwiseResultListAjax', $term_id);
    
      $type = $request->query('type');

      if ($type === 'prrp') {
        $this->data['is_new'] = 'prrp';
      } else if ($type === 'frp') {
        $this->data['is_new'] = 'frp';
      } else if ($type === 'parp') {
        $this->data['is_new'] = 'parp';
      } else if ($type === 'twrp'){
        $this->data['is_new'] = 'twrp';
      } else{
        $this->data['is_new'] = 'prrp';
      }

      $this->data['route_list'] = route('terms.index');
      return view(theme_admin.'.terms.result.result_process_index', $this->data);
    }
  }

  public function result_process_new(Request $request, $term_id=NULL)
  {
    if($request->isMethod('post')) {
      $data = [
        'term_id'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        $term_id = $request->term_id;
        $examination_schedule_id = $request->examination_schedule_id ?? 0;
        $academic_struct_id = $request->academic_struct_id ?? 0;
        $rand_number = rand();
        //dd($term_id, $examination_schedule_id, $rand_number);
        DB::select("CALL user_selection_result_process($term_id, 't', 'ac', $examination_schedule_id, 0, 0, $rand_number, $academic_struct_id)");
        // $check = DB::select("SELECT * FROM adm_tran_selected_user_result_process WHERE step_1_randnumber = ?", [$rand_number]);
        // dd($check);
        return redirect()->route('terms.result_process.provisitional_result_process',$rand_number);
      }
    } else {
      $this->data['selected_term'] = $term_id;
      $this->data['terms'] = Terms::getClientTerms();
      $this->data['programs'] = UniversityProgramModel::getClientProgram();
      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['scheduled_exams'] = ExamScheduleModel::getScheduleList();
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      return view(theme_admin.'.terms.result.result_process_index_new', $this->data);
    }
  }

  public function provisitional_result_process(Request $request, $preprocess_id)
  {
    if($request->isMethod('post')) {
      // dd(123);
      $data = [
        'user_group'=>'required|array',
      ];
      // dd($data);
      $validator = Validator::make($request->all(),$data, []);
      // dd($validator);
      // dd($request->all());
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        $rand_number = rand();
        foreach($request->user_group as $user_group)
        {
          // dd($user_group);
          $params = explode('_',$user_group);
          $university_program_id = $params[0];
          $program_id = $params[1];
          $student_id = (isset($params[2]) && !empty($params[2])) ? $params[2] : NULL;
          $selectedUserResultProcess = SelectedUserResultProcess::where('step_1_randnumber',$preprocess_id)
                                                                ->where('university_program_id',$university_program_id)
                                                                ->where('program_id',$program_id);
          if($student_id) {
            $selectedUserResultProcess = $selectedUserResultProcess->where('student_id',$student_id);
          }
          $selectedUserResultProcess = $selectedUserResultProcess->update(['rand_number' => $rand_number]);
        }

        //dd($selectedUserResultProcess);
        DB::select("CALL course_wise_result_process($rand_number)");
        return redirect()->route('terms.result_process.finalize_result_process',$preprocess_id);
      }
    } else {
      $this->data['preprocess_id'] = $preprocess_id;
      $this->data['provisional_list'] = SelectedUserResultProcess::join('adm_mst_university_program as up', 'up.university_program_id', '=', 'adm_tran_selected_user_result_process.university_program_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'adm_tran_selected_user_result_process.program_id')
      ->leftJoin('adm_tran_course_student_grade as acsg', function ($join) {
          $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
              ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
              ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
              ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
      })
      ->where('adm_tran_selected_user_result_process.step_1_randnumber', $preprocess_id)
      ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
      ->where(function($query) {
            $query->where('acsg.process_status', 'p')
                  ->orWhereNull('acsg.process_status');
      })
      ->select([
          'adm_tran_selected_user_result_process.term_id',
          'up.university_program_id',
          'up.name as program_name',
          'p.program_id',
          'p.name as semester_name',
          DB::raw('COUNT(DISTINCT adm_tran_selected_user_result_process.student_id) as total_students')
      ])
      ->groupBy('up.university_program_id', 'p.program_id')
      ->orderBy('up.name')
      ->get();
      //dd($this->data['provisional_list']->toArray());
      return view(theme_admin.'.terms.result.provisitional_result_process', $this->data);
    }
  }

  public function finalize_result_process(Request $request, $preprocess_id)
  {
    if($request->isMethod('post')) {
      $data = [
        'user_group'=>'required|array',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        $rand_number = rand();
        foreach($request->user_group as $user_group)
        {
          $params = explode('_',$user_group);
          $university_program_id = $params[0];
          $program_id = $params[1];
          $student_id = (isset($params[2]) && $params[2]) ? $params[2] : NULL;
          $selectedUserResultProcess = ActiveCourseStudentGrade::join('adm_tran_selected_user_result_process as surp', function ($join) {
                                                                  $join->on('adm_tran_course_student_grade.term_id', '=', 'surp.term_id')
                                                                      ->on('adm_tran_course_student_grade.mst_course_id', '=', 'surp.mst_course_id')
                                                                      ->on('adm_tran_course_student_grade.student_id', '=', 'surp.student_id')
                                                                      ->where('surp.result_process_type', 'ac');
                                                                })              
                                                                ->where('adm_tran_course_student_grade.university_program_id',$university_program_id)
                                                                ->where('adm_tran_course_student_grade.program_id',$program_id);
          if($student_id) {
            $selectedUserResultProcess = $selectedUserResultProcess->where('adm_tran_course_student_grade.student_id',$student_id);
          }
          //dd($selectedUserResultProcess->get()->toArray());
          $selectedUserResultProcess = $selectedUserResultProcess->update(['process_status' => 'f']);
        }
        return redirect()->route('terms.result_process',$preprocess_id)->with('success', 'Result process successfully finalized.');
      }
    } else {
      $this->data['preprocess_id'] = $preprocess_id;
      $this->data['finalize_list'] = SelectedUserResultProcess::join('adm_mst_university_program as up', 'up.university_program_id', '=', 'adm_tran_selected_user_result_process.university_program_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'adm_tran_selected_user_result_process.program_id')
      ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id')
      ->join('adm_tran_course_student_grade as acsg', function ($join) {
          $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
              ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
              ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
              ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
      })
      ->where('adm_tran_selected_user_result_process.step_1_randnumber', $preprocess_id)
      ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
      ->where('acsg.process_status', 'p')
      ->select([
          'adm_tran_selected_user_result_process.term_id',
          'up.university_program_id',
          'up.name as program_name',
          'p.program_id',
          'p.name as semester_name',
          'adm_tran_selected_user_result_process.rand_number',
          DB::raw('COUNT(DISTINCT adm_tran_selected_user_result_process.student_id) as total_students')
      ])
      ->groupBy('up.university_program_id', 'p.program_id')
      ->orderBy('up.name')
      ->get();
      //dd($this->data['finalize_list']->toArray());
      return view(theme_admin.'.terms.result.finalize_result_process_new', $this->data);
    }
  }

  public function result_process_student_list(Request $request, $preprocess_id, $university_program_id, $program_id, $process_id=NULL)
  {
    try {
      $student_list = SelectedUserResultProcess::join('adm_mst_university_program as up', 'up.university_program_id', '=', 'adm_tran_selected_user_result_process.university_program_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'adm_tran_selected_user_result_process.program_id')
        ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id');
        if($process_id) {
          $student_list = $student_list->join('adm_tran_course_student_grade as acsg', function ($join) {
                                          $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
                                                ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
                                                ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
                                                ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
                                      });
        } else {
          $student_list = $student_list->leftJoin('adm_tran_course_student_grade as acsg', function ($join) {
                                          $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
                                                ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
                                                ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
                                                ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
                                      });
        }
        
        $student_list = $student_list->where('up.university_program_id', $university_program_id)
        ->where('p.program_id', $program_id)
        ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
        ->where(function($query) {
            $query->where('acsg.process_status', 'p')
                  ->orWhereNull('acsg.process_status');
        })
        ->select([
            'u.full_name as student_name',
            'u.identification_number as registration_no',
            DB::raw('IFNULL(SUM(acsg.course_credits), "--") as total_course_credits'),
            'adm_tran_selected_user_result_process.student_id',
            'up.university_program_id',
            'up.name as program_name',
            'p.program_id',
            'p.name as semester_name',
        ])
        ->groupBy('adm_tran_selected_user_result_process.student_id')
        ->orderBy('u.full_name', 'asc')
        ->get();
        $this->data['preprocess_id'] = $preprocess_id;
        $this->data['process_id'] = $process_id;
        $this->data['student_list'] = $student_list;
        $returnHTML = view(theme_admin.'.terms.result.provisitional_student_list', $this->data)->render();
        return response()->json(['success' => true, 'html' => $returnHTML]);
        
    } catch (\Throwable $e) {    
        return response()->json(['errors' => $e->getMessage()], 404);
    }
  }

  public function provisitionalResultListAjax(Request $request, $term_id)
  {
    $provisional_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
      ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->join('adm_tran_course_student_grade as acsg', function ($join) {
          $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
              ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
              ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
              ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
      })
      ->where('adm_tran_selected_user_result_process.term_id', $term_id)
      ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
      ->where('acsg.process_status', 'p')
      ->select([
          'up.university_program_id',
          'up.name as program_name',
          'p.program_id',
          'p.name as semester_name',
          DB::raw('COUNT(adm_tran_selected_user_result_process.student_id) as total_students')
      ])
      ->groupBy('up.name', 'p.name')
      ->get();

    $grouped = $provisional_list->groupBy('program_name')->map(function ($semesters) {
      return $semesters->map(function ($semester) {
        return [
          'semester_name' => $semester->semester_name,
          'total_students' => $semester->total_students,
          'university_program_id' => $semester->university_program_id,
          'program_id' => $semester->program_id
        ];
      })->values();
    });

    $this->data['provisional_list'] = $grouped;

    return view(theme_admin.'.terms.result.provisional_result_process', $this->data);
  }

  public function finalizeResultlistAjax(Request $request, $term_id)
  {
    $finalize_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
      ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->join('adm_tran_course_student_grade as acsg', function ($join) {
          $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
              ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
              ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
              ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
      })
      ->where('adm_tran_selected_user_result_process.term_id', $term_id)
      ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
      ->where('acsg.process_status', 'f')
      ->select([
          'up.university_program_id',
          'up.name as program_name',
          'p.program_id',
          'p.name as semester_name',
          DB::raw('COUNT(adm_tran_selected_user_result_process.student_id) as total_students')
      ])
      ->groupBy('up.name', 'p.name')
      ->get();

    $grouped = $finalize_list->groupBy('program_name')->map(function ($semesters) {
      return $semesters->map(function ($semester) {
        return [
          'semester_name' => $semester->semester_name,
          'total_students' => $semester->total_students,
          'university_program_id' => $semester->university_program_id,
          'program_id' => $semester->program_id
        ];
      })->values();
    });

    $this->data['finalize_list'] = $grouped;

    return view(theme_admin.'.terms.result.finalize_result_process', $this->data);
  }

  public function partiallyResultlistAjax(Request $request, $term_id)
  {
    $partially_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
      ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->where('adm_tran_selected_user_result_process.term_id', $term_id)
      ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
      ->select([
          'up.university_program_id',
          'up.name as program_name',
          'p.program_id',
          'p.name as semester_name',
          DB::raw('COUNT(adm_tran_selected_user_result_process.student_id) as total_students')
      ])
      ->groupBy('up.name', 'p.name')
      ->get();

    $grouped = $partially_list->groupBy('program_name')->map(function ($semesters) {
      return $semesters->map(function ($semester) {
        return [
          'semester_name' => $semester->semester_name,
          'total_students' => $semester->total_students,
          'university_program_id' => $semester->university_program_id,
          'program_id' => $semester->program_id
        ];
      })->values();
    });

    $this->data['partially_list'] = $grouped;

    return view(theme_admin.'.terms.result.partially_result_process', $this->data);
  }
  
  public function termwiseResultlistAjax(Request $request, $term_id)
  {
    $term_wise_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
      ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->where('adm_tran_selected_user_result_process.term_id', $term_id)
      ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
      ->select([
          'up.university_program_id',
          'up.name as program_name',
          'p.program_id',
          'p.name as semester_name',
          DB::raw('COUNT(adm_tran_selected_user_result_process.student_id) as total_students')
      ])
      ->groupBy('up.name', 'p.name')
      ->get();

    $grouped = $term_wise_list->groupBy('program_name')->map(function ($semesters) {
      return $semesters->map(function ($semester) {
        return [
          'semester_name' => $semester->semester_name,
          'total_students' => $semester->total_students,
          'university_program_id' => $semester->university_program_id,
          'program_id' => $semester->program_id
        ];
      })->values();
    });

    $this->data['term_wise_list'] = $grouped;

    return view(theme_admin.'.terms.result.term_wise_result_process', $this->data);
  }

  public function provisional_student_list(Request $request, $university_program_id, $program_id) 
  {
    try {
      $student_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
        ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id')
        ->join('adm_tran_course_student_grade as acsg', function ($join) {
            $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
                  ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
                  ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
                  ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
        })
        ->where('up.university_program_id', $university_program_id)
        ->where('p.program_id', $program_id)
        ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
        ->where('acsg.process_status', 'p')
        ->select([
            'u.full_name as student_name',
            'u.identification_number as registration_no',
            'acsg.actual_get_score as get_score',
            'adm_tran_selected_user_result_process.student_id',
            'up.name as program_name',
            'p.name as semester_name',
        ])
        ->groupBy('adm_tran_selected_user_result_process.student_id')
        ->orderBy('u.full_name', 'asc')
        ->get();

        $this->data['student_list'] = $student_list;

        $returnHTML = view(theme_admin.'.terms.result.student_list_side_modal', $this->data)->render();
        return response()->json(['success' => true, 'html' => $returnHTML]);
        
    } catch (\Throwable $e) {    
        return response()->json(['errors' => $e->getMessage()], 404);
    }
  }

  public function finalize_student_list(Request $request, $university_program_id, $program_id) 
  {
    try {
      $student_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
        ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id')
        ->join('adm_tran_course_student_grade as acsg', function ($join) {
            $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
                  ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
                  ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
                  ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
        })
        ->where('up.university_program_id', $university_program_id)
        ->where('p.program_id', $program_id)
        ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
        ->where('acsg.process_status', 'f')
        ->select([
            'u.full_name as student_name',
            'u.identification_number as registration_no',
            'acsg.actual_get_score as get_score',
            'up.name as program_name',
            'p.name as semester_name',
            'adm_tran_selected_user_result_process.student_id',
        ])
        ->groupBy('adm_tran_selected_user_result_process.student_id')
        ->orderBy('u.full_name', 'asc')
        ->get();

        $this->data['student_list'] = $student_list;

        $returnHTML = view(theme_admin.'.terms.result.student_list_side_modal', $this->data)->render();

        return response()->json(['success' => true, 'html' => $returnHTML]);
        
    } catch (\Throwable $e) {    
        return response()->json(['errors' => $e->getMessage()], 404);
    }
  }

  public function partially_student_list(Request $request, $university_program_id, $program_id) 
  {
    try {
      $student_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
        ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id')
        ->join('adm_tran_course_student_grade as acsg', function ($join) {
            $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
                  ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
                  ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
                  ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
        })
        ->where('up.university_program_id', $university_program_id)
        ->where('p.program_id', $program_id)
        ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
        ->where('acsg.process_status', 'f')
        ->select([
            'u.full_name as student_name',
            'u.identification_number as registration_no',
            'acsg.actual_get_score as get_score',
            'up.name as program_name',
            'p.name as semester_name',
            'adm_tran_selected_user_result_process.student_id',
        ])
        ->groupBy('adm_tran_selected_user_result_process.student_id')
        ->orderBy('u.full_name', 'asc')
        ->get();

        $this->data['student_list'] = $student_list;

        $returnHTML = view(theme_admin.'.terms.result.student_list_side_modal', $this->data)->render();

        return response()->json(['success' => true, 'html' => $returnHTML]);
        
    } catch (\Throwable $e) {    
        return response()->json(['errors' => $e->getMessage()], 404);
    }
  }

  public function term_wise_student_list(Request $request, $university_program_id, $program_id) 
  {
    try {
      $student_list = SelectedUserResultProcess::join('adm_mst_university_program_course as upc', 'adm_tran_selected_user_result_process.mst_course_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
        ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id')
        ->join('adm_tran_course_student_grade as acsg', function ($join) {
            $join->on('adm_tran_selected_user_result_process.term_id', '=', 'acsg.term_id')
                  ->on('adm_tran_selected_user_result_process.mst_course_id', '=', 'acsg.mst_course_id')
                  ->on('adm_tran_selected_user_result_process.student_id', '=', 'acsg.student_id')
                  ->where('adm_tran_selected_user_result_process.result_process_type', 'ac');
        })
        ->where('up.university_program_id', $university_program_id)
        ->where('p.program_id', $program_id)
        ->where('adm_tran_selected_user_result_process.result_process_type', 'ac')
        ->where('adm_tran_selected_user_result_process.process_type', 't')
        ->select([
            'u.full_name as student_name',
            'u.identification_number as registration_no',
            'acsg.actual_get_score as get_score',
            'adm_tran_selected_user_result_process.student_id',
            'up.name as program_name',
            'p.name as semester_name',
        ])
        ->groupBy('adm_tran_selected_user_result_process.student_id')
        ->orderBy('u.full_name', 'asc')
        ->get();

        $this->data['student_list'] = $student_list;

        $returnHTML = view(theme_admin.'.terms.result.student_list_side_modal', $this->data)->render();

        return response()->json(['success' => true, 'html' => $returnHTML]);
        
    } catch (\Throwable $e) {    
        return response()->json(['errors' => $e->getMessage()], 404);
    }
  }

  public function marksheet(Request $request, $student_id) 
  {
    try 
    {
      $this->data['marksheets'] = SelectedUserResultProcess::join('courses as c', 'c.mst_courses_id', 'adm_tran_selected_user_result_process.mst_course_id')
        ->join('adm_tran_course_student_grade as acsg', 'acsg.student_id', 'adm_tran_selected_user_result_process.student_id')
        ->join('adm_tran_program_student as ps', 'ps.user_id', 'acsg.student_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
        ->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
        ->join('users as u', 'u.id', '=', 'adm_tran_selected_user_result_process.student_id')
        ->join('adm_trn_term as t', 't.term_id', '=', 'adm_tran_selected_user_result_process.term_id')
        ->where('adm_tran_selected_user_result_process.student_id', $student_id)
        ->select(
            't.term_name as term_name',
            'u.identification_number as roll_no',
            'u.full_name as student_name',
            'c.course_code as course_code',
            'c.title as course_name',
            'acsg.actual_get_score as get_score',
            'acsg.name as grade',
            'up.name as program_name',
            'p.name as semester_name',
          )
        ->get();

      $formHtml = view(theme_admin.'.terms.result.marksheet_print', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('terms.result.marksheet', $student_id)]);
        
    } catch (\Throwable $e) {    
        return response()->json(['errors' => $e->getMessage()], 404);
    }
  }
}