<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Carbon;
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

Use App\OfflineQuestionLebel;
Use App\OfflineQuestionSerial;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\RoleModel;



class EmailSolutionViewController extends Controller
{
    public function __construct()
    {
        //return $this->middleware('auth');
    }
    public function index(Request $request,$assign_exam_student_id)
    {
        $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
        

        $examination_id = $assign_exam_student_details->examination_id;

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
            
            //dd($examination_question_groups);
            if ($examination_question_groups->isEmpty()) {
                Session::flash('error', "Question Not found");
                return redirect()->route('exam_setup');
            }
        
            return view('front.question_paper_template.email_solution_view',compact('exam_session','examination_question_groups','examination_info'));
    }
}
