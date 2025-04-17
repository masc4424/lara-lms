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
 
  public function exit_survey(Request $request, $id)
  {
    $examination_id = $request->input('examination_id', 1);

    $questions = DB::table('adm_tran_question as q')
      ->leftJoin('adm_tran_examination_question as eq', 'eq.question_id', '=', 'q.question_id')
      ->where('eq.examination_id', $examination_id)
      ->select(
          'q.question_id',
          'q.question_txt',
          'q.marks',
          'eq.weightage'
      )
      ->get();
    // dd($questions);
        
      return view(view_student.'.course.exit_survey', ['questions' => $questions]);
  }

  public function preview(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_preview');
  }


   
}
