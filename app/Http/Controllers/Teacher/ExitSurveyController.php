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
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use DataTables;
use Carbon\Carbon;

use Validator;
use App\Models\ActivityLog;
use App\Models\CourseSurveyHeaderModel;

use App\Helpers\ImageHelper;

class ExitSurveyController extends Controller
{

   
    public function create(Request $request, $id)
    {
        if(!permissionCheck(['teacher_create_exit_survey','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        
        $course_survey_headerModel = CourseSurveyHeaderModel::where('course_id', $id)->where('is_contain_specific', 'n')->first();
        
        if (!$course_survey_headerModel) 
        {
            $survey = new CourseSurvey();
            $survey->client_id = Auth::user()->client_id;
            $survey->is_active = 1;
            $survey->created_by = Auth::user()->id;
            $survey->save();

            $course_survey_headerModel = new CourseSurveyHeaderModel();
            $course_survey_headerModel->course_id = $id;
            $course_survey_headerModel->course_survey_id = $survey->course_survey_id;
            $course_survey_headerModel->client_id = Auth::user()->client_id;
            $course_survey_headerModel->is_active = 1;
            $course_survey_headerModel->created_by = Auth::user()->id;
            $course_survey_headerModel->save();

            $surveyTitle = 'Exit Survey';
        } 
        else {
            $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->first();

            $answersExist = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;

            $surveyTitle = $answersExist ? 'Edit Exit Survey' : 'Exit Survey';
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
                CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->delete();

                $options = $request->input('options');
                $marks = $request->input('marks');

                foreach ($options as $key => $option) {
                    CourseSurveyAnswer::create([
                        'course_survey_id' => $course_survey_headerModel->course_survey_id,
                        'answer' => $option,
                        'weightage' => $marks[$key],
                        'ordering' => $key + 1,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 1,
                        'created_by' => Auth::user()->id
                    ]);
                }

                ActivityLog::create_activity_log('create', 'course exit survey answers', $course_survey_headerModel->course_survey_id);

                DB::commit();

                return redirect()->route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id)
                ->with('success', 'Answer options saved successfully!');
            } catch (\Throwable $e) {
                DB::rollBack();
        
                return redirect()->back()
                    ->withErrors(['An error occurred while saving survey answers.', $e->getMessage()]);
            }
        }

        $answers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)
            ->orderBy('ordering', 'asc')
            ->get();

        $hasAnswers = $answers->count() > 0;
        $hasQuestions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;
        
        $course = Course::find($id);
        $courseName = $course->title;
        $this->data['survey'] = $survey;
        $this->data['answers'] = $answers;
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['courseName'] = $courseName;
        $this->data['surveyTitle'] = $surveyTitle;

        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => true,
                'enabled' => true,
                'route' => route('teacher.course.exit_survey_create', $id)
            ],
            'questions' => [
                'active' => false,
                'enabled' => $hasAnswers,
                'route' => $hasAnswers ? route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id) : '#'
            ],
            'settings' => [
                'active' => false,
                'enabled' => $hasQuestions,
                'route' => $hasQuestions ? route('teacher.course.exit_survey_settings', $course_survey_headerModel->course_survey_header_id) : '#'
            ]
        ];

        return view(view_teacher . '.course.exit_survey_create', $this->data);
    }

    public function addQuestion(Request $request, $id)
{
    if(!permissionCheck(['teacher_create_exit_survey','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($id);
    
    $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->firstOrFail();
    
    $hasAnswers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;
    if (!$hasAnswers) {
        return redirect()->route('teacher.course.exit_survey_create', $course_survey_headerModel->course_id)
            ->with('error', 'Please create answer options first before adding questions.');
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
            CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)->delete();

            $questions = $request->input('questions');

            foreach ($questions as $key => $questionText) {
                $ordering = $key + 1;

                $question = CourseSurveyQuestion::create([
                    'course_survey_id' => $course_survey_headerModel->course_survey_id,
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

            ActivityLog::create_activity_log('create', 'course survey questions', $course_survey_headerModel->course_survey_id);

            DB::commit();

            return redirect()->route('teacher.course.exit_survey_settings', $course_survey_headerModel->course_survey_header_id)
            ->with('success', 'Survey questions saved successfully!');
        }
        catch (\Throwable $e) {
            DB::rollBack();
    
            return redirect()->back()
                ->withErrors(['An error occurred while saving survey answers.', $e->getMessage()]);
        }
    }
    
    $questions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)
        ->orderBy('ordering', 'asc')
        ->get();

    foreach ($questions as $question) {
        $question->cos = DB::table('adm_tran_course_survey_question_cos')
            ->where('course_survey_question_id', $question->course_survey_question_id)
            ->pluck('co_id')
            ->toArray();
    }

    $hasQuestions = $questions->count() > 0;
    $course = Course::findOrFail($course_survey_headerModel->course_id);
    $this->data['course'] = $course;
    $this->data['co_list'] = DB::table('adm_mst_co as co')
    ->where('co.is_active', 'y')
    ->where('co.mst_courses_id', $course->mst_courses_id)
    ->orderBy('co.co_order', 'asc')
    ->selectRaw("
        co.co_id,
        co.name,
        co.co_order,
        CONCAT('CO', co.co_order) as co_name
    ")
    ->get();
    $this->data['survey'] = $survey;
    $this->data['questions'] = $questions;
    $this->data['course_survey_headerModel'] = $course_survey_headerModel;
   
    $this->data['wizardSteps'] = [
        'answers' => [
            'active' => false,
            'enabled' => true,
            'route' => route('teacher.course.exit_survey_create', $course_survey_headerModel->course_id)
        ],
        'questions' => [
            'active' => true,
            'enabled' => true,
            'route' => route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id)
        ],
        'settings' => [
            'active' => false,
            'enabled' => $hasQuestions,
            'route' => $hasQuestions ? route('teacher.course.exit_survey_settings', $course_survey_headerModel->course_survey_header_id) : '#'
        ]
    ];

    return view(view_teacher . '.course.exit_survey_add_question', $this->data);
}

public function settings(Request $request, $id)
{
    if(!permissionCheck(['teacher_create_exit_survey','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($id);
    
    $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->firstOrFail();
    
    $hasQuestions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;
    if (!$hasQuestions) {
        return redirect()->route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id)
            ->with('error', 'Please create questions first before configuring settings.');
    }
    
    if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'start_time' => 'required|date_format:d-m-Y H:i',
            'end_time' => 'nullable|date_format:d-m-Y H:i|after:start_time',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            
            CourseSurveySettings::where('course_survey_header_id', $course_survey_headerModel->course_survey_header_id)->delete();

            CourseSurveyHeaderModel::where('course_survey_header_id', $course_survey_headerModel->course_survey_header_id)->delete();

            $new_course_survey_header = CourseSurveyHeaderModel::insertGetId([
                'course_id' => $course_survey_headerModel->course_id,
                'course_survey_id' => $course_survey_headerModel->course_survey_id,
                'is_contain_specific' => $course_survey_headerModel->is_contain_specific,
                'client_id' => $course_survey_headerModel->client_id,

                'created_by' => $course_survey_headerModel->created_by
            ]);
            $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($new_course_survey_header);

            $id=$new_course_survey_header;

            
            $startTime = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->input('start_time'))->format('Y-m-d H:i:s');
            $endTime = null;
            if ($request->filled('end_time')) {
                $endTime = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $request->input('end_time'))->format('Y-m-d H:i:s');
            }
            
            $inserted = CourseSurveySettings::create([
                'course_survey_header_id' => $course_survey_headerModel->course_survey_header_id,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'is_downloaded' => $request->has('is_downloaded') ? 'y' : 'n',
                'client_id' => Auth::user()->client_id,
                'is_active' => 1,
                'created_by' => Auth::user()->id
            ]);

            // dd($inserted);


            

            ActivityLog::create_activity_log('create', 'course survey settings', $course_survey_headerModel->course_survey_id);
            
            DB::commit();
            DB::select('CALL prepare_exam_through_course_survey(?,?)', [$course_survey_headerModel->course_survey_header_id,0]);
            $examination = DB::table('adm_tran_examination')
                    ->where('course_survey_id', $course_survey_headerModel->course_survey_id)
                    ->orderBy('created_at', 'desc')
                    ->first();

                
            $examination_id = $examination ? $examination->examination_id : null;
            // dd($examination_id);
            
            $sp2Result = DB::select('CALL exam_paper_alocation_exam_id(?)', [$examination_id]);
            
             
            
            return redirect()->route('teacher.course.index')
                ->with('success', 'Survey settings saved successfully!');
                
        } catch (\Throwable $e) {
            dd($e);
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['An error occurred while saving survey settings.', $e->getMessage()])
                ->withInput();
        }
    }
    
    $settings = CourseSurveySettings::where('course_survey_header_id', $course_survey_headerModel->course_survey_header_id)->first();

    
    $hasAnswers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;

    $course = Course::findOrFail($course_survey_headerModel->course_id);
    $this->data['course'] = $course;
    
    $this->data['survey'] = $survey;
    $this->data['row'] = $settings;
    $this->data['course_survey_headerModel'] = $course_survey_headerModel;
   
    $this->data['wizardSteps'] = [
        'answers' => [
            'active' => false,
            'enabled' => true,
            'route' => route('teacher.course.exit_survey_create', $course_survey_headerModel->course_id)
        ],
        'questions' => [
            'active' => false,
            'enabled' => $hasAnswers,
            'route' => $hasAnswers ? route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id) : '#'
        ],
        'settings' => [
            'active' => true,
            'enabled' => true,
            'route' => route('teacher.course.exit_survey_settings', $course_survey_headerModel->course_survey_header_id)
        ]
    ];
    
    return view(view_teacher . '.course.exit_survey_settings', $this->data);
}

  public function hide_response(Request $request)
  {
    if(!permissionCheck(['teacher_hide_exit_survey_response','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
  	return view(view_teacher.'.course.exit_survey_hide_response');
  }

    
    public function view_response(Request $request, $id)
{
        if(!permissionCheck(['teacher_view_exit_survey_response','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
    $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($id);
    
    $surveyResults = CourseSurvey::survey_result($course_survey_headerModel->course_survey_header_id);
    
    $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->firstOrFail();
    
    $surveySettings = CourseSurveySettings::where('course_survey_header_id', $course_survey_headerModel->course_survey_header_id)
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
    
    $questions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)
        ->where('is_active', 1)
        ->orderBy('ordering')
        ->get();
    
    $possibleAnswers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)
        ->where('is_active', 1)
        ->orderBy('ordering')
        ->get();

    $course = Course::select('courses.*', 'elps.start_time', 'elps.end_time')
        ->leftJoin('adm_tran_course_survey_header as chs', 'chs.course_id', '=', 'courses.id')
        ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', 'elps.course_survey_header_id', '=', 'chs.course_survey_header_id')
        ->where('courses.id', $course_survey_headerModel->course_id)
        ->first();

    $this->data['show_exit_survey'] = false;
    $this->data['days_remaining'] = 0;
    
    if (!empty($course->end_time)) {
        $endDate = Carbon::parse($course->end_time);
        $now = Carbon::now();
        
        if ($now->lt($endDate)) {
            $this->data['show_exit_survey'] = true;
            $this->data['days_remaining'] = $now->diffInDays($endDate);
        }
    }
    $this->data['course'] = $course;
 
    $this->data['survey'] = $surveyResults; // Keep the existing behavior
    $this->data['questions'] = $questions;
    $this->data['possibleAnswers'] = $possibleAnswers;
    $this->data['isDownloadAllowed'] = $isDownloadAllowed;
    $this->data['course_survey_headerModel'] = $course_survey_headerModel;
    
    return view(view_teacher.'.course.exit_survey_view_response', $this->data);
}

public function preview(Request $request, $id)
{
    if(!permissionCheck(['teacher_exit_survey_preview','All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($id);
    
    $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->firstOrFail();

    $answers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)
        ->orderBy('ordering', 'asc')
        ->get();

    $questions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)
        ->orderBy('ordering', 'asc')
        ->get();

    foreach ($questions as $question) {
        $question->cos = CourseSurveyQuestionCos::where('course_survey_question_id', $question->course_survey_question_id)
            ->pluck('co_id')
            ->toArray();
    }
    $course = Course::findOrFail($course_survey_headerModel->course_id);
    $this->data['course'] = $course;
    $this->data['survey'] = $survey;
    $this->data['answers'] = $answers;
    $this->data['questions'] = $questions;
    $this->data['course_survey_headerModel'] = $course_survey_headerModel;

    return view(view_teacher . '.course.exit_survey_preview', $this->data);
}
   public function getQuestionRow(Request $request)
  {
     $index = $request->get('index', 1);
     $this->data['index'] = $index;

     
    return response()->view(view_teacher.'.course.exit_survey_question_row', $this->data);
    
  }
   
}
