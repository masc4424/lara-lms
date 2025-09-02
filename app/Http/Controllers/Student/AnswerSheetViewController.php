<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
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
use App\StudentExaminationFinalModel;
use App\ExaminationResultModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationQuestionModel;
Use App\StudentExaminationOptionModel;
Use App\StudentExaminationMatchingOptionModel;

Use App\OfflineQuestionLebel;
Use App\OfflineQuestionSerial;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\RoleModel;
use App\User;
use Carbon\Carbon;
use App\Helpers\ImageHelper;

use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;



class AnswerSheetViewController extends Controller
{
    /**
     * List of all types of assigned exams
     * 
     * @return array                                                                                        
     */
    // public function answersheet_paper(Request $request, $assign_exam_student_id)
    // {
    //     $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
        
    //     $examination_id = $assign_exam_student_details->examination_id;
    
    //     if (!Auth::check()) {
    //         return redirect()->route('answer_sheet.login', base64_encode($examination_id));
    //     }
    
    //     $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
    //         ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
    //         ->where('adm_tran_examination.examination_id', $examination_id)
    //         ->select('ecd.group_name', 'ecd.examination_configuration_details_id', 'ecd.examination_configuration_id')
    //         ->get();
    
    //     $exam_and_userdetails = DB::table('adm_tran_assign_exam_student as aes')
    //         ->join('adm_tran_examination as e', 'aes.examination_id', '=', 'e.examination_id')
    //         ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
    //         ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
    //         ->join('users as u', 'u.id', '=', 'aes.student_id')
    //         ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
    //         ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
    //         ->where('aes.assign_exam_student_id', $assign_exam_student_id)
    //         ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
    //         ->select(
    //             'e.name as exam_name',
    //             'u.full_name',
    //             'c.title',
    //             'elps.start_time',
    //             'e.duration',
    //             'e.examination_id'
    //         )
    //         ->first();
    
    //     $this->data['exam_and_userdetails'] = $exam_and_userdetails;
    //     $this->data['examination_group'] = $examination_group;
    //     $this->data['assign_exam_student_id'] = $assign_exam_student_id;
        
    //     return view(view_student . '.answer_sheet_view.answer_sheet_view', $this->data);
    // }

    public function answersheet_paper(Request $request, $assign_exam_student_id)
    {
        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
        $examination_id = $assign_exam_student_details->examination_id;
        
        if (!Auth::check()) {
            return redirect()->route('answer_sheet.login', base64_encode($examination_id));
        }
    
        $exam_method = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
            ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
            ->first('e.exam_method')->exam_method;
    
        $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
            ->leftJoin('adm_tran_student_exam_answer_sheet as seas', function($join) use($assign_exam_student_id) {
                $join->on('seas.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
                    ->where('seas.assign_exam_student_id', '=', $assign_exam_student_id)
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
    
        if ($exam_method == 'on') {
            $exam_summary = DB::table(function ($query) use($assign_exam_student_id) {
                $query->select(
                    'aes.assign_exam_student_id',
                    'e.question_paper_uploaded_file',
                    'aes.all_question_one_file_upload',
                    'aes.annoted_file',
                    'e.examination_id'
                )
                ->from('adm_tran_assign_exam_student AS aes')
                ->join('adm_tran_examination as e','e.examination_id','aes.examination_id')
                ->where('aes.assign_exam_student_id', '=', $assign_exam_student_id);
            }, 't1')
            ->first();
        } else {
            $exam_summary = DB::table(function ($query) use($assign_exam_student_id) {
                $query->select(
                    'aes.assign_exam_student_id',
                    'e.question_paper_uploaded_file',
                    'aes.all_question_one_file_upload',
                    'aes.annoted_file',
                    'e.examination_id'
                )
                ->from('adm_tran_assign_exam_student AS aes')
                ->join('adm_tran_examination AS e', 'e.examination_id', '=', 'aes.examination_id')
                ->where('aes.assign_exam_student_id', '=', $assign_exam_student_id)
                ->groupBy('e.examination_id');
            }, 't1')
            ->first();
        }
    
        $exam_and_userdetails = DB::table('adm_tran_assign_exam_student as aes')
            ->join('adm_tran_examination as e', 'aes.examination_id', '=', 'e.examination_id')
            ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
            ->join('users as u', 'u.id', '=', 'aes.student_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
            ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
            ->where('aes.assign_exam_student_id', $assign_exam_student_id)
            ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
            ->select(
                'e.name as exam_name',
                'u.full_name',
                'c.title',
                'elps.start_time',
                'e.duration',
                'e.examination_id'
            )
            ->first();
    
        // Get consolidated answer sheet file
        $consolidated_answer_sheet = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
            ->select('all_question_one_file_upload')
            ->first();
    
        // Process consolidated answer sheet
        $consolidated_file_data = [
            'download_url' => '',
            'file_type' => '',
            'file_name' => '',
            'exists' => false
        ];
    
        if (!empty($consolidated_answer_sheet->all_question_one_file_upload)) {
            if (ImageHelper::file_exists_check('student_ans_files/'.$consolidated_answer_sheet->all_question_one_file_upload)) {
                $filePath = $consolidated_answer_sheet->all_question_one_file_upload;
                $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                
                $consolidated_file_data['download_url'] = ImageHelper::file_get_path('student_ans_files/'.$filePath) ;
                $consolidated_file_data['file_type'] = $fileExtension;
                $consolidated_file_data['exists'] = true;
                
                // Set appropriate file name based on type
                switch ($fileExtension) {
                    case 'pdf':
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet (PDF)';
                        break;
                    case 'zip':
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet (ZIP)';
                        break;
                    case 'docx':
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet (Word)';
                        break;
                    default:
                        $consolidated_file_data['file_name'] = 'Complete Answer Sheet';
                        break;
                }
            }
        }
    
        // Process each examination group to add file URLs
        foreach($examination_group as $group) {
            $group->download_url = '';
            $group->file_type = '';
            $group->file_name = '';
            
            if (!empty($group->document_name)) {
                if (ImageHelper::file_exists_check('student_exam_answer_sheet/'.$group->document_name)) {
                    $filePath = $group->document_name;
                    $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    
                    $group->download_url = ImageHelper::file_get_path('student_exam_answer_sheet/'.$filePath);
                    $group->file_type = $fileExtension;
                    
                    // Set appropriate file name based on type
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
        $this->data['assign_exam_student_id'] = $assign_exam_student_id;
        $this->data['consolidated_file_data'] = $consolidated_file_data;
    
        return view(view_student . '.answer_sheet_view.answer_sheet_view', $this->data);
    }

   



}