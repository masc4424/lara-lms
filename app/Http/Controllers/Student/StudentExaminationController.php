<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
// use Carbon;
use Session;
use DB;
use Auth;
use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseStructureContentSessionModel;
use App\QuestionPaperQuestionModel;
use App\ExaminationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\ExaminationResultModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationQuestionModel;
Use App\StudentExaminationOptionModel;
Use App\StudentExaminationMatchingOptionModel;
use DataTables;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\Models\ExamLessonPlan;

use App\Helpers\ImageHelper;

use App\Terms;

use App\StudentExaminationFinalModel;
use App\User;
use App\Models\ActivityLog;
use App\OMPExaminationModel;
use App\OMPDetailsModel;
use Carbon\Carbon;

////// AMIT SHEE ====
class StudentExaminationController extends Controller
{
    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    // public function index(Request $request)
    // {
    //     $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
    //     $exams = DB::table('adm_tran_examination as e')
    //     ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
    //     ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
    //     ->join('users as u','aes.student_id','u.id')
    //     //->where('ed.course_id', $id)
    //     ->where('e.client_id', Auth::User()->client_id)
    //     ->where('e.is_active', 'y');
    //     if(Auth::User()->user_type == 's')
    //     {
    //         $exams =  $exams->where('aes.student_id', $userId);
    //     } 
    //     $data['exams'] =  $exams->pluck('e.name','e.examination_id','aes.assign_exam_student_id')->all();
    //     // if(Auth::user()->role != '2') {
    //     //     return redirect()->route('exam_setup');
    //     // }
        
    //     // return view(view_student.'.examination.index', compact('current_datetime','student_exams'));
    //     //dd($data['exams']);

    //     if ($request->ajax()) 
    //     {            
    //         $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
    //         $current_datetime = strtotime(date('Y-m-d H:i:s')); $search_param = array();
    //         if(isset($request->examination_id) && !empty($request->examination_id)) {
    //             $search_param['examination_id'] = $request->examination_id;
    //         } 
    //         if(isset($request->exam_type) && !empty($request->exam_type)) {
    //             $search_param['exam_type'] = $request->exam_type;
    //         } 
    //         if(isset($request->exam_status) && !empty($request->exam_status)) {
    //             $search_param['exam_status'] = $request->exam_status;
    //         }
    //         if(isset($request->university_program_id) && !empty($request->university_program_id)) {
    //             $search_param['university_program_id'] = $request->university_program_id;
    //         }
    //         if(isset($request->program_id) && !empty($request->program_id)) {
    //             $search_param['program_id'] = $request->program_id;
    //         }
    //         if(isset($request->course_id) && !empty($request->course_id)) {
    //             $search_param['course_id'] = $request->course_id;
    //         }      
    //         $student_exams = StudentExaminationModel::get_student_examination($student_id,$search_param,'e');
            
    //         // dd($student_exams);

    //         return DataTables::of($student_exams)
    //             ->addIndexColumn()

    //             ->addColumn('exam_type', function($row){
    //                 $exam_type = 'N/A';
    //                 if($row->exam_type == 'e'){
    //                     $exam_type = 'Examination';
    //                 } else if($row->exam_type == 'q'){
    //                     $exam_type = 'Quiz';
    //                 } else if($row->exam_type == 'a'){
    //                     $exam_type = 'Assignment';
    //                 }
                    

    //                 return $exam_type;
    //             })
    //             ->addColumn('schedule', function($row){
    //                 if (empty($row->start_time) || empty($row->end_at)) {
    //                     return '<span style="font-size: 13px;">Not Scheduled Yet</span>';
    //                 }
    //                 $schedule = '<span style="font-size: 13px;">'.date('d M Y h:iA', strtotime($row->start_time)) ."<br>". date('d M Y h:iA', strtotime($row->end_at)).'</span>';                    

    //                 return $schedule;
    //             })
    //             // ->addColumn('duration', function($row){               
    //             //     $duration = number_format($row->duration).' Min';
    //             //     return $duration;
    //             // })
    //             ->addColumn('duration', function($row){               
    //                 $minutes = (int) $row->duration;
                
    //                 if ($minutes >= 60) {
    //                     $hours = floor($minutes / 60);
    //                     $remainingMinutes = $minutes % 60;
    //                     $duration = $hours . ' hr';
    //                     if ($remainingMinutes > 0) {
    //                         $duration .= ' ' . $remainingMinutes . ' min';
    //                     }
    //                 } else {
    //                     $duration = $minutes . ' min';
    //                 }
                
    //                 return $duration;
    //             })
    //             ->addColumn('total_marks', function($row){               
    //                 $total_marks = number_format($row->total_marks);
    //                 return $total_marks;
    //             })
    //             ->addColumn('answer_upload_send_link', function($row){               
    //                 $action = '';
    //                 $current_time = now();
    //                 $is_elps_expired = $current_time > $row->end_at;
    //                 if($row->is_answer_sheet_upload == 'y') {
    //                     $action = '<span class="badge bg-label-success">Uploaded</span>';
    //                 } else {
    //                     if($row->exam_start_time && !$is_elps_expired)
    //                     {
    //                         $action = '<a href="javascript:void(0)" data-action="'.Route("myexams.send_link_to_student",["exam_id" => $row->examination_id]).'")" class="btn btn-primary waves-effect waves-light btn-sm send_link_to_student">Send Link</a>';
    //                     } elseif($is_elps_expired) {
    //                         $action = '<span class="badge bg-label-danger">Expired</span>';
    //                     }
    //                 }

    //                 return $action;
    //             })

    //             ->addColumn('answer_upload_send_link_desktup', function($row){               
    //                 $action = '';
    //                 $current_time = now();
    //                 $is_elps_expired =  $current_time > $row->end_at;
    //                 if(($row->is_answer_sheet_upload == 'y') && ($row->is_process_image_to_pdf == 'y' || $row->is_upload_one_pdf == 'y')) {
    //                     $action = '<a href="'.Route("studeanswer_sheet.answersheet_paper",$row->assign_exam_student_id).'" class="btn bg-label-success waves-effect waves-light btn-sm">Show Answer</a>';
    //                 } else {
    //                     if(($row->is_answer_sheet_upload == 'y')) {
    //                         $action = '<span class="badge bg-label-success">Uploaded</span>';
    //                     }
    //                     else
    //                     {
    //                         if($row->exam_start_time && !$is_elps_expired)
    //                         {
    //                             $action = '<a href="'.Route("answer_sheet.answersheet_view",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm">Click</a>';
    //                         } elseif($is_elps_expired) {
    //                             $action = '<span class="badge bg-label-danger">Expired</span>';
    //                         }
    //                     }
    //                 }   
    //                 return $action;
    //             })

    //             ->addColumn('reupload_answersheet', function($row) {
    //                 if ($row->is_answer_sheet_upload == 'y' && $row->is_apply_for_reupload_answersheet == 'n') {
    //                     $action = '<a href="javascript:;" 
    //                                     data-id="' . $row->assign_exam_student_id . '" 
    //                                     data-inverse-status="y" 
    //                                     data-action="' . route("answer_sheet.reupload_answersheet", $row->assign_exam_student_id) . '" 
    //                                     class="btn btn-primary waves-effect waves-light btn-sm change-reupload-answersheet-status">Apply</a>';
    //                 } else {
    //                     $action = '-';
    //                 }
    //                 return $action;
    //             })

    //             ->addColumn('action', function($row){
    //                 $action = 'N/A';
    //                 // if($row->exam_scheduled_status == 'yet_to_start'){
    //                 //     $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" id = "zoom_proc_exam" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm" data-examination-id="'.$row->examination_id.'">Start Exam</button></div></form>';
    //                 // }
    //                 // if($row->exam_scheduled_status == 'yet_to_start'){
    //                 //     // Modified to redirect to examAuth with examination_id
    //                 //     $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.examAuth").'">'.csrf_field().'
    //                 //         <input type="hidden" name="examination_id" value="'.$row->examination_id.'">
    //                 //         <input type="hidden" name="assign_exam_student_id" value="'.$row->assign_exam_student_id.'">
    //                 //         <input type="hidden" name="exam_name" value="'.$row->name.'">
    //                 //         <div class="text-right mt-0 ">
    //                 //             <button type="submit" id="zoom_proc_exam" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm" data-exam-student-id="'.$row->assign_exam_student_id.'" data-examination-id="'.$row->examination_id.'">Start Exam</button>
    //                 //         </div>
    //                 //     </form>';
    //                 // }
    //                 if ($row->exam_scheduled_status == 'yet_to_start') {
    //                     if ($row->is_photo_verification_required == 'n') {
    //                         // If photo verification is not required, use the original preprocessing action
    //                         $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="' . Route("myexams.preprocessing", ["slug" => str_slug($row->name), "id" => $row->examination_id]) . '">' . csrf_field() . '
    //                             <div class="text-right mt-0 ">
    //                                 <button type="submit" id="zoom_proc_exam" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm" data-examination-id="' . $row->examination_id . '">Start Exam</button>
    //                             </div>
    //                         </form>';
    //                     } else {
    //                         // If photo verification is required, use the examAuth action
    //                         $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="' . Route("myexams.examAuth") . '">' . csrf_field() . '
    //                             <input type="hidden" name="examination_id" value="' . $row->examination_id . '">
    //                             <input type="hidden" name="assign_exam_student_id" value="' . $row->assign_exam_student_id . '">
    //                             <input type="hidden" name="exam_name" value="' . $row->name . '">
    //                             <div class="text-right mt-0 ">
    //                                 <button type="submit" id="zoom_proc_exam" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm" data-exam-student-id="' . $row->assign_exam_student_id . '" data-examination-id="' . $row->examination_id . '">Start Exam</button>
    //                             </div>
    //                         </form>';
    //                     }
    //                 }
    //                 else if ($row->is_excalate == 'y'){
    //                     $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="">'.csrf_field().'<div class="text-right mt-0 "><button name="processed_examination" class="badge bg-label-danger">Escalated</button></div></form>';
    //                 }
    //                 else if($row->exam_scheduled_status == 'resume_exam'){
    //                     $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Resume Exam</button></div></form>';
    //                 }
    //                 else if($row->exam_scheduled_status == 'expired'){
    //                     $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-danger waves-effect waves-light btn-sm">Not Attempted</button></div></form>';
    //                 }
    //                 else if($row->exam_scheduled_status == 'upcoming'){
    //                     $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-info waves-effect waves-light btn-sm">Upcoming</button></div></form>';
    //                 }
    //                 else if($row->exam_scheduled_status == 'completed'){
    //                     if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
    //                         if($row->exam_review_by_student=='y')
    //                         {

    //                             $action = '<div class="text-right mt-0 d-flex gap-2">
    //                             <a href="'.route("myexams.result", $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
    //                             <a id="view-exam-paper" href="'.route('myexams.view_exam_paper', $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="View Exam Paper">View Exam Paper</a>
    //                         </div>';

    //                         }
    //                         else
    //                         {

    //                             $action = '<div class="text-right mt-0 ">
    //                             <a href="'.route("myexams.result",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
    //                         </div>';

    //                         }
                            
    //                     } else {
    //                         $action = '<div class="text-right mt-0 ">
    //                             <button type="button" class="btn btn-warning waves-effect waves-light btn-sm">Not yet published</button>
    //                         </div>';
    //                     }
    //                 } else {
    //                         $action = '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start Exam</button></div></form>';
    //                 }

    //                 return $action;
    //             })

                
    //             ->rawColumns(['action','exam_type','schedule','answer_upload_send_link','answer_upload_send_link_desktup', 'reupload_answersheet'])
    //             ->make(true);
    //     } else {
    //         $program_id = isset($request->program_id) ? $request->program_id : NULL;
    //         $programs = ProgramModel::getStudentPrograms();
    //         $university_program = UniversityProgramModel::getClientProgram();
    //         return view(view_student.'.examination.index',compact('programs','program_id','university_program'));
    //     }
    // }

