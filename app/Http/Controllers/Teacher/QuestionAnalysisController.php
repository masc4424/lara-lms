<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\QuestionAnalysisModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Auth;
use DataTables;
use App\Course;
use App\Terms;

class QuestionAnalysisController extends Controller
{   
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $user_type = Auth::user()->user_type;
    
        $this->data['terms'] = Terms::getUserTerms($user_type);
    
        $assessment_id = $request->input('assessment_id', 0);
        $course_id = $request->input('course_id', 0);
        $term_id = $request->input('term_id', 0);
        $assessment_type_id = $request->input('assessment_type_id');
    
        $this->data['questions'] = QuestionAnalysisModel::getQuestionAnalysisData($assessment_id, $course_id);
        $this->data['term_id'] = $term_id;
    
        $this->data['show_report'] = false;
        $this->data['selected_assessment_id'] = null;
        $this->data['chartSummary'] = [];
    
        // Fetch selected exam name if an assessment_id is passed
        $selectedExam = null;
        if (!empty($assessment_id)) {
            $selectedExam = DB::table('adm_tran_examination')
                ->where('examination_id', $assessment_id)
                ->where('client_id', $client_id)
                ->value('name');
        }
    
        $this->data['selected_assessment_id'] = $assessment_id;
        $this->data['selected_assessment_name'] = $selectedExam;
        $this->data['assessment_id'] = $assessment_id;
        $this->data['selected_course_id'] = $course_id;
    
        if ($request->has('term_id') && $request->has('course_id') && $request->filled('assessment_id')) {
            $this->data['show_report'] = true;
            $this->data['chartSummary'] = QuestionAnalysisModel::getChartSummaryData($assessment_id);
        }
    
