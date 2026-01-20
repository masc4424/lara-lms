<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;
use Carbon\Carbon;

use App\ProgramModel;
use App\Course;
use App\Terms;
use App\DegreeTypeModel;
use App\AcademicStructModel;
use App\ExaminationNameModel;
use App\Models\ExamScheduleModel;
use App\Models\ExamScheduleAwardModel;
use App\Models\ExamScheduleProgramModel;
use App\Models\ExamScheduleUniversityProgramModel;
use App\Models\ExamScheduleDetailsModel;
use App\Models\ExamScheduleSlotModel;
use App\Models\ExamScheduleReviewModel;

use App\CommonModel;
use App\ClientSettingsValueModel;
use App\ExaminationConfigurationModel;
use App\AwardModel;
use App\UniversityProgramModel;
use App\Helpers\ImageHelper;
use App\Models\ActivityLog;
use App\ExaminationScheduleApplication;
use App\Models\MarkingScheme;

class ExamScheduleController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {
    if ($request->ajax()) {
      try
      {
        $exam_schedules = ExamScheduleModel::join('adm_trn_term as term', 'term.term_id', 'adm_tran_examination_schedule.term_id')
                                          ->leftjoin('adm_tran_examination_schedule_university_program as esup', 'esup.examination_schedule_id', 'adm_tran_examination_schedule.examination_schedule_id')
                                          ->leftjoin('adm_tran_examination_schedule_program_or_semester as espos', 'espos.examination_schedule_id', 'adm_tran_examination_schedule.examination_schedule_id')
                                          ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id','adm_tran_examination_schedule.degree_type_id')
                                          ->where('adm_tran_examination_schedule.client_id', '=' , Auth::User()->client_id)
                                          ->where('term.is_active', 'y')
                                          ->select('adm_tran_examination_schedule.*','term.term_name', 'dt.name as degree')
                                          ->orderByDesc('adm_tran_examination_schedule.examination_schedule_id')
                                          ->groupBy('adm_tran_examination_schedule.examination_schedule_id');

        $exam_schedules = $exam_schedules->addSelect([
            'is_ready_for_result' => ExamScheduleReviewModel::whereColumn('examination_schedule_id', 'adm_tran_examination_schedule.examination_schedule_id')
                ->where('ready_for_result_process', 'y')
                ->select(DB::raw('IF(COUNT(*) > 0, "y", "n")')),
            
            'has_finalized_result' => ExamScheduleReviewModel::whereColumn('examination_schedule_id', 'adm_tran_examination_schedule.examination_schedule_id')
                ->where('result_process_status', 'f')
                ->select(DB::raw('IF(COUNT(*) > 0, "y", "n")'))
        ]);

        if($request->input('term_id'))
        {
          $exam_schedules = $exam_schedules->where('adm_tran_examination_schedule.term_id',$request->input('term_id'));
        }
        if($request->input('university_program_id'))
        {
          $exam_schedules = $exam_schedules->where('esup.university_program_id',$request->input('university_program_id'));
        }
        if($request->input('program_id'))
        {
          $exam_schedules = $exam_schedules->where('espos.program_id',$request->input('program_id'));
        }
        if($request->input('name'))
        {
          $exam_schedules = $exam_schedules->where('adm_tran_examination_schedule.schedule_title','like','%'.$request->input('name').'%');
        }
        if ($request->input('status')) {
          $status = $request->input('status');
      
          if ($status === 'finalised') {
              $exam_schedules = $exam_schedules
                  ->where('adm_tran_examination_schedule.is_active', 'y')
                  ->where('adm_tran_examination_schedule.is_enrollment_finalise', 'y');
          } elseif ($status === 'y') {
              $exam_schedules = $exam_schedules
                  ->where('adm_tran_examination_schedule.is_active', 'y')
                  ->where('adm_tran_examination_schedule.is_enrollment_finalise', 'n');
          } elseif ($status === 'n') {
              $exam_schedules = $exam_schedules
                  ->where('adm_tran_examination_schedule.is_active', 'n');
          }
        }

        if($request->input('search.value')){
          $exam_schedules = $exam_schedules->get();
        }

        // Get the minimise_exam_implementation setting for the current client
        $minimiseExamSetting = ClientSettingsValueModel::where('client_id', Auth::User()->client_id)
                                ->value('minimise_exam_implementation');
        if(permissionCheck(['exam_schedule_process','All Permission'])){
            $exam_schedule_process = true;
        } else{
            $exam_schedule_process = false;
        }
        if(permissionCheck(['exam_schedule_allow_for_enrollment','All Permission'])){
            $exam_schedule_allow_for_enrollment = true;
        } else{
            $exam_schedule_allow_for_enrollment = false;
        }
        if(permissionCheck(['exam_schedule_finalise','All Permission'])){
            $exam_schedule_finalise = true;
        } else{
            $exam_schedule_finalise = false;
        }
        if(permissionCheck(['exam_schedule_delete','All Permission'])){
            $exam_schedule_delete = true;
        }else{
            $exam_schedule_delete = false;
        }
        if(permissionCheck(['exam_schedule_details','All Permission'])){
            $exam_schedule_details = true;
        } else{
            $exam_schedule_details = false;
        }
        if(permissionCheck(['review_exam_schedule','All Permission'])){
            $review_exam_schedule = true;
        } else{
            $review_exam_schedule = false;
        }
        if(permissionCheck(['review_result_process','All Permission'])){
            $review_result_process = true;
        } else{
            $review_result_process = false;
        }
        $exam_enrolment_student_method = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
            ->value('exam_enrolment_student_method');
        return DataTables::of($exam_schedules)
              ->addIndexColumn()
            //   ->addColumn('schedule_on', function($row){
            //     $btn = '<div>'.date("d-M-Y",strtotime($row->start_date)).' at '.date("h:i A",strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_date)) == date("Y-m-d",strtotime($row->end_date))) ? 'same day' : date("d-M-Y",strtotime($row->end_date))).' at '.date("h:i A",strtotime($row->end_date)).'</small>';
            //     return $btn;
            //   })
                ->addColumn('schedule_on', function($row){
                    $btn = '<div>'.date("d-M-Y", strtotime($row->start_date)).'</div><small class="text-muted">Ends on '. 
                        ((date("Y-m-d", strtotime($row->start_date)) == date("Y-m-d", strtotime($row->end_date))) 
                            ? 'same day' 
                            : date("d-M-Y", strtotime($row->end_date))).'</small>';
                    return $btn;
                })
            //   ->addColumn('publish_date', function($row){
            //     $btn = '<div>'.date("d-M-Y",strtotime($row->publish_date)).' at '.date("h:i A",strtotime($row->publish_date)).'</div>';
            //     return $btn;
            //   })
                ->addColumn('publish_date', function($row){
                    $btn = '<div>'.date("d-M-Y", strtotime($row->publish_date)).'</div>';
                    return $btn;
                })
            //   ->addColumn('degree_type_id', function($row) {
            //     return !empty($row->degree_type_id) ? $row->degree_type_id : '-';
            //   })
              ->addColumn('action', function($row) use ($minimiseExamSetting, $exam_schedule_process, $exam_schedule_allow_for_enrollment, $exam_schedule_finalise, $exam_schedule_delete, $exam_schedule_details, $exam_enrolment_student_method, $review_exam_schedule, $review_result_process){
                    $btn = '<div class="d-inline-block dropstart position-static">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';   
                            // Add Process Pre/Post Exam Automatically button conditionally
                            if($exam_schedule_process){
                                if($minimiseExamSetting === 'y') {
                                    $btn.= '<a href="javascript:void(0);" class="dropdown-item process-exam-auto" data-schedule-id="'.$row->examination_schedule_id.'">Process Pre/Post Exam Automatically</a>';
                                    $btn .= '<div class="dropdown-divider"></div>';
                                }
                            }
                            if($exam_schedule_allow_for_enrollment){
                                if($exam_enrolment_student_method == 'paba'){
                                    if($row->is_enrollment_finalise === 'y') {
                                        $btn.= '<span class="dropdown-item disabled" data-title="Allow Student for Enrollment">Allow Student for Enrollment</span>';
                                    } else {
                                        $btn.= '<a href="'.route('exam_schedule.student_enrollment_regular', ['examination_schedule_id' => $row->examination_schedule_id]).'" class="dropdown-item" data-title="Allow Student for Enrollment">Allow Student for Enrollment</a>';
                                    }
                                    // $btn .= '<div class="dropdown-divider"></div>';
                                }  
                            }
                            if($exam_schedule_finalise){
                                $btn .= '<div class="dropdown-divider"></div>';
                                $disabled = ($row->is_enrollment_finalise === 'y') ? 'disabled' : '';
                                $btn.= '<form class="form-finalise" id="form_finalise_'.$row->examination_schedule_id.'" data-title="'.$row->schedule_title.'" action="'.route("exam_schedule.finalise",$row->examination_schedule_id).'" method="post">
                                            '.csrf_field().'
                                            <button type="submit" class="dropdown-item" '.$disabled.'>
                                                Finalise Student Application Process
                                            </button>
                                        </form>';
                            }
                            if($exam_schedule_delete){
                                $btn .= '<div class="dropdown-divider"></div>';
                                $btn.= '<form class="form-delete" id="form_delete_'.$row->examination_schedule_id.'" data-title="'.$row->schedule_title.'" action="'.route("exam_schedule.delete",$row->examination_schedule_id).'" method="post">
                                            '.csrf_field().'
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                        </form>';
                                $btn .= '<div class="dropdown-divider"></div>';
                            }
                            if($review_result_process){
                                if (isset($row->is_ready_for_result) && $row->is_ready_for_result === 'n') {
                                    $btn.= '<form class="form-ready-for-process" id="form_ready_for_process'.$row->examination_schedule_id.'" data-title="'.$row->schedule_title.'" action="'.route("exam_schedule.ready_for_result_process",$row->examination_schedule_id).'" method="post">
                                                '.csrf_field().'
                                                <button type="submit" class="dropdown-item">
                                                    Ready for Review Result Process
                                                </button>
                                            </form>';
                                    $btn .= '<div class="dropdown-divider"></div>';
                                } 
                                elseif (isset($row->is_ready_for_result) && $row->is_ready_for_result === 'y') {
                                    $hasFinalizedResult = isset($row->has_finalized_result) && $row->has_finalized_result === 'y';
        
                                    $disabled = $hasFinalizedResult ? 'disabled' : '';
                                    $btn.= '<form class="form-review-result-finalize" id="form_review_result_finalize_'.$row->examination_schedule_id.'" data-title="'.$row->schedule_title.'" action="'.route("exam_schedule.review_result_finalize",$row->examination_schedule_id).'" method="post">
                                                '.csrf_field().'
                                                <button type="submit" class="dropdown-item" '.$disabled.'>
                                                    Finalise Review Result Process
                                                </button>
                                            </form>';
                                    $btn .= '<div class="dropdown-divider"></div>';
                                }
                            }
                            if($review_exam_schedule){
                                $disabled = ($row->is_enrollment_finalise === 'n') ? 'disabled' : '';
                                $btn.= '<a href="'.route('review_exam_schedule', ['examination_schedule_id' => $row->examination_schedule_id]).'" class="dropdown-item '.$disabled.'" data-title="Review Exam Schedule">Review Exam Schedule</a>';
                            }
                            //   $btn.= '<a href="'.route('exam_schedule.finalise', $row->examination_schedule_id).'" class="dropdown-item form-finalise" data-title="Finalise Student Application Process">Finalise Student Application Process</a>';
                            $btn.= '</div>
                        </div>';
                if($exam_schedule_details){
                  $btn.= '<a href="'.route('exam_schedule.details',$row->examination_schedule_id).'" class="btn btn-sm btn-icon item-edit" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'"><i class="text-primary ti ti-eye"></i></a>';
                }
                return $btn;
              })
              ->rawColumns(['action','schedule_on','publish_date'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['exam_schedule', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      $this->data['terms'] = Terms::getClientTerms();
      return view(view_admin.'.exam_schedule.index', $this->data);
    }
  }

  /**
 * Process Pre/Post Exam Automation
 * Calls the Pre_Exam_Automation stored procedure
 */
  public function processAutomation(Request $request)
  {
      try {
          // Validate the request
          $request->validate([
              'examination_schedule_id' => 'required|integer|exists:adm_tran_examination_schedule,examination_schedule_id'
          ]);

          $examinationScheduleId = $request->input('examination_schedule_id');
          
          // Check if user has permission
          if(!permissionCheck(['exam_schedule', 'All Permission'])) {
              return response()->json([
                  'success' => false,
                  'message' => 'You do not have permission to perform this action.'
              ], 403);
          }

          // Verify the schedule belongs to the current client
          $schedule = ExamScheduleModel::where('examination_schedule_id', $examinationScheduleId)
                                    ->where('client_id', Auth::User()->client_id)
                                    ->first();

          if (!$schedule) {
              return response()->json([
                  'success' => false,
                  'message' => 'Examination schedule not found or access denied.'
              ], 404);
          }

          // Call the stored procedure
          DB::statement('CALL Pre_Exam_Automation(?)', [$examinationScheduleId]);

          // Log the action (optional)
          \Log::info('Pre_Exam_Automation called', [
              'examination_schedule_id' => $examinationScheduleId,
              'user_id' => Auth::User()->id,
              'client_id' => Auth::User()->client_id
          ]);

          return response()->json([
              'success' => true,
              'message' => 'Pre/Post exam automation processed successfully for schedule: ' . $schedule->schedule_title
          ]);

      } catch (\Illuminate\Validation\ValidationException $e) {
          return response()->json([
              'success' => false,
              'message' => 'Invalid data provided.',
              'errors' => $e->errors()
          ], 422);
          
      } catch (\Exception $e) {
          // Log the actual error for debugging
          \Log::error('Pre_Exam_Automation failed', [
              'examination_schedule_id' => $request->input('examination_schedule_id'),
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ]);

          return response()->json([
              'success' => false,
              'message' => 'Failed to process automation. Please try again or contact support.'
          ], 500);
      }
  }

  /**
   * Schedule Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return NULL
   */

  public function create(Request $request)
  {
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'schedule_title' => [
          'required',
          Rule::unique('adm_tran_examination_schedule', 'schedule_title')
            ->where(fn($q) => $q->where('client_id', Auth::user()->client_id)),
        ],
        'start_date' => 'required',
        'end_date' => 'required',
        'application_end_date' => 'required',
        'term_id' => 'required',
        'is_graded' => 'required',
      ]);

        // $validator->after(function ($validator) use ($request) {
        // $clientId = Auth::user()->client_id;
        // $termId = $request->term_id;
        // $examinationNameId = $request->examination_name_id;
        
        // $hasAcademicStruct = $request->filled('academic_struct_id') && $request->academic_struct_id > 0;
        // $hasPrograms = $request->has('program_ids') && is_array($request->program_ids) && !empty(array_filter($request->program_ids));
        // $hasUniversityPrograms = $request->has('university_program_ids') && is_array($request->university_program_ids) && !empty($request->university_program_ids);
        
        // $hasGlobalSchedule = DB::table('adm_tran_examination_schedule as es')
        //     ->where('es.client_id', $clientId)
        //     ->where('es.term_id', $termId)
        //     ->where('es.examination_name_id', $examinationNameId)
        //     ->whereNull('es.academic_struct_id')
        //     ->whereNotExists(function ($query) {
        //         $query->select(DB::raw(1))
        //             ->from('adm_tran_examination_schedule_program_or_semester as esp')
        //             ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
        //     })
        //     ->whereNotExists(function ($query) {
        //         $query->select(DB::raw(1))
        //             ->from('adm_tran_examination_schedule_university_program as esup')
        //             ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
        //     })
        //     ->exists();
        
        // if ($hasGlobalSchedule) {
        //     $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //     $validator->errors()->add('examination_name_id', 
        //         "This examination module already exists for term {$termName}. No other schedules can be created for this term and examination module.");
        //     return;
        // }
        
        // if (!$hasAcademicStruct && !$hasPrograms && !$hasUniversityPrograms) {
        //     $anyScheduleExists = DB::table('adm_tran_examination_schedule as es')
        //         ->where('es.client_id', $clientId)
        //         ->where('es.term_id', $termId)
        //         ->where('es.examination_name_id', $examinationNameId)
        //         ->exists();
            
        //     if ($anyScheduleExists) {
        //         $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //         $validator->errors()->add('examination_name_id', 
        //             "Cannot create a schedule because schedules already exist for term {$termName} and this examination module.");
        //     }
        //     return;
        // }

        // elseif ($hasAcademicStruct && !$hasPrograms && !$hasUniversityPrograms) {
        //     $anyScheduleExists = DB::table('adm_tran_examination_schedule as es')
        //         ->where('es.client_id', $clientId)
        //         ->where('es.term_id', $termId)
        //         ->where('es.examination_name_id', $examinationNameId)
        //         ->where('es.academic_struct_id', $request->academic_struct_id)
        //         ->exists();
            
        //     if ($anyScheduleExists) {
        //         $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //         $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
        //         $validator->errors()->add('examination_name_id', 
        //             "Cannot create a schedule because schedules already exist for term {$termName}, account {$accountName} and this examination module.");
        //     }
        //     return;
        // }

        // elseif ($hasAcademicStruct && $hasPrograms && !$hasUniversityPrograms) {
        //     foreach ($request->program_ids as $programId) {
        //         if ($programId > 0) {
        //             $existing = DB::table('adm_tran_examination_schedule as es')
        //                 ->join('adm_tran_examination_schedule_program_or_semester as esp', 
        //                     'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
        //                 ->where('es.client_id', $clientId)
        //                 ->where('es.term_id', $termId)
        //                 ->where('es.examination_name_id', $examinationNameId)
        //                 ->where('es.academic_struct_id', $request->academic_struct_id)
        //                 ->where('esp.program_id', $programId)
        //                 ->exists();
                    
        //             if ($existing) {
        //                 $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
        //                 $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //                 $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');                        
        //                 $validator->errors()->add('examination_name_id', 
        //                     "This examination module already exists for term {$termName}, account {$accountName} and term category {$programName}.");
        //             }
        //         }
        //     }
        // }

        // elseif ($hasAcademicStruct && !$hasPrograms && $hasUniversityPrograms) {
        //     foreach ($request->university_program_ids as $universityProgramId) {
        //         $existing = DB::table('adm_tran_examination_schedule as es')
        //             ->join('adm_tran_examination_schedule_university_program as esup', 
        //                 'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
        //             ->where('es.client_id', $clientId)
        //             ->where('es.term_id', $termId)
        //             ->where('es.examination_name_id', $examinationNameId)
        //             ->where('es.academic_struct_id', $request->academic_struct_id)
        //             ->where('esup.university_program_id', $universityProgramId)
        //             ->exists();
                
        //         if ($existing) {
        //             $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
        //             $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //             $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');                        
        //             $validator->errors()->add('examination_name_id', 
        //                 "This examination module already exists for term {$termName}, account {$accountName} and program {$universityProgramName}.");
        //         }
        //     }
        // }

        // elseif ($hasAcademicStruct && $hasPrograms && $hasUniversityPrograms) {
        //     foreach ($request->program_ids as $programId) {
        //         if ($programId > 0) {
        //             foreach ($request->university_program_ids as $universityProgramId) {
        //                 $existing = DB::table('adm_tran_examination_schedule as es')
        //                     ->join('adm_tran_examination_schedule_program_or_semester as esp', 
        //                         'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
        //                     ->join('adm_tran_examination_schedule_university_program as esup', 
        //                         'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
        //                     ->where('es.client_id', $clientId)
        //                     ->where('es.term_id', $termId)
        //                     ->where('es.examination_name_id', $examinationNameId)
        //                     ->where('es.academic_struct_id', $request->academic_struct_id)
        //                     ->where('esp.program_id', $programId)
        //                     ->where('esup.university_program_id', $universityProgramId)
        //                     ->exists();
                        
        //                 if ($existing) {
        //                     $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
        //                     $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
        //                     $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //                     $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');                        
        //                     $validator->errors()->add('examination_name_id', 
        //                         "This examination module already exists for term {$termName}, account {$accountName}, term category {$programName}, and program {$universityProgramName}.");
        //                 }
        //             }
        //         }
        //     }
        // }

        // elseif (!$hasAcademicStruct && $hasPrograms && !$hasUniversityPrograms) {
        //     foreach ($request->program_ids as $programId) {
        //         if ($programId > 0) {
        //             $existing = DB::table('adm_tran_examination_schedule as es')
        //                 ->join('adm_tran_examination_schedule_program_or_semester as esp', 
        //                     'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
        //                 ->where('es.client_id', $clientId)
        //                 ->where('es.term_id', $termId)
        //                 ->where('es.examination_name_id', $examinationNameId)
        //                 ->whereNull('es.academic_struct_id')
        //                 ->where('esp.program_id', $programId)
        //                 ->exists();
                    
        //             if ($existing) {
        //                 $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
        //                 $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //                 $validator->errors()->add('examination_name_id', 
        //                     "This examination module already exists for term {$termName} and term category {$programName}.");
        //             }
        //         }
        //     }
        // }

        // elseif (!$hasAcademicStruct && !$hasPrograms && $hasUniversityPrograms) {
        //     foreach ($request->university_program_ids as $universityProgramId) {
        //         $existing = DB::table('adm_tran_examination_schedule as es')
        //             ->join('adm_tran_examination_schedule_university_program as esup', 
        //                 'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
        //             ->where('es.client_id', $clientId)
        //             ->where('es.term_id', $termId)
        //             ->where('es.examination_name_id', $examinationNameId)
        //             ->whereNull('es.academic_struct_id')
        //             ->where('esup.university_program_id', $universityProgramId)
        //             ->exists();
                
        //         if ($existing) {
        //             $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
        //             $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //             $validator->errors()->add('examination_name_id', 
        //                 "This examination module already exists for term {$termName} and program {$universityProgramName}.");
        //         }
        //     }
        // }

        // elseif (!$hasAcademicStruct && $hasPrograms && $hasUniversityPrograms) {
        //     foreach ($request->program_ids as $programId) {
        //         if ($programId > 0) {
        //             foreach ($request->university_program_ids as $universityProgramId) {
        //                 $existing = DB::table('adm_tran_examination_schedule as es')
        //                     ->join('adm_tran_examination_schedule_program_or_semester as esp', 
        //                         'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
        //                     ->join('adm_tran_examination_schedule_university_program as esup', 
        //                         'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
        //                     ->where('es.client_id', $clientId)
        //                     ->where('es.term_id', $termId)
        //                     ->where('es.examination_name_id', $examinationNameId)
        //                     ->where('esp.program_id', $programId)
        //                     ->where('esup.university_program_id', $universityProgramId)
        //                     ->exists();
                        
        //                 if ($existing) {
        //                     $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
        //                     $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
        //                     $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        //                     $validator->errors()->add('examination_name_id', 
        //                         "This examination module already exists for term {$termName}, term category {$programName}, and program {$universityProgramName}.");
        //                 }
        //             }
        //         }
        //     }
        // }

        
        // // if ($hasPrograms && $hasUniversityPrograms) {
        // //     foreach ($request->program_ids as $programId) {
        // //         if ($programId > 0) {
        // //             foreach ($request->university_program_ids as $universityProgramId) {
        // //                 $existing = DB::table('adm_tran_examination_schedule as es')
        // //                     ->join('adm_tran_examination_schedule_program_or_semester as esp', 
        // //                         'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
        // //                     ->join('adm_tran_examination_schedule_university_program as esup', 
        // //                         'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
        // //                     ->where('es.client_id', $clientId)
        // //                     ->where('es.term_id', $termId)
        // //                     ->where('es.examination_name_id', $examinationNameId)
        // //                     ->where('esp.program_id', $programId)
        // //                     ->where('esup.university_program_id', $universityProgramId)
        // //                     ->exists();
                        
        // //                 if ($existing) {
        // //                     $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
        // //                     $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
        // //                     $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        // //                     $validator->errors()->add('examination_name_id', 
        // //                         "This examination module already exists for term {$termName}, term category {$programName}, and program {$universityProgramName}.");
        // //                 }
        // //             }
        // //         }
        // //     }
        // // } elseif ($hasPrograms && !$hasUniversityPrograms) {
        // //     foreach ($request->program_ids as $programId) {
        // //         if ($programId > 0) {
        // //             $existing = DB::table('adm_tran_examination_schedule as es')
        // //                 ->join('adm_tran_examination_schedule_program_or_semester as esp', 
        // //                     'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
        // //                 ->where('es.client_id', $clientId)
        // //                 ->where('es.term_id', $termId)
        // //                 ->where('es.examination_name_id', $examinationNameId)
        // //                 ->where('esp.program_id', $programId)
        // //                 ->exists();
                    
        // //             if ($existing) {
        // //                 $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
        // //                 $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        // //                 $validator->errors()->add('examination_name_id', 
        // //                     "This examination module already exists for term {$termName} and term category {$programName}.");
        // //             }
        // //         }
        // //     }
        // // } elseif (!$hasPrograms && $hasUniversityPrograms) {
        // //     foreach ($request->university_program_ids as $universityProgramId) {
        // //         $existing = DB::table('adm_tran_examination_schedule as es')
        // //             ->join('adm_tran_examination_schedule_university_program as esup', 
        // //                 'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
        // //             ->where('es.client_id', $clientId)
        // //             ->where('es.term_id', $termId)
        // //             ->where('es.examination_name_id', $examinationNameId)
        // //             ->where('esup.university_program_id', $universityProgramId)
        // //             ->exists();
                
        // //         if ($existing) {
        // //             $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
        // //             $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
        // //             $validator->errors()->add('examination_name_id', 
        // //                 "This examination module already exists for term {$termName} and program {$universityProgramName}.");
        // //         }
        // //     }
        // // }
        // });


        $validator->after(function ($validator) use ($request) {
            $clientId = Auth::user()->client_id;
            $termId = $request->term_id;
            $examinationNameId = $request->examination_name_id;
            $hasAcademicStruct = $request->filled('academic_struct_id') && $request->academic_struct_id > 0;
            $hasPrograms = $request->has('program_ids') && is_array($request->program_ids) && !empty(array_filter($request->program_ids));
            $hasUniversityPrograms = $request->has('university_program_ids') && is_array($request->university_program_ids) && !empty($request->university_program_ids);
    
            $hasGlobalSchedule = DB::table('adm_tran_examination_schedule as es')
                ->where('es.client_id', $clientId)
                ->where('es.term_id', $termId)
                ->where('es.examination_name_id', $examinationNameId)
                ->whereNull('es.academic_struct_id')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('adm_tran_examination_schedule_program_or_semester as esp')
                        ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
                })
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('adm_tran_examination_schedule_university_program as esup')
                        ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
                })
                ->exists();
            