    public function index(Request $request)
    {
        $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $exams = DB::table('adm_tran_examination as e')
        ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
        ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
        ->join('users as u','aes.student_id','u.id')
        ->leftJoin('adm_mst_examination_name as en', 'e.examination_name_id', '=', 'en.examination_name_id')
        ->where('e.client_id', Auth::User()->client_id)
        ->where('e.is_active', 'y');
        
        if(Auth::User()->user_type == 's')
        {
            $exams = $exams->where('aes.student_id', $userId);
        } 
        
        $data['exams'] = $exams->pluck('e.name','e.examination_id','aes.assign_exam_student_id')->all();

        // Get exam types for dropdown
        $examTypes = DB::table('adm_mst_examination_name as en')
            ->join('adm_tran_examination as e', 'e.examination_name_id', '=', 'en.examination_name_id')
            ->join('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
            ->where('e.client_id', Auth::User()->client_id)
            ->where('e.is_active', 'y');
            
        if(Auth::User()->user_type == 's') {
            $examTypes = $examTypes->where('aes.student_id', $userId);
        }
        
        $examTypes = $examTypes->select('en.examination_name_id', 'en.name')
            ->distinct()
            ->orderBy('en.name')
            ->get();

        if ($request->ajax()) 
        {            
            $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
            $current_datetime = strtotime(date('Y-m-d H:i:s')); 
            $search_param = array();
            
            // Handle tab filter  
            if(isset($request->tab_filter) && !empty($request->tab_filter)) {
                $search_param['tab_filter'] = $request->tab_filter;
            }
            
            if(isset($request->examination_id) && !empty($request->examination_id)) {
                $search_param['examination_id'] = $request->examination_id;
            } 
            if(isset($request->exam_type) && !empty($request->exam_type)) {
                $search_param['examination_name_id'] = $request->exam_type;
            }
            if(isset($request->exam_status) && !empty($request->exam_status)) {
                $search_param['exam_status'] = $request->exam_status;
            }
            if(isset($request->university_program_id) && !empty($request->university_program_id)) {
                $search_param['university_program_id'] = $request->university_program_id;
            }
            if(isset($request->program_id) && !empty($request->program_id)) {
                $search_param['program_id'] = $request->program_id;
            }
            if(isset($request->course_id) && !empty($request->course_id)) {
                $search_param['course_id'] = $request->course_id;
            }      
            
            $student_exams = StudentExaminationModel::get_student_examination($student_id,$search_param,'e');
            // dd($student_exams);

            return DataTables::of($student_exams)
                ->addIndexColumn()
                ->addColumn('exam_name', function($row){
                    $examName = $row->exam_name ?? $row->name ?? 'N/A';
                    return '<div class="text-wrap" style="max-width: 200px;" title="' . htmlspecialchars($examName) . '">' . $examName . '</div>';
                })
                ->addColumn('exam_type', function($row){
                    return '<span>' . ($row->name ?? 'N/A') . '</span>'; // Use alias
                })
                ->addColumn('schedule', function($row){
                    if (empty($row->start_time) || empty($row->end_at)) {
                        return '<span style="font-size: 13px;" class="text-muted">Not Scheduled</span>';
                    }

                    $startDate = date('Y-m-d H:i:s', strtotime($row->start_time));
                    $endDate = date('Y-m-d H:i:s', strtotime($row->end_at));

                    $schedule = '<div 
                        style="font-size: 13px;" 
                        data-start_date="'.$startDate.'" 
                        data-end_date="'.$endDate.'">
                            '.date('d M Y h:iA', strtotime($row->start_time)) ."<br>
                            ". date('d M Y h:iA', strtotime($row->end_at)).'
                    </div>';                    

                    return $schedule;
                })
                ->addColumn('total_marks', function($row){               
                    return '<span>' . number_format($row->total_marks) . ' Marks</span>';
                })
                ->addColumn('student_status', function($row){
                    $current_time = now();
                    $is_expired = $current_time > $row->end_at;
                    $tooltip = '';
                    $status = '';

                    // Get exam student data for PDF processing check
                    $examStudent = DB::table('adm_tran_assign_exam_student')
                        ->where('assign_exam_student_id', $row->assign_exam_student_id)
                        ->first();
                    
                    $hasIndividualUploads = DB::table('adm_tran_student_exam_answer_sheet_individual_upload')
                        ->where('assign_exam_student_id', $row->assign_exam_student_id)
                        ->exists();
                    
                    // Check if PDF conversion is complete
                    $isPdfReady = ($examStudent->all_question_one_file_upload != null && 
                                $examStudent->is_upload_one_pdf == 'y' && 
                                $examStudent->is_answer_sheet_upload == 'y');

                    // PRIORITY 1: Check if result is processed and published
                    if (($row->result_publish_type == 'i' || $row->result_process_status == 'c') && 
                        $row->exam_scheduled_status == 'completed') {
                        $status = 'Result Published';
                        $tooltip = 'Exam completed and result is available';
                    }
                    // PRIORITY 2: Check answer sheet upload status for completed exams
                    else if ($row->exam_scheduled_status == 'completed' && $row->is_answer_sheet_upload == 'y') {
                        // Check if student has requested re-upload
                        if ($row->is_apply_for_reupload_answersheet == 'y') {
                            $status = 'Re-upload';
                            $tooltip = 'Re-upload request has been submitted, Please wait for the invigilator to approve it.';
                        }
                        // Check if files are still processing
                        else if ($hasIndividualUploads && !$isPdfReady) {
                            $status = 'File Processing';
                            $tooltip = 'Answer sheet files are being converted to PDF';
                        } else {
                            $status = 'File Uploaded';
                            $tooltip = 'Answer sheet uploaded';
                        }
                    }
                    // PRIORITY 3: Check completed exam without answer sheet upload
                    else if ($row->exam_scheduled_status == 'completed' && $row->is_answer_sheet_upload == 'n') {
                        if ($row->answer_sheet == 'onf' || $row->answer_sheet == 'bo') {
                            // These exam types require answer sheet upload
                            if ($is_expired) {
                                $status = 'Expired';
                                $tooltip = 'Exam completed but answer sheet not uploaded and time is over';
                            } else {
                                $status = 'Submitted';
                                $tooltip = 'Exam completed but answer sheet not uploaded';
                            }
                        } else {
                            // For other exam types (like 'ue' - your case)
                            $status = 'Completed';
                            $tooltip = 'Exam is completed successfully';
                        }
                    }
                    // PRIORITY 4: Other statuses
                    else if ($row->exam_scheduled_status == 'resume_exam') {
                        $status = 'Attempted';
                        $tooltip = 'Exam was attempted but not submitted yet';
                    }
                    else if ($row->is_excalate == 'y') {
                        $status = 'Escalated';
                        $tooltip = 'You are Escalated Please Connect with your Faculty Admin';
                    }
                    else if ($is_expired) {
                        $status = 'Expired';
                        $tooltip = 'The exam time is over and was not submitted';
                    }
                    else if ($row->exam_scheduled_status == 'upcoming') {
                        $status = 'Upcoming';
                        $tooltip = 'Exam is scheduled for a future time';
                    }
                    else {
                        $status = 'Not Started';
                        $tooltip = 'Exam has not yet been started';
                    }

                    // Determine badge color based on status
                    $badgeColor = 'success'; // default

                    if ($status == 'Escalated' || $status == 'Expired') {
                        $badgeColor = 'danger';
                    } else if ($status == 'Upcoming') {
                        $badgeColor = 'info';
                    } else if ($status == 'Submitted' || $status == 'File Processing' || $status == 'Re-upload') {
                        $badgeColor = 'warning';
                    } else if ($status == 'Completed' || $status == 'File Uploaded' || $status == 'Attempted' || $status == 'Not Started' || $status == 'Result Published') {
                        $badgeColor = 'success';
                    }

                    return '<span class="badge bg-label-' . $badgeColor . '" title="' . htmlspecialchars($tooltip) . '">' . $status . '</span>';
                })
                ->addColumn('action', function($row){
                    $current_time = now();
                    $is_expired = $current_time > $row->end_at;
                    $action = '';

                    // FIRST CHECK: If student is escalated, block all actions
                    if ($row->is_excalate == 'y') {
                        $action = '<button class="btn btn-danger waves-effect waves-light btn-sm" disabled>
                            Escalated
                        </button>';
                        return $action;
                    }

                    // SECOND CHECK: If result is available, show result-focused actions
                    if (($row->result_publish_type == 'i' || $row->result_process_status == 'c') && 
                        $row->exam_scheduled_status == 'completed') {
                        
                        $action = '<div class="d-flex align-items-center justify-content-center">
                            <div class="dropdown">
                                <button class="btn p-0 dropdown-toggle hide-arrow show" type="button" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="' . route("myexams.result", $row->assign_exam_student_id) . '">
                                        <i class="fa fa-id-card-o me-2"></i>View Result
                                    </a></li>
                                    <li><a class="dropdown-item" href="' . route('myexams.viewQuestionPaper', [$row->examination_id, 'woa']) . '" target="_blank">
                                        <i class="fas fa-question-circle me-2"></i>View Question Paper
                                    </a></li>';
                        
                        // Add answer sheet link if uploaded
                        if ($row->is_answer_sheet_upload == 'y') {
                            // Check if PDF conversion is complete
                            $examStudent = DB::table('adm_tran_assign_exam_student')
                                ->where('assign_exam_student_id', $row->assign_exam_student_id)
                                ->first();
                            
                            $hasIndividualUploads = DB::table('adm_tran_student_exam_answer_sheet_individual_upload')
                                ->where('assign_exam_student_id', $row->assign_exam_student_id)
                                ->exists();
                            
                            $isPdfReady = ($examStudent->all_question_one_file_upload != null && 
                                        $examStudent->is_answer_sheet_upload == 'y');

                            if ($hasIndividualUploads && !$isPdfReady) {
                                $action .= '<li><a class="dropdown-item show-conversion-toast" href="javascript:void(0)" data-message="Your answer sheet is being processed. Please wait for the conversion to complete.">
                                                <i class="fas fa-file-alt me-2"></i>View Answer Sheet
                                            </a></li>';
                            } else {
                                $action .= '<li><a class="dropdown-item" href="' . Route("studeanswer_sheet.answersheet_paper", $row->assign_exam_student_id) . '" target="_blank">
                                                <i class="fas fa-file-alt me-2"></i>View Answer Sheet
                                            </a></li>';
                            }
                        }
                        
                        $action .= '</ul>
                            </div>
                        </div>';
                        
                        return $action;
                    }

                    // Start/Resume Exam Button Logic
                    if ($row->exam_scheduled_status == 'yet_to_start') {
                        $buttonClass = 'btn-primary';
                        $buttonText = 'Start Exam';
                        $disabled = '';

                        // Calculate effective start time by subtracting instruction page time
                        $instruction_time_minutes = $row->max_instruction_page_time ?? 0;
                        $effective_start_time = date('Y-m-d H:i:s', strtotime($row->start_time . ' -' . $instruction_time_minutes . ' minutes'));

                        // Check if exam time has started
                        if($current_time < $effective_start_time) {
                            $buttonClass = 'btn-secondary';
                            $disabled = 'disabled';
                        }
                        
                        if ($row->is_photo_verification_required == 'n') {
                            $formAction = Route("myexams.preprocessing", ["slug" => str_slug($row->name), "id" => $row->examination_id]);
                            $hiddenInputs = '';
                        } else {
                            $formAction = Route("myexams.examAuth");
                            $hiddenInputs = '
                                <input type="hidden" name="examination_id" value="' . $row->examination_id . '">
                                <input type="hidden" name="assign_exam_student_id" value="' . $row->assign_exam_student_id . '">
                                <input type="hidden" name="exam_name" value="' . $row->name . '">';
                        }
                        
                        $action = '<form class="pre-process-examination" method="post" action="' . $formAction . '">' 
                                . csrf_field() . $hiddenInputs . '
                            <button type="submit" class="btn ' . $buttonClass . ' waves-effect waves-light btn-sm" ' . $disabled . '>
                                ' . $buttonText . '
                            </button>
                        </form>';
                    }
                    else if ($row->exam_scheduled_status == 'resume_exam') {
                        $action = '<form class="pre-process-examination" method="post" action="' . Route("myexams.resume_exam", ["slug" => str_slug($row->name), "id" => $row->examination_id]) . '">' 
                                . csrf_field() . '
                            <button type="submit" class="btn btn-primary waves-effect waves-light btn-sm">
                                Resume Exam
                            </button>
                        </form>';
                    }
                    else if ($row->exam_scheduled_status == 'completed') {
                        // Check if answer sheet is uploaded
                        if($row->is_answer_sheet_upload == 'y') {
                            // Verify if PDF is ready or still in conversion process
                            $examStudent = DB::table('adm_tran_assign_exam_student')
                                ->where('assign_exam_student_id', $row->assign_exam_student_id)
                                ->first();
                            
                            $hasIndividualUploads = DB::table('adm_tran_student_exam_answer_sheet_individual_upload')
                                ->where('assign_exam_student_id', $row->assign_exam_student_id)
                                ->exists();
                            
                            // Check if PDF conversion is complete
                            $isPdfReady = ($examStudent->all_question_one_file_upload != null && 
                                        $examStudent->is_answer_sheet_upload == 'y');

                            // Answer sheet uploaded - Show dropdown with view options
                            $action = '<div class="d-flex align-items-center justify-content-center">
                                <div class="dropdown">
                                    <button class="btn p-0 dropdown-toggle hide-arrow show" type="button" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">';
                            
                            // Add result option if available - Show FIRST in dropdown
                            if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                                $action .= '<li><a class="dropdown-item" href="' . route("myexams.result", $row->assign_exam_student_id) . '">
                                            <i class="fa fa-id-card-o me-2"></i>View Result
                                        </a></li>';
                            }

                            if ($hasIndividualUploads && !$isPdfReady) {
                                // Show conversion message instead of answer sheet link
                                $action .= '<li><a class="dropdown-item show-conversion-toast" href="javascript:void(0)" data-message="Your answer sheet is being processed. Please wait for the conversion to complete.">
                                                <i class="fas fa-file-alt me-2"></i>View Answer Sheet
                                            </a></li>';
                            } else {
                                // Show normal View Answer Sheet link
                                $action .= '<li><a class="dropdown-item" href="' . Route("studeanswer_sheet.answersheet_paper", $row->assign_exam_student_id) . '" target="_blank">
                                                <i class="fas fa-file-alt me-2"></i>View Answer Sheet
                                            </a></li>';
                            }
                            
                            $action .= '<li><a class="dropdown-item" href="' . route('myexams.viewQuestionPaper', [$row->examination_id, 'woa']) . '" target="_blank">
                                            <i class="fas fa-question-circle me-2"></i>View Question Paper
                                        </a></li>';
                            
                            // Add reupload option ONLY if exam is not expired/over
                            if(!$is_expired && $row->is_apply_for_reupload_answersheet == 'n') {
                                $action .= '<li><a class="dropdown-item change-reupload-answersheet-status" href="javascript:;" 
                                    data-id="' . $row->assign_exam_student_id . '" 
                                    data-inverse-status="y"
                                    data-action="' . route("answer_sheet.reupload_answersheet", $row->assign_exam_student_id) . '">
                                    <i class="fas fa-redo me-2"></i>Request Re-upload
                                </a></li>';
                            }
                            
                            $action .= '</ul>
                                </div>
                            </div>';
                        } else {
                            // Answer sheet not uploaded
                            if($is_expired) {
                                // Exam is over/expired - Show dropdown with available options
                                $action = '<div class="d-flex align-items-center justify-content-center">
                                    <div class="dropdown">
                                        <button class="btn p-0 dropdown-toggle hide-arrow show" type="button" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">';
                                
                                // Add result option if available - Show FIRST
                                if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                                    $action .= '<li><a class="dropdown-item" href="' . route("myexams.result", $row->assign_exam_student_id) . '">
                                                <i class="fa fa-id-card-o me-2"></i>View Result
                                            </a></li>';
                                }
                                
                                $action .= '<li><a class="dropdown-item" href="' . route('myexams.viewQuestionPaper', [$row->examination_id, 'woa']) . '" target="_blank">
                                                <i class="fas fa-question-circle me-2"></i>View Question Paper
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>';
                            } else {
                                // Exam not expired - check answer sheet requirements
                                if ($row->answer_sheet == 'onf' || $row->answer_sheet == 'bo') {
                                    // These types require answer sheet upload
                                    $action = '<div class="dropdown">
                                        <button class="btn btn-warning waves-effect waves-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Upload Answer
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item send_link_to_student" href="javascript:void(0)" 
                                                data-action="' . Route("myexams.send_link_to_student", ["exam_id" => $row->examination_id]) . '">
                                                <i class="fas fa-link me-2"></i>Send Link
                                            </a></li>
                                            <li><a class="dropdown-item" href="' . Route("answer_sheet.answersheet_view", $row->assign_exam_student_id) . '">
                                                <i class="fas fa-upload me-2"></i>Upload Answer Sheet
                                            </a></li>
                                            <li><a class="dropdown-item" href="' . route('myexams.viewQuestionPaper', [$row->examination_id, 'woa']) . '" target="_blank">
                                                <i class="fas fa-question-circle me-2"></i>View Question Paper
                                            </a></li>';
                                    
                                    // Add result option if available
                                    if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                                        $action .= '<li><a class="dropdown-item" href="' . route("myexams.result", $row->assign_exam_student_id) . '">
                                                    <i class="fa fa-id-card-o me-2"></i>View Result
                                                </a></li>';
                                    }
                                    
                                    $action .= '</ul>
                                    </div>';
                                } else {
                                    // Other exam types (like 'ue') - show dropdown with view options
                                    $action = '<div class="d-flex align-items-center justify-content-center">
                                        <div class="dropdown">
                                            <button class="btn p-0 dropdown-toggle hide-arrow show" type="button" data-bs-toggle="dropdown">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">';
                                    
                                    // Add result option if available - Show FIRST
                                    if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                                        $action .= '<li><a class="dropdown-item" href="' . route("myexams.result", $row->assign_exam_student_id) . '">
                                                    <i class="fa fa-id-card-o me-2"></i>View Result
                                                </a></li>';
                                    }
                                    
                                    $action .= '<li><a class="dropdown-item" href="' . route('myexams.viewQuestionPaper', [$row->examination_id, 'woa']) . '" target="_blank">
                                                    <i class="fas fa-question-circle me-2"></i>View Question Paper
                                                </a></li>
                                            </ul>
                                        </div>
                                    </div>';    
                                }
                            }
                        }
                    }
                    else if ($is_expired) {
                        // Exam expired but not completed - show dropdown with available options
                        $action = '<div class="d-flex align-items-center justify-content-center">
                            <div class="dropdown">
                                <button class="btn p-0 dropdown-toggle hide-arrow show" type="button" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu">';
                        
                        // Add result option if available
                        if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                            $action .= '<li><a class="dropdown-item" href="' . route("myexams.result", $row->assign_exam_student_id) . '">
                                        <i class="fa fa-id-card-o me-2"></i>View Result
                                    </a></li>';
                        }
                        
                        $action .= '<li><a class="dropdown-item" href="' . route('myexams.viewQuestionPaper', [$row->examination_id, 'woa']) . '" target="_blank">
                                        <i class="fas fa-question-circle me-2"></i>View Question Paper
                                    </a></li>
                                </ul>
                            </div>
                        </div>';
                    }
                    else if ($row->exam_scheduled_status == 'upcoming') {
                        $action = '<button class="btn btn-primary waves-effect waves-light btn-sm" disabled>
                            Start
                        </button>';
                    }

