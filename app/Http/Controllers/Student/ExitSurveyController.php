<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;

use App\Helpers\CourseStructureHelper;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use App\CourseInclude;
use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\CourseClass;
use App\Categories;
use App\User;
use App\Order;
use App\Answer;
use Session;
use App\QuizTopic;
use Carbon\Carbon;
use App\Quiz;
use Auth;
use Redirect;
use App\Models\SurveyExam;
use Cookie;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use App\PlanSubscribe;
use App\Setting;
use DataTables;
use Validator;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;
use App\Models\CourseSurveyHeaderModel;

class ExitSurveyController extends Controller
{
    public function survey_exam(Request $request, $course_id)
    {

        if(!permissionCheck(['student_exit_survey','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }

        try {
            $student_id = Auth::user()->id;

            $cours_survey_header=CourseSurveyHeaderModel::where('course_id', $course_id)->first();

            if (!$cours_survey_header) {
                return back()->with('error', 'Survey not found or inactive');
            }


            $survey_exam = SurveyExam::where('course_survey_id', $cours_survey_header->course_survey_id)->first();

            if (!$survey_exam) {
                return back()->with('error', 'Survey not found or inactive');
            }

            $examination_id = $survey_exam->examination_id;
                
            $assign_exam_student = AssignExamStudentModel::where('examination_id', $examination_id)
            ->where('student_id', $student_id)
            ->first();

            if (!$assign_exam_student) {
                return back()->with('error', 'You are not assigned to this examination');
            }

            $assign_exam_student_id = $assign_exam_student->assign_exam_student_id;
                
            if (!$assign_exam_student_id) {
                return back()->with('error', 'You are not assigned to this examination');
            }
            

            AssignExamStudentModel::where('examination_id', $examination_id)
              ->where('student_id', $student_id)
              ->update(['start_time' => now()]);


            if($assign_exam_student->end_at)
            {

              return redirect()->route('student.course.exit_survey_complete', $assign_exam_student_id);

            }
            else
            {

               StudentExaminationModel::init_student_exam($student_id,$examination_id);  

               return redirect()->route('student.course.exit_survey', $assign_exam_student_id);

             }
            
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
 
    public function exit_survey(Request $request, $assign_exam_student_id)
    {
        if(!permissionCheck(['student_exit_survey','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }

        if (AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
            ->whereNotNull('end_at')
            ->count())
        {
        return redirect()->route('student.course.index');
        }
        
        $examData = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
            ->leftJoin('adm_tran_course_survey_header as csh', 'csh.course_survey_header_id', '=', 'aes.course_survey_header_id')
            ->leftJoin('courses', 'courses.id', '=', 'csh.course_id')
            ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', '=', 'csh.course_survey_header_id')
            ->where('aes.assign_exam_student_id', $assign_exam_student_id)
            ->select('csh.course_id', 'courses.title as course_title', 'elps.start_time', 'elps.end_time')
            ->first();
        
        if ($examData) {
            $this->data['course_id'] = $examData->course_id;
            $this->data['course_title'] = $examData->course_title;
            $this->data['start_time'] = $examData->start_time;
            $this->data['end_time'] = $examData->end_time;
        }

        // Check if survey is expired
        $this->data['is_expired'] = false;
        if (!empty($this->data['end_time'])) {
            $endDate = Carbon::parse($this->data['end_time']);
            $now = Carbon::now();
            
            if ($now->gt($endDate)) {
                $this->data['is_expired'] = true;
            }
        }

        if($request->isMethod('post')) {
            // Prevent submission if survey is expired
            if ($this->data['is_expired']) {
                return redirect()->back()->with('error', 'This survey has expired and cannot be submitted.');
            }

            $rule = array(
                'answers' => 'required',
            );
            
            $validator = Validator::make($request->all(), $rule);
            
            if($validator->fails()) {
                return \Response::json(['errors' => $validator->errors()]);
            } else {
                DB::beginTransaction();
                try {
                    $answers = $request->answers;
                    
                    foreach($answers as $key => $value) {
                        DB::select("update  
                        `adm_tran_student_examination` as se
                        join adm_tran_question_option as qo on qo.question_id = se.question_id and qo.course_survey_answer_id = ".$value."
                        set se.ans1 = qo.question_option_id
                        where se.student_examination_id = ".$key);
                    }

                    AssignExamStudentModel::where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
                    ->update(['end_at' => now()]);
                    ActivityLog::create_activity_log('submit', 'Exit Survey', $assign_exam_student_id);

                    DB::commit();

                    $questions = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
                        ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                        ->where('adm_tran_assign_exam_student.assign_exam_student_id', 
                        $assign_exam_student_id)
                        ->select(
                            'eq.student_examination_id',
                            'q.question_txt'
                        )
                        ->get();
                                
                    $options = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
                        ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                        ->leftJoin('adm_tran_question_option as qo', 'qo.question_id', '=', 'q.question_id')
                        ->where('adm_tran_assign_exam_student.assign_exam_student_id', 
                        $assign_exam_student_id)
                        ->select(
                            'qo.course_survey_answer_id',
                            'qo.option_value',
                            'qo.option_sequence'
                        )
                        ->groupBy('qo.course_survey_answer_id')
                        ->get();
                                
                    $this->data['options'] = $options;
                    $this->data['questions'] = $questions;
                    $this->data['assign_exam_student_id'] = $assign_exam_student_id;
                    
                    return redirect()->route('student.course.exit_survey_complete', $assign_exam_student_id)->with('success', trans('flash.Added', ['module' => __('adminstaticword.ExitSurvey')]));
                }
                catch(Exception $e) {
                    DB::rollback();
                    return back()->with('error', $e->getMessage());
                }
            }
        } else {
            $answered = StudentExaminationModel::where('assign_exam_student_id', $assign_exam_student_id)
                ->whereNotNull('ans1')
                ->count();
            
            $questions = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
                ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                ->where('adm_tran_assign_exam_student.assign_exam_student_id', $assign_exam_student_id)
                ->select(
                    'eq.student_examination_id',
                    'q.question_txt'
                )
                ->get();

            $this->data['show_exit_survey'] = false;
            $this->data['days_remaining'] = 0;
            
            if (!empty($this->data['end_time'])) {
                $endDate = Carbon::parse($this->data['end_time']);
                $now = Carbon::now();
                
                if ($now->lt($endDate)) {
                    $this->data['show_exit_survey'] = true;
                    $this->data['days_remaining'] = $now->diffInDays($endDate);
                }
            }
            
            $this->data['questions'] = $questions;
            $this->data['assign_exam_student_id'] = $assign_exam_student_id;
            
            $options = AssignExamStudentModel::leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'adm_tran_assign_exam_student.assign_exam_student_id')
                ->leftJoin('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
                ->leftJoin('adm_tran_question_option as qo', 'qo.question_id', '=', 'q.question_id')
                ->where('adm_tran_assign_exam_student.assign_exam_student_id', 
                $assign_exam_student_id)
                ->select(
                    'qo.course_survey_answer_id',
                    'qo.option_value',
                    'qo.option_sequence'
                )
                ->groupBy('qo.course_survey_answer_id')
                ->get();

            $this->data['options'] = $options;
            
            return view(view_student.'.course.exit_survey', $this->data);
        }
    }

  
     public function exit_survey_complete(Request $request, $assign_exam_student_id)
    {
        if(!permissionCheck(['student_exit_survey','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
      $questions = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
            ->leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
            ->leftJoin('adm_tran_question as q','q.question_id','eq.question_id')
            ->leftJoin('adm_tran_question_option as qo', 'qo.question_option_id', 'eq.ans1')
            ->where('aes.assign_exam_student_id', $assign_exam_student_id)
            ->select(
                'eq.student_examination_id',
                'q.question_txt',
                'qo.course_survey_answer_id'
            
            )
            ->get();
            
      $options =DB::table('adm_tran_assign_exam_student as aes')
          ->leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
          ->leftJoin('adm_tran_question as q','q.question_id','eq.question_id')
          ->leftJoin('adm_tran_question_option as qo','qo.question_id','q.question_id')
          ->where('aes.assign_exam_student_id', $assign_exam_student_id)
          ->select(
          'qo.course_survey_answer_id',
          'qo.option_value',
          'qo.option_sequence'
      )
      ->groupBy('qo.course_survey_answer_id')
      ->get();

       $examData = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
            ->leftJoin('adm_tran_course_survey_header as csh', 'csh.course_survey_header_id', '=', 'aes.course_survey_header_id')
            ->leftJoin('courses', 'courses.id', '=', 'csh.course_id')
            ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', '=', 'csh.course_survey_header_id')
            ->where('aes.assign_exam_student_id', $assign_exam_student_id)
            ->select('csh.course_id', 'courses.title as course_title', 'elps.start_time', 'elps.end_time','aes.end_at')
            ->first();
        
        if ($examData) {
            $this->data['course_id'] = $examData->course_id;
            $this->data['course_title'] = $examData->course_title;
            $this->data['start_time'] = $examData->start_time;
            $this->data['end_time'] = $examData->end_time;
            $this->data['end_at'] = $examData->end_at;
        }

        $this->data['options'] = $options;
        $this->data['questions'] = $questions;
        $this->data['assign_exam_student_id'] = $assign_exam_student_id;
      return view(view_student.'.course.exit_survey_completed',$this->data);
    }

  public function preview(Request $request)
  {

  	return view(view_student.'.course.exit_survey_preview');
  }


   
}
