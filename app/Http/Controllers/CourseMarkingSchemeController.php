<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use App\Course;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeCourse;
use DB;
use DataTables;
use Log;
use App\RubricModel;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class CourseMarkingSchemeController extends Controller
{
  public function marking_scheme(Request $request, $id)
  {
    $this->data['scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();
    $this->data['row'] = Course::find($id);
    $this->data['selected_marking_scheme'] = MarkingSchemeCourse::select(
      'adm_gc_marking_scheme_course.*',
      'adm_mst_gc_marking_scheme_header.name as scheme_name'
    )
    ->join('adm_mst_gc_marking_scheme_header', 'adm_gc_marking_scheme_course.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
    ->where('course_id', $id)
    ->first();

    if ($this->data['selected_marking_scheme']) {
      $marking_scheme_data = MarkingScheme::getMarschemeDetails($this->data['selected_marking_scheme']->gc_marking_scheme_header_id, $id);
      $this->data['initial_marking_scheme'] = view(theme_admin.'.course.tabs.course_marking_scheme_ajax', [
          'marking_scheme' => $marking_scheme_data,
          'course_id' => $id,
      ])->render();
    }
    $this->data['marking_scheme_count'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
    $this->data['title'] = __('adminstaticword.MarkingScheme');
    $this->data['custom_js'] = 'course_marking_scheme.js';
    $this->data['tab_content'] = view(theme_admin.'.course.tabs.course_marking_scheme', $this->data)->render();
    return view(theme_admin.'.course.form', $this->data);
  }

  public function getMarkingSchemeByAjax(Request $request) 
  {
    try {
      if ($request->ajax()) {
        $gc_marking_scheme_header_id = $request->id;
        $course_id = $request->course_id;
        
        $marking_scheme_data = MarkingScheme::getMarschemeDetails($gc_marking_scheme_header_id);
        
        $view_data = [
            'marking_scheme' => $marking_scheme_data,
            'course_id' => $course_id,
        ];
        // dd($view_data);
        $html = view(theme_admin.'.course.tabs.course_marking_scheme_ajax', $view_data)->render();
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
      } 
      return response()->json([
          'success' => false,
          'message' => 'Invalid request'
      ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong! ' . $e->getMessage()
        ]);
    }
  }

  public function saveMarkingScheme(Request $request)
  {
    // dd(123);
    try {
      $validated = $request->validate([
          'gc_marking_scheme_header_id' => 'required',
          'course_id' => 'required',
      ]);

      $existingScheme = MarkingSchemeCourse::where('course_id', $request->input('course_id'))->first();

      if ($existingScheme) {
        $existingScheme->update([
          'gc_marking_scheme_header_id' => $request->input('gc_marking_scheme_header_id'),
          'updated_by' => Auth::user()->id,
        ]);
        ActivityLog::create_activity_log('update', 'Marking Scheme', $existingScheme->gc_marking_scheme_course_id);

        return response()->json([
            'success' => true,
            'message' => 'Marking scheme updated successfully'
        ]);
      } else {
        $insertId = MarkingSchemeCourse::insertGetId([
          'gc_marking_scheme_header_id'=>$request->input('gc_marking_scheme_header_id'),
          'course_id' =>$request->input('course_id'),
          'client_id' => Auth::user()->client_id,
          'is_active' => 'y',
          'created_by' => Auth::user()->id,
        ]);
        ActivityLog::create_activity_log('create', 'Marking Scheme', $insertId);

        return response()->json([
          'success' => true,
          'message' => 'Marking scheme saved successfully'
        ]);
      }
    
    } catch (\Exception $e) {
        return response()->json([
          'success' => false,
          'message' => 'Failed to save marking scheme'
        ], 500);
    }
  }

  public function create_rubric(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        'course_id' => 'required',
        'tran_gc_marking_scheme_id' => 'required',
        'criterion_name' => 'required',
        'criterion_point' => 'required',
        'criterion_description' => 'required',
      ]);

      try {           
        $data = [];
        foreach ($request->criterion_name as $key => $name) {
          $data[] = [
            'course_id' => $request->course_id,
            'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
            'name' => $name,
            'points' => $request->criterion_point[$key],
            'description' => $request->criterion_description[$key],
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id,
          ];
        }

        // dd($data);
        DB::table('adm_tran_rubric')->insert($data);

        return response()->json([
          'success' => true,
          'message' => 'Rubric saved successfully',
          'redirect_url' => route('course.marking_scheme', $request->course_id)
        ]);

      } catch (\Exception $e) {
          return response()->json([
            'status' => 'error',
            'message' => 'Error saving rubric criteria: ' . $e->getMessage()
          ], 500);
      }
    }
    else
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_rubric.js';
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function getRubricRowTemplate(Request $request, $id)
  {
    $this->data['i'] = $request->i;
    $this->data['id'] = $id;
    return view(theme_admin.'.course.tabs.get_rubric_row_template', $this->data);
  }

  public function schemeDetailsInfo(Request $request, $msc_id = null)
  {
    try {
        $course_id = $request->course_id;
        $course_details = Course::where('id', $course_id)->select('title')->first();
        $nevigate_type = $request->nevigate_type;
        $singleMscDetails = MarkingScheme::singleMscDetails($msc_id, $nevigate_type);
        $rubrics = DB::table('adm_tran_rubric')
          ->where('tran_gc_marking_scheme_id', $msc_id)
          ->select(
              'rubric_id',
              'name',
              'description',
              'points'
          )
          ->get();

        if ($rubrics->isEmpty()) {
          $returnHTML = view(theme_admin.'.marking-scheme.msc_rubrics_side_modal', [
              'singleMscDetails' => $singleMscDetails,
              'rubrics' => collect([]),
              'course' => $course_details
          ])->render();
        } else {
          $returnHTML = view(theme_admin.'.marking-scheme.msc_rubrics_side_modal', [
              'singleMscDetails' => $singleMscDetails,
              'rubrics' => $rubrics,
              'course' => $course_details
          ])->render();
        }

        return response()->json([
          'success' => true,
          'html' => $returnHTML,
          'marking_scheme' => $singleMscDetails,
          'rubrics' => $rubrics
        ]);

    } catch (Exception $e) {
        \Log::error('SchemeDetailsInfo Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'errors' => "An error occurred while fetching scheme details."
        ], 500);
    }
  }

  public function create_rubric_marks(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
          'tran_gc_marking_scheme_id' => 'required',
          'total_marks' => 'required',
          'criterion_name' => 'required',
          'criterion_point' => 'required', 
          'criterion_description' => 'required',
      ]);

      try {
        $course = Course::findOrFail($id);
        $totalMarksId = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')->insertGetId([
            'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
            'gc_marking_scheme_course_id' => null,
            'points' => $request->total_marks,
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id,
        ]);

        $data = [];
        foreach ($request->criterion_name as $key => $name) {
            $data[] = [
                'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
                'gc_marking_scheme_ind_total_custom_marks_id' => $totalMarksId,
                'course_id' => $id,
                'name' => $name,
                'points' => $request->criterion_point[$key],
                'description' => $request->criterion_description[$key],
                'orders' => $key + 1,
                'client_id' => Auth::user()->client_id,
                'created_by' => Auth::user()->id,
            ];
        }

        DB::table('adm_tran_rubric')->insert($data);

        return response()->json([
            'success' => true,
            'message' => 'Evaluation Criteria saved successfully',
            'redirect_url' => route('course.marking_scheme.performance_indicators', ['id' => $id, 'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id])
        ]);

      } catch (\Exception $e) {
          return response()->json([
            'status' => 'error',
            'message' => 'Error saving evaluation criteria: ' . $e->getMessage()
          ], 500);
      }
    }
    else
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
      $this->data['active_tab'] = 1;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = DB::table('adm_tran_gc_marking_scheme')->where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;

      $existingTotalMarks = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
          ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->first();

      $existingRubrics = collect();
      if ($existingTotalMarks) {
          $existingRubrics = DB::table('adm_tran_rubric')
              ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
              ->where('course_id', $id) 
              ->orderBy('orders')
              ->get();
      }

      $this->data['existing_total_marks'] = $existingTotalMarks;
      $this->data['existing_rubrics'] = $existingRubrics;

      $hasPerformanceIndicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
          ->whereExists(function($query) use ($tran_gc_marking_scheme_id) {
              $query->select(DB::raw(1))
                    ->from('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                    ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->whereColumn('adm_tran_gc_marking_scheme_custom_marks_indicators.gc_marking_scheme_ind_total_custom_marks_id', 
                                'adm_tran_gc_marking_scheme_ind_total_custom_marks.gc_marking_scheme_ind_total_custom_marks_id');
          })->exists();

      $this->data['can_proceed'] = $hasPerformanceIndicators;

      // $this->data['tab_content'] = view(theme_admin.'.course.tabs.create_rubric', $this->data)->render();
      return view(theme_admin . '.course.tabs.create_rubric', $this->data);
    }
  }
  public function rubric_performance_indicators(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        'tran_gc_marking_scheme_id' => 'required',
        'indicator_title' => 'required|array',
        'indicator_description' => 'required|array',
      ]);

      try {   
        $totalCustomMarks = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
                ->first();

        $data = [];
        $order = 1;
        foreach ($request->indicator_title as $key => $title) {
          if($key > 0) {
            $data[] = [
              'orders' => $order,
              'gc_marking_scheme_ind_total_custom_marks_id' => $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id,
              'name' => $title,
              'description' => $request->indicator_description[$key],
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
            ];
            $order++;
          }
        }

        DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')->insert($data);

        return response()->json([
          'success' => true,
          'message' => 'Performance Indicators saved successfully',
          'redirect_url' => route('course.marking_scheme.score_mapping', ['id' => $id, 'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id])
        ]);

      } catch (\Exception $e) {
          return response()->json([
            'status' => 'error',
            'message' => 'Error saving rubric criteria: ' . $e->getMessage()
          ], 500);
      }
    }
    else
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
      $this->data['active_tab'] = 2;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = DB::table('adm_tran_gc_marking_scheme')->where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;
      $totalCustomMarks = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
        ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
        ->first();
      $is_complete = $totalCustomMarks->is_complete ?? 'n';
      $this->data['is_complete'] = $is_complete;

      if ($totalCustomMarks) {
          $existingIndicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
              ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
              ->orderBy('orders')
              ->get();
      } else {
          $existingIndicators = collect(); 
      }

      $this->data['existing_indicators'] = $existingIndicators;

      $hasScoreMapping = DB::table('adm_tran_gc_marking_scheme_custom_marks_score_mapping')
          ->whereExists(function($query) use ($tran_gc_marking_scheme_id) {
              $query->select(DB::raw(1))
                    ->from('adm_tran_rubric')
                    ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->whereColumn('adm_tran_gc_marking_scheme_custom_marks_score_mapping.rubric_id', 'adm_tran_rubric.rubric_id');
          })->exists();

      $this->data['can_proceed'] = $hasScoreMapping;

      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.tabs.rubric_performance_indicators', $this->data);
    }
  }

  public function rubric_score_mapping(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
        try {
            $data = [];
            foreach ($request->all() as $key => $value) {
                if (strpos($key, 'rubric_') === 0 && is_array($value)) {
                    $rubricId = str_replace('rubric_', '', $key);
                    foreach ($value as $indicatorId => $points) {
                        $data[] = [
                            'rubric_id' => $rubricId,
                            'gc_marking_scheme_custom_marks_indicators_id' => $indicatorId,
                            'points' => $points,
                            'client_id' => Auth::user()->client_id,
                            'created_by' => Auth::user()->id,
                            'created_at' => now(),
                        ];

                    }
                }
            }

            DB::table('adm_tran_gc_marking_scheme_custom_marks_score_mapping')->insert($data);

            return response()->json([
                'success' => true,
                'message' => 'Score mapping saved successfully',
                'redirect_url' => route('course.marking_scheme.review_save', ['id' => $id, 'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error saving score mapping: ' . $e->getMessage()
            ], 500);
        }
    }
    else
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = DB::table('adm_tran_gc_marking_scheme')->where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;

      $totalCustomMarks = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
        ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
        ->first();
      $is_complete = $totalCustomMarks->is_complete ?? 'n';
      $this->data['is_complete'] = $is_complete;

      $customMarksIndicators = collect(); 
      if ($totalCustomMarks) {
          $customMarksIndicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
            ->orderBy('orders')
            ->get();
      }
   
      $this->data['custom_marks_indicators'] = $customMarksIndicators;

      $rubricCriteria = DB::table('adm_tran_rubric')
          ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->get();
      $this->data['rubric_criteria'] = $rubricCriteria;

      $existingScoreMapping = DB::table('adm_tran_gc_marking_scheme_custom_marks_score_mapping as sm')
          ->join('adm_tran_rubric as r', 'sm.rubric_id', '=', 'r.rubric_id')
          ->where('r.tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->get()
          ->groupBy('rubric_id')
          ->map(function ($items) {
              return collect($items)->keyBy('gc_marking_scheme_custom_marks_indicators_id');
          });

      $this->data['existing_score_mapping'] = $existingScoreMapping;

      $canProceed = $totalCustomMarks && $totalCustomMarks->is_complete === 'y';
      $this->data['can_proceed'] = $canProceed;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
      $this->data['active_tab'] = 3;
      
      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.tabs.rubric_score_mapping', $this->data);
    }
  }

  public function rubric_review_save(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        // 'course_id' => 'required',
        'tran_gc_marking_scheme_id' => 'required',
      ]);

      try {
            DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                ->update([
                    'is_complete' => 'y',
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->id
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Rubric review saved successfully',
                'redirect_url' => route('course.marking_scheme', ['id' => $id]) 
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error saving rubric review: ' . $e->getMessage()
            ], 500);
        }
    }
    else
    {
        $this->data['id'] = $id;
        $cor = Course::find($id);
        $this->data['row'] = $cor;

        $this->data['title'] = __('adminstaticword.Settings');
        $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
        $this->data['active_tab'] = 4;
        $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;

        $markingScheme = DB::table('adm_tran_gc_marking_scheme')
            ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
            ->first();
        $this->data['marking_scheme'] = $markingScheme;

        $totalCustomMarks = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
            ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
            ->first();
        $is_complete = $totalCustomMarks->is_complete ?? 'n';
        $this->data['is_complete'] = $is_complete;


        $customMarksIndicators = collect();
        if ($totalCustomMarks) {
            $customMarksIndicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
                ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
                ->orderBy('orders')
                ->get();
        }

       
        $this->data['custom_marks_indicators'] = $customMarksIndicators;

        $rubricCriteria = DB::table('adm_tran_rubric')
            ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
            ->get();
        $this->data['rubric_criteria'] = $rubricCriteria;

        $scoreMapping = DB::table('adm_tran_gc_marking_scheme_custom_marks_score_mapping')
            ->where('client_id', Auth::user()->client_id)
            ->get()
            ->groupBy('rubric_id')
            ->map(function ($items) {
                return collect($items)->keyBy('gc_marking_scheme_custom_marks_indicators_id');
            });

        $this->data['score_mapping'] = $scoreMapping;

      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.tabs.rubric_review_save', $this->data);
    }
  }
    public function addIndicatorRow(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
      $this->data['id'] = $id;
        
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
    return response()->view(theme_admin.'.course.tabs.add_indicator_row', $this->data);
  }
 
    public function addPerformanceRow(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
        $this->data['id'] = $id;
        
        $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
    return response()->view(theme_admin.'.course.tabs.add_criteria_row', $this->data);
  }
}