                    return $action;
                })
                ->rawColumns(['exam_name', 'action', 'exam_type', 'schedule', 'total_marks', 'student_status'])
                ->make(true);
        } else {
            $program_id = isset($request->program_id) ? $request->program_id : NULL;
            $programs = ProgramModel::getStudentPrograms();
            $university_program = UniversityProgramModel::getClientProgram();
            return view(view_student.'.examination.index',compact('programs','program_id','university_program','examTypes'));
        }
    }



    public function simple_online_exam(Request $request)
    {
        $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $exams = DB::table('adm_tran_examination as e')
        ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
        ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
        ->join('users as u','aes.student_id','u.id')
        //->where('ed.course_id', $id)
        ->where('e.client_id', Auth::User()->client_id)
        ->where('e.is_active', 'y');
        if(Auth::User()->user_type == 's')
        {
            $exams =  $exams->where('aes.student_id', $userId);
        } 
        $data['exams'] =  $exams->pluck('e.name','e.examination_id')->all();
        // if(Auth::user()->role != '2') {
        //     return redirect()->route('exam_setup');
        // }
        
        // return view(view_student.'.examination.index', compact('current_datetime','student_exams'));
        //dd($data['exams']);

        if ($request->ajax()) 
        {            
            $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
            $current_datetime = strtotime(date('Y-m-d H:i:s')); $search_param = array();
            if(isset($request->examination_id) && !empty($request->examination_id)) {
                $search_param['examination_id'] = $request->examination_id;
            } 
            if(isset($request->exam_type) && !empty($request->exam_type)) {
                $search_param['exam_type'] = $request->exam_type;
            } 
            if(isset($request->exam_status) && !empty($request->exam_status)) {
                $search_param['exam_status'] = $request->exam_status;
            }
            if(isset($request->university_program_id) && !empty($request->university_program_id)) {
                $search_param['university_program_id'] = $request->university_program_id;
            }
            if(isset($request->program_id) && !empty($request->program_id)) {
                $search_param['program_id'] = $request->program_id;
            }
            if(isset($request->course_id) && !empty($request->course_id)) {
                $search_param['course_id'] = $request->course_id;
            }      
            $student_exams = StudentExaminationModel::get_student_examination($student_id,$search_param,'e');
            
            //dd($student_exams);

            return DataTables::of($student_exams)
                ->addIndexColumn()

                ->addColumn('exam_type', function($row){
                    $exam_type = 'N/A';
                    if($row->exam_type == 'e'){
                        $exam_type = 'Examination';
                    } else if($row->exam_type == 'q'){
                        $exam_type = 'Quiz';
                    } else if($row->exam_type == 'a'){
                        $exam_type = 'Assignment';
                    }
                    

                    return $exam_type;
                })
                ->addColumn('schedule', function($row){
                    $schedule = '<span style="font-size: 13px;">'.date('d M Y h:iA', strtotime($row->start_time)) ."<br>". date('d M Y h:iA', strtotime($row->end_at)).'</span>';                    

                    return $schedule;
                })
                ->addColumn('duration', function($row){               
                    $duration = number_format($row->duration).' Min';
                    return $duration;
                })
                ->addColumn('total_marks', function($row){               
                    $total_marks = number_format($row->total_marks);
                    return $total_marks;
                })

                ->addColumn('action', function($row){
                    $action = 'N/A';
                    if($row->exam_scheduled_status == 'yet_to_start'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start Exam</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'resume_exam'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Resume Exam</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'expired'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-danger waves-effect waves-light btn-sm">Not Attempted</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'upcoming'){
                        $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-info waves-effect waves-light btn-sm">Upcoming</button></div></form>';
                    }
                    else if($row->exam_scheduled_status == 'completed'){
                        if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                            if($row->exam_review_by_student=='y')
                            {

                                $action = '<div class="text-right mt-0 d-flex gap-2">
                                <a href="'.route("myexams.result", $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                                <a id="view-exam-paper" href="'.route('myexams.view_exam_paper', $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="View Exam Paper">View Exam Paper</a>
                            </div>';

                            }
                            else
                            {

                                $action = '<div class="text-right mt-0 ">
                                <a href="'.route("myexams.result",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                            </div>';

                            }
                            
                        } else {
                            $action = '<div class="text-right mt-0 ">
                                <button type="button" class="btn btn-warning waves-effect waves-light btn-sm">Not yet published</button>
                            </div>';
                        }
                    } else {
                            $action = '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start Exam</button></div></form>';
                    }

                    return $action;
                })

                
                ->rawColumns(['action','exam_type','schedule'])
                ->make(true);
        } else {
            $program_id = isset($request->program_id) ? $request->program_id : NULL;
            $programs = ProgramModel::getStudentPrograms();
            $university_program = UniversityProgramModel::getClientProgram();
            return view(view_student.'.examination.simple_online_exam',compact('programs','program_id','university_program'));
        }
    }

    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function courses()
    {
        if(Auth::user()->role != '2') {
            return redirect()->route('exam_setup');
        }
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $course = Course::all();
        //dd($course->toArray());
        return view('student.my_course', compact('course'));
    }

    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    public function view_course($id)
    {
        if(Auth::user()->role != '2') {
            return redirect()->route('exam_setup');
        }
        $course = Course::find($id);
        return view('student.view_course', compact('course'));
    }

    public function show_grid(Request $request)
    {
        $id = $request->input('id');
        $course = Course::find($id);
        $parent_course_template_id = $request->input('template_id');
        $parent_course_structure_id = $request->input('struct_id');
        $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('course_template_id', '=' ,$parent_course_template_id)->first();
        $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)->where('parent_course_template_id', '=' ,$parent_course_template_id)->first();
        if($template && $template->is_leaf_node == 'y')
        {
        $html  = '<div class="row">';
        $html .= '  <div class="col-md-12"><h4><i class="fa fa-hand-o-right" aria-hidden="true"></i> '.__('adminstaticword.Content').'</h4></div>';
        $html .= '</div>';
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')->where('course_structure_id', '=' ,$parent_course_structure_id)->get();
        $html .= '<ul class="connected-sortable droppable-area1">';
        foreach ($contents as $key => $content) {
            $content_route = (in_array($content->code,['link','video'])) ? $content->media_content : route('mycourse.view_course_content',$content->course_structure_content_session_id);
            $html .= '<li class="draggable-item">
                        <a href="'.$content_route.'" target="_blank"><i class="fa '.$content->icon.'"></i><span class="ml-10">'.$content->media_title.'</span></a>
                    </li>';
        }
        $html .= '</ul>';
        }
        else
        {
        $html  = '<div class="row">';
        $html .= '  <div class="col-md-12"><h4><i class="fa fa-hand-o-right" aria-hidden="true"></i> '.$parent_template->name.'</h4></div>';
        $html .= '</div>';
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $parent_course_structure_id)->get();
        foreach ($structures as $key => $structure) {
            $html .= '<div class="panel box box-custom">
                        <div class="box-header">
                        <h4 class="box-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse'.$structure->course_structure_id.'" class="radio-course-structure" data-id="courseStructure'.$structure->course_structure_id.'" data-template="'.$structure->course_template_id.'" data-value="'.$structure->course_structure_id.'" data-structure-name="'.$structure->title.'"><i class="fa fa-folder" aria-hidden="true"></i> '.$structure->title.'</a></h4>
                        </div>
                        <div id="collapse'.$structure->course_structure_id.'" class="panel-collapse collapse">
                        <div class="box-body">
                            <div class="course-structure" id="courseStructure'.$structure->course_structure_id.'"></div>
                        </div>
                        </div>
                    </div>';
        }
        }
        
        echo $html;
    }

    public function view_course_content($content_session_id)
    {
        $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                            ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                            ->where('course_structure_content_session_id', '=' ,$content_session_id)
                            ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

        $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
        $parent_course_structure_id = $structure->parent_course_structure_id;
        $structure_hierarchy[] = $structure->title;
        while($parent_course_structure_id>0) {
        $temp_structure = CourseStructureModel::find($parent_course_structure_id);
        $parent_course_structure_id = $temp_structure->parent_course_structure_id;
        $structure_hierarchy[] = $temp_structure->title;
        }
        $breadcrumb = array_reverse($structure_hierarchy);
        //dd($breadcrumb);
        $course = Course::find($structure->course_id);
        return view('student.cms_content_view',compact('course','breadcrumb','course_structure_content_session'));
    }

    public function pre_processing_exam(Request $request,$slug,$id)
    {
        $current_datetime = date('Y-m-d H:i:s');
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $student_role = Auth::user()->role;
        if(Auth::user()->user_type != 's' && Gate::check('myexams.preprocessing')) 
        {
            if(AssignExamStudentModel::where('student_id',$student_id)->exists()) {
                AssignExamStudentModel::where('student_id',$student_id)->delete();
            }
            if(StudentExaminationModel::where('student_id',$student_id)->exists()) {
                StudentExaminationModel::where('student_id',$student_id)->delete();
            }

            if(StudentExaminationOptionModel::where('student_id',$student_id)->exists()) {
                StudentExaminationOptionModel::where('student_id',$student_id)->delete();
            }

            if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->exists()) {
                StudentExaminationMatchingOptionModel::where('student_id',$student_id)->delete();
            }

            if(ExaminationResultDetailsModel::where('student_id',$student_id)->exists()) {
                ExaminationResultDetailsModel::where('student_id',$student_id)->delete();
            }
            $assign_exam_data[]=[
                'examination_id'=>$id,
                'student_id'=>$student_id,
                'client_id'=>Auth::user()->client_id,
                'created_by'=>$student_id
            ];
            AssignExamStudentModel::insert($assign_exam_data);
            $current_exam = StudentExaminationModel::get_student_examination($student_id, $id)->first();
        } else if(Auth::user()->user_type == 's') {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$id])->first();
        }
        else
        {
            return redirect()->back();
        }
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_instruction' => $current_exam->instruction, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        return redirect()->route('myexams.instruction');
    }

    public function instruction(Request $request)
    {

        $exam_session = Session::get('exam_session');
        
        if(empty($exam_session)) 
        {
            return redirect()->route('myexams.show');
        }
        $exam_info = ExaminationModel::find($exam_session['examination_id']);
        return view('front.exam_instruction',compact('exam_session','exam_info'));
    }

    public function processing_exam(Request $request)
    {
        $exam_session = Session::get('exam_session');
        if(empty($exam_session)) 
        {
            return redirect()->route('myexams.show');
        }
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        StudentExaminationModel::init_student_exam($student_id,$exam_session['examination_id']);
        return redirect()->route('myexams.start');
    }

    public function start_exam()
    {
        $current_datetime = date('Y-m-d H:i:s');
        $exam_session = Session::get('exam_session');
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $student_role = Auth::user()->role;
        $assign_exam_data = AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->first();
        $update_data = array(
            'time_elapsed' => NULL,
            'total_time_elapsed' => $assign_exam_data->total_time_elapsed + $assign_exam_data->time_elapsed,
            'updated_by' => Auth::user()->id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        if(Auth::user()->user_type != 's' && Gate::check('myexams.preprocessing')) 
        {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, $exam_session['examination_id'])->first();
        } else if(Auth::user()->user_type == 's') {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$exam_session['examination_id']])->first();
        }
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        $exam_session = ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_instruction' => $current_exam->instruction, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed];
        Session::put('exam_session', $exam_session);
        if(empty($exam_session)) {
            return redirect()->route('myexams.show');
        }
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $exam_session['exam_start_time'] = $current_datetime;
        AssignExamStudentModel::where('examination_id',$exam_session['examination_id'])->where('student_id',$student_id)->update(['start_time'=>$current_datetime]);
        Session::put('exam_session',$exam_session);
        $exam_settings = ExaminationModel::where('examination_id',$exam_session['examination_id'])
                                        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
                                        ->join('adm_mst_examination_configuration_details as ecd','ec.examination_configuration_id','ecd.examination_configuration_id')->first();
        //dd($exam_settings);
        //dd($exam_settings->toArray());
        $examination_question_groups = StudentExaminationModel::get_examination_question_group($exam_session['assign_exam_student_id']);
        $examination_questions = StudentExaminationModel::prepare_examination_questions($student_id,$exam_session['assign_exam_student_id']);
        //dd($examination_questions);
        if(empty($examination_questions)) {
            return redirect()->route('myexams.show');
        }

        $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $exam_session['examination_id'])->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
        ////DB::table('adm_tran_assign_exam_student')->where('examination_id', '=', $exam_session['examination_id'])->where('student_id', '=', $student_id)->update(['start_time'=>$current_datetime]);
        if($exam_settings->exam_template_type != 'ns') {
            if($exam_settings->exam_template_type == 'snt')
            {
                foreach($examination_question_groups as $group_key => $examination_question_group) {
                    foreach($examination_questions as $examination_question) {
                        if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                        {
                            $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                        }
                    }
                }
              
                return view('front.exam_paper_sectional_non_timed_ais',compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload'));
            }
            else
            {
                $duration = 0;
                foreach($examination_question_groups as $group_key => $examination_question_group) {
                    foreach($examination_questions as $examination_question) {
                        if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                        {
                            $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                        }
                    }
                    $duration = $duration+(int)$examination_question_group->duration_in_minutes;
                }
                $exam_session['duration'] = (int)$duration.':00';
                Session::put('exam_session',$exam_session);

           
                return view('front.AIS_exam_paper_sectional_with_timed',compact('exam_session','exam_settings','examination_question_groups','all_question_one_file_upload')); 
            }
        } else {



            //return view('front.exam_paper_no_section',compact('exam_session','exam_settings','examination_questions','all_question_one_file_upload'));
            $exam_info = ExaminationModel::find($exam_session['examination_id']);
            return view('front.exam_paper_no_section_ais',compact('exam_session','exam_settings','examination_questions','all_question_one_file_upload','exam_info'));
        }
    }

    public function save_answer(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $this->save_time_elapsed($exam_session);
        $student_examination_id = $request->input('student_examination_id');
        $sequence_number = $request->input('sequence_number');
        $question_type = $request->input('question_type');
        $question_group = $request->input('question_group');
        $answer_fields = 'ans';
        $total_fields = 5;
        if($question_type == 6) {
            $answer_fields = 'desc_ans';
            $total_fields = 2;  
        }
        $answer_options = $request->input('answer_option');
        if(isset($answer_options[$sequence_number]) && $answer_options[$sequence_number] != NULL) {
            $i=1;
            $update_data = [];
            if(is_array($answer_options[$sequence_number])) {
                foreach($answer_options[$sequence_number] as $ans) {
                    $field_ans =$answer_fields.$i;
                    $update_data[$field_ans] = $ans;
                    $i++;
                }
            } else {
                $field_ans = $answer_fields.$i;
                $update_data[$field_ans] = $answer_options[$sequence_number];
            }
            $max_attempt_question = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id', '=', $question_group)->first(['max_attempt_question'])->max_attempt_question;
            $total_grouped_question_answered = StudentExaminationModel::where('assign_exam_student_id', '=', $exam_session['assign_exam_student_id'])->where('examination_configuration_details_id', '=', $question_group)->where('is_student_answered', '=', 'y')->count();
            $already_answered = StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->first(['is_student_answered'])->is_student_answered;
            if($total_grouped_question_answered < $max_attempt_question || $already_answered == 'y')
            {
                $data['success'] = 1;
                $data['message'] = 'Successfully Answered';
                $update_data['is_student_answered'] = 'y';
                StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
            }
            else
            {
                $data['success'] = 0;
                $data['message'] = 'You cannot answer more than '.$max_attempt_question.' questions';
            } 
        } else {
            $update_data = [];
            for($i=1; $i<=$total_fields; $i++) {
                $field_ans =$answer_fields.$i;
                $update_data[$field_ans] = NULL;
            }
            $update_data['is_student_answered'] = 'n';
            StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
            $data['success'] = 2;
            $data['message'] = 'Successfully Cleared Answered';
        } 
        return Response::json($data);
    }

    public function pause_exam(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $update_data = array(
            'is_paused' => 'y',
            'updated_by' => $student_id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, $exam_session['examination_id'])->first();
        if(!$current_exam) {
            return redirect()->back();
        }
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_instruction' => $current_exam->instruction, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        $data['success'] = 1;
        $data['message'] = 'Successfully Paused';
        return Response::json($data);
    }

    public function resume_exam(Request $request,$slug,$id)
    {
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        if(Auth::user()->user_type != 's' && Gate::check('myexams.preprocessing')) {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, $id)->first();
        } else {
            $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$id])->first();
        }
        $update_data = array(
            'is_paused' => 'n',
            'updated_by' => $student_id
        );
        AssignExamStudentModel::where('assign_exam_student_id', $current_exam->assign_exam_student_id)->update($update_data);
        $current_exam = StudentExaminationModel::get_student_examination($student_id, ['examination_id'=>$id])->first();
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        Session::put('exam_session', ['assign_exam_student_id' => $current_exam->assign_exam_student_id, 'examination_id' => $current_exam->examination_id, 'exam_instruction' => $current_exam->instruction, 'exam_name' => $current_exam->name, 'total_questions' => $total_questions, 'duration' => (int)$current_exam->duration_pending.':00', 'is_paused' => $current_exam->is_paused, 'time_elapsed' => $current_exam->time_elapsed]);
        return redirect()->route('myexams.start');
    }

    protected function save_time_elapsed($exam_session)
    {
        $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $current_datetime = date('Y-m-d H:i:s');
        $to_time = strtotime($current_datetime);
        $assign_exam_data = AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->first();
        $from_time = strtotime($assign_exam_data->start_time); 
        $time_elapsed = round(abs($to_time - $from_time) / 60);
        $time_elapsed = ($time_elapsed==0) ? 1 : $time_elapsed;
        $update_data = array(
            'time_elapsed' => $time_elapsed,
            'updated_by' => $userId
        );
        AssignExamStudentModel::where('assign_exam_student_id', $exam_session['assign_exam_student_id'])->update($update_data);
    }

    public function save_answer_file(Request $request)
    {
        $exam_session = Session::get('exam_session');
        $examination_id = $exam_session['examination_id'];
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:jpg,jpeg,pdf,doc|max:5120'
        ]);
        if ($validator->fails()) {
            $data['success'] = 0;
            $data['message'] = $validator->errors()->first('file');// Error response
        } else {
            if($request->file('file')) {
                $all_question_one_file_upload = AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->first(['all_question_one_file_upload'])->all_question_one_file_upload;
                $file = $request->file('file');

                $filename = ImageHelper::file_upload($file,'student_ans_files',$all_question_one_file_upload);

                
                //Update DB Data
                $update_data = array(
                    'all_question_one_file_upload' => $filename,
                    'updated_by' => $student_id
                );
                //Update Query
                AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->update($update_data);
                // Response
                $data['success'] = 1;
                $data['message'] = 'File Uploaded Successfully!';
                $data['filename'] = $filename;
            } else {
                // Response
                $data['success'] = 2;
                $data['message'] = 'File not uploaded.'; 
            }
        }
        return Response::json($data); 
    }

    public function mark_review(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_examination_id' => 'required',
        ]);
        if ($validator->fails()) {
            $data['success'] = 0;
            $data['message'] = $validator->errors()->first('file');// Error response
        } else {
            $student_examination_id = $request->input('student_examination_id');
            $update_data['student_remark'] = $request->input('question_review');
            StudentExaminationModel::where('student_examination_id', '=', $student_examination_id)->update($update_data);
            $data['success'] = 1;
            $data['message'] = 'Review Submitted Successfully!';
        }
        return Response::json($data);
    }

    public function clear_answer(Request $request)
    {
        $student_examination_id = $request->input('student_examination_id');
        $sequence_number = $request->input('sequence_number');
        $update_data = [];
        for($i=1;$i<=5;$i++) {
            $field_ans = 'ans'.$i;
            $update_data[$field_ans] = NULL;
        }
    }

    public function end_exam()
    {
        $current_datetime = date('Y-m-d H:i:s');
        $exam_session = Session::get('exam_session');
        $examination_id = $exam_session['examination_id'];
        $assign_exam_student_id = $exam_session['assign_exam_student_id'];
        AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['end_at'=>$current_datetime]);
        $result_publish_type = ExaminationModel::where('examination_id', '=', $examination_id)->first(['result_publish_type'])->result_publish_type;
        if($result_publish_type == 'i') {
            ExaminationResultDetailsModel::prepare_student_exam_result($assign_exam_student_id);
            AssignExamStudentModel::where('assign_exam_student_id', '=', $assign_exam_student_id)->update(['is_result_publish'=>'y']);
            //return redirect()->route('myexams.result',$assign_exam_student_id);
            $data['redirect_url'] = route('myexams.result',$assign_exam_student_id);
            $data['publish_type'] = "i";
        } else {
            $data['redirect_url'] = route('myexams.show');
            $data['publish_type'] = "ba";
            $data['message'] = "Please come back once result is published by Admin!";
        }
        return Response::json($data);
        
    }

    public function exam_result(Request $request, $assign_exam_student_id)
    {
        
        $chartData = array();

        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

        $this->data['exam_per_info'] = AssignExamStudentModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_student.examination_id')
        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
        ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

            $join->on('elps.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
    
                 ->orOn('elps.course_structure_content_session_id', '=', 'adm_tran_assign_exam_student.course_structure_content_session_id')
    
                 ->orOn('elps.routine_lesson_plan_session_id', '=', 'adm_tran_assign_exam_student.routine_lesson_plan_session_id')
    
                 ->orOn('elps.course_survey_header_id', '=', 'adm_tran_assign_exam_student.course_survey_header_id');
    
        })
        ->join('users as u','u.id','adm_tran_assign_exam_student.student_id')
         ->where('adm_tran_assign_exam_student.assign_exam_student_id',$assign_exam_student_id)->select('adm_tran_assign_exam_student.assign_exam_student_id','e.name','elps.start_time','c.name','u.fname','u.lname','u.email','adm_tran_assign_exam_student.is_result_publish','e.result_publish_type','e.result_process_status','elps.end_time','e.examination_id','ec.exam_review_by_student')->first();

        //dd($this->data['exam_per_info']); 

         //dd($this->data['exam_per_info']->exam_review_by_student);



         /////////// if Exam Review by Student = n then the block work //////////
         if(isset($this->data['exam_per_info']->exam_review_by_student) && ($this->data['exam_per_info']->exam_review_by_student=='n')) {
             return redirect()->route('admin.index');
         }



       
            $this->data['id'] = $assign_exam_student_id;
            $this->data['result_summary_details'] = ExaminationModel::getResultSummaryDetails($assign_exam_student_id);
        


            
            if($this->data['exam_per_info']->examination_id)
            {
                //c.start_time, c.end_at removed for exam result page
                $exam_info = DB::select("

                      SELECT
                    c.examination_id,
                    IF(
                        c.exam_type = 'e',
                        'Examination',
                        IF(
                            c.exam_type = 'q',
                            'Quizze',
                            'Assessment'
                        )
                    ) AS exam_type,
                   
                    c.name,
                    if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
                    if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
                    ec.duration,
                    sum(cd.pass_marks) as pass_marks,
                    
                    sum(cd.max_attempt_question) as max_attempt_question,
                    sum(cd.total_number_question) as total_number_question 
                    FROM
                    adm_tran_examination AS c
                    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
                    JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

                    left JOIN courses as c1 on c1.id = cd.course_id
                    LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



                    WHERE
                    c.examination_id = ".$this->data['exam_per_info']->examination_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                          
                );



              
                if(count($exam_info)){

                  $this->data['exam_info'] = $exam_info[0];

             





                /*Total marks*/
                $total_marks = DB::select(

                    "select t1.examination_id,sum(t1.total_marks) as total_marks from adm_tran_examination AS e
                    join(
                    SELECT
                    e.examination_id
                    ,if(ecd.max_attempt_question,ecd.max_attempt_question*ecd.question_marks,sum(eq.weightage)) as total_marks
                    ,ecd.max_attempt_question
                    FROM
                    adm_tran_examination AS e
                    JOIN adm_mst_examination_configuration as ec on e.exam_configuration_id = ec.examination_configuration_id
                    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                    JOIN adm_tran_examination_question as eq on eq.examination_configuration_details_id = ecd.examination_configuration_details_id
                    WHERE
                    e.examination_id = ".$this->data['exam_per_info']->examination_id." 
                    GROUP by ecd.examination_configuration_details_id,e.examination_id) as t1 on t1.examination_id = e.examination_id 
                    GROUP by e.examination_id"

                );


                if(empty($total_marks))
                {
                    return back();
                }

                $this->data['total_marks'] =$total_marks= $total_marks[0]->total_marks;



                /*Rank List*/

                $this->data['Rank_list'] = DB::Select("
                    select t1.*,
                     ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.full_name,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
       
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                    FROM
                        `adm_tran_result_details` AS rd
                    JOIN adm_mst_examination_configuration_details AS ecd
                    ON
                        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                    JOIN adm_mst_examination_configuration ec ON
                        ec.examination_configuration_id = ecd.examination_configuration_id
                    JOIN adm_tran_examination_question AS eq
                    ON
                        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                    JOIN adm_tran_student_examination_final AS se
                    ON
                        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                    JOIN users as u on u.id=rd.student_id    
                    WHERE
                        rd.examination_id = ".$this->data['exam_per_info']->examination_id."
                    GROUP BY
                        rd.student_id

                    ORDER BY get_marks DESC) as t1 

                ");
        
             
                if(count($this->data['Rank_list'])){

                  $my_rank_sql = DB::Select("
                  select t2.* from(
                  select t1.*,
                  ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                    FROM
                        `adm_tran_result_details` AS rd
                    JOIN adm_mst_examination_configuration_details AS ecd
                    ON
                        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                    JOIN adm_mst_examination_configuration ec ON
                        ec.examination_configuration_id = ecd.examination_configuration_id
                    JOIN adm_tran_examination_question AS eq
                    ON
                        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                    JOIN adm_tran_student_examination_final AS se
                    ON
                        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                    JOIN users as u on u.id=rd.student_id    
                    WHERE
                        rd.examination_id = ".$this->data['exam_per_info']->examination_id."
                    GROUP BY
                        rd.student_id

                    ORDER BY get_marks DESC) as t1) as t2 where t2.id =".$student_id

                    );

                    $this->data['my_rank'] = $my_rank = !empty($my_rank_sql) ? $my_rank_sql[0] : (object) ['total_marks' => 0, 'get_marks' => 0, 'attempted' => 0, 'get_correct' => 0, 'get_incorrect' => 0, 'student_rank' => 0];




                    


                //dd($this->data['my_rank']); 
                /*Get persentage*/
                $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks /  $my_rank->total_marks * 100) : 0;

                //dd($get_persentage); 

                $get_persentage = round($get_persentage);

                /*Get Accuracy*/
                $get_accuracy =  $my_rank->attempted ?  $my_rank->get_correct * 100 / $my_rank->attempted : 0 ;

                $get_accuracy = round($get_accuracy); 

                /*Correct Persentage*/
                $correct_persentage = round($my_rank->get_correct*100/$exam_info[0]->max_attempt_question);

                $correct_persentage = round($correct_persentage); 



                /*In correct Persentage*/
                $incorrect_persentage = $my_rank->get_incorrect*100/$exam_info[0]->max_attempt_question;

                $incorrect_persentage = round($incorrect_persentage); 


                /*Not Attemp*/

                $not_atm_persentage = ($exam_info[0]->max_attempt_question - $my_rank->attempted)*100/$exam_info[0]->max_attempt_question;

                $not_atm_persentage = round($not_atm_persentage);


                /*percentile cal*/
                $percentile_cal = round((((count($this->data['Rank_list'])-$my_rank->student_rank)+1)/count($this->data['Rank_list']))*100,2);


                $chartData = array(
                  'analysisChart' => array(
                    'labels' => ['Correct '.$correct_persentage.'%', 'Incorrect '.$incorrect_persentage.'%', 'Not Attempted '.$not_atm_persentage.'%'],
                    'series' => [$correct_persentage, $incorrect_persentage, $not_atm_persentage],
                    'correctValue' => $correct_persentage
                  ),
                  'accuracyChart' => array(
                    'series' => [$get_accuracy],
                  ),

                  
                
                  'percentileChart' => array(
                    'series' => [$percentile_cal],
                  )
                );



                } 
                else
                {
                  $this->data['exam_id'] = null;
                }


               /*My rank*/





                 



                }
                else
                {
                  $this->data['exam_id'] = NULL;
                }
            }
            $this->data['chartData'] = json_encode($chartData);

            //$this->data['chartData'] = json_encode([]);








        $this->data['title'] = __('adminstaticword.Result');



       
        return view(view_student.'.examination.result',$this->data);

        //return view('front.exam_result_satyajit',$this->data); 
    }

    public function view_exam_paper(Request $request,$assign_student_exam_id=null)
    {


        $this->data['title'] = __('adminstaticword.View Exam Paper');

        $student_assign_exam = AssignExamStudentModel::find($assign_student_exam_id);
        $current_exam = StudentExaminationFinalModel::get_student_examination_final($student_assign_exam->student_id,['examination_id'=>$student_assign_exam->examination_id])->first();

        $exam_settings = ExaminationModel::where('examination_id',$student_assign_exam->examination_id)
        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->first();

        // Fetch the exam name from the adm_tran_examination table
        $exam_name = ExaminationModel::where('examination_id', $student_assign_exam->examination_id)->value('name');


        $exam_session = [        
        // 'exam_name' => $current_exam->name
        'exam_name' => $exam_name,
        'route_exam' => route('myexams.show')
        ];

     
        $examination_question_groups = StudentExaminationFinalModel::get_examination_question_group_final($assign_student_exam_id);
        $examination_questions = StudentExaminationFinalModel::prepare_examination_questions_final($student_assign_exam->student_id,$assign_student_exam_id);

        $exam_session['total_marks'] = 0;
        foreach($examination_question_groups as $group_key => $examination_question_group) {
            foreach($examination_questions as $examination_question) {
                if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                {
                    $exam_session['total_marks'] = $exam_session['total_marks'] + (int)$examination_question->weightage;
                    $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                }
            }
        }

        $this->data['exam_session'] = $exam_session;
        $this->data['student_assign_exam'] = $student_assign_exam;
        $this->data['exam_settings'] = $exam_settings;
        $this->data['examination_question_groups'] = $examination_question_groups;
        $this->data['examination_questions'] = $examination_questions;

        //dd($this->data['examination_question_groups']);
        // dd([
        //     'assign_student_exam_id' => $assign_student_exam_id,
        //     'student_assign_exam_found' => true,
        //     'examination_id' => $student_assign_exam->examination_id,
        //     'student_id' => $student_assign_exam->student_id,
        //     'all_attributes' => $student_assign_exam->toArray() // This will show all fields
        // ]);


        return view(view_student.'.examination.view_exam_paper',$this->data);
    }
    public function print_view_exam_paper(Request $request)
    {

        $this->data['title'] = __('adminstaticword.Print View Exam Paper');
       
        return view(view_student.'.examination.print_view_exam_paper',$this->data);
    }

    public function questionPaperTemplate(Request $request,$examination_id)
    {
     
        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        if(AssignExamStudentModel::where('student_id',$student_id)->exists()) {
        AssignExamStudentModel::where('student_id',$student_id)->delete();
        }
        if(StudentExaminationModel::where('student_id',$student_id)->exists()) {
            StudentExaminationModel::where('student_id',$student_id)->delete();
        }

        if(StudentExaminationOptionModel::where('student_id',$student_id)->exists()) {
            StudentExaminationOptionModel::where('student_id',$student_id)->delete();
        }

        if(StudentExaminationMatchingOptionModel::where('student_id',$student_id)->exists()) {
            StudentExaminationMatchingOptionModel::where('student_id',$student_id)->delete();
        }

        if(ExaminationResultDetailsModel::where('student_id',$student_id)->exists()) {
            ExaminationResultDetailsModel::where('student_id',$student_id)->delete();
        }
        $assign_exam_data[]=[
        'examination_id'=>$examination_id,
        'student_id'=>$student_id,
        'client_id'=>Auth::User()->client_id,
        'created_by'=>$student_id
        ];
        AssignExamStudentModel::insert($assign_exam_data);
        $scheduleDetail = DB::table('adm_tran_examination_lesson_plan_schedule')
            ->where('examination_id', $examination_id)
            ->first();
        $current_exam = StudentExaminationModel::get_student_examination($student_id, $examination_id)->first();
        //dd($current_exam->toArray());
        $total_questions = ExaminationQuestionModel::where('examination_id', '=', $current_exam->examination_id)->count();
        $duration_hours = floor((int)$current_exam->duration_pending / 60);
        $duration_minutes = ((int)$current_exam->duration_pending % 60);
        $format = '';
        $duration = '';
        if($duration_hours > 0 || $duration_minutes > 0)
        {
            if($duration_minutes > 0) 
            {
                if($duration_hours > 0) {
                    $format .= ($duration_hours>1) ? '%d Hrs ' : '%d Hr ';
                    $format .= ($duration_minutes>1) ? '%d Mins' : '%d Min';
                    $duration = sprintf($format, $duration_hours, $duration_minutes);
                } else {
                    $format .= ($duration_minutes>1) ? '%d Mins' : '%d Min';
                    $duration = sprintf($format, $duration_minutes);
                }
            } else {
                $format .= ($duration_hours>1) ? '%d Hrs' : '%d Hr';
                $duration = sprintf($format, $duration_hours);
            }
        }

        $exam_session = [
        'assign_exam_student_id' => $current_exam->assign_exam_student_id,
        'examination_id' => $current_exam->examination_id, 
        'exam_name' => $current_exam->name,
        'exam_instruction' => $current_exam->instruction,
        'exam_date' => date('d-m-Y',strtotime($current_exam->start_time)),
        'exam_meridiem' => (date('H',strtotime($current_exam->start_time))>12) ? 'Second Half' : 'First Half',
        'total_questions' => $total_questions, 
        'duration' => $duration
        ];

        StudentExaminationModel::init_student_exam($student_id,$exam_session['examination_id']);
        $exam_settings = ExaminationModel::where('examination_id',$exam_session['examination_id'])
        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->first();
        $examination_question_groups = StudentExaminationModel::get_examination_question_group($exam_session['assign_exam_student_id']);
        $examination_questions = StudentExaminationModel::prepare_examination_questions($student_id,$exam_session['assign_exam_student_id']);


        if(empty($examination_questions)) {
            return redirect()->route('admin.exam_setup');
        }
        $exam_session['total_marks'] = 0;
        foreach($examination_question_groups as $group_key => $examination_question_group) {
            foreach($examination_questions as $examination_question) {
                if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                {
                    $exam_session['total_marks'] = $exam_session['total_marks'] + (int)$examination_question->weightage;
                    $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                }
            }
        }
        return view('front.question_paper_template.t1',compact('exam_session','examination_question_groups','examination_questions','scheduleDetail'));
    }

    public function viewQuestionPaper(Request $request,$examination_id,$type,$question_set=null)
    {

        if($type == 'off')
        {

            
            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();

            
            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);

            $scheduleDetail = DB::table('adm_tran_examination_lesson_plan_schedule')
            ->where('examination_id', $examination_id)
            ->first();
        
            $this->data['scheduleDetail'] = $scheduleDetail;
           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    
                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;


                        if($this->data['examination_info']->is_nat_exam_format == "y")
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line_saffal($examination_info->examination_id,$examination_configuration_details_id,$question_set);
                        }
                        else
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);
                        }
                        

                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                            //dd($row_val);
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,

                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }




                    }
                               
                }
            }
            

            
            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;
            //dd($this->data['sl_no']);
            $this->data['paper_question_sl_no']=0;
            
            if($this->data['examination_info']->is_nat_exam_format == "y"){
                return view('front.question_paper_template.offline_paper_amit',$this->data);
            } else {
                return view('front.question_paper_template.offline_paper_avik',$this->data);
            }
            
            
        }
        else if($type == 'doc')
        {


            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();






            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);


           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    
                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;
                     
                        $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);

                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                            //dd($row_val);
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,

                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }




                    }
                               
                }
            }
            

            
            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;

            if($this->data['examination_info']->is_nat_exam_format == "y"){

                return view('front.question_paper_template.offline_paper_word_amit',$this->data);
                
            } else {
                
                return view('front.question_paper_template.offline_paper_word_avik',$this->data);
            }

            //return view('front.question_paper_template.offline_paper_word_satyajit_test',$this->data);
            
        }


        else if($type == 'doc_con_img')
        {


            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();






            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);


           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    
                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;
                     
                       


                        if($this->data['examination_info']->is_nat_exam_format == "y")
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line_saffal($examination_info->examination_id,$examination_configuration_details_id,$question_set);
                        }
                        else
                        {
                            $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);
                        }
                        


                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                            //dd($row_val);
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,

                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }




                    }
                               
                }
            }
            

            
            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;

            //return view('front.question_paper_template.offline_paper_word',$this->data);


              $this->data['paper_question_sl_no']=0;
            
            if($this->data['examination_info']->is_nat_exam_format == "y"){
                return view('front.question_paper_template.offline_paper_word_satyajit_test_net',$this->data);
            } else {
                return view('front.question_paper_template.offline_paper_word_avik_test',$this->data);
            }


            
            
        }

        else if($type == 'preview')
        {
            

            $this->data['examination_info']=$examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();

            //dd( $this->data['examination_info']);






            $this->data['examination_question_groups']= $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);

            //dd($this->data['examination_question_groups']);


           
            $section_details = array();
            $sl_no=array();
            $off_line_question_lebel_id=array();
            $question_details = array();
            // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {


                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                

                    $section_details[$key]= $examination_question_groups_val;

                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {



                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;

                        //dd($examination_info->examination_id,$examination_configuration_details_id);
                     
                        $ecd_question= StudentExaminationModel::prepare_examination_questions_paper_admin_off_line($examination_info->examination_id,$examination_configuration_details_id);

                        //dd($ecd_question);
                        foreach($ecd_question as $key1=>$row_val)
                        {


                           
                            
                            $sl_no[$key][$row_val->off_line_question_sl_id] = [
                            'sl_no'=>$row_val->sl_no,
                            'question_sl_txt'=>$row_val->question_sl_txt,
                            'marks_division'=>$row_val->marks_division,
                            'total_marks'=>$row_val->total_marks,
                            'option_columns_no' => $row_val->option_columns_no, 
                            'off_line_question_sl_id' => $row_val->off_line_question_sl_id   
                            ];



                            $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id] = [

                                'lebel_order_no'=>$row_val->lebel_order_no,
                                'lebel_txt'=>$row_val->lebel_txt,
                                'lql_marks_division'=>$row_val->lql_marks_division,
                                'lql_total_marks'=>$row_val->lql_total_marks,
                                'add_on_opt'=>$row_val->add_on_opt,
                                'off_line_question_lebel_id'=>$row_val->off_line_question_lebel_id

                            ];

                            if($row_val->paragraph_contain_id){

                                $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = $row_val->contain;

                            }
                            else
                            {
                                 $off_line_question_lebel_id[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id]['contain'] = null;
                            }

                            $question_details[$key][$row_val->off_line_question_sl_id][$row_val->off_line_question_lebel_id][] = $row_val;

                        }

                    }
                               
                }
            }
            

            $this->data['section_details']=$section_details;
            $this->data['sl_no']=$sl_no;

            //dd($this->data['sl_no']);
            $this->data['off_line_question_lebel_id']= $off_line_question_lebel_id;
            $this->data['question_details'] = $question_details;


            $this->data['loginrole'] = RoleModel::where('name',Auth::user()->last_login_role)->first();
            $this->data['next_action_role'] = RoleModel::where('dependent_role_id',$this->data['loginrole']->id)->first();
            //dd($this->data['next_action_role']);
            if($this->data['examination_info']->is_nat_exam_format == "y"){
                return view('front.question_paper_template.offline_paper_pre_view_amit',$this->data);
            } else {
                return view('front.question_paper_template.offline_paper_pre_view_avik',$this->data);
            }
            
        }

        else
        {
            $examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')
            ->first();

         

            $total_questions = ExaminationQuestionModel::where('examination_id', '=', $examination_info->examination_id)->count();
         
            
            $exam_session = [
            
            'examination_id' => $examination_info->examination_id, 
            'exam_name' => $examination_info->name,
            'exam_instruction' => $examination_info->instruction,
            'exam_date' => date('d-m-Y',strtotime($examination_info->start_time)),
            'exam_meridiem' => (date('H',strtotime($examination_info->start_time))>12) ? 'Second Half' : 'First Half',
            'total_questions' => $total_questions, 
            'duration' => $examination_info->duration,
            'full_marks' => $examination_info->total_marks
            ];

            $scheduleDetail = DB::table('adm_tran_examination_lesson_plan_schedule')
            ->where('examination_id', $examination_id)
            ->first();

            $examination_question_groups = StudentExaminationModel::get_examination_question_group_admin($examination_info->examination_id);


           // $examination_questions = array();
            if(isset($examination_question_groups) && (count($examination_question_groups) > 0))
            {

                foreach($examination_question_groups as $key => $examination_question_groups_val)
                {
                    if(isset($examination_question_groups_val->examination_configuration_details_id))
                    {
                        $examination_configuration_details_id = $examination_question_groups_val->examination_configuration_details_id;
                        $examination_question_groups[$key]->examination_questions = StudentExaminationModel::prepare_examination_questions_paper_admin($examination_info->examination_id,$examination_configuration_details_id);
                    }
                    else
                    {
                        $examination_question_groups[$key]->examination_questions = '';
                    }              
                }
            }
            /*else
            {
                $examination_question_groups[$key]->examination_questions = ''; // Commented error code
            }*/
            
            
            if ($examination_question_groups->isEmpty()) {
                // Session::flash('error', "Question Not found");
                return redirect()->back()->with('error', 'Question Not found');
            }

            $checkIsLessonPlanExam = ExamLessonPlan::where('examination_id', $examination_id)->count();
            if($checkIsLessonPlanExam >= 1){
                return view('front.question_paper_template.lesson_plan_question',compact('exam_session','examination_question_groups','examination_info','type','scheduleDetail'));
            } else {
                return view('front.question_paper_template.t1',compact('exam_session','examination_question_groups','examination_info','type','scheduleDetail'));
            }        
            
        }        
    }

    public function exam_review(Request $request,$examination_id,$student_id)
    {
        //$assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
        
        $marks = $this->getmarks($examination_id,$student_id);

        $examination_id = $examination_id;

        $examination_info = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_name as en','en.examination_name_id','ec.examination_name_id')
            ->where('examination_id',$examination_id)
            ->select('adm_tran_examination.*','en.name as examinamtion_name','ec.total_marks','ec.is_nat_exam_format')->first();

         

            $total_questions = ExaminationQuestionModel::where('examination_id', '=', $examination_info->examination_id)->count();
         
            
            $exam_session = [
            
            'examination_id' => $examination_info->examination_id, 
            'exam_name' => $examination_info->name,
            'exam_instruction' => $examination_info->instruction,
            'exam_date' => date('d-m-Y',strtotime($examination_info->start_time)),
            'exam_meridiem' => (date('H',strtotime($examination_info->start_time))>12) ? 'Second Half' : 'First Half',
            'total_questions' => $total_questions, 
            'duration' => $examination_info->duration,
            'full_marks' => $examination_info->total_marks
            ];

            $student_assign_exam = AssignExamStudentModel::where('examination_id', '=', $examination_id)->where('student_id', '=', $student_id)->first();

            $assign_exam_student_id = $student_assign_exam->assign_exam_student_id;

           $examination_question_groups = StudentExaminationModel::get_examination_question_group($assign_exam_student_id);
        $examination_questions = StudentExaminationModel::prepare_examination_questions($student_assign_exam->student_id,$assign_exam_student_id);


           $exam_session['total_marks'] = 0;
        foreach($examination_question_groups as $group_key => $examination_question_group) {
            foreach($examination_questions as $examination_question) {
                if($examination_question_group->examination_configuration_details_id == $examination_question->examination_configuration_details_id)
                {
                    $exam_session['total_marks'] = $exam_session['total_marks'] + (int)$examination_question->weightage;
                    $examination_question_groups[$group_key]->examination_questions[] = $examination_question;
                }
            }
        }
        
            $formHtml = view(view_student.'.examination.preview.paper',compact('exam_session','examination_question_groups','examination_info','marks'))->render();
        // $formHtml = 'hi';
        // //$formHtml = view(view_admin.'.course.form_popup', $this->data)->render();
        return \Response::json(['html'=>$formHtml]);
    }

    public function getmarks($exam_id,$student_id)
    {
        $my_rank_sql = DB::Select("
                  select t2.* from(
                  select t1.*,
                  ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                    FROM
                        `adm_tran_result_details` AS rd
                    JOIN adm_mst_examination_configuration_details AS ecd
                    ON
                        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                    JOIN adm_mst_examination_configuration ec ON
                        ec.examination_configuration_id = ecd.examination_configuration_id
                    JOIN adm_tran_examination_question AS eq
                    ON
                        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                    JOIN adm_tran_student_examination AS se
                    ON
                        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                    JOIN users as u on u.id=rd.student_id    
                    WHERE
                        rd.examination_id = ".$exam_id."
                    GROUP BY
                        rd.student_id

                    ORDER BY get_marks DESC) as t1) as t2 where t2.id =".$student_id

                    );

                    $my_rank = $my_rank = !empty($my_rank_sql) ? $my_rank_sql[0] : (object) ['total_marks' => 0, 'get_marks' => 0, 'attempted' => 0, 'get_correct' => 0, 'get_incorrect' => 0, 'student_rank' => 0];

                   return $my_rank;
    }

  

    // public function getExamMeetingDetails(Request $request)
    // {
    //     $examinationId = $request->query('examination_id');
    //     $assignExamStudentId = $request->query('assign_exam_student_id');
    //     // dd($assignExamStudentId);

    //     // Get the assign_exam_teacher_id for this student and exam
    //     $assignExamTeacher = DB::table('adm_tran_assign_exam_teacher_student')
    //         ->where('assign_exam_student_id', $assignExamStudentId)
    //         ->where('examination_id', $examinationId)
    //         ->first();
    //     // dd($assignExamTeacher);

    //     if (!$assignExamTeacher) {
    //         return response()->json(['error' => 'assign_exam_teacher_student not found'], 404);
    //     }

    //     $assignExamTeacherId = $assignExamTeacher->assign_exam_teacher__id;
    //     // dd($assignExamTeacherId);

    //     // Now get the examination record, but also filter by assign_exam_teacher_id
    //     $examination = DB::table('adm_tran_omp_examination')
    //         ->where('examination_id', $examinationId)
    //         ->where('assign_exam_teacher_id', $assignExamTeacherId)
    //         ->first();

    //     if (!$examination) {
    //         return response()->json(['error' => 'examination not found or teacher mismatch'], 404);
    //     }

    //     $ompDetailsId = $examination->omp_details_id;
    //     $ompDetails = DB::table('adm_tran_omp_details')
    //         ->where('omp_details_id', $ompDetailsId)
    //         ->first();

    //     if (!$ompDetails) {
    //         return response()->json(['error' => 'OMP details not found'], 404);
    //     }

    //     $sdkKey = $ompDetails->sdk_key;
    //     $sdkSecret = $ompDetails->sdk_secret_key;
    //     // dd($sdkKey);

    //     $zoomId = $examination->zoom_id;
    //     $zoomPass = $examination->zoom_password;
    //     $user = Auth::user();

    //     // Store meeting details in session
    //     session([
    //         'meetingId' => $zoomId,
    //         'sdkKey' => $sdkKey,
    //         'sdkSecret' => $sdkSecret,
    //         'userId' => $user->id,
    //         'userName' => $user->fullname . '|' . $user->id,
    //         'passWord' => $zoomPass,
    //         'role' => 0,
    //     ]);

    //     return response()->json(['success' => true]);
    // }

    public function getExamMeetingDetails(Request $request)
    {
        $examinationId = $request->query('examination_id');
        $assignExamStudentId = $request->query('assign_exam_student_id');

        $examSlotInvigilator = DB::table('adm_tran_exam_slot_invigilator_student')
            ->where('assign_exam_student_id', $assignExamStudentId)
            ->first();

        if (!$examSlotInvigilator) {
            return response()->json(['error' => 'Exam slot invigilator not found'], 404);
        }

        $invigilatorId = $examSlotInvigilator->exam_slot_invigilator_id;

        // Try to get the examination using invigilator ID
        $examination = DB::table('adm_tran_omp_examination')
            ->where('exam_slot_invigilator_id', $invigilatorId)
            ->first();

        // If no meeting exists, create one
        if (!$examination) {
            $createMeetingResponse = $this->createZoomMeetingIfNotExists($invigilatorId);
            if (!$createMeetingResponse['success']) {
                return response()->json(['error' => $createMeetingResponse['message']], 500);
            }

            // ✅ Re-fetch the meeting from DB instead of using return data
            $examination = DB::table('adm_tran_omp_examination')
                ->where('exam_slot_invigilator_id', $invigilatorId)
                ->first();

            if (!$examination) {
                return response()->json(['error' => 'Meeting created but not found'], 500);
            }
        }

        $ompDetails = DB::table('adm_tran_omp_details')
            ->where('omp_details_id', $examination->omp_details_id)
            ->first();

        if (!$ompDetails) {
            return response()->json(['error' => 'OMP details not found'], 404);
        }

        $user = Auth::user();

        session([
            'meetingId' => $examination->zoom_id,
            'sdkKey' => $ompDetails->sdk_key,
            'sdkSecret' => $ompDetails->sdk_secret_key,
            'userId' => $user->id,
            'userName' => $user->fullname . '|' . $user->id,
            'passWord' => $examination->zoom_password,
            'role' => 0,
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    private function createZoomMeetingIfNotExists($invigilatorId)
    {
        $clientId = Auth::user()->client_id;

        DB::beginTransaction();
        try {
            if (!is_numeric($invigilatorId)) {
                return ['success' => false, 'message' => 'Invalid invigilator ID'];
            }

            $invigilatorDetails = DB::select("
                SELECT 
                    esi.exam_slot_invigilator_id,
                    esi.exam_slot_id,
                    esi.user_id,
                    es.name AS slot_name,
                    es.exam_start_at,
                    es.exam_end_at,
                    e.examination_id,
                    e.name AS exam_name,
                    u.full_name AS invigilator_name
                FROM adm_tran_exam_slot_invigilator AS esi
                JOIN adm_tran_exam_slot AS es ON es.exam_slot_id = esi.exam_slot_id
                JOIN adm_tran_examination AS e ON e.exam_slot_id = es.exam_slot_id
                JOIN users AS u ON u.id = esi.user_id
                WHERE esi.exam_slot_invigilator_id = ?
                AND esi.is_active = 'y'
                AND es.is_active = 'y'
                LIMIT 1
            ", [$invigilatorId]);

            if (empty($invigilatorDetails)) {
                return ['success' => false, 'message' => 'Invigilator details not found'];
            }

            $examDetails = $invigilatorDetails[0];

            $existingMeeting = OMPExaminationModel::where('exam_slot_invigilator_id', $invigilatorId)->first();
            if ($existingMeeting) {
                $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
                    ->where('adm_tran_omp_details.client_id', $clientId)
                    ->where('adm_tran_omp_details.is_active', 'y')
                    ->where('adm_tran_omp_details.omp_details_id', $existingMeeting->omp_details_id)
                    ->select(
                        'adm_tran_omp_details.sdk_key',
                        'adm_tran_omp_details.sdk_secret_key'
                    )->first();

                if ($ompDetails) {
                    return [
                        'success' => true,
                        'sdkKey' => $ompDetails->sdk_key,
                        'sdkSecret' => $ompDetails->sdk_secret_key,
                        'message' => "Meeting already exists",
                        'meetingId' => $existingMeeting->zoom_id,
                        'passWord' => $existingMeeting->zoom_password ?? null,
                        'joinUrl' => $existingMeeting->zoom_join_url,
                        'startUrl' => $existingMeeting->zoom_start_url,
                        'userId' => Auth::user()->id,
                        'userName' => Auth::user()->full_name . '|' . Auth::user()->id,
                        'role' => 1,
                    ];
                }
            }

            $startTime = Carbon::parse($examDetails->exam_start_at);
            $endTime = Carbon::parse($examDetails->exam_end_at);

            $availableOmpSlots = DB::select("
                SELECT od.omp_details_id
                FROM adm_tran_omp_details AS od
                LEFT JOIN adm_tran_omp_examination AS oe
                    ON od.omp_details_id = oe.omp_details_id
                    AND DATE_ADD(
                        STR_TO_DATE(
                            SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1),
                            '%Y-%m-%dT%H:%i:%s'
                        ),
                        INTERVAL oe.zoom_duration MINUTE
                    ) BETWEEN STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
                        AND STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
                WHERE oe.omp_examination_id IS NULL
                AND od.client_id = ?
                AND od.is_active = 'y'
                LIMIT 1
            ", [$startTime->format('Y-m-d H:i:s'), $endTime->format('Y-m-d H:i:s'), $clientId]);

            if (empty($availableOmpSlots)) {
                return ['success' => false, 'message' => 'No available Zoom slots for this time period'];
            }

            $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
                ->where('adm_tran_omp_details.client_id', $clientId)
                ->where('adm_tran_omp_details.is_active', 'y')
                ->where('adm_tran_omp_details.omp_details_id', $availableOmpSlots[0]->omp_details_id)
                ->select(
                    'adm_tran_omp_details.omp_details_id',
                    'adm_tran_omp_details.zoom_account_id',
                    'adm_tran_omp_details.zoom_client_id',
                    'adm_tran_omp_details.zoom_client_secret',
                    'adm_tran_omp_details.sdk_key',
                    'adm_tran_omp_details.sdk_secret_key'
                )->first();

            if (!$ompDetails) {
                return ['success' => false, 'message' => 'OMP details not found'];
            }

            $userSec = $ompDetails->zoom_client_id . ':' . $ompDetails->zoom_client_secret;
            $client_id_client_secret = base64_encode($userSec);

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id=' . $ompDetails->zoom_account_id,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Basic ' . $client_id_client_secret,
                ),
            ));

            $response = curl_exec($curl);
            if (curl_error($curl)) {
                curl_close($curl);
                return ['success' => false, 'message' => 'Failed to get Zoom access token'];
            }
            curl_close($curl);

            $tokenResponse = json_decode($response);
            if (!isset($tokenResponse->access_token)) {
                return ['success' => false, 'message' => 'Invalid Zoom token response'];
            }

            $exam_start_time = $startTime->format('Y-m-d\TH:i:s\Z');
            $exam_duration = $startTime->diffInMinutes($endTime);

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.zoom.us/v2/users/me/meetings',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    "topic" => $examDetails->slot_name,
                    "type" => 2,
                    "start_time" => $exam_start_time,
                    "duration" => $exam_duration,
                    "timezone" => "Asia/Calcutta",
                    "settings" => [
                        "host_video" => true,
                        "participant_video" => true,
                        "cn_meeting" => false,
                        "in_meeting" => false,
                        "join_before_host" => false,
                        "jbh_time" => 0,
                        "mute_upon_entry" => false,
                        "watermark" => false,
                        "use_pmi" => false,
                        "approval_type" => 2,
                        "audio" => "both",
                        "auto_recording" => "none",
                        "enforce_login" => false,
                        "enforce_login_domains" => "",
                        "alternative_hosts" => "",
                        "close_registration" => false,
                        "show_share_button" => false,
                        "allow_multiple_devices" => false,
                        "registrants_confirmation_email" => false,
                        "waiting_room" => false,
                        "request_permission_to_unmute_participants" => false,
                        "registrants_email_notification" => false,
                        "meeting_authentication" => false,
                        "encryption_type" => "enhanced_encryption",
                        "approved_or_denied_countries_or_regions" => [
                            "enable" => false
                        ],
                        "breakout_room" => [
                            "enable" => false
                        ],
                        "internal_meeting" => false,
                        "continuous_meeting_chat" => [
                            "enable" => false,
                            "auto_add_invited_external_users" => false
                        ],
                        "participant_focused_meeting" => false,
                        "push_change_to_calendar" => false,
                        "resources" => [],
                        "auto_start_meeting_summary" => false,
                        "auto_start_ai_companion_questions" => false
                    ]
                ]),
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $tokenResponse->access_token,
                ),
            ));

            $meetingResponse = curl_exec($curl);
            if (curl_error($curl)) {
                curl_close($curl);
                return ['success' => false, 'message' => 'Failed to create Zoom meeting'];
            }
            curl_close($curl);

            $meetingData = json_decode($meetingResponse);
            if (!isset($meetingData->id)) {
                return ['success' => false, 'message' => 'Invalid meeting creation response', 'response' => $meetingData];
            }

            $ompExamination = [
                'omp_details_id' => $ompDetails->omp_details_id,
                'exam_slot_invigilator_id' => $invigilatorId,
                'access_token' => $tokenResponse->access_token,
                'token_type' => $tokenResponse->token_type,
                'expires_in' => $tokenResponse->expires_in,
                'zoom_uuid' => $meetingData->uuid ?? null,
                'zoom_id' => (string)$meetingData->id,
                'zoom_host_id' => $meetingData->host_id ?? null,
                'zoom_host_email' => $meetingData->host_email ?? null,
                'zoom_topic' => $meetingData->topic ?? null,
                'zoom_type' => $meetingData->type ?? null,
                'zoom_status' => $meetingData->status ?? null,
                'zoom_start_time' => isset($meetingData->start_time) ? strtotime($meetingData->start_time) : $startTime->timestamp,
                'zoom_duration' => $meetingData->duration ?? $exam_duration,
                'zoom_timezone' => $meetingData->timezone ?? 'Asia/Calcutta',
                'zoom_created_at' => $meetingData->created_at ?? null,
                'zoom_start_url' => $meetingData->start_url ?? null,
                'zoom_join_url' => $meetingData->join_url ?? '',
                'zoom_password' => $meetingData->password ?? null,
                'zoom_h323_password' => $meetingData->h323_password ?? null,
                'zoom_pstn_password' => $meetingData->pstn_password ?? null,
                'zoom_encrypted_password' => $meetingData->encrypted_password ?? null,
                'encode_client_idsecret' => $client_id_client_secret,
                'created_by' => Auth::user()->id,
                'is_active' => 'y'
            ];

            $insertId = OMPExaminationModel::insertGetId($ompExamination);

            if ($insertId) {
                ActivityLog::create_activity_log('create', 'OMP Examination Model', $insertId);
                DB::commit();

                return [
                    'success' => true,
                    'sdkKey' => $ompDetails->sdk_key,
                    'sdkSecret' => $ompDetails->sdk_secret_key,
                    'meetingId' => $meetingData->id,
                    'passWord' => $meetingData->password ?? null,
                    'joinUrl' => $meetingData->join_url,
                    'startUrl' => $meetingData->start_url,
                    'userId' => Auth::user()->id,
                    'userName' => Auth::user()->full_name . '|' . Auth::user()->id,
                    'role' => 1,
                ];
            } else {
                DB::rollback();
                return ['success' => false, 'message' => "Failed to save meeting details"];
            }

        } catch (\Throwable $e) {
            DB::rollback();
            return ['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function showProcMeeting(Request $request)
    {
        return view(view_student.'.examination.zoom_exam', [
        ]);
    }
  
    public function clearZoomSession()
    {
        session()->forget(['success', 'sdkKey', 'sdkSecret', 'meetingId', 'passWord']);
        return response()->json(['success' => true]);
    }

    public function examAuth(Request $request)
    {
        // Get the user ID (same logic as in index method)
        $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        
        // Get examination data from the request
        $examination_id = $request->input('examination_id');
        $assign_exam_student_id = $request->input('assign_exam_student_id');
        $exam_name = $request->input('exam_name');
        
        // You can fetch additional exam data if needed
        $exam_data = [];
        if($examination_id) {
            // Fetch exam details from database
            $exam_data = DB::table('adm_tran_examination as e')
                ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
                ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
                ->where('e.examination_id', $examination_id)
                ->where('aes.student_id', $userId)
                ->where('e.client_id', Auth::User()->client_id)
                ->where('e.is_active', 'y')
                ->first();
        }
        // dd($exam_data);

        AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
            ->update(['attendence_status_in_centre' => 'p']);
        
        return view(view_student.'.examination.exam_auth_webcam', [
            'examination_id' => $examination_id,
            'assign_exam_student_id' => $assign_exam_student_id,
            'exam_name' => $exam_name,
            'exam_data' => $exam_data,
            'user_id' => $userId
        ]);
    }

    // public function verifyWebcamImage(Request $request)
    // {
    //     try {
    //         $webcam_image = $request->input('webcam_image');
    //         $compareResult = User::compareWebcamImageWithProfileImage($webcam_image);
            
    //         if ($compareResult == '1') {
    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Successfully verified'
    //             ]);
    //         } else {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Your Profile image does not matched with your image!'
    //             ]);
    //         }
            
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }

    public function verifyWebcamImage(Request $request)
    {
        try {
            $webcam_image = $request->input('webcam_image');
            
            if (!$webcam_image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Webcam image not provided'
                ]);
            }
            
            $compareData = User::compareWebcamImageWithProfileImage2($webcam_image);
            
            if ($compareData['result'] == '1') {
                return response()->json([
                    'success' => true,
                    'message' => 'Successfully verified'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $compareData['error'] ?? 'Verification failed'
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::error('Error in verifyWebcamImage: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Verification failed: ' . $e->getMessage()
            ]);
        }
    }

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
                    $data = AssignExamStudentModel::findOrFail($request->id);
                    $data->is_apply_for_reupload_answersheet = $request->status;
                    $data->save();
                    DB::commit();
                    $status_change = ['module'=>__('adminstaticword.is_apply_for_reupload_answersheet'),'title'=>$data->term_name];
                    return response()->json(['success' => ($data->is_apply_for_reupload_answersheet == 'y') ? trans('flash.ReuploadAnswersheetStatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
                }   
                catch(Exception $e) {   
                    DB::rollback(); 
                    return back();
                }
            }
        }
    }

    public function zoom_proctor_leave()
    {
        $data = [
            'title' => 'Zoom Proctoring Warning',
            'description' => 'You have left the zoom proctoring session',
            'pageTitle' => 'Exam Warning',
            'showWarningAfter' => 0, // Show immediately
        ];

        return view(view_student.'.examination.zoom_proctor_leave', $data);
    }
}