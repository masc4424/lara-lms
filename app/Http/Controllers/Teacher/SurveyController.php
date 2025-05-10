<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;

use App\Helpers\CourseStructureHelper;

use App\Course;
use App\Models\CourseSurvey;
use App\Models\CourseSurveyAnswer;
use App\Models\CourseSurveySettings;
use App\Models\CourseSurveyQuestion;
use App\Models\CourseSurveyQuestionCos;
use App\QuestionTaggingModel;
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
use DataTables;
use Validator;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;

class SurveyController extends Controller
{

    // public function create(Request $request, $id)
    // {
    //     $survey = CourseSurvey::where('course_id', $id)->first();
    //     if (!$survey) {
    //         $survey = new CourseSurvey();
    //         $survey->course_id = $id;
    //         $survey->client_id = Auth::user()->client_id;
    //         $survey->is_active = 1;
    //         $survey->created_by = Auth::user()->id;
    //         $survey->save();
    //     }

    //     if ($request->isMethod('post')) {
    //         $validator = Validator::make($request->all(), [
    //             'options' => 'required|array|min:1',
    //             'options.*' => 'required|string',
    //             'marks' => 'required|array|min:1',
    //             'marks.*' => 'required|numeric'
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'errors' => $validator->errors()->all()
    //             ], 422);
    //         }

    //         DB::beginTransaction();

    //         try {
    //             CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)->delete();

    //             $options = $request->input('options');
    //             $marks = $request->input('marks');

    //             foreach ($options as $key => $option) {
    //                 CourseSurveyAnswer::create([
    //                     'course_survey_id' => $survey->course_survey_id,
    //                     'answer' => $option,
    //                     'weightage' => $marks[$key],
    //                     'ordering' => $key + 1,
    //                     'client_id' => Auth::user()->client_id,
    //                     'is_active' => 1,
    //                     'created_by' => Auth::user()->id
    //                 ]);
    //             }

    //             ActivityLog::create_activity_log('create', 'course exit survey answers', $survey->course_survey_id);

    //             DB::commit();

    //             return redirect()->route('teacher.course.exit_survey_add_question', $survey->course_survey_id)
    //             ->with('success', 'Answer options saved successfully!');
    //         } catch (\Throwable $e) {
    //             DB::rollBack();
        
    //             return redirect()->back()
    //                 ->withErrors(['An error occurred while saving survey answers.', $e->getMessage()]);
    //         }
    //     }

    //     $answers = CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)
    //         ->orderBy('ordering', 'asc')
    //         ->get();

    //     $hasAnswers = $answers->count() > 0;
    //     $hasQuestions = CourseSurveyQuestion::where('course_survey_id', $survey->course_survey_id)->count() > 0;
        
    //     $this->data['survey'] = $survey;
    //     $this->data['answers'] = $answers;
    //     $this->data['wizardSteps'] = [
    //         'answers' => [
    //             'active' => true,
    //             'enabled' => true,
    //             'route' => route('teacher.course.exit_survey_create', $id)
    //         ],
    //         'questions' => [
    //             'active' => false,
    //             'enabled' => $hasAnswers,
    //             'route' => $hasAnswers ? route('teacher.course.exit_survey_add_question', $survey->course_survey_id) : '#'
    //         ],
    //         'settings' => [
    //             'active' => false,
    //             'enabled' => $hasQuestions,
    //             'route' => $hasQuestions ? route('teacher.course.exit_survey_settings', $survey->course_survey_id) : '#'
    //         ]
    //     ];