        return view(view_teacher . '.question_analysis.index', $this->data);
    }      

    public function getExamByCourseandExamtype(Request $request)
    {
        $id = $request->query('id'); // course_id
        $assessmentType = $request->query('assessment_type');
    
        $user = Auth::user();
        $user_id = $user->id;
        $clientId = $user->client_id;
        $userType = $user->user_type;
    
        if (in_array($assessmentType, ['q', 'a'])) {
            $mediaTypeId = ($assessmentType === 'q') ? 6 : 7;
    
            $exams = DB::table('courses as c')
                ->join('adm_tran_course_structure as cs', 'cs.course_id', '=', 'c.id')
                ->join('adm_tran_course_structure_content_session as cses', 'cses.course_structure_id', '=', 'cs.course_structure_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'cses.term_id')
                ->join('adm_tran_course_content as con', 'con.course_content_id', '=', 'cses.course_content_id')
                ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'con.media_type_id')
                ->join('adm_tran_examination as e', 'e.examination_id', '=', 'con.media_content')
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                ->where('c.id', $id)
                ->where('mt.media_type_id', $mediaTypeId)
                ->where('e.client_id', $clientId)
                ->where('e.is_active', 'y');
    
            $exams->where(function ($query) use ($user_id) {
                $query->whereExists(function ($sub) use ($user_id) {
                    $sub->select(DB::raw(1))
                        ->from('adm_tran_assign_exam_teacher as et')
                        ->whereRaw('et.examination_id = e.examination_id')
                        ->where('et.teacher_id', $user_id);
                })->orWhereNotExists(function ($sub2) {
                    $sub2->select(DB::raw(1))
                         ->from('adm_tran_assign_exam_teacher as et')
                         ->whereRaw('et.examination_id = e.examination_id');
                });
            });
    
            $examList = $exams->groupBy('e.examination_id')
                              ->pluck('e.name', 'e.examination_id')
                              ->all();
    
        } else {
            $exams = DB::table('adm_tran_examination as e')
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                ->join('adm_mst_examination_configuration_details as ed', 'ed.examination_configuration_id', '=', 'ec.examination_configuration_id')
                ->where('ed.course_id', $id)
                ->where('e.client_id', $clientId)
                ->where('e.is_active', 'y')
                ->where('e.exam_type', 'e');
    
            $exams->where(function ($query) use ($user_id) {
                $query->whereExists(function ($sub) use ($user_id) {
                    $sub->select(DB::raw(1))
                        ->from('adm_tran_assign_exam_teacher as et')
                        ->whereRaw('et.examination_id = e.examination_id')
                        ->where('et.teacher_id', $user_id);
                })->orWhereNotExists(function ($sub2) {
                    $sub2->select(DB::raw(1))
                         ->from('adm_tran_assign_exam_teacher as et')
                         ->whereRaw('et.examination_id = e.examination_id');
                });
            });
    
            if ($userType === 's') {
                $exams->join('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
                      ->where('aes.student_id', $user_id);
            }
    
            $examList = $exams->groupBy('e.examination_id')
                              ->pluck('e.name', 'e.examination_id')
                              ->all();
        }
    
        return response()->json($examList);
    }
        
    

    public function question_details(Request $request)
    {
        $assessment_id = $request->input('assessment_id');
        $course_id = $request->input('course_id');

        $assessment_name = DB::table('adm_tran_examination')
            ->where('examination_id', $assessment_id)
            ->value('name');
    
        // Pass assessment_id and course_id to the model method
        $questions = QuestionAnalysisModel::getQuestionAnalysisData($assessment_id, $course_id);
    
        $returnHTML = view(view_teacher . '.question_analysis.question_analysis_side_modal', [
            'questions' => $questions,
            'assessment_name' => $assessment_name
        ])->render();
    
        return response()->json(['success' => true, 'html' => $returnHTML]);
    }

    public function question_forms(Request $request)
    {
        $returnFORM = view(view_teacher.'.question_analysis.question_analysis_forms')->render();
        return response()->json(['html' => $returnFORM]);
    }


    public function getChartSummaryData(Request $request)
    {
        try {
            $assessmentId = $request->input('assessment_id'); // Dynamically passed
            // dd($assessmentId);
            $chartData = QuestionAnalysisModel::getChartSummaryData($assessmentId);
    
            return response()->json([
                'success' => true,
                'data' => $chartData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to load chart data: ' . $e->getMessage()
            ], 500);
        }
    }
    

    public function getIndividualQuestionReport(Request $request)
    {
        if ($request->ajax()) {
            // Get the assessment_id and course_id from the request
            $assessment_id = $request->input('assessment_id');
            $course_id = $request->input('course_id');

            // dd('course_id: ', $course_id, 'assessment_id: ', $assessment_id);
            
            // Pass both assessment_id and course_id to the model
            $data = QuestionAnalysisModel::getQuestionAnalysisData($assessment_id, $course_id);
            
            return DataTables::of($data)
                ->addIndexColumn() // Adds sr_no
                ->editColumn('question', function ($row) {
                    // Accessing 'question' from array
                    $question = is_array($row) ? $row['question'] : $row->question;
                    return strip_tags($question); // Avoid HTML injection
                })
                ->editColumn('accuracy', function ($row) {
                    // Accessing 'accuracy' from array
                    $accuracy = is_array($row) ? $row['accuracy'] : $row->accuracy;
                    return round($accuracy, 2); // formatted accuracy
                })
                // Make sure co_descriptions is properly structured
                ->editColumn('co_descriptions', function ($row) {
                    // Access co_descriptions
                    $descriptions = is_array($row) ? $row['co_descriptions'] : $row->co_descriptions;
                    // Ensure it's properly returned as an array of objects
                    return $descriptions;
                })
                ->rawColumns(['question']) // Allow HTML in the question column if needed
                ->make(true);
        }
        
        return response()->json(['message' => 'Invalid request'], 400);
    }

    public function getChartData()
    {
        // Get assessment_id and course_id from the request
        $assessmentId = request()->query('assessment_id');
        $courseId = request()->query('course_id');
    
        // Pass these to your model method
        $chartData = QuestionAnalysisModel::getChartData($assessmentId, $courseId);
    
        return response()->json($chartData);
    }
    
}
