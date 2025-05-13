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
        $this->data['terms'] = Terms::getClientTerms($client_id);
        $this->data['questions'] = QuestionAnalysisModel::getQuestionAnalysisData();
        $this->data['chartSummary'] = QuestionAnalysisModel::getChartSummaryData();
    
        // Check if the form is submitted and parameters are provided
        if ($request->has('term_id') && $request->has('course_id')) {
            $this->data['show_report'] = true;
        } else {
            $this->data['show_report'] = false;
        }
    
        return view(view_teacher.'.question_analysis.index', $this->data);
    }

    public function getExamByCourseandExamtype(Request $request)
    {
        $id = $request->query('id'); // course_id
        $assessmentType = $request->query('assessment_type');
    
        $user = Auth::user();
        $clientId = $user->client_id;
        $userType = $user->user_type;
    
        // Quiz (q) or Assignment (a)
        if (in_array($assessmentType, ['q', 'a'])) {
            // Determine media_type_id based on assessment type
            $mediaTypeId = ($assessmentType === 'q') ? 6 : 7;
    
            $exams = DB::table('courses as c')
                ->join('adm_tran_course_structure as cs', 'cs.course_id', '=', 'c.id')
                ->join('adm_tran_course_structure_content_session as cses', 'cses.course_structure_id', '=', 'cs.course_structure_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'cses.term_id')
                ->join('adm_tran_course_content as con', 'con.course_content_id', '=', 'cses.course_content_id')
                ->join('adm_mst_media_type as mt', 'mt.media_type_id', '=', 'con.media_type_id')
                ->join('adm_tran_examination as e', 'e.examination_id', '=', 'con.media_content')
                ->where('c.id', $id)
                ->where('mt.media_type_id', $mediaTypeId)
                ->where('e.client_id', $clientId)
                ->where('e.is_active', 'y');
    
            $examList = $exams->groupBy('e.examination_id')
                              ->pluck('e.name', 'e.examination_id')
                              ->all();
    
        } else {
            // Other exam types like 'oe' (online exam), 'ofe' (offline exam), etc.
            $exams = DB::table('adm_tran_examination as e')
                ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                ->join('adm_mst_examination_configuration_details as ed', 'ed.examination_configuration_id', '=', 'ec.examination_configuration_id')
                ->where('ed.course_id', $id)
                ->where('e.client_id', $clientId)
                ->where('e.is_active', 'y')
                ->where('e.exam_type', 'e');
    
            if ($userType === 's') {
                $exams->join('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
                      ->where('aes.student_id', $user->id);
            }
    
            $examList = $exams->groupBy('e.examination_id')
                              ->pluck('e.name', 'e.examination_id')
                              ->all();
        }
    
        return response()->json($examList);
    }    
    

    public function question_details(Request $request)
    {
        // Get dummy analysis data from the model
        $questions = QuestionAnalysisModel::getQuestionAnalysisData();
        // dd($questions);

        // Pass the questions to the view
        $returnHTML = view(view_teacher . '.question_analysis.question_analysis_side_modal', [
            'questions' => $questions
        ])->render();
    
        return response()->json(['success' => true, 'html' => $returnHTML]);
    }

    public function question_forms(Request $request)
    {
        $returnFORM = view(view_teacher.'.question_analysis.question_analysis_forms')->render();
        return response()->json(['html' => $returnFORM]);
    }


    public function getChartSummaryData()
    {
        try {
            $chartData = QuestionAnalysisModel::getChartSummaryData();
            // dd($chartData);
            
            // Return successful response with data
            return response()->json([
                'success' => true,
                'data' => $chartData
            ]);
        } catch (\Exception $e) {
            // Return error response
            return response()->json([
                'success' => false,
                'error' => 'Failed to load chart data: ' . $e->getMessage()
            ], 500);
        }
    }
    

    public function getIndividualQuestionReport(Request $request)
    {
        if ($request->ajax()) {
            $data = QuestionAnalysisModel::getQuestionAnalysisData();
            // dd($data);
            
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
                ->rawColumns(['question']) // Allow HTML in the question column if needed
                ->make(true);
        }
    
        return response()->json(['message' => 'Invalid request'], 400);
    }

    public function getChartData()
    {
        // Get the data for the chart
        $chartData = QuestionAnalysisModel::getChartData();

        // Return the data as a JSON response
        return response()->json($chartData);
    }
    
}
