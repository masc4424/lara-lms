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
use App\CourseStructureModel;
use App\Models\CourseSurveyHeaderModel;
use App\CourseStructureContentSessionModel;
use App\CourseContentModel;
use App\MediaTypeModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
use App\User;
use Carbon\Carbon;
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


    public function create(Request $request, $cid, $sid)
    {
        if(!permissionCheck(['teacher_create_exit_survey','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
        
        $structure = CourseStructureModel::where('course_structure_id', $sid)
                                        ->where('course_id', $cid)
                                        ->first();
        
        $course_survey_headerModel = CourseSurveyHeaderModel::where('course_structure_id', $sid)
            // ->where('course_id', $cid)
            ->where('is_contain_specific', 'y')
            ->first();
        
        if (!$course_survey_headerModel) 
        {
            $surveyCount = CourseSurveyHeaderModel::where('course_structure_id', $sid)
                ->count();
            
            DB::beginTransaction();
            
            try {
                $survey = new CourseSurvey();
                $survey->client_id = Auth::user()->client_id;
                $survey->name = 'survey_' . $surveyCount; 
                $survey->is_active = 'y';
                $survey->created_by = Auth::user()->id;
                $survey->save();

                $course_survey_headerModel = new CourseSurveyHeaderModel();
                // $course_survey_headerModel->course_id = $cid; 
                $course_survey_headerModel->course_structure_id = $sid;
                $course_survey_headerModel->course_survey_id = $survey->course_survey_id;
                $course_survey_headerModel->is_contain_specific = 'y';
                $course_survey_headerModel->client_id = Auth::user()->client_id;
                $course_survey_headerModel->is_active = 'y';
                $course_survey_headerModel->created_by = Auth::user()->id;
                $course_survey_headerModel->save();

                DB::commit();
                
                $surveyTitle = 'Content Survey';
            } catch (\Exception $e) {
                DB::rollBack();
                dd('Error creating survey: ', $e->getMessage(), $e->getTraceAsString());
            }
        } 
        else {
            $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->first();

            $answersExist = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;

            $surveyTitle = $answersExist ? 'Edit Content Survey' : 'Content Survey';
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
                $existingContent = CourseContentModel::where('media_title', $survey->name)
                ->where('media_content', $course_survey_headerModel->course_survey_header_id)
                ->first();

                if (!$existingContent) {
                    $mediaType = DB::table('adm_mst_media_type')->where('code', 'survey')->first();

                    if (!$mediaType) {
                        throw new \Exception("Media type 'survey' not found.");
                    }

                    $courseContent = new CourseContentModel();
                    $courseContent->media_type_id = $mediaType->media_type_id;
                    $courseContent->media_title = $survey->name;
                    $courseContent->media_content = $course_survey_headerModel->course_survey_header_id;
                    $courseContent->is_active = 'y';
                    $courseContent->created_by = Auth::user()->id;
                    $courseContent->save();

                    $maxOrdering = DB::table('adm_tran_course_structure_content_session')
                        ->where('course_structure_id', $sid)
                        ->max('ordering');

                    $term = DB::table('courses')
                        ->where('id', $cid)
                        ->where('is_active', 'y')
                        ->where('client_id', Auth::user()->client_id)
                        ->first();

                    $courseStructureContentSession = new CourseStructureContentSessionModel();
                    $courseStructureContentSession->course_structure_id = $sid;
                    $courseStructureContentSession->course_content_id = $courseContent->course_content_id;
                    $courseStructureContentSession->term_id = $term->term_id;
                    $courseStructureContentSession->is_share_is_unique = 'c';
                    $courseStructureContentSession->is_active = 'n';
                    $courseStructureContentSession->ordering = $maxOrdering ? $maxOrdering + 1 : 1;
                    $courseStructureContentSession->created_by = Auth::user()->id;
                    $courseStructureContentSession->save();
                }

                ActivityLog::create_activity_log('create', 'course content survey answers', $course_survey_headerModel->course_survey_id);

                DB::commit();
                
                return redirect()->route('teacher.survey.survey_add_question', [
                    'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid
                ])->with('success', 'Answer options saved successfully!');
                
            } catch (\Throwable $e) {
                DB::rollBack();
        
                return redirect()->back()
                    ->withErrors(['An error occurred while saving survey answers.', $e->getMessage()]);
            }
        }
        
        $answers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)
            ->orderBy('ordering', 'asc')
            ->get();
        // dd($answers);

        $hasAnswers = $answers->count() > 0;
        $questionsCount = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count();
        $hasQuestions = $questionsCount > 0;

        $course = Course::find($cid);
        $courseName = $course->title;
        
        $structureTitle = $structure->title ?? 'Content';
        // dd($structureTitle );
        
        $this->data['survey'] = $survey;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        $this->data['answers'] = $answers;
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['courseName'] = $courseName . ' - ' . $structureTitle;
        $this->data['surveyTitle'] = $surveyTitle;
        $this->data['structureTitle'] = $structureTitle;


        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => true,
                'enabled' => true,
                'route' => route('teacher.survey.survey_create', [$cid, $sid])
            ],
            'questions' => [
                'active' => false,
                'enabled' => $answers->count() > 0, 
                'route' => $answers->count() > 0 ? route('teacher.survey.survey_add_question', [
                    'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid
                ]) : '#'
            ],
            'settings' => [
                'active' => false,
                'enabled' => $questionsCount > 0,
                'route' => $questionsCount > 0 ? route('teacher.survey.survey_settings', [
                    'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid
                ]) : '#'
            ]
        ];
        $this->data['title'] = 'Create Survey';

        return view(view_teacher . '.survey.survey_create', $this->data);
    }
        public function addQuestion(Request $request, $id, $cid, $sid)
    {
         
        $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($id);
        // dd($course_survey_headerModel);
        
        $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->firstOrFail();
     
        
        $hasAnswers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;
        if (!$hasAnswers) {
            if ($cid && $sid) {
                return redirect()->route('teacher.survey.survey_create', [$cid, $sid])
                    ->with('error', 'Please create answer options first before adding questions.');
            } 
        }
        $clientSettings = DB::table('adm_client_settings_value')
            ->where('client_id', Auth::user()->client_id)
            ->first();

        $enableFeedbackSurvey = $clientSettings && $clientSettings->enable_survey_feedback === 'y';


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
                $isOptionArray = $request->input('is_option', []);
                $isCommentArray = $request->input('is_comment', []);

                foreach ($questions as $key => $questionText) {
                    $ordering = $key + 1;
                    $isOption = 'n';
                    $isComment = 'n';
                    
                    if ($enableFeedbackSurvey) {
                        $isOption = (isset($isOptionArray[$key]) && $isOptionArray[$key] == 'y') ? 'y' : 'n';
                        $isComment = (isset($isCommentArray[$key]) && $isCommentArray[$key] == 'y') ? 'y' : 'n';
                    }
                    
                    $questionData = [
                        'course_survey_id' => $survey->course_survey_id,
                        'question' => $questionText,
                        'ordering' => $ordering,
                        'is_option' => $isOption,
                        'is_comment' => $isComment,
                        'client_id' => Auth::user()->client_id,
                        'is_active' => 'y',
                        'created_by' => Auth::user()->id
                    ];
                    
                    // dd("About to insert question {$key}:", $questionData);
                    
                    $question = CourseSurveyQuestion::create($questionData);

                    $cosKey = "cos_" . $ordering;

                    if ($request->has($cosKey)) {
                        $cos = $request->input($cosKey);

                        foreach ($cos as $coIndex => $coId) {
                            CourseSurveyQuestionCos::create([
                                'course_survey_question_id' => $question->course_survey_question_id,
                                'co_id' => $coId,
                                'ordering' => $coIndex + 1,
                                'client_id' => Auth::user()->client_id,
                                'is_active' => 'y',
                                'created_by' => Auth::user()->id
                            ]);
                        }
                    }
                }

                ActivityLog::create_activity_log('create', 'course survey questions', $survey->course_survey_id);

                DB::commit();

                if ($cid && $sid) {
                    return redirect()->route('teacher.survey.survey_settings', [
                        'id' => $course_survey_headerModel->course_survey_header_id,
                        'cid' => $cid,
                        'sid' => $sid
                    ])->with('success', 'Question saved successfully!');
                    
                } else {
                    return redirect()->route('teacher.survey.survey_settings', $course_survey_headerModel->course_survey_header_id)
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
        
        $course = Course::find($cid);
        $structure = CourseStructureModel::where('course_structure_id', $sid)
                                    ->where('course_id', $cid)
                                    ->first();
                                    
        $structureTitle = $structure->title;
        $this->data['structureTitle'] = $structureTitle;
 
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
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['questions'] = $questions;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        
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
                    ? route('teacher.survey.survey_add_question', [ 'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid])
                    : route('teacher.survey.survey_add_question', $course_survey_headerModel->course_survey_id)
            ],
            'settings' => [
                'active' => false,
                'enabled' => $hasQuestions,
                'route' => $hasQuestions 
                    ? ($cid && $sid
                        ? route('teacher.survey.survey_settings', [ 'id' => $course_survey_headerModel->course_survey_header_id,
                        'cid' => $cid,
                        'sid' => $sid])
                        : route('teacher.survey.survey_settings', $course_survey_headerModel->course_survey_id))
                    : '#'
            ]
        ];

        if ($cid) {
            $this->data['course_title'] = Course::find($cid)->title;            
        }
        $this->data['title'] = 'Create Survey';  

         if ($enableFeedbackSurvey) {
            return view(theme_admin. '.survey.survey_feedback_add_question', $this->data);
        } else {
            return view(theme_admin. '.survey.survey_add_question', $this->data);
        }
    }


    public function settings(Request $request, $id, $cid = null, $sid = null)
    {
        if(!permissionCheck(['teacher_create_exit_survey','All Permission'])){
            return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
        }
    
        $course_survey_headerModel = CourseSurveyHeaderModel::findOrFail($id);
        
        $survey = CourseSurvey::where('course_survey_id', $course_survey_headerModel->course_survey_id)->firstOrFail();
        
        $hasQuestions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;
        if (!$hasQuestions) {
            if ($cid && $sid) {
                return redirect()->route('teacher.survey.survey_add_question', [
                    'id' => $course_survey_headerModel->course_survey_header_id, 
                    'cid' => $cid, 
                    'sid' => $sid
                ])->with('error', 'Please create questions first before configuring settings.');
            } else {
                return redirect()->route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id)
                    ->with('error', 'Please create questions first before configuring settings.');
            }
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
                    'is_active' => 'y',
                    'created_by' => Auth::user()->id
                ]);
    
                ActivityLog::create_activity_log('create', 'course survey settings', $course_survey_headerModel->course_survey_id);
                
                DB::commit();
                DB::select('CALL prepare_exam_through_course_survey(?,?)', [$course_survey_headerModel->course_survey_header_id, 0]);
                // dd($course_survey_headerModel->course_survey_header_id);
                $examination = DB::table('adm_tran_examination')
                    ->where('course_survey_id', $course_survey_headerModel->course_survey_id)
                    ->orderBy('created_at', 'desc')
                    ->first();

                
                $examination_id = $examination ? $examination->examination_id : null;
                // dd($examination_id);
                
                $sp2Result = DB::select('CALL exam_paper_alocation_exam_id(?)', [$examination_id]);
                
                
                if ($cid && $sid) {
                    return redirect()->route('teacher.course.content', ['id' => $cid
                    ])->with('success', 'Survey settings saved successfully!');
                } else {
                    return redirect()->route('teacher.course.index')
                        ->with('success', 'Survey settings saved successfully!');
                }
                    
            } catch (\Throwable $e) {
                DB::rollBack();
                
                return redirect()->back()
                    ->withErrors(['An error occurred while saving survey settings.', $e->getMessage()])
                    ->withInput();
            }
        }
        
        $settings = CourseSurveySettings::where('course_survey_header_id', $course_survey_headerModel->course_survey_header_id)->first();
        
        $hasAnswers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)->count() > 0;
    
        // Get course information if cid is available
        if ($cid) {
            $course = Course::findOrFail($cid);
            $this->data['course'] = $course;
            $this->data['courseName'] = $course->title;
    
            if ($sid) {
                $structure = CourseStructureModel::findOrFail($sid);
                $this->data['structureTitle'] = $structure->title ?? 'Content';
                $this->data['courseName'] = $course->title . ' - ' . $this->data['structureTitle'];
            }
        }
        
        $this->data['survey'] = $survey;
        $this->data['row'] = $settings;
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
       
        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => false,
                'enabled' => true,
                'route' => $cid && $sid 
                    ? route('teacher.survey.survey_create', [$cid, $sid])
                    : route('teacher.course.exit_survey_create', $course_survey_headerModel->course_id)
            ],
            'questions' => [
                'active' => false,
                'enabled' => $hasAnswers,
                'route' => $hasAnswers 
                    ? ($cid && $sid
                        ? route('teacher.survey.survey_add_question', [
                            'id' => $course_survey_headerModel->course_survey_header_id,
                            'cid' => $cid,
                            'sid' => $sid
                        ])
                        : route('teacher.course.exit_survey_add_question', $course_survey_headerModel->course_survey_header_id))
                    : '#'
            ],
            'settings' => [
                'active' => true,
                'enabled' => true,
                'route' => $cid && $sid
                    ? route('teacher.survey.survey_settings', [
                        'id' => $course_survey_headerModel->course_survey_header_id,
                        'cid' => $cid,
                        'sid' => $sid
                    ])
                    : route('teacher.course.exit_survey_settings', $course_survey_headerModel->course_survey_header_id)
            ]
        ];
        $this->data['title'] = 'Create Survey';
        
        return view(view_teacher . '.survey.survey_settings', $this->data);
    }

    public function view_response(Request $request, $id, $cid, $sid)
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
            $this->data['survey'] = $surveyResults;
            $this->data['questions'] = [];
            $this->data['possibleAnswers'] = [];
            $this->data['isDownloadAllowed'] = $isDownloadAllowed;
            $this->data['cid'] = $cid;
            $this->data['sid'] = $sid;
            
            return view(view_teacher.'.survey.survey_view_response', $this->data);
        }
        
        $questions = CourseSurveyQuestion::where('course_survey_id', $course_survey_headerModel->course_survey_id)
            ->where('is_active', 1)
            ->orderBy('ordering')
            ->get();
            
        $possibleAnswers = CourseSurveyAnswer::where('course_survey_id', $course_survey_headerModel->course_survey_id)
            ->where('is_active', 1)
            ->orderBy('ordering')
            ->get();
        
        $course = Course::find($cid);
        $structure = CourseStructureModel::find($sid);
        
        // For tracking survey availability
        $this->data['show_exit_survey'] = false;
        $this->data['days_remaining'] = 0;
        
        if (!empty($surveySettings->end_time)) {
            $endDate = Carbon::parse($surveySettings->end_time);
            $now = Carbon::now();
            if ($now->lt($endDate)) {
                $this->data['show_exit_survey'] = true;
                $this->data['days_remaining'] = $now->diffInDays($endDate);
            }
        }
        $clientSettings = DB::table('adm_client_settings_value')
            ->where('client_id', Auth::user()->client_id)
            ->first();

        $enableFeedbackSurvey = $clientSettings && $clientSettings->enable_survey_feedback === 'y';

        $this->data['enableFeedbackSurvey'] = $enableFeedbackSurvey;
        
        $this->data['course'] = $course;
        $this->data['structureTitle'] = $structure->title ?? 'Content';
        $this->data['courseName'] = $course->title . ' - ' . $this->data['structureTitle'];
        $this->data['survey'] = $surveyResults;
        $this->data['questions'] = $questions;
        $this->data['possibleAnswers'] = $possibleAnswers;
        $this->data['isDownloadAllowed'] = $isDownloadAllowed;
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        
        // Include wizard steps for navigation consistency
        $this->data['wizardSteps'] = [
            'answers' => [
                'active' => false,
                'enabled' => true,
                'route' => route('teacher.survey.survey_create', [$cid, $sid])
            ],
            'questions' => [
                'active' => false,
                'enabled' => true,
                'route' => route('teacher.survey.survey_add_question', [
                    'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid
                ])
            ],
            'settings' => [
                'active' => false,
                'enabled' => true,
                'route' => route('teacher.survey.survey_settings', [
                    'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid
                ])
            ],
            'responses' => [
                'active' => true,
                'enabled' => true,
                'route' => route('teacher.survey.survey_view_response', [
                    'id' => $course_survey_headerModel->course_survey_header_id,
                    'cid' => $cid,
                    'sid' => $sid
                ])
            ]
        ];
        
        return view(view_teacher.'.survey.survey_view_response', $this->data);
    }

    public function preview(Request $request, $id, $cid, $sid)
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
        
        $course = Course::findOrFail($cid);
        $structure = CourseStructureModel::where('course_structure_id', $sid)
                                        ->where('course_id', $cid)
                                        ->first();
        
        $this->data['course'] = $course;
        $this->data['survey'] = $survey;
        $this->data['answers'] = $answers;
        $this->data['questions'] = $questions;
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        $this->data['structure'] = $structure;
        
        return view(view_teacher . '.survey.survey_preview', $this->data);
    }

      public function surveyContentSideModal(Request $request, $id, $cid, $sid)
    {
        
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
        
        $course = Course::findOrFail($cid);
        $structure = CourseStructureModel::where('course_structure_id', $sid)
                                        ->where('course_id', $cid)
                                        ->first();
        
        $this->data['course'] = $course;
        $this->data['survey'] = $survey;
        $this->data['answers'] = $answers;
        $this->data['questions'] = $questions;
        $this->data['course_survey_headerModel'] = $course_survey_headerModel;
        $this->data['cid'] = $cid;
        $this->data['sid'] = $sid;
        $this->data['structure'] = $structure;
        
        $returnHTML = view(view_teacher . '.survey.survey_comment_side_modal', [
            'id' => $course_survey_headerModel,
            'cid' => $cid,
            'sid' => $sid,
        ])->render();

        return response()->json(['success' => true, 'html' => $returnHTML]);
    }

      public function getQuestionRow(Request $request)
  {
     $index = $request->get('index', 1);
     $this->data['index'] = $index;

     $clientSettings = DB::table('adm_client_settings_value')
        ->where('client_id', Auth::user()->client_id)
        ->first();

    $enableFeedbackSurvey = $clientSettings && $clientSettings->enable_survey_feedback === 'y';
    $this->data['enableFeedbackSurvey'] = $enableFeedbackSurvey;

    if ($enableFeedbackSurvey) {
        return response()->view(view_teacher.'.survey.survey_feedback_question_row', $this->data);
    } else {
        return response()->view(view_teacher.'.survey.survey_question_row', $this->data);
    }
  }
}
