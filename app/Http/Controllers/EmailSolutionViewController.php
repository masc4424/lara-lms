<?php

namespace App\Http\Controllers;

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

            $student_assign_exam = AssignExamStudentModel::find($assign_exam_student_id);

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

    public function user_check(Request $request,$exam_id)
    {
        $exam_id = base64_decode($exam_id);
        if($request->isMethod('post')) {
                $rule  =  array(
                    'email' => 'required',
                    'dob' => 'required'
                  );
                $validator = Validator::make($request->all(),$rule);
                  if($validator->fails()) {                               
                    return redirect()->back()->withErrors($validator->errors()->all())->withInput();   
                  } else {
                    DB::beginTransaction();
                    try {

                        $dob = Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d');
                        $checkuser = User::where('email',$request->email)->where('dob',$dob)->first();

                        if(isset($checkuser))
                        {
                            if(isset($exam_id))
                            {
                                $assign_exam_details1 = AssignExamStudentModel::where('examination_id',$exam_id)
                                ->where('student_id',$checkuser['id'])
                                ->first();
                                $assign_exam_details1_array = $assign_exam_details1 ? $assign_exam_details1->toArray() : [];


                                if(($assign_exam_details1_array))
                                {
                                    
                                    //dd($assign_exam_details1_array['assign_exam_student_id']);

                                    return redirect()->route('emailsolutionview.paper_view', ['assign_exam_student_id' => $assign_exam_details1_array['assign_exam_student_id']]);
                                }
                                else {
                                    return redirect('admin.index')->withErrors('Data does not match.')->withInput();
                                }
                            }
                            else {
                                return redirect('admin.index')->withErrors('Examination ID not correct.')->withInput();
                            }
                            
                        } else {
                           return redirect()->back()->withErrors('Data does not match. Please check your credentials.')->withInput();
                        }

                    }
                    catch(Exception $e) {
                      DB::rollback(); 
                      return back();
                    }
                  }
        }
        else
        {
            $this->data['newexam_id'] = base64_encode($exam_id); 
            return view(view_admin.'.email_solution_view.front_page',$this->data);
        }
    }
}
