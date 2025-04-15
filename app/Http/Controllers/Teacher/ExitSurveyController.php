<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;

use App\Helpers\CourseStructureHelper;

use App\Course;
use App\Models\CourseSurvey;
use App\Models\CourseSurveyAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use App\User;
use App\Cart;
use App\ReportReview;
use Auth;
use Cookie;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use App\CourseStudentModel;
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use DataTables;
use Validator;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;

class ExitSurveyController extends Controller
{
    
//   public function create(Request $request, $id)
//   {

//   	return view(view_teacher.'.course.exit_survey_create');
//   }
    public function create(Request $request, $id)
    {
        $survey = CourseSurvey::where('course_id', $id)->first();
        if (!$survey) {
            $survey = new CourseSurvey();
            $survey->course_id = $id;
            $survey->client_id = Auth::user()->client_id;
            $survey->is_active = 1;
            $survey->created_by = Auth::user()->id;
            $survey->save();
        }
        
        if ($request->isMethod('post')) {
            $request->validate([
                'options' => 'required|array|min:1',
                'options.*' => 'required|string',
                'marks' => 'required|array|min:1',
                'marks.*' => 'required|numeric'
            ]);
            
            CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)->delete();
            
            $options = $request->input('options');
            $marks = $request->input('marks');
            
            foreach ($options as $key => $option) {
                $answer = new CourseSurveyAnswer();
                $answer->course_survey_id = $survey->course_survey_id;
                $answer->answer = $option;
                $answer->weightage = $marks[$key];
                $answer->ordering = $key + 1;
                $answer->client_id = Auth::user()->client_id;
                $answer->is_active = 1;
                $answer->created_by = Auth::user()->id;
                $answer->save();
            }
           
            
            return redirect()->route('teacher.course.exit_survey_add_question', $survey->course_survey_id)
                ->with('success', 'Answer options saved successfully!');
        }
        
        $answers = CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)
                    ->orderBy('ordering', 'asc')
                    ->get();
        
        $this->data['survey'] = $survey;
        $this->data['answers'] = $answers;
        
        return view(view_teacher.'.course.exit_survey_create', $this->data);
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
