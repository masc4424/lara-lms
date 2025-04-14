<?php

namespace App\Http\Controllers\Teacher;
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
use App\Googlemeet;
use App\JitsiMeeting;
use App\RefundPolicy;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\SectionModel;
use App\CourseUser;
use App\CoursePageModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use DataTables;
use Validator;
use App\UniversityProgramModel;
use App\Terms;
use App\Models\UniversityProgramCourseModel;
use App\CommonModel;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;

class ExitSurveyController extends Controller
{
    
  public function create(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_create');
  }
  public function addQuestion(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_add_question');
  }
  public function settings(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_settings');
  }
  public function hide_response(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_hide_response');
  }
  public function view_response(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_view_response');
  }
  public function preview(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_preview');
  }


   
}
