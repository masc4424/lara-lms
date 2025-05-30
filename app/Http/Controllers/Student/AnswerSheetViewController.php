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
    public function answersheet_paper(Request $request, $assign_exam_student_id)
    {
        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->first();
        
        $examination_id = $assign_exam_student_details->examination_id;
    
        if (!Auth::check()) {
            return redirect()->route('answer_sheet.login', base64_encode($examination_id));
        }
    
        $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
            ->where('adm_tran_examination.examination_id', $examination_id)
            ->select('ecd.group_name', 'ecd.examination_configuration_details_id', 'ecd.examination_configuration_id')
            ->get();
    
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
    
        $this->data['exam_and_userdetails'] = $exam_and_userdetails;
        $this->data['examination_group'] = $examination_group;
        $this->data['assign_exam_student_id'] = $assign_exam_student_id;
        
        return view(view_student . '.answer_sheet_view.answer_sheet_view', $this->data);
    }

   



}