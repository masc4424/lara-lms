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
use App\WhatLearn;
use App\CourseChapter;
use App\RelatedCourse;
use App\CourseClass;
use App\Categories;
use App\User;
use App\Wishlist;
use App\ReviewRating;
use App\Question;
use App\Announcement;
use App\Order;
use App\Answer;
use App\Cart;
use App\ReportReview;
use App\SubCategory;
use Session;
use App\QuizTopic;
use App\Quiz;
use Auth;
use Redirect;
use App\BundleCourse;
use App\CourseProgress;
use App\Adsense;
use App\Assignment;
use App\Appointment;
use App\BBL;
use App\Meeting;
use App\Currency;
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

class ExitSurveyController extends Controller
{
    public function survey_exam(Request $request, $course_survey_id)
    {
        try {
            $student_id = Auth::user()->id;

            $survey_exam = DB::table('adm_mst_survey_exam')
                ->where('course_survey_id', $course_survey_id)
                ->first();

            $examination_id = $survey_exam->examination_id;
                
            if (!$examination_id) {
                return back()->with('error', 'Survey not found or inactive');
            }
            
            $assign_exam_student = DB::table('adm_tran_assign_exam_student')
                ->where('examination_id', $examination_id)
                ->where('student_id', $student_id)
                ->first();

            $assign_exam_student_id = $assign_exam_student->assign_exam_student_id;
                
            if (!$assign_exam_student_id) {
                return back()->with('error', 'You are not assigned to this examination');
            }
            
            return redirect()->route('student.course.exit_survey', $assign_exam_student_id);
            
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
 
    public function exit_survey(Request $request, $assign_exam_student_id)
    {
        
        if($request->isMethod('post')) {
            $rule = array(
                'answers' => 'required',
            );
            //dd($request->input());
            
            $validator = Validator::make($request->all(), $rule);
            
            if($validator->fails()) {
                return \Response::json(['errors' => $validator->errors()]);
            } else {
                DB::beginTransaction();
                try {
                    // $assign_exam_student_id = $request->input('assign_exam_student_id', 55);
                    $answers = $request->answers;
                    
                    foreach($answers as $key => $value) {

                        DB::select("update  
                        `adm_tran_student_examination` as se
                        join adm_tran_question_option as qo on qo.question_id = se.question_id and qo.course_survey_answer_id = ".$value."
                        set se.ans1 = qo.question_option_id
                        where se.student_examination_id = ".$key);
                    }
                
                    
                    ActivityLog::create_activity_log('submit', 'Exit Survey', $assign_exam_student_id);
                    DB::commit();
                    
                    
                        $this->data['assign_exam_student_id'] = $assign_exam_student_id;
                    return view(view_student.'.course.exit_survey_completed', $this->data);

                    // return redirect()->back()->with('success', trans('flash.Added', ['module' => __('adminstaticword.ExitSurvey')]));
                }
                catch(Exception $e) {
                    DB::rollback();
                    return back()->with('error', $e->getMessage());
                }
            }
        } else {
            
            $answered = DB::table('adm_tran_student_examination')
                ->where('assign_exam_student_id', $assign_exam_student_id)
                ->whereNotNull('ans1')
                ->count();
        
            // if ($answered) {
            //     $this->data['assign_exam_student_id'] = $assign_exam_student_id;
            //     return view(view_student.'.course.exit_survey_completed', $this->data);
            // }

            $questions = DB::table('adm_tran_assign_exam_student as aes')
            ->leftJoin('adm_tran_student_examination as eq', 'eq.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
            ->leftJoin('adm_tran_question as q','q.question_id','eq.question_id')
            ->where('aes.assign_exam_student_id', $assign_exam_student_id)
            ->select(
                'eq.student_examination_id',
                'q.question_txt',
            
            )
            ->get();
                
            $this->data['questions'] = $questions;
            $this->data['assign_exam_student_id'] = $assign_exam_student_id;
            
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
                
            $this->data['options'] = $options;
            
            return view(view_student.'.course.exit_survey', $this->data);
                
        }
    }

  
   public function complete(Request $request)
  {

    return view(view_student.'.course.exit_survey_complete');
  }

  public function preview(Request $request)
  {

  	return view(view_student.'.course.exit_survey_preview');
  }


   
}