    //     return view(view_teacher . '.course.exit_survey_create', $this->data);
    // }
    public function create(Request $request, $cid = null, $sid = null)
    {
        // Store course ID and section ID 
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        
        // Create or retrieve survey
        $survey = null;
        if ($cid) {
            $survey = CourseSurvey::where('course_id', $cid)->first();
        }
        
        if (!$survey) {
            $survey = new CourseSurvey();
            if ($cid) {
                $survey->course_id = $cid;
            }
            $survey->client_id = Auth::user()->client_id;
            $survey->is_active = 1;
            $survey->created_by = Auth::user()->id;
            $survey->save();
        }
        
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'options' => 'required|array|min:1',
                'options.*' => 'required|string',
                'marks' => 'required|array|min:1',
                'marks.*' => 'required|numeric'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()->all()
                ], 422);
            }
            
            DB::beginTransaction();
            try {
                CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)->delete();
                $options = $request->input('options');
                $marks = $request->input('marks');
                
                foreach ($options as $key => $option) {
                    CourseSurveyAnswer::create([
                        'course_survey_id' => $survey->course_survey_id,
                        'answer' => $option,
                        'weightage' => $marks[$key],
                        'ordering' => $key + 1,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 1,
                        'created_by' => Auth::user()->id
                    ]);
                }
                
                ActivityLog::create_activity_log('create', 'course exit survey answers', $survey->course_survey_id);
                DB::commit();
                
                if ($cid && $sid) {
                    return redirect()->route('teacher.survey.survey_add_question', [$survey->course_survey_id, $cid, $sid])
                        ->with('success', 'Answer options saved successfully!');
                } else {
                    return redirect()->route('teacher.survey.survey_add_question', $survey->course_survey_id)
                        ->with('success', 'Answer options saved successfully!');
                }
            } catch (\Throwable $e) {
                DB::rollBack();
                
                return redirect()->back()
                    ->withErrors(['An error occurred while saving survey answers.', $e->getMessage()]);
            }
        }
        
        $answers = CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)
            ->orderBy('ordering', 'asc')
            ->get();
        $hasAnswers = $answers->count() > 0;
        $hasQuestions = CourseSurveyQuestion::where('course_survey_id', $survey->course_survey_id)->count() > 0;
        
        $this->data['survey'] = $survey;
        $this->data['answers'] = $answers;
        
        // Set wizard steps with appropriate routes including cid and sid when available
        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => true,
                'enabled' => true,
                'route' => $cid && $sid 
                    ? route('teacher.survey.survey_create', [$cid, $sid]) 
                    : route('teacher.survey.survey_create')
            ],
            'questions' => [
                'active' => false,
                'enabled' => $hasAnswers,
                'route' => $hasAnswers 
                    ? ($cid && $sid 
                        ? route('teacher.survey.survey_add_question', [$survey->course_survey_id, $cid, $sid]) 
                        : route('teacher.survey.survey_add_question', $survey->course_survey_id)) 
                    : '#'
            ],
            'settings' => [
                'active' => false,
                'enabled' => $hasQuestions,
                'route' => $hasQuestions 
                    ? ($cid && $sid 
                        ? route('teacher.survey.survey_settings', [$survey->course_survey_id, $cid, $sid]) 
                        : route('teacher.survey.survey_settings', $survey->course_survey_id)) 
                    : '#'
            ]
        ];
        
        // Add course title to view data if course ID exists
        if ($cid) {
            $this->data['course_title'] = Course::find($cid)->title;
            $this->data['id'] = $cid;
        }
        
        return view(view_teacher . '.survey.survey_create', $this->data);
    }

    public function addQuestion(Request $request, $id, $cid = null, $sid = null)
    {
        $survey = CourseSurvey::findOrFail($id);
        
        $hasAnswers = CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)->count() > 0;
        if (!$hasAnswers) {
            if ($cid && $sid) {
                return redirect()->route('teacher.survey.survey_create', [$cid, $sid])
                    ->with('error', 'Please create answer options first before adding questions.');
            } else {
                return redirect()->route('teacher.survey.survey_create', $survey->course_id)
                    ->with('error', 'Please create answer options first before adding questions.');
            }
        }

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'questions' => 'required|array|min:1',
                'questions.*' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()->all()
                ], 422);
            }

            DB::beginTransaction();

            try {
                CourseSurveyQuestion::where('course_survey_id', $survey->course_survey_id)->delete();

                $questions = $request->input('questions');

                foreach ($questions as $key => $questionText) {
                    $ordering = $key + 1;

                    $question = CourseSurveyQuestion::create([
                        'course_survey_id' => $survey->course_survey_id,
                        'question' => $questionText,
                        'ordering' => $ordering,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 1,
                        'created_by' => Auth::user()->id
                    ]);

                    $cosKey = "cos_" . $ordering;

                    if ($request->has($cosKey)) {
                        $cos = $request->input($cosKey);

                        foreach ($cos as $coIndex => $coId) {
                            CourseSurveyQuestionCos::create([
                                'course_survey_question_id' => $question->course_survey_question_id,
                                'co_id' => $coId,
                                'ordering' => $coIndex + 1,
                                'client_id' => Auth::user()->client_id,
                                'is_active' => 1,
                                'created_by' => Auth::user()->id
                            ]);
                        }
                    }
                }

                ActivityLog::create_activity_log('create', 'course survey questions', $survey->course_survey_id);

                DB::commit();

                if ($cid && $sid) {
                    return redirect()->route('teacher.survey.survey_settings', [$survey->course_survey_id, $cid, $sid])
                        ->with('success', 'Survey questions saved successfully!');
                } else {
                    return redirect()->route('teacher.survey.survey_settings', $survey->course_survey_id)
                        ->with('success', 'Survey questions saved successfully!');
                }
            }
            catch (\Throwable $e) {
                DB::rollBack();
        
                return redirect()->back()
                    ->withErrors(['An error occurred while saving survey answers.', $e->getMessage()]);
            }
        }
        
        $questions = CourseSurveyQuestion::where('course_survey_id', $survey->course_survey_id)
            ->orderBy('ordering', 'asc')
            ->get();

        foreach ($questions as $question) {
            $question->cos = DB::table('adm_tran_course_survey_question_cos')
                ->where('course_survey_question_id', $question->course_survey_question_id)
                ->pluck('co_id')
                ->toArray();
        }

        $hasQuestions = $questions->count() > 0;
        
        $this->data['co_list'] = QuestionTaggingModel::getQuestionCoTagging();
        $this->data['survey'] = $survey;
        $this->data['questions'] = $questions;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        
        // Set wizard steps with appropriate routes including cid and sid when available
        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => false,
                'enabled' => true,
                'route' => $cid && $sid 
                    ? route('teacher.survey.survey_create', [$cid, $sid])
                    : route('teacher.survey.survey_create', $survey->course_id)
            ],
            'questions' => [
                'active' => true,
                'enabled' => true,
                'route' => $cid && $sid
                    ? route('teacher.survey.survey_add_question', [$survey->course_survey_id, $cid, $sid])
                    : route('teacher.survey.survey_add_question', $survey->course_survey_id)
            ],
            'settings' => [
                'active' => false,
                'enabled' => $hasQuestions,
                'route' => $hasQuestions 
                    ? ($cid && $sid
                        ? route('teacher.survey.survey_settings', [$survey->course_survey_id, $cid, $sid])
                        : route('teacher.survey.survey_settings', $survey->course_survey_id))
                    : '#'
            ]
        ];

        // Add course title to view data if course ID exists
        if ($cid) {
            $this->data['course_title'] = Course::find($cid)->title;
        }

        return view(view_teacher . '.survey.survey_add_question', $this->data);
    }

    public function settings(Request $request, $id, $cid = null, $sid = null)
    {
        if ($id) {
            $survey = CourseSurvey::findOrFail($id);
        } else {
            $course_id = session('course_id');
            if (!$course_id) {
                return redirect()->route('teacher.dashboard')->with('error', 'Course ID not found in session.');
            }
            $survey = CourseSurvey::where('course_id', $course_id)->firstOrFail();
        }
        
        $hasQuestions = CourseSurveyQuestion::where('course_survey_id', $survey->course_survey_id)->count() > 0;
        if (!$hasQuestions) {
            if ($cid && $sid) {
                return redirect()->route('teacher.survey.survey_add_question', [$survey->course_survey_id, $cid, $sid])
                    ->with('error', 'Please create questions first before configuring settings.');
            } else {
                return redirect()->route('teacher.survey.survey_add_question', $survey->course_survey_id)
                    ->with('error', 'Please create questions first before configuring settings.');
            }
        }
        
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'start_time' => 'required|date_format:d-m-Y H:i',
                'end_at' => 'nullable|date_format:d-m-Y H:i|after:start_time',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            try {
                CourseSurveySettings::where('course_survey_id', $survey->course_survey_id)->delete();
                
                $startTime = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->input('start_time'))->format('Y-m-d H:i:s');
                $endTime = null;
                if ($request->filled('end_at')) {
                    $endTime = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->input('end_at'))->format('Y-m-d H:i:s');
                }
                
                CourseSurveySettings::create([
                    'course_survey_id' => $survey->course_survey_id,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'is_downloaded' => $request->has('is_downloaded') ? 1 : 0,
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 1,
                    'created_by' => Auth::user()->id
                ]);

                DB::select('CALL prepare_exam_through_course_survey(?)', [$survey->course_survey_id]);

                ActivityLog::create_activity_log('create', 'course survey settings', $survey->course_survey_id);
                
                DB::commit();
                
                if ($cid && $sid) {
                    return redirect()->route('teacher.survey.survey_settings', [$survey->course_survey_id, $cid, $sid])
                        ->with('success', 'Survey settings saved successfully!');
                } else {
                    return redirect()->route('teacher.survey.survey_settings', $survey->course_survey_id)
                        ->with('success', 'Survey settings saved successfully!');
                }
                    
            } catch (\Throwable $e) {
                DB::rollBack();
                
                return redirect()->back()
                    ->withErrors(['An error occurred while saving survey settings.', $e->getMessage()])
                    ->withInput();
            }
        }
        
        $settings = CourseSurveySettings::where('course_survey_id', $survey->course_survey_id)->first();
        
        $hasAnswers = CourseSurveyAnswer::where('course_survey_id', $survey->course_survey_id)->count() > 0;
        
        $this->data['survey'] = $survey;
        $this->data['row'] = $settings;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        
        // Set wizard steps with appropriate routes including cid and sid when available
        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => false,
                'enabled' => true,
                'route' => $cid && $sid 
                    ? route('teacher.survey.survey_create', [$cid, $sid])
                    : route('teacher.survey.survey_create', $survey->course_id)
            ],
            'questions' => [
                'active' => false,
                'enabled' => $hasAnswers,
                'route' => $hasAnswers 
                    ? ($cid && $sid
                        ? route('teacher.survey.survey_add_question', [$survey->course_survey_id, $cid, $sid])
                        : route('teacher.survey.survey_add_question', $survey->course_survey_id))
                    : '#'
            ],
            'settings' => [
                'active' => true,
                'enabled' => true,
                'route' => $cid && $sid
                    ? route('teacher.survey.survey_settings', [$survey->course_survey_id, $cid, $sid])
                    : route('teacher.survey.survey_settings', $survey->course_survey_id)
            ]
        ];
        
        // Add course title to view data if course ID exists
        if ($cid) {
            $this->data['course_title'] = Course::find($cid)->title;
        }
        
        return view(view_teacher . '.survey.survey_settings', $this->data);
    }

  public function hide_response(Request $request)
  {

  	return view(view_teacher.'.course.exit_survey_hide_response');
  }

  // public function view_response(Request $request, $id)
  // {
  //   $this->data['survey'] = $survey_result = CourseSurvey::survey_result($id);
  // 	return view(view_teacher.'.course.exit_survey_view_response', $this->data);
  // }
      public function view_response(Request $request, $id)
    {
        $surveyResults = CourseSurvey::survey_result($id);
        
        $survey = CourseSurvey::find($id);
        
        $surveySettings = CourseSurveySettings::where('course_survey_id', $id)
            ->where('is_active', 1)
            ->first();
            
        $isDownloadAllowed = false;
        if ($surveySettings && $surveySettings->is_downloaded == 'y') {
            $isDownloadAllowed = true;
        }
        
        if (!$survey) {
            $this->data['survey'] = $surveyResults; // Keep the existing behavior
            $this->data['questions'] = [];  // Empty array to avoid errors
            $this->data['possibleAnswers'] = []; // Empty array to avoid errors
            $this->data['isDownloadAllowed'] = $isDownloadAllowed;
            return view(view_teacher.'.course.exit_survey_view_response', $this->data);
        }
        
        $questions = CourseSurveyQuestion::where('course_survey_id', $id)
            ->where('is_active', 1)
            ->orderBy('ordering')
            ->get();
        
        $possibleAnswers = CourseSurveyAnswer::where('course_survey_id', $id)
            ->where('is_active', 1)
            ->orderBy('ordering')
            ->get();
        
        $this->data['survey'] = $surveyResults; // Keep the existing behavior
        $this->data['questions'] = $questions;
        $this->data['possibleAnswers'] = $possibleAnswers;
        $this->data['isDownloadAllowed'] = $isDownloadAllowed;
        
        return view(view_teacher.'.course.exit_survey_view_response', $this->data);
    }

  public function preview(Request $request, $id)
{
    $survey = CourseSurvey::findOrFail($id);

    $answers = CourseSurveyAnswer::where('course_survey_id', $id)
        ->orderBy('ordering', 'asc')
        ->get();

    $questions = CourseSurveyQuestion::where('course_survey_id', $id)
        ->orderBy('ordering', 'asc')
        ->get();

    foreach ($questions as $question) {
        $question->cos = CourseSurveyQuestionCos::where('course_survey_question_id', $question->course_survey_question_id)
            ->pluck('co_id')
            ->toArray();
    }

    $this->data['survey'] = $survey;
    $this->data['answers'] = $answers;
    $this->data['questions'] = $questions;

    return view(view_teacher . '.course.exit_survey_preview', $this->data);
}

   
}