            if ($hasGlobalSchedule) {
                $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                $validator->errors()->add('examination_name_id', 
                    "This examination module already exists for term {$termName}. No other schedules can be created for this term and examination module.");
                return;
            }
            
            $hasNonAccountSchedules = DB::table('adm_tran_examination_schedule as es')
                ->where('es.client_id', $clientId)
                ->where('es.term_id', $termId)
                ->where('es.examination_name_id', $examinationNameId)
                ->whereNull('es.academic_struct_id')
                ->where(function ($query) {
                    $query->whereExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('adm_tran_examination_schedule_program_or_semester as esp')
                            ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
                    })
                    ->orWhereExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('adm_tran_examination_schedule_university_program as esup')
                            ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
                    });
                })
                ->exists();
            
                if (!$hasAcademicStruct && !$hasPrograms && !$hasUniversityPrograms) {
                    $anyScheduleExists = DB::table('adm_tran_examination_schedule as es')
                    ->where('es.client_id', $clientId)
                    ->where('es.term_id', $termId)
                    ->where('es.examination_name_id', $examinationNameId)
                    ->exists();
                
                    if ($anyScheduleExists) {
                        $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                        $validator->errors()->add('examination_name_id', 
                            "Cannot create a global schedule because schedules already exist for term {$termName} and this examination module.");
                    }
                    return;
                }
            
                if ($hasAcademicStruct && !$hasPrograms && !$hasUniversityPrograms) {
                    if ($hasNonAccountSchedules) {
                        $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                        $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                        $validator->errors()->add('examination_name_id', 
                            "Cannot create an account-only schedule for account {$accountName} because non-account schedules with programs/university programs already exist for term {$termName} and this examination module.");
                        return;
                    }
                    
                    $existingForSameAccount = DB::table('adm_tran_examination_schedule as es')
                        ->where('es.client_id', $clientId)
                        ->where('es.term_id', $termId)
                        ->where('es.examination_name_id', $examinationNameId)
                        ->where('es.academic_struct_id', $request->academic_struct_id)
                        ->exists();
                    
                    if ($existingForSameAccount) {
                        $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                        $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                        $validator->errors()->add('examination_name_id', 
                            "This examination module already exists for term {$termName} and account {$accountName}.");
                    }
                    return;
                }
            
                $hasAccountOnlySchedule = DB::table('adm_tran_examination_schedule as es')
                    ->where('es.client_id', $clientId)
                    ->where('es.term_id', $termId)
                    ->where('es.examination_name_id', $examinationNameId)
                    ->whereNotNull('es.academic_struct_id')
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('adm_tran_examination_schedule_program_or_semester as esp')
                            ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
                    })
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('adm_tran_examination_schedule_university_program as esup')
                            ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
                    })
                    ->exists();
            
            if (!$hasAcademicStruct && ($hasPrograms || $hasUniversityPrograms)) {
                if ($hasAccountOnlySchedule) {
                    $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                    $validator->errors()->add('examination_name_id', 
                        "Cannot create a non-account schedule because account-only schedules already exist for term {$termName} and this examination module.");
                    return;
                }
    
                if ($hasPrograms && !$hasUniversityPrograms) {
                    foreach ($request->program_ids as $programId) {
                        if ($programId > 0) {
                            $existingProgramOnly = DB::table('adm_tran_examination_schedule as es')
                                ->join('adm_tran_examination_schedule_program_or_semester as esp', 
                                    'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
                                ->where('es.client_id', $clientId)
                                ->where('es.term_id', $termId)
                                ->where('es.examination_name_id', $examinationNameId)
                                ->whereNull('es.academic_struct_id')
                                ->where('esp.program_id', $programId)
                                ->whereNotExists(function ($query) {
                                    $query->select(DB::raw(1))
                                        ->from('adm_tran_examination_schedule_university_program as esup')
                                        ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
                                })
                                ->exists();
                
                            if ($existingProgramOnly) {
                                $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
                                $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                                $validator->errors()->add('examination_name_id', 
                                    "This examination module already exists for term {$termName} and term category {$programName} without any university programs.");
                            }
                    
                            $existingAnyWithProgram = DB::table('adm_tran_examination_schedule as es')
                                ->join('adm_tran_examination_schedule_program_or_semester as esp', 
                                    'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
                                ->where('es.client_id', $clientId)
                                ->where('es.term_id', $termId)
                                ->where('es.examination_name_id', $examinationNameId)
                                ->whereNull('es.academic_struct_id')
                                ->where('esp.program_id', $programId)
                                ->exists();
                            
                            if ($existingAnyWithProgram) {
                                $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
                                $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                                $validator->errors()->add('examination_name_id', 
                                    "This examination module already exists for term {$termName} and term category {$programName}.");
                            }
                        }
                    }
                    return;
                }
    
                elseif (!$hasPrograms && $hasUniversityPrograms) {
                    foreach ($request->university_program_ids as $universityProgramId) {
                        $existingUniversityProgramOnly = DB::table('adm_tran_examination_schedule as es')
                            ->join('adm_tran_examination_schedule_university_program as esup', 
                                'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
                            ->where('es.client_id', $clientId)
                            ->where('es.term_id', $termId)
                            ->where('es.examination_name_id', $examinationNameId)
                            ->whereNull('es.academic_struct_id')
                            ->where('esup.university_program_id', $universityProgramId)
                            ->whereNotExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('adm_tran_examination_schedule_program_or_semester as esp')
                                    ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
                            })
                            ->exists();
                        
                        if ($existingUniversityProgramOnly) {
                            $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
                            $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                            $validator->errors()->add('examination_name_id', 
                                "This examination module already exists for term {$termName} and program {$universityProgramName} without any term categories.");
                        }
                        
                        $existingAnyWithUniversityProgram = DB::table('adm_tran_examination_schedule as es')
                            ->join('adm_tran_examination_schedule_university_program as esup', 
                                'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
                            ->where('es.client_id', $clientId)
                            ->where('es.term_id', $termId)
                            ->where('es.examination_name_id', $examinationNameId)
                            ->whereNull('es.academic_struct_id')
                            ->where('esup.university_program_id', $universityProgramId)
                            ->exists();
                        
                        if ($existingAnyWithUniversityProgram) {
                            $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
                            $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                            $validator->errors()->add('examination_name_id', 
                                "This examination module already exists for term {$termName} and program {$universityProgramName}.");
                        }
                    }
                    return;
                }
    
                elseif ($hasPrograms && $hasUniversityPrograms) {
                    foreach ($request->program_ids as $programId) {
                        if ($programId > 0) {
                            $existingProgramOnly = DB::table('adm_tran_examination_schedule as es')
                                ->join('adm_tran_examination_schedule_program_or_semester as esp', 
                                    'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
                                ->where('es.client_id', $clientId)
                                ->where('es.term_id', $termId)
                                ->where('es.examination_name_id', $examinationNameId)
                                ->whereNull('es.academic_struct_id')
                                ->where('esp.program_id', $programId)
                                ->whereNotExists(function ($query) {
                                    $query->select(DB::raw(1))
                                        ->from('adm_tran_examination_schedule_university_program as esup')
                                        ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
                                })
                                ->exists();
                            
                            if ($existingProgramOnly) {
                                $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
                                $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                                $validator->errors()->add('examination_name_id', 
                                    "Cannot create a schedule with university programs because a schedule already exists for term {$termName} and term category {$programName} without university programs.");
                                return;
                            }
                            
                            foreach ($request->university_program_ids as $universityProgramId) {
                                // Check for exact combination
                                $existingExact = DB::table('adm_tran_examination_schedule as es')
                                    ->join('adm_tran_examination_schedule_program_or_semester as esp', 
                                        'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
                                    ->join('adm_tran_examination_schedule_university_program as esup', 
                                        'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
                                    ->where('es.client_id', $clientId)
                                    ->where('es.term_id', $termId)
                                    ->where('es.examination_name_id', $examinationNameId)
                                    ->whereNull('es.academic_struct_id')
                                    ->where('esp.program_id', $programId)
                                    ->where('esup.university_program_id', $universityProgramId)
                                    ->exists();
                                
                                if ($existingExact) {
                                    $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
                                    $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
                                    $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                                    $validator->errors()->add('examination_name_id', 
                                        "This examination module already exists for term {$termName}, term category {$programName}, and program {$universityProgramName}.");
                                }
                            }
                        }
                    }
                    
                    // Also check for university-program-only schedules
                    foreach ($request->university_program_ids as $universityProgramId) {
                        $existingUniversityProgramOnly = DB::table('adm_tran_examination_schedule as es')
                            ->join('adm_tran_examination_schedule_university_program as esup', 
                                'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
                            ->where('es.client_id', $clientId)
                            ->where('es.term_id', $termId)
                            ->where('es.examination_name_id', $examinationNameId)
                            ->whereNull('es.academic_struct_id')
                            ->where('esup.university_program_id', $universityProgramId)
                            ->whereNotExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('adm_tran_examination_schedule_program_or_semester as esp')
                                    ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
                            })
                            ->exists();
                        
                        if ($existingUniversityProgramOnly) {
                            $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
                            $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                            $validator->errors()->add('examination_name_id', 
                                "Cannot create a schedule with term categories because a schedule already exists for term {$termName} and program {$universityProgramName} without term categories.");
                            return;
                        }
                    }
                }
            }
            
            if ($hasAcademicStruct && ($hasPrograms || $hasUniversityPrograms)) {
                $hasAccountOnlyForSameAccount = DB::table('adm_tran_examination_schedule as es')
                    ->where('es.client_id', $clientId)
                    ->where('es.term_id', $termId)
                    ->where('es.examination_name_id', $examinationNameId)
                    ->where('es.academic_struct_id', $request->academic_struct_id)
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('adm_tran_examination_schedule_program_or_semester as esp')
                            ->whereRaw('esp.examination_schedule_id = es.examination_schedule_id');
                    })
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('adm_tran_examination_schedule_university_program as esup')
                            ->whereRaw('esup.examination_schedule_id = es.examination_schedule_id');
                    })
                    ->exists();
                
                if ($hasAccountOnlyForSameAccount) {
                    $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                    $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                    $validator->errors()->add('examination_name_id', 
                        "Cannot create this schedule because an account-only schedule already exists for term {$termName} and account {$accountName}.");
                    return;
                }
                
                // Check if there are NON-ACCOUNT schedules with programs/university_programs
                if ($hasNonAccountSchedules) {
                    $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                    $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                    $validator->errors()->add('examination_name_id', 
                        "Cannot create an account-specific schedule for account {$accountName} because non-account schedules with programs/university programs already exist for term {$termName} and this examination module.");
                    return;
                }
                
                // Now check for exact combinations with academic_struct_id
                if ($hasPrograms && $hasUniversityPrograms) {
                    foreach ($request->program_ids as $programId) {
                        if ($programId > 0) {
                            foreach ($request->university_program_ids as $universityProgramId) {
                                $existing = DB::table('adm_tran_examination_schedule as es')
                                    ->join('adm_tran_examination_schedule_program_or_semester as esp', 
                                        'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
                                    ->join('adm_tran_examination_schedule_university_program as esup', 
                                        'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
                                    ->where('es.client_id', $clientId)
                                    ->where('es.term_id', $termId)
                                    ->where('es.examination_name_id', $examinationNameId)
                                    ->where('es.academic_struct_id', $request->academic_struct_id)
                                    ->where('esp.program_id', $programId)
                                    ->where('esup.university_program_id', $universityProgramId)
                                    ->exists();
                                
                                if ($existing) {
                                    $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
                                    $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
                                    $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                                    $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                                    $validator->errors()->add('examination_name_id', 
                                        "This examination module already exists for term {$termName}, account {$accountName}, term category {$programName}, and program {$universityProgramName}.");
                                }
                            }
                        }
                    }
                } elseif ($hasPrograms && !$hasUniversityPrograms) {
                    foreach ($request->program_ids as $programId) {
                        if ($programId > 0) {
                            $existing = DB::table('adm_tran_examination_schedule as es')
                                ->join('adm_tran_examination_schedule_program_or_semester as esp', 
                                    'es.examination_schedule_id', '=', 'esp.examination_schedule_id')
                                ->where('es.client_id', $clientId)
                                ->where('es.term_id', $termId)
                                ->where('es.examination_name_id', $examinationNameId)
                                ->where('es.academic_struct_id', $request->academic_struct_id)
                                ->where('esp.program_id', $programId)
                                ->exists();
                            
                            if ($existing) {
                                $programName = DB::table('adm_mst_program')->where('program_id', $programId)->value('name');
                                $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                                $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                                $validator->errors()->add('examination_name_id', 
                                    "This examination module already exists for term {$termName}, account {$accountName}, and term category {$programName}.");
                            }
                        }
                    }
                } elseif (!$hasPrograms && $hasUniversityPrograms) {
                    foreach ($request->university_program_ids as $universityProgramId) {
                        $existing = DB::table('adm_tran_examination_schedule as es')
                            ->join('adm_tran_examination_schedule_university_program as esup', 
                                'es.examination_schedule_id', '=', 'esup.examination_schedule_id')
                            ->where('es.client_id', $clientId)
                            ->where('es.term_id', $termId)
                            ->where('es.examination_name_id', $examinationNameId)
                            ->where('es.academic_struct_id', $request->academic_struct_id)
                            ->where('esup.university_program_id', $universityProgramId)
                            ->exists();
                        
                        if ($existing) {
                            $universityProgramName = DB::table('adm_mst_university_program')->where('university_program_id', $universityProgramId)->value('name');
                            $termName = DB::table('adm_trn_term')->where('term_id', $termId)->value('term_name');
                            $accountName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $request->academic_struct_id)->value('name');
                            $validator->errors()->add('examination_name_id', 
                                "This examination module already exists for term {$termName}, account {$accountName}, and program {$universityProgramName}.");
                        }
                    }
                }
            }
        });
      
        if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $academic_group_id = NULL;
          $academic_struct_id = NULL;
          if($request->academic_struct_id)
          {
            $academic_struct = AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first();
            $academic_group_id = $academic_struct->academic_group_id;
            $academic_struct_id = $request->academic_struct_id;
          }
          else
          {
             $academic_struct_id = NULL; 
          }
          $input = [
            'examination_name_id' => $request->examination_name_id,
            'is_graded_exam' => $request->is_graded,
            'result_nature' => $request->result_nature,
            'schedule_title' => $request->schedule_title,
            'start_date' => Carbon::createFromFormat('d-m-Y',$request->start_date)->format('Y-m-d'),
            'end_date' => Carbon::createFromFormat('d-m-Y',$request->end_date)->format('Y-m-d'),
            'application_end_date' => Carbon::createFromFormat('d-m-Y',$request->application_end_date)->format('Y-m-d'),
            'is_rejected_application_completion_allow' => $request->has('is_rejected_application_completion_allow')
                ? $request->is_rejected_application_completion_allow
                : 'n',
            'term_id' => $request->term_id,
            // 'degree_type_id' => (($request->degree_type_id) ? $request->degree_type_id : NULL),
            'schedule_dec' => (($request->schedule_dec) ? $request->schedule_dec : NULL),
            'publish_date' => (($request->publish_date) ? Carbon::createFromFormat('d-m-Y',$request->publish_date)->format('Y-m-d') : NULL),
            'is_modified_schedule' => $request->has('is_modified_schedule')
                ? $request->is_modified_schedule
                : 'n',
            'modified_schedule_id' => ((isset($request->modified_schedule_id) && $request->is_modified_schedule == 'y') ? $request->modified_schedule_id : NULL),
            'academic_group_id' => $academic_group_id,
            'academic_struct_id' => $academic_struct_id,
            'examination_configuration_id' => $request->examination_configuration_id,
            'final_role_of_paper_checker' => $request->final_role_of_paper_checker,
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id
          ];
          $ExamScheduleId = ExamScheduleModel::insertGetId($input);

          // if ($request->has('award_ids')) {
          //   foreach ($request->award_ids as $award_id) {
          //       ExamScheduleAwardModel::create([
          //           'examination_schedule_id' => $ExamScheduleId,
          //           'award_id' => $award_id,  
          //           'client_id' => Auth::user()->client_id,
          //           'is_active' => 'y',
          //           'created_by' => Auth::user()->id
          //       ]);
          //   }
          // }


          if ($request->has('program_ids')) {
            foreach ($request->program_ids as $program_id) {
              if($program_id > 0)
              {
              ExamScheduleProgramModel::create([
                    'examination_schedule_id' => $ExamScheduleId,
                    'program_id' => $program_id,  
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 'y',
                    'created_by' => Auth::user()->id
                ]);
              }
            }
          }

          if ($request->has('university_program_ids')) {
            foreach ($request->university_program_ids as $university_program_id) {
                ExamScheduleUniversityProgramModel::create([
                    'examination_schedule_id' => $ExamScheduleId,
                    'university_program_id' => $university_program_id,  
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 'y',
                    'created_by' => Auth::user()->id
                ]);
            }
          }

          $createExamSheduleDetails = DB::select('call createExamSheduleDetails('.$ExamScheduleId.')');

          // $createExamSheduleDetails = DB::select('call sheduleStudentIntrigration('.$ExamScheduleId.')');

          // $createExamSheduleDetails = DB::select('call AutoApplicationScheduleExam('.$ExamScheduleId.')');

          $examScheduleDetails = ExamScheduleDetailsModel::where('examination_schedule_id', $ExamScheduleId)
          ->pluck('examination_schedule_details_id');

          foreach ($examScheduleDetails as $exam_schedule_details_id) {
              $exam_schedule_slot_data = [
                  'examination_schedule_details_id' => $exam_schedule_details_id,
                  'is_active' => 'y',
                  'client_id' => Auth::user()->client_id,
                  'created_by' => Auth::id()
              ];

              //$ExamScheduleSlotId = ExamScheduleSlotModel::insertGetId($exam_schedule_slot_data);
          }
          ActivityLog::create_activity_log('create', 'Exam Schedule Details', $ExamScheduleId);

          if($request->file('schedule_pdf')) {
            $file = $request->file('schedule_pdf');
            // File extension
           // $extension = $file->getClientOriginalExtension();

            $filename = ImageHelper::file_upload($file,'exam_schedules');

            //Update DB Data
            $update_data = array(
              'schedule_pdf' => $filename,
              'updated_by' => Auth::user()->id
            );
            //Update Query
            ExamScheduleModel::where('examination_schedule_id',$ExamScheduleId)->update($update_data);
          }

          ActivityLog::create_activity_log('create', 'Exam Schedule', $ExamScheduleId);
          DB::commit();
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Schedule')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$request->schedule_title]));
          return redirect()->route('exam_schedule.details',$ExamScheduleId);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Schedule');
      //$this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['terms'] = Terms::getClientTerms();
      $this->data['schedules'] = ExamScheduleModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    //   $this->data['schedule_names'] = ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['award_list'] = AwardModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['programs'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_program_list'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      // dd($parentChildAccount);
      // dd($this->data['university_program_list']);
      // dd(Auth::user()->client_id);
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
      return view(view_admin.'.exam_schedule.create',$this->data);
    }
  }

  /**
   * Schedule Details
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

    public function details(Request $request, $sid)
    {

      if ($request->isMethod('post')) {
          // Handle POST request logic here
        } else {
          $this->data['title'] = __('adminstaticword.Schedule') . ' ' . __('adminstaticword.Detail');
          $this->data['exam_schedule'] = ExamScheduleModel::join('adm_mst_examination_name as exam_name', 'exam_name.examination_name_id', 'adm_tran_examination_schedule.examination_name_id')
              ->join('adm_trn_term as term', function ($join) {
                  $join->on('term.term_id', '=', 'adm_tran_examination_schedule.term_id')
                      ->where('term.is_active', 'y');
              })
              ->leftJoin('adm_mst_degree_type as dt', 'dt.degree_type_id', 'adm_tran_examination_schedule.degree_type_id')
              ->where('adm_tran_examination_schedule.client_id', Auth::User()->client_id)
              ->where('adm_tran_examination_schedule.examination_schedule_id', $sid)
              ->select('adm_tran_examination_schedule.*', 'exam_name.name as examination_name', 'term.term_name', 'dt.name as degree')
              ->first();

              if (empty($this->data['exam_schedule'])) {
                return redirect()->back()->withErrors(__('No exam schedule found for the provided ID.'));
              }
                                   


      /* ==== Satyajit ==== */

    $schedule_details_result = ExamScheduleModel::getSheduleDetailsList($sid);

    $schedule_details_hierarchy = ExamScheduleModel::getScheduleDetailsHierarchy($schedule_details_result);


    $final_result = array();

    foreach($schedule_details_result as $key=>$value)
    {
      //dd($value);
      $final_result[$value->dept_name][$value->program_name][$value->semester][]=$value;
    }




    
      $this->data['final_result']=$final_result;

      $this->data['final_hresult']=$schedule_details_hierarchy;

      $this->data['schedule_id'] = $sid;


      return view(view_admin.'.exam_schedule.details',$this->data);
     }
   
    }

    public function delete(Request $request, $examination_schedule_id)
    {
        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $hasPresentStudent = DB::table('adm_tran_examination_schedule as es')
                    ->join('adm_tran_examination_schedule_details as esd', 'esd.examination_schedule_id', 'es.examination_schedule_id')
                    ->join('adm_tran_assign_exam_student as aes', 'aes.examination_schedule_details_id', '=', 'esd.examination_schedule_details_id')
                    ->where('es.examination_schedule_id', $examination_schedule_id)
                    ->where('es.client_id', Auth::user()->client_id)
                    ->where('aes.attendence_status', 'p')
                    ->exists();

                if ($hasPresentStudent) {
                    DB::rollback();
                    return response()->json([
                        'status' => false,
                        'message' => 'Cannot delete this schedule because students already attended the examination.'
                    ]);
                }

                $schedule = ExamScheduleModel::findOrFail($examination_schedule_id);
                $old_data = $schedule;

                $schedule->delete();
                ActivityLog::create_activity_log('delete', 'Exam Schedule', $examination_schedule_id);
                DB::commit();

                return response()->json([
                    'status' => true,
                    'success' => trans('flash.Deleted', ['module' => 'Exam Schedule']),
                    'redirect_url' => route('exam_schedule'),
                    'success_details' => trans('flash.DeletedSuccessfully', ['title' => $old_data->schedule_title])
                ]);
            } catch (\Throwable $e) {
                // dd($e);
                DB::rollback();
                return response()->json(['success' => false, 'message' => 'Error occurred while deleting.']);
            }

            $course_id = $request->input('course_id') ?? optional($this->data['exam_schedule'])->course_id;
            $schedule_details_result = ExamScheduleModel::getSheduleDetailsList($sid, $course_id);

            $final_result = [];
            foreach ($schedule_details_result as $value) {
                $final_result[$value->dept_name][$value->program_name][$value->semester][] = $value;
            }

            $this->data['final_result'] = $final_result;
            $this->data['schedule_id'] = $sid;
            $this->data['course_id'] = $course_id; // Ensure this is passed

            return view(view_admin . '.exam_schedule.index', $this->data);
        }
    }

    public function finaliseStudent(Request $request, $examination_schedule_id)
    {
        try {
            DB::beginTransaction();

            DB::statement("call sheduleStudentIntrigration(?)", [$examination_schedule_id]);

            $schedule = ExamScheduleModel::find($examination_schedule_id);
            if ($schedule) {
                $schedule->is_enrollment_finalise = 'y';
                $schedule->save();
            }

            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> 'Student successfully freezed for exam enrollment']);

        //   return redirect()->back()->with('success', 'Student successfully freezed for exam enrollment');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Finalisation failed.');
        }
    }

    public function readyForResultProcess(Request $request, $examination_schedule_id)
    {
        try {
            DB::beginTransaction();

            $schedule = ExamScheduleModel::find($examination_schedule_id);
            
            if (!$schedule) {
                return \Response::json(['status' => 'false', 'error' => 'Examination schedule not found'], 404);
            }

            $updatedCount = ExamScheduleReviewModel::where('examination_schedule_id', $examination_schedule_id)
                ->update(['ready_for_result_process' => 'y']);

            DB::commit();
            
            return \Response::json([
                'status' => 'true', 
                'success' => 'Successfully marked as ready for result process',
                'reviews_updated' => $updatedCount,
                'message' => $updatedCount . ' review(s) updated for schedule ID: ' . $examination_schedule_id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return \Response::json(['status' => 'false', 'error' => 'Finalisation failed: ' . $e->getMessage()], 500);
        }
    }

    public function review_result_finalize(Request $request, $examination_schedule_id)
    {
        try {
            DB::beginTransaction();

            $schedule = ExamScheduleModel::find($examination_schedule_id);
            
            if (!$schedule) {
                return \Response::json(['status' => 'false', 'error' => 'Examination schedule not found'], 404);
            }

            $updatedCount = ExamScheduleReviewModel::where('examination_schedule_id', $examination_schedule_id)->update(['result_process_status' => 'f']);
            
            DB::statement("call ReviewFoilGenerate(?)", [$examination_schedule_id]);

            DB::commit();
            
            return \Response::json([
                'status' => 'true', 
                'success' => 'Successfully finalize review result process',
                'reviews_updated' => $updatedCount,
                'message' => $updatedCount . ' review(s) updated for schedule ID: ' . $examination_schedule_id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return \Response::json(['status' => 'false', 'error' => 'Finalisation failed: ' . $e->getMessage()], 500);
        }
    }

//   public function student_enrollment_regular(Request $request)
//   {

//     $client_id = Auth::user()->client_id;
//     $user_id = Auth::user()->id;
//     $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

//     $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
//         ->where('is_active', 'y')
//         ->orderBy('ordering_key', 'DESC')
//         ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

//     $this->data['term_id'] = $request->input('term_id');
//     $this->data['examination_schedule_id'] = $request->input('examination_schedule_id');
//     $this->data['university_program_id'] = $request->input('university_program_id');
//     $this->data['program_id'] = $request->input('program_id');

          
//           if ($request->ajax()) {

//             $term_id = $request->input('term_id');
//             $examination_schedule_id = $request->input('examination_schedule_id');
//             $university_program_id = $request->input('university_program_id');
//             $program_id = $request->input('program_id');

//             $data = DB::table('adm_tran_course_student as cs')
//                 ->join('courses as c', 'c.id', '=', 'cs.course_id')
//                 ->join('users as u', 'u.id', '=', 'cs.user_id')
//                 ->join('adm_tran_program_student as ps', function($join) {
//                     $join->on('ps.user_id', '=', 'cs.user_id')
//                          ->on('ps.term_id', '=', 'cs.term_id')
//                          ->where('ps.is_active', '=', 'y')
//                          ->where('ps.is_delete', '=', 'n');
//                 })
//                 ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
//                 ->join('adm_mst_university_program_course as upc', function($join) {
//                     $join->on('upc.university_program_id', '=', 'up.university_program_id')
//                          ->on('upc.mst_courses_id', '=', 'c.mst_courses_id');
//                 })
//                 ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
//                 ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
//                 ->leftJoin('adm_tran_examination_schedule_application as app', function($join) use ($examination_schedule_id) {
//                     $join->on('app.student_id', '=', 'u.id')
//                          ->where('app.examination_schedule_id', '=', $examination_schedule_id);
//                 })
//                 ->where('esd.examination_schedule_id', $examination_schedule_id)
//                 ->where('es.term_id', $term_id)
//                 ->where('ps.program_id', $program_id)
//                 ->where('ps.university_program_id', $university_program_id)
//                 ->select(
//                     'u.id',
//                     'ps.program_student_id',
//                     'u.full_name',
//                     'u.identification_number as student_id',
//                     'u.email',
//                     'u.mobile as phone',
//                     'u.user_img',
//                     DB::raw("GROUP_CONCAT(CONCAT(c.title, ':', c.course_code) SEPARATOR ';') as courses"),
//                     DB::raw("CASE WHEN app.examination_schedule_application_id IS NULL THEN 'Not Applied' ELSE 'Already Applied' END as status")

//                 )
//                 ->groupBy('u.id', 'ps.program_student_id', 'u.full_name', 'u.identification_number', 'u.email');

//                 if ($request->filled('status')) {
//                     if ($request->status == 'Not Applied') {
//                         $data->whereNull('app.examination_schedule_application_id');
//                     } elseif ($request->status == 'Already Applied') {
//                         $data->whereNotNull('app.examination_schedule_application_id');
//                     }
//                 }

//                 if($request->filled('student_id')){
//                     $student_id = $request->input('student_id');
//                     $data = $data->where('u.identification_number', $student_id);
//                 }
        

//             return DataTables::of($data)
//               ->addIndexColumn()
              
//               ->rawColumns([])
//               ->make(true);

//             }


          
        
                 

//       $this->data['title'] = 'Allow Student for Exam Enrollment';
//       $this->data['terms'] = Terms::getClientTerms();    

        
//       return view(view_admin . '.exam_schedule.student_enrollment_regular', $this->data);
       
//   }

    public function student_enrollment_regular(Request $request, $examination_schedule_id)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        // $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        // $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
        //     ->where('is_active', 'y')
        //     ->orderBy('ordering_key', 'DESC')
        //     ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;
        $schedule = ExamScheduleModel::find($examination_schedule_id);
        $term_id = $schedule->term_id;
        //$academic_struct_id = $schedule->academic_struct_id;
        if($schedule->academic_struct_id) {
            $academic_struct_id = $schedule->academic_struct_id;
        } else {
            $academic_struct_id = Auth::User()->last_login_auth_struct;
        }
        $student_academic_structure_method = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first(); //as instructed by amit shee

        if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') //as instructed by Satyajit jana then Amit Shee
        {
        $parentChildAccount = CommonModel::childAccountStructure($academic_struct_id);
        }
        else
        {
        $parentChildAccount = CommonModel::parentChildAccountStructure($academic_struct_id);
        }

        $this->data['schedule'] = $schedule;
        $this->data['term_id'] = $term_id;
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['program_id'] = $request->input('program_id');
        $this->data['status'] = $request->input('status');
 
        if ($request->ajax()) {
            //$term_id = $request->input('term_id');
            // $examination_schedule_id = $request->input('examination_schedule_id');
            $university_program_id = $request->input('university_program_id');
            $program_id = $request->input('program_id');
            $status = $request->input('status');

            $data = DB::table('adm_tran_course_student as cs')
                ->join('courses as c', 'c.id', '=', 'cs.course_id')
                ->join('users as u', 'u.id', '=', 'cs.user_id')
                ->join('adm_tran_program_student as ps', function($join) {
                    $join->on('ps.user_id', '=', 'cs.user_id')
                         ->on('ps.term_id', '=', 'cs.term_id')
                         ->where('ps.is_active', '=', 'y')
                         ->where('ps.is_delete', '=', 'n');
                })
                ->join('model_has_roles as mhr','mhr.model_id','u.id')
                      
                ->join('roles as r',function($join){
                    $join->on('r.id','mhr.role_id')
                    ->where('student_specific','y');
                })

                ->join('adm_trn_academic_structure_user_role as asur',function($join){
                    $join->on('asur.user_id','u.id')
                    ->on('r.id','asur.role_id');
                })
                ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
                ->join('adm_mst_university_program_course as upc', function($join) {
                    $join->on('upc.university_program_id', '=', 'up.university_program_id')
                         ->on('upc.mst_courses_id', '=', 'c.mst_courses_id');
                })
                ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->leftJoin('adm_tran_examination_schedule_application as app', function($join) use ($examination_schedule_id, $program_id) {
                    $join->on('app.student_id', '=', 'u.id')
                         ->where('app.examination_schedule_id', '=', $examination_schedule_id)
                         ->where('app.program_id', '=', $program_id);
                })
                ->where('esd.examination_schedule_id', $examination_schedule_id)
                ->where('es.term_id', $term_id)
                ->where('ps.program_id', $program_id)
                ->where('ps.university_program_id', $university_program_id)
                ->where('u.client_id', Auth::user()->client_id);
                if(!empty($parentChildAccount))
                {
                    if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') //as instructed by Satyajit jana then Amit Shee
                    {
                        $data = $data->whereIn('asur.academic_struct_id',$parentChildAccount);
                    }
                    else
                    {
                        $data = $data->whereIn('up.academic_struct_id',$parentChildAccount);
                    }
                }
                $data->select(
                    'u.id',
                    'ps.program_student_id',
                    'u.full_name',
                    'u.identification_number as student_id',
                    'u.email',
                    'u.mobile as phone',
                    'u.user_img',
                    DB::raw("GROUP_CONCAT(CONCAT(c.title, ':', c.course_code) SEPARATOR ';') as courses"),
                    DB::raw("CASE WHEN app.examination_schedule_application_id IS NULL THEN 'Not Applied' ELSE 'Already Applied' END as status")

                )
                ->groupBy('u.id', 'ps.program_student_id', 'u.identification_number', 'u.email');

                if ($status == 'Not Applied') {
                    $data->whereNull('app.examination_schedule_application_id');
                } elseif ($status == 'Already Applied') {
                    $data->whereNotNull('app.examination_schedule_application_id')
                        ->where('app.application_status', '!=', 'c');
                }

            if($request->filled('student_id')){
                $data->where('u.identification_number', $request->input('student_id'));
            }

            return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
        }



          
        
                 

      $this->data['title'] = 'Allow Student for Exam Enrollment';
      $this->data['terms'] = Terms::getClientTerms();    

        
      return view(view_admin . '.exam_schedule.student_enrollment_regular', $this->data);
       
    }

    public function enrollment_submit(Request $request)
    {
        $action = $request->input('action_type'); // submit or remove
        $studentIds = $request->input('program_student_ids', []);
        $examination_schedule_id = $request->input('examination_schedule_id');


        if (empty($studentIds)) {
            return response()->json(['success' => false, 'message' => 'No students selected.']);
        }

        if ($action === 'submit') {
            if(!empty($studentIds) && $examination_schedule_id)
            {
                ExaminationScheduleApplication::approveForExamApplication($studentIds, $examination_schedule_id);
                $message = 'Allowed Selected Students for Exam Enrollment Successfully';
            }

        } elseif ($action === 'remove') {
            ExaminationScheduleApplication::removeFromExamApplication($studentIds, $examination_schedule_id);
            $message = 'Exam application removed for the selected students';
        }

        //dd( $examination_schedule_id, $studentIds);

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }


//   public function student_enrollment_backlog(Request $request)
//   {
//     $client_id = Auth::user()->client_id;
//     $user_id = Auth::user()->id;
//     $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

//     $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
//         ->where('is_active', 'y')
//         ->orderBy('ordering_key', 'DESC')
//         ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

//     $this->data['term_id'] = $request->input('term_id');
//     $this->data['examination_schedule_id'] = $request->input('examination_schedule_id');
//     $this->data['university_program_id'] = $request->input('university_program_id');
//     $this->data['program_id'] = $request->input('program_id');

//     try {
//       if($request->filled('term_id') && $request->filled('examination_schedule_id') && 
//       $request->filled('university_program_id')) {                
//           $term_id = $request->input('term_id');
//           $examination_schedule_id = $request->input('examination_schedule_id');
//           $university_program_id = $request->input('university_program_id');
//           $program_id = $request->input('program_id');
          
//           if ($request->ajax()) {
//             $data = DB::table('adm_tran_course_student as cs')
//                 ->join('courses as c', 'c.id', '=', 'cs.course_id')
//                 ->join('users as u', 'u.id', '=', 'cs.user_id')
//                 ->join('adm_tran_program_student as ps', function($join) {
//                     $join->on('ps.user_id', '=', 'cs.user_id')
//                         ->on('ps.term_id', '=', 'cs.term_id')
//                         ->where('ps.is_active', '=', 'n')   // inactive students
//                         ->where('ps.is_delete', '=', 'n');
//                 })
//                 ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
//                 ->join('adm_mst_university_program_course as upc', function($join) {
//                     $join->on('upc.university_program_id', '=', 'up.university_program_id')
//                         ->on('upc.mst_courses_id', '=', 'c.mst_courses_id');
//                 })
//                 ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
//                 ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
//                 ->join('adm_tran_course_student_grade as csg', function($join) {
//                     $join->on('csg.mst_course_id', '=', 'esd.mst_courses_id')
//                         ->where(function($q) {
//                             $q->where('csg.name', '=', 'F')
//                             ->orWhere('csg.is_cencle_result', '=', 'y');
//                         });
//                 })
//                 ->leftJoin('adm_tran_examination_schedule_application as app', function($join) use ($examination_schedule_id) {
//                     $join->on('app.student_id', '=', 'u.id')
//                          ->where('app.examination_schedule_id', '=', $examination_schedule_id);
//                 })
//                 ->where('esd.examination_schedule_id', $examination_schedule_id)
//                 ->where('es.term_id', $term_id)
//                 ->where('ps.program_id', $program_id)
//                 ->where('ps.university_program_id', $university_program_id)
//                 ->select(
//                     'u.id',
//                     'ps.program_student_id',
//                     'u.full_name',
//                     'u.email',
//                     'u.identification_number as student_id',
//                     'u.mobile as phone',
//                     'u.user_img',
//                     DB::raw("GROUP_CONCAT(CONCAT(c.title, ':', c.course_code) SEPARATOR ';') as courses")
//                 )
//                 ->groupBy('u.id', 'ps.program_student_id', 'u.full_name', 'u.email')
//                 ->get();

//                 if ($request->filled('status')) {
//                     if ($request->status == 'Not Applied') {
//                         $data->whereNull('app.examination_schedule_application_id');
//                     } elseif ($request->status == 'Already Applied') {
//                         $data->whereNotNull('app.examination_schedule_application_id');
//                     }
//                 }
                
//                 if($request->filled('student_id')){
//                     $student_id = $request->input('student_id');
//                     $data = $data->where('u.identification_number', $student_id);
//                 }

        
//             return DataTables::of($data)
//                 ->addIndexColumn()
//                 ->addColumn('checkbox', fn($row) => $row->program_student_id)
//                 ->addColumn('name', fn($row) => $row->full_name)
//                 ->addColumn('student_id', fn($row) => $row->student_id)
//                 ->addColumn('email', fn($row) => $row->email)
//                 ->addColumn('phone', fn($row) => $row->phone)
//                 ->addColumn('courses', fn($row) => $row->courses)
//                 ->rawColumns(['checkbox', 'name'])
//                 ->make(true);
//         }
        
//       }            

//       $this->data['title'] = 'Allow Student for Regular Exam Enrollment';
//       $this->data['terms'] = Terms::getClientTerms();

//       return view(view_admin . '.exam_schedule.student_enrollment_backlog', $this->data);     
//     } catch (Exception $e) {
        
//         if ($request->ajax()) {
//             return response()->json(['error' => 'An error occurred while processing your request.'], 500);
//         }
        
//         return view(view_admin . '.exam_schedule.student_enrollment_backlog', $this->data);
//     }    
//   }

    public function student_enrollment_backlog(Request $request, $examination_schedule_id)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

        $schedule = ExamScheduleModel::find($examination_schedule_id);
        $term_id = $schedule->term_id;
        $this->data['schedule'] = $schedule;
        $this->data['term_id'] = $term_id;        
        $this->data['examination_schedule_id'] = $examination_schedule_id;
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['program_id'] = $request->input('program_id');
        $this->data['status'] = $request->input('status');

        if ($request->ajax()) {
            // $term_id = $request->input('term_id');
            // $examination_schedule_id = $request->input('examination_schedule_id');
            $university_program_id = $request->input('university_program_id');
            $program_id = $request->input('program_id');
            $status = $request->input('status');
            
            $data = DB::table('adm_tran_course_student as cs')
                ->join('courses as c', 'c.id', '=', 'cs.course_id')
                ->join('users as u', 'u.id', '=', 'cs.user_id')
                ->join('adm_tran_program_student as ps', function($join) {
                    $join->on('ps.user_id', '=', 'cs.user_id')
                        ->on('ps.term_id', '=', 'cs.term_id')
                        ->where('ps.is_active', '=', 'n')   // inactive students
                        ->where('ps.is_delete', '=', 'n');
                })
                ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
                ->join('adm_mst_university_program_course as upc', function($join) {
                    $join->on('upc.university_program_id', '=', 'up.university_program_id')
                        ->on('upc.mst_courses_id', '=', 'c.mst_courses_id');
                })
                ->join('adm_tran_examination_schedule_details as esd', 'esd.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_tran_examination_schedule as es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
                ->join('adm_tran_course_student_grade as csg', function($join) {
                    $join->on('csg.mst_course_id', '=', 'esd.mst_courses_id')
                        ->where(function($q) {
                            $q->where('csg.name', '=', 'F')
                            ->orWhere('csg.is_cencle_result', '=', 'y');
                        });
                })
                ->leftJoin('adm_tran_examination_schedule_application as app', function($join) use ($examination_schedule_id) {
                    $join->on('app.student_id', '=', 'u.id')
                        ->where('app.examination_schedule_id', '=', $examination_schedule_id);
                })
                ->where('esd.examination_schedule_id', $examination_schedule_id)
                ->where('es.term_id', $term_id)
                ->where('ps.program_id', $program_id)
                ->where('ps.university_program_id', $university_program_id)
                ->select(
                    'u.id',
                    'ps.program_student_id',
                    'u.full_name',
                    'u.email',
                    'u.identification_number as student_id',
                    'u.mobile as phone',
                    'u.user_img',
                    DB::raw("GROUP_CONCAT(CONCAT(c.title, ':', c.course_code) SEPARATOR ';') as courses"),
                    DB::raw("CASE WHEN app.examination_schedule_application_id IS NULL THEN 'Not Applied' ELSE 'Already Applied' END as status")
                )
                ->groupBy('u.id', 'ps.program_student_id', 'u.full_name', 'u.identification_number', 'u.email');

                if ($status == 'Not Applied') {
                    $data->whereNull('app.examination_schedule_application_id');
                } elseif ($status == 'Already Applied') {
                    $data->whereNotNull('app.examination_schedule_application_id')
                        ->where('app.application_status', '!=', 'c');
                }

                if($request->filled('student_id')){
                    $data->where('u.identification_number', $request->input('student_id'));
                }

        
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            
        }            

        $this->data['title'] = 'Allow Student for Regular Exam Enrollment';
        $this->data['terms'] = Terms::getClientTerms();

        return view(view_admin . '.exam_schedule.student_enrollment_backlog', $this->data);     
        
    }    

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = ProgramModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Program', $request->id);
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Semester'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function deleteCourseFromSchedule(Request $request)
  {
      // $request->validate([
      //     'schedule_id' => 'required',
      //     'course_id' => 'required',
      // ]);
  
      try {
          $scheduleId = $request->schedule_id;
          $courseId = $request->course_id;
  
          DB::beginTransaction();
  
          $deleted = ExamScheduleDetailsModel::where('examination_schedule_id', $scheduleId)
                       ->where('mst_courses_id', $courseId)
                       ->delete();
  
          if (!$deleted) {
              throw new \Exception('Course not found');
          }
  
          DB::commit();
  
          return response()->json([
              'success' => trans('flash.Deleted', ['module' => __('Course')]), 
              'success_details' => trans('flash.DeletedSuccessfully', ['title' => 'Course'])
          ]);
  
      } catch (\Exception $e) {
          DB::rollBack();
  
          return response()->json([
              'success' => false, 
              'message' => 'Error deleting course: ' . $e->getMessage()
          ], 400);
      }
  }
  public function createScheduleCourse(Request $request)
  {
      if ($request->isMethod('post')) {
        
          try {
             
              $validated = $request->validate([
                  'schedule_id' => 'required',
                  'university_program_id' => 'required',
                  'program_id' => 'required',
                  'course_id' => 'required'
              ]);
              // dd('Validated data:', $validated);
              $existingSchedule = ExamScheduleDetailsModel::where([
                'examination_schedule_id' => $request->schedule_id,
                'mst_courses_id' => $request->course_id
              ])->first();
              // dd($existingSchedule);

              if ($existingSchedule) {
                  return redirect()->back()->with('error', 'This course is already scheduled.');
                  
              }

            
              $exam_schedule_details_data = [
                  'examination_schedule_id' => $request->schedule_id,
                  'mst_courses_id' => $request->course_id,
                  'shedule_nature_id' => 1, 
                  'is_modified_schedule_details' => 'n',
                  'created_by' => Auth::id(),
                  'client_id' => Auth::user()->client_id
              ];

              $ExamScheduleDetailsId = ExamScheduleDetailsModel::insertGetId($exam_schedule_details_data);

              return redirect()->back()->with('success', 'Schedule course created successfully.');
          } catch (\Exception $e) {
              dd([
                  'error_occurred' => true,
                  'error_message' => $e->getMessage(),
                  'error_code' => $e->getCode(),
                  'error_trace' => $e->getTrace()
              ]);
              return redirect()->back()->with('error', 'An error occurred while creating the schedule course: ' . $e->getMessage());
          }
      }
  
        
  
      try {
          
          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
          $universityPrograms = UniversityProgramModel::getClientProgram($parentChildAccount);
          $programs = ProgramModel::getClientProgram();
          $courses = Course::getClientCourse();
  
         
          $schedule_id = $request->input('schedule_id');
  
         
          $formHtml = view(view_admin . '.exam_schedule.create_schedule_course', [
              'universityPrograms' => $universityPrograms,
              'programs' => $programs,
              'courses' => $courses,
              'schedule_id' => $schedule_id 
          ])->render();
  
          return \Response::json([
              'html' => $formHtml,
              'action' => route('exam_schedule.create_schedule_course')
          ]);
      } catch (\Exception $e) {
          return \Response::json(['error' => $e->getMessage()], 500);
      }
  }
  
    public function getExamModules(Request $request)
    {
        if ($request->is_graded === 'y') {
            return MarkingScheme::from('adm_tran_gc_marking_scheme as gms')
                ->join('adm_mst_examination_name as en', 'en.examination_name_id', 'gms.examination_name_id')
                ->join('adm_mst_gc_marking_scheme_header as gh', 'gh.gc_marking_scheme_header_id', 'gms.gc_marking_scheme_header_id')
                ->join('adm_gc_marking_scheme_mst_course as gmc', 'gmc.gc_marking_scheme_header_id', 'gh.gc_marking_scheme_header_id')
                ->where('gms.client_id', Auth::user()->client_id)
                ->where('gmc.client_id', Auth::user()->client_id)
                ->where('en.is_active', 'y')
                ->where('gh.is_active', 'y')
                ->where('gmc.is_active', 'y')
                ->select('en.examination_name_id', 'en.name')
                ->distinct()
                ->get();
        }

        return ExaminationNameModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    }
}