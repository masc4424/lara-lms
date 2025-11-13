<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use Carbon\Carbon;
use App\Course;
use App\MstCourse;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeCourse;
use App\Models\MarkingSchemeCourseMaster;
use DB;
use DataTables;
use Log;
use App\RubricModel;
use App\CoModel;
use App\ClientSettingsValueModel;
use App\Models\ActivityLog;
use App\Models\MarkingSchemeCo;
use App\Models\GcMarkingSchemeIndTotalCustomMarks;
use App\Models\GcMarkingSchemeCustomMarksIndicators;
use App\Models\GcMarkingSchemeCustomMarksScoreMapping;
use Illuminate\Http\Request;

class CourseMarkingSchemeController extends Controller
{
  public function marking_scheme(Request $request, $id)
  {
    $this->data['scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();
    $this->data['row'] = Course::where('id', $id)->first();
    $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';




    $mst_course_id = $this->data['row']->mst_courses_id;

    $this->data['selected_marking_scheme'] = MarkingSchemeCourseMaster::select(
      'adm_gc_marking_scheme_mst_course.*',
      'adm_mst_gc_marking_scheme_header.name as scheme_name'
    )
    ->join('adm_mst_gc_marking_scheme_header', 'adm_gc_marking_scheme_mst_course.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
    
    ->where('adm_gc_marking_scheme_mst_course.mst_course_id', $mst_course_id)
    ->first();

    

    if ($this->data['selected_marking_scheme']) {
      $marking_scheme_data = MarkingScheme::getMarschemeDetails($this->data['selected_marking_scheme']->gc_marking_scheme_header_id, $id);
      if (!empty($marking_scheme_data['custom'])) {
            foreach ($marking_scheme_data['custom'] as $index => $val) {
                $exists = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $val['tran_gc_marking_scheme_id'])
                    ->exists();

                $marking_scheme_data['custom'][$index]['is_custom_marks_exist'] = $exists;
            }
        }
      /*$gcMarkingSchemeCourse = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $this->data['selected_marking_scheme']->gc_marking_scheme_header_id)
        ->where('course_id', $id)
        ->first();*/

      $gc_marking_scheme_mst_course_id = $this->data['selected_marking_scheme']->gc_marking_scheme_mst_course_id ?? null;

      $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;
      $this->data['initial_marking_scheme'] = view(theme_admin.'.course.tabs.course_marking_scheme_ajax', [
          'marking_scheme' => $marking_scheme_data,
          'course_id' => $id,
          'gc_marking_scheme_mst_course_id' => $gc_marking_scheme_mst_course_id,
      ])->render();
    }
    $this->data['marking_scheme_count'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
    $this->data['show_percentage'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('marking_scheme_value');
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

  public function create_rubric(Request $request, $mst_course_id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        'mst_course_id' => 'required',
        'tran_gc_marking_scheme_id' => 'required',
        'criterion_name' => 'required',
        'criterion_point' => 'required',
        'criterion_description' => 'required',
      ]);

      try {           
        $data = [];
        foreach ($request->criterion_name as $key => $name) {
          $data[] = [
            'mst_course_id' => $request->mst_course_id,
            'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
            'name' => $name,
            'points' => $request->criterion_point[$key],
            'description' => $request->criterion_description[$key],
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id,
          ];
        }

        // dd($data);
        RubricModel::insert($data);

        return response()->json([
          'success' => true,
          'message' => 'Rubric saved successfully',
          'redirect_url' => route('course.marking_scheme', $request->mst_course_id)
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
      $this->data['id'] = $mst_course_id;
      $cor = MstCourse::find($mst_course_id);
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
        $rubrics = RubricModel::where('tran_gc_marking_scheme_id', $msc_id)
          ->select(
              'rubric_id',
              'name',
              'description',
              'points'
          )
          ->get();
        $marking_scheme_id = MarkingScheme::where('tran_gc_marking_scheme_id', $msc_id)
            ->first();

        $co_count = MarkingSchemeCo::where('tran_gc_marking_scheme_id', $msc_id)
            ->where('is_active', 'y')
            ->count();


        if ($rubrics->isEmpty()) {
          $returnHTML = view(theme_admin.'.marking-scheme.msc_rubrics_side_modal', [
              'singleMscDetails' => $singleMscDetails,
              'rubrics' => collect([]),
              'course' => $course_details,
              'course_id' => $course_id,
              'marking_scheme_id' => $marking_scheme_id,
              'co_count' => $co_count 
          ])->render();
        } else {
          $returnHTML = view(theme_admin.'.marking-scheme.msc_rubrics_side_modal', [
              'singleMscDetails' => $singleMscDetails,
              'rubrics' => $rubrics,
              'course' => $course_details,
              'course_id' => $course_id,
              'marking_scheme_id' => $marking_scheme_id,
              'co_count' => $co_count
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

  public function create_rubric_marks(Request $request, $gc_marking_scheme_mst_course_id, $tran_gc_marking_scheme_id=null)
  {
    $gcCourse = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)->first();
    $this->data['mst_course_id'] = $gcCourse->mst_course_id ?? null;
    $mst_course_id = $gcCourse->mst_course_id;

    if($request->isMethod('post')) {
      $formMode = $request->input('form_mode');
      $request->validate([
          'tran_gc_marking_scheme_id' => 'required',
          'total_marks' => 'required',
          'criterion_name' => 'required',
          'criterion_point' => 'required', 
          'criterion_description' => 'required',
      ]);
      $totalMarksInput = $request->total_marks;
      $criterionPoints = $request->criterion_point;

      $sumOfCriterionPoints = array_sum(array_map('floatval', $criterionPoints));

      if ($sumOfCriterionPoints != $totalMarksInput) {
          $errorMessage = 'Sum of all Performance Marks must be exactly equal to Total Marks.';

          if ($sumOfCriterionPoints > $totalMarksInput) {
              $errorMessage = 'Sum of all Performance Marks should not exceed Total Marks.';
          } elseif ($sumOfCriterionPoints < $totalMarksInput) {
              $errorMessage = 'Sum of all Performance Marks should not less than the Total Marks.';
          }

          if ($request->ajax()) {
              return response()->json([
                  'success' => false,
                  'message' => $errorMessage
              ]);
          }

          return redirect()->back()
              ->withInput()
              ->with('error', $errorMessage);
      }

      try {
          $mstcourse = MstCourse::findOrFail($gcCourse->mst_course_id);
          $user = Auth::user();
          $existingRecord = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
              ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
              ->first();

          if ($existingRecord) {
              GcMarkingSchemeIndTotalCustomMarks::where('gc_marking_scheme_ind_total_custom_marks_id', $existingRecord->gc_marking_scheme_ind_total_custom_marks_id)
                  ->update(['points' => $request->total_marks]);

              $totalMarksId = $existingRecord->gc_marking_scheme_ind_total_custom_marks_id;

          } else {
              $baseRecord = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
                  ->whereNull('gc_marking_scheme_mst_course_id')
                  ->first();

              if ($baseRecord) {
                  
                  $totalMarks = GcMarkingSchemeIndTotalCustomMarks::create([
                        'tran_gc_marking_scheme_id'   => $request->tran_gc_marking_scheme_id,
                        'gc_marking_scheme_mst_course_id' => $gc_marking_scheme_mst_course_id,
                        'points'                      => $request->total_marks,
                        'client_id'                   => $user->client_id,
                        'created_by'                  => $user->id,
                        'created_at'                  => now(),
                    ]);

                  $totalMarksId = $totalMarks->gc_marking_scheme_ind_total_custom_marks_id;

                    RubricModel::insertUsing([
                      'orders', 'client_id', 'erp_id', 'program_id', 'term_id', 'university_program_id',
                      'academic_group_id', 'academic_struct_id', 'mst_course_id', 'section_id',
                      'tran_gc_marking_scheme_id', 'gc_marking_scheme_ind_total_custom_marks_id', 'clone_by_id',
                      'name', 'points', 'description', 'announcement_file', 'is_rapa', 'rapa_schedule_details_id',
                      'created_at', 'created_by', 'is_active', 'updated_at', 'updated_by'
                  ], RubricModel::selectRaw(
                          "orders, client_id, erp_id, program_id, term_id, university_program_id,
                          academic_group_id, academic_struct_id, mst_course_id, section_id,
                          tran_gc_marking_scheme_id, ?, rubric_id,
                          name, points, description, announcement_file, is_rapa, rapa_schedule_details_id,
                          created_at, created_by, is_active, updated_at, updated_by", [$totalMarksId]
                      )
                      ->where('gc_marking_scheme_ind_total_custom_marks_id', $baseRecord->gc_marking_scheme_ind_total_custom_marks_id)
                  );


                  GcMarkingSchemeCustomMarksIndicators::insertUsing([
                      'orders', 'gc_marking_scheme_ind_total_custom_marks_id', 'clone_by_id','name', 'description',
                      'client_id', 'erp_id', 'is_active', 'created_by', 'created_at', 'updated_at', 'updated_by'
                  ], GcMarkingSchemeCustomMarksIndicators::selectRaw(
                          "orders, ?, gc_marking_scheme_custom_marks_indicators_id, name, description, 
                          client_id, erp_id, is_active, created_by, created_at, updated_at, updated_by", [$totalMarksId]
                      )
                      ->where('gc_marking_scheme_ind_total_custom_marks_id', $baseRecord->gc_marking_scheme_ind_total_custom_marks_id)
                  );

                  GcMarkingSchemeCustomMarksScoreMapping::insertUsing([
                    'rubric_id',
                    'gc_marking_scheme_custom_marks_indicators_id',
                    'points',
                    'client_id',
                    'erp_id',
                    'is_active',
                    'created_by',
                    'created_at',
                    'updated_at',
                    'updated_by'
                ], GcMarkingSchemeCustomMarksScoreMapping::from('adm_tran_gc_marking_scheme_custom_marks_score_mapping as map')
                    ->join('adm_tran_gc_marking_scheme_custom_marks_indicators as ind', function ($join) use ($totalMarksId) {
                        $join->on('map.gc_marking_scheme_custom_marks_indicators_id', '=', 'ind.clone_by_id')
                            ->where('ind.gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId);
                    })
                    ->join('adm_tran_rubric as r', function ($join) use ($totalMarksId) {
                        $join->on('r.clone_by_id', '=', 'map.rubric_id')
                            ->where('r.gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId);
                    })
                    ->selectRaw(
                        'r.rubric_id,
                        ind.gc_marking_scheme_custom_marks_indicators_id,
                        map.points,
                        map.client_id,
                        map.erp_id,
                        map.is_active,
                        map.created_by,
                        map.created_at,
                        map.updated_at,
                        map.updated_by'
                    )
                );



                } else {
                    $totalMarks = GcMarkingSchemeIndTotalCustomMarks::create([
                        'tran_gc_marking_scheme_id'   => $request->tran_gc_marking_scheme_id,
                        'gc_marking_scheme_mst_course_id' => $gc_marking_scheme_mst_course_id,
                        'points'                      => $request->total_marks,
                        'client_id'                   => $user->client_id,
                        'created_by'                  => $user->id,
                        'created_at'                  => now(),
                    ]);

                    $totalMarksId = $totalMarks->gc_marking_scheme_ind_total_custom_marks_id;

                }
            }
            // dd($request->rubric_id);

           $submittedRubricIds = array_filter($request->rubric_id); // Filter out new ones with empty ID

            RubricModel::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
                ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId)
                ->when(!empty($submittedRubricIds), function ($query) use ($submittedRubricIds) {
                    $query->whereNotIn('rubric_id', $submittedRubricIds);
                })
                ->delete();


            $existingRubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId)
                ->orderBy('orders')
                ->get()
                ->keyBy('orders'); 

            $dataToInsert = [];

            foreach ($request->criterion_name as $key => $name) {
                $order = $key + 1;
                $points = $request->criterion_point[$key];
                $description = $request->criterion_description[$key];

                if (isset($existingRubrics[$order])) {
                   RubricModel::where('rubric_id', $existingRubrics[$order]->rubric_id)
                        ->update([
                            'name' => $name,
                            'points' => $points,
                            'description' => $description,
                            'updated_at' => now(),
                            'updated_by' => $user->id
                        ]);
                } else {
                    $dataToInsert[] = [
                        'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
                        'gc_marking_scheme_ind_total_custom_marks_id' => $totalMarksId,
                        'mst_course_id' => $mst_course_id,
                        'name' => $name,
                        'points' => $points,
                        'description' => $description,
                        'orders' => $order,
                        'client_id' => $user->client_id,
                        'created_by' => $user->id,
                        'created_at' => now()
                    ];
                }
            }

            if (!empty($dataToInsert)) {
                RubricModel::insert($dataToInsert);
            }

            return response()->json([
                'success' => true,
                'message' => 'Evaluation Criteria saved successfully',
                'redirect_url' => route('course.marking_scheme.performance_indicators', [
                    'gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id,
                    'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id
                ])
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
      $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;
     $cor = Course::where('mst_courses_id', $gcCourse->mst_course_id)->first();
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
      $this->data['active_tab'] = 1;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;

      $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      
      $this->data['marking_scheme'] = $markingScheme;
      /*$gcMarkingSchemeCourse = MarkingSchemeCourse::where('gc_marking_scheme_header_id', function ($query) use ($tran_gc_marking_scheme_id) {
              $query->select('gc_marking_scheme_header_id')
                    ->from('adm_tran_gc_marking_scheme')
                    ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->limit(1);
          })
          ->where('course_id', $course_id)
          ->first();*/

      //$this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id ?? null;
      


      $existingTotalMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
            ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
            ->first();

        if (!$existingTotalMarks) {
            $existingTotalMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                ->whereNull('gc_marking_scheme_mst_course_id')
                ->first();
          }


      $existingRubrics = collect();
      if ($existingTotalMarks) {
            $existingRubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $existingTotalMarks->gc_marking_scheme_ind_total_custom_marks_id)
                ->orderBy('orders')
                ->get();
        }
      $is_complete = $existingTotalMarks->is_complete ?? 'n';
      $this->data['is_complete'] = $is_complete;


      //$this->data['course_id'] = $course_id;

      $this->data['existing_total_marks'] = $existingTotalMarks;
      $this->data['existing_rubrics'] = $existingRubrics;

      $hasPerformanceIndicators = GcMarkingSchemeCustomMarksIndicators::whereExists(function($query) use ($tran_gc_marking_scheme_id) {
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
  public function rubric_performance_indicators(Request $request, $gc_marking_scheme_mst_course_id, $tran_gc_marking_scheme_id=null)
  {
    $gcCourse = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
      ->first();

    
      $mst_course_id = $gcCourse->mst_course_id;
      $gc_marking_scheme_header_id = $gcCourse->gc_marking_scheme_header_id;

      if ($request->isMethod('post')) {
        $request->validate([
            'tran_gc_marking_scheme_id' => 'required',
            'indicator_title' => 'required|array',
            'indicator_description' => 'required|array',
            'form_mode' => 'required|string|in:update,clone',
            'indicator_id' => 'array'
        ]);

        try {
            $user = Auth::user();
            $formMode = $request->form_mode;

            if ($formMode === 'update') {
                $existingTotal = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
                    ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
                    ->first();

                if ($existingTotal) {
                    $submittedIds = $request->indicator_id ?? [];

                    foreach ($request->indicator_title as $key => $title) {
                        $indicatorId = $submittedIds[$key] ?? null;
                        $description = $request->indicator_description[$key];

                        if ($indicatorId) {
                            GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_custom_marks_indicators_id', $indicatorId)
                                ->update([
                                    'name' => $title,
                                    'description' => $description,
                                    'orders' => $key + 1,
                                    'updated_by' => $user->id,
                                    'updated_at' => now()
                                ]);
                        } else {

                            GcMarkingSchemeCustomMarksIndicators::create([
                                'orders'                                  => $key + 1,
                                'gc_marking_scheme_ind_total_custom_marks_id' => $existingTotal->gc_marking_scheme_ind_total_custom_marks_id,
                                'name'                                    => $title,
                                'description'                             => $description,
                                'client_id'                               => $user->client_id,
                                'created_by'                              => $user->id,
                                'created_at'                              => now(),
                            ]);
                        }
                    }

                    $indicatorsToDeleteQuery = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $existingTotal->gc_marking_scheme_ind_total_custom_marks_id);

                    if (!empty($submittedIds)) {
                        $indicatorsToDeleteQuery->whereNotIn('gc_marking_scheme_custom_marks_indicators_id', $submittedIds);
                    }

                    $indicatorsToDelete = $indicatorsToDeleteQuery->get();

                    foreach ($indicatorsToDelete as $indicator) {
                        GcMarkingSchemeCustomMarksScoreMapping::where('gc_marking_scheme_custom_marks_indicators_id', $indicator->gc_marking_scheme_custom_marks_indicators_id)
                            ->delete();
                    }

                    GcMarkingSchemeCustomMarksIndicators::whereIn('gc_marking_scheme_custom_marks_indicators_id', $indicatorsToDelete->pluck('gc_marking_scheme_custom_marks_indicators_id'))
                        ->delete();

                }

            }

            if ($formMode === 'clone') {
                $baseRecord = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
                    ->whereNull('gc_marking_scheme_mst_course_id')
                    ->first();

                $newTotal = GcMarkingSchemeIndTotalCustomMarks::create([
                    'tran_gc_marking_scheme_id'   => $request->tran_gc_marking_scheme_id,
                    'gc_marking_scheme_mst_course_id' => $gc_marking_scheme_mst_course_id,
                    'points'                      => $baseRecord->points ?? 0,
                    'client_id'                   => $user->client_id,
                    'created_by'                  => $user->id,
                    'created_at'                  => now(), 
                ]);

                $newTotalId = $newTotal->gc_marking_scheme_ind_total_custom_marks_id;


                // Clone rubric
                RubricModel::insertUsing([
                    'orders', 'client_id', 'erp_id', 'program_id', 'term_id', 'university_program_id',
                    'academic_group_id', 'academic_struct_id', 'mst_course_id', 'section_id',
                    'tran_gc_marking_scheme_id', 'gc_marking_scheme_ind_total_custom_marks_id',
                    'name', 'points', 'description', 'announcement_file', 'is_rapa', 'rapa_schedule_details_id',
                    'created_at', 'created_by', 'is_active', 'updated_at', 'updated_by'
                ], RubricModel::selectRaw(
                        "orders, client_id, erp_id, program_id, term_id, university_program_id,
                        academic_group_id, academic_struct_id, mst_course_id, section_id,
                        tran_gc_marking_scheme_id, ?,
                        name, points, description, announcement_file, is_rapa, rapa_schedule_details_id,
                        created_at, created_by, is_active, updated_at, updated_by", [$newTotalId]
                    )
                    ->where('gc_marking_scheme_ind_total_custom_marks_id', $baseRecord->gc_marking_scheme_ind_total_custom_marks_id)
                );

                foreach ($request->indicator_title as $key => $title) {
                    GcMarkingSchemeCustomMarksIndicators::create([
                        'orders'                                  => $key + 1,
                        'gc_marking_scheme_ind_total_custom_marks_id' => $newTotalId,
                        'name'                                    => $title,
                        'description'                             => $request->indicator_description[$key],
                        'client_id'                               => $user->client_id,
                        'created_by'                              => $user->id,
                        'created_at'                              => now(), 
                    ]);
                }

            }
         
            return response()->json([
                'success' => true,
                'message' => 'Performance Indicators saved successfully',
                'redirect_url' => route('course.marking_scheme.score_mapping', [
                    'gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id,
                    'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id
                ])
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
      $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;
      $cor = Course::where('mst_courses_id', $gcCourse->mst_course_id)->first();
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
      $this->data['active_tab'] = 2;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;
      $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
          ->first();

      if (!$totalCustomMarks) {
          $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
              ->whereNull('gc_marking_scheme_mst_course_id')
              ->first();
      }
      $is_complete = $totalCustomMarks->is_complete ?? 'n';
      $this->data['is_complete'] = $is_complete;

      if ($totalCustomMarks) {
          $existingIndicators = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
              ->orderBy('orders')
              ->get();
      } else {
          $existingIndicators = collect();
      }

      

      $this->data['existing_indicators'] = $existingIndicators;

      $hasScoreMapping = GcMarkingSchemeCustomMarksScoreMapping::whereExists(function($query) use ($tran_gc_marking_scheme_id) {
              $query->select(DB::raw(1))
                    ->from('adm_tran_rubric')
                    ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->whereColumn('adm_tran_gc_marking_scheme_custom_marks_score_mapping.rubric_id', 'adm_tran_rubric.rubric_id');
          })->exists();

      $this->data['can_proceed'] = $hasScoreMapping;
      $this->data['course_id'] = $gcCourse->mst_course_id;

      $existing_record_has_course_id = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
          ->exists();

      $this->data['existing_record_has_course_id'] = $existing_record_has_course_id;

      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.tabs.rubric_performance_indicators', $this->data);
    }
  }

  public function rubric_score_mapping(Request $request, $gc_marking_scheme_mst_course_id, $tran_gc_marking_scheme_id=null)
  {

    $gcCourse = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
        ->first();


    $course_id = $gcCourse->mst_course_id;
    $gc_marking_scheme_header_id = $gcCourse->gc_marking_scheme_header_id;

    if($request->isMethod('post')) {
        try {
            if ($request->has('rubric')) {
              foreach ($request->input('rubric') as $rubricId => $indicators) {
                  foreach ($indicators as $indicatorId => $points) {
                      $existing = GcMarkingSchemeCustomMarksScoreMapping::where('rubric_id', $rubricId)
                          ->where('gc_marking_scheme_custom_marks_indicators_id', $indicatorId)
                          ->first();

                      if ($existing) {
                          // Update
                          GcMarkingSchemeCustomMarksScoreMapping::where('rubric_id', $rubricId)
                              ->where('gc_marking_scheme_custom_marks_indicators_id', $indicatorId)
                              ->update([
                                  'points' => $points,
                                  'updated_at' => now(),
                                  'updated_by' => Auth::id()
                              ]);
                      } else {
                          // Insert
                         
                          GcMarkingSchemeCustomMarksScoreMapping::create([
                                'rubric_id'                                 => $rubricId,
                                'gc_marking_scheme_custom_marks_indicators_id' => $indicatorId,
                                'points'                                    => $points,
                                'client_id'                                 => Auth::user()->client_id,
                                'created_by'                                => Auth::user()->id,
                                'created_at'                                => now(),
                            ]);
                      }
                  }
              }
          }
            return response()->json([
                'success' => true,
                'message' => 'Score mapping saved successfully',
                'redirect_url' => route('course.marking_scheme.review_save', ['gc_marking_scheme_course_id' => $gc_marking_scheme_mst_course_id, 'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id])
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
      $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;
      $cor = Course::where('mst_courses_id', $gcCourse->mst_course_id)->first();
      $this->data['row'] = $cor;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;

      $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
          ->first();

      if (!$totalCustomMarks) {
          $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
              ->whereNull('gc_marking_scheme_mst_course_id')
              ->first();
      }
      

      $is_complete = $totalCustomMarks->is_complete ?? 'n';
      $this->data['is_complete'] = $is_complete;

      $customMarksIndicators = collect(); 
      if ($totalCustomMarks) {
          $customMarksIndicators = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
            ->orderBy('orders')
            ->get();
      }
   
      $this->data['custom_marks_indicators'] = $customMarksIndicators;
      $rubricCriteria = collect(); 
      if ($totalCustomMarks) {
            $rubricCriteria = RubricModel::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
                ->get();
        }
    
      $this->data['rubric_criteria'] = $rubricCriteria;

      $mapping_result = collect();

      if ($totalCustomMarks) {
          $totalCustomMarksId = $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id;

          $scoreMappings = GcMarkingSchemeCustomMarksScoreMapping::from('adm_tran_gc_marking_scheme_custom_marks_score_mapping as mscmcm')
              ->join('adm_tran_rubric as r', function($join) use ($totalCustomMarksId) {
                  $join->on('r.rubric_id', '=', 'mscmcm.rubric_id')
                      ->where('r.gc_marking_scheme_ind_total_custom_marks_id', '=', $totalCustomMarksId);
              })
              ->join('adm_tran_gc_marking_scheme_custom_marks_indicators as mscmi', function($join) use ($totalCustomMarksId) {
                  $join->on('mscmcm.gc_marking_scheme_custom_marks_indicators_id', '=', 'mscmi.gc_marking_scheme_custom_marks_indicators_id')
                      ->where('mscmi.gc_marking_scheme_ind_total_custom_marks_id', '=', $totalCustomMarksId);
              })
              ->select(
                  'mscmcm.rubric_id',
                  'mscmcm.gc_marking_scheme_custom_marks_indicators_id',
                  'mscmcm.points',
                  'mscmcm.client_id',
                  'mscmcm.erp_id',
                  'mscmcm.is_active',
                  'mscmcm.created_by',
                  'mscmcm.created_at',
                  'mscmcm.updated_at',
                  'mscmcm.updated_by'
              )
              ->get();

          $mapping_result = $scoreMappings->groupBy('rubric_id')->map(function ($group) {
              return $group->keyBy('gc_marking_scheme_custom_marks_indicators_id');
          });
      }

      $this->data['existing_score_mapping'] = $mapping_result;
      $this->data['course_id'] = $gcCourse->mst_course_id;

      $canProceed = $totalCustomMarks && $totalCustomMarks->is_complete === 'y';
      $this->data['can_proceed'] = $canProceed;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
      $this->data['active_tab'] = 3;
      
      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.course.tabs.rubric_score_mapping', $this->data);
    }
  }

  public function rubric_review_save(Request $request, $gc_marking_scheme_mst_course_id, $tran_gc_marking_scheme_id = null)
  {
      $gcCourse = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
        ->first();

      $course_id = $gcCourse->mst_course_id;
      $cor = Course::where('mst_courses_id', $gcCourse->mst_course_id)->first();
      $this->data['row'] = $cor;
      $gc_marking_scheme_header_id = $gcCourse->gc_marking_scheme_header_id;

      if ($request->isMethod('post')) {
          $request->validate([
              'tran_gc_marking_scheme_id' => 'required',
          ]);

          try {
              GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                  ->update([
                      'is_complete' => 'y',
                      'updated_at' => now(),
                      'updated_by' => Auth::user()->id
                  ]);

              return response()->json([
                  'success' => true,
                  'message' => 'Rubric review saved successfully',
                  'redirect_url' => route('course.marking_scheme', ['id' => $cor->id]) 
              ]);
          } catch (\Exception $e) {
              return response()->json([
                  'status' => 'error',
                  'message' => 'Error saving rubric review: ' . $e->getMessage()
              ], 500);
          }
      } else {
          $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;
      $cor = Course::where('mst_courses_id', $gcCourse->mst_course_id)->first();
          $this->data['row'] = $cor;
          $this->data['title'] = __('adminstaticword.Settings');
          $this->data['custom_js'] = 'course_marking_scheme_rubric.js';
          $this->data['active_tab'] = 4;
          $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;

          $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
              ->first();
          $this->data['marking_scheme'] = $markingScheme;

          $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
              ->where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
              ->first();

          if (!$totalCustomMarks) {
              $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                  ->whereNull('gc_marking_scheme_mst_course_id')
                  ->first();
          }

          $this->data['is_complete'] = $totalCustomMarks->is_complete ?? 'n';
          $this->data['course_id'] = $gcCourse->mst_course_id;

          $customMarksIndicators = collect();
          if ($totalCustomMarks) {
              $customMarksIndicators = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
                  ->orderBy('orders')
                  ->get();
          }
          $this->data['custom_marks_indicators'] = $customMarksIndicators;

           $rubricCriteria = collect(); 
           if ($totalCustomMarks) {
                $rubricCriteria = RubricModel::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id)
                    ->get();
            }
         
          $this->data['rubric_criteria'] = $rubricCriteria;
          $scoreMapping = collect(); 
          if ($totalCustomMarks) {
            $scoreMapping = GcMarkingSchemeCustomMarksScoreMapping::from('adm_tran_gc_marking_scheme_custom_marks_score_mapping as mscmcm')
              ->join('adm_tran_rubric as r', function ($join) use ($totalCustomMarks) {
                  $join->on('r.rubric_id', '=', 'mscmcm.rubric_id')
                      ->where('r.gc_marking_scheme_ind_total_custom_marks_id', '=', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id);
              })
              ->join('adm_tran_gc_marking_scheme_custom_marks_indicators as mscmi', function ($join) use ($totalCustomMarks) {
                  $join->on('mscmcm.gc_marking_scheme_custom_marks_indicators_id', '=', 'mscmi.gc_marking_scheme_custom_marks_indicators_id')
                      ->where('mscmi.gc_marking_scheme_ind_total_custom_marks_id', '=', $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id);
              })
              ->select(
                  'mscmcm.rubric_id',
                  'mscmcm.gc_marking_scheme_custom_marks_indicators_id',
                  'mscmcm.points',
                  'mscmcm.client_id',
                  'mscmcm.erp_id',
                  'mscmcm.is_active',
                  'mscmcm.created_by',
                  'mscmcm.created_at',
                  'mscmcm.updated_at',
                  'mscmcm.updated_by'
              )
              ->get()
              ->groupBy('rubric_id')
              ->map(function ($group) {
                  return $group->keyBy('gc_marking_scheme_custom_marks_indicators_id');
              });

            
          }
          

          $this->data['score_mapping'] = $scoreMapping;

          return view(theme_admin . '.course.tabs.rubric_review_save', $this->data);
      }
  }

    public function addIndicatorRow(Request $request, $gc_marking_scheme_mst_course_id, $tran_gc_marking_scheme_id=null)
  {
      
      $gcCourse = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
        ->first();

      $course_id = $gcCourse->mst_course_id;
      $gc_marking_scheme_header_id = $gcCourse->gc_marking_scheme_header_id;

      $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;
        
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
    return response()->view(theme_admin.'.course.tabs.add_indicator_row', $this->data);
  }
 
    public function addPerformanceRow(Request $request, $gc_marking_scheme_mst_course_id, $tran_gc_marking_scheme_id=null)
  {
      $gcMstCourse = MarkingSchemeCourseMaster::where('gc_marking_scheme_mst_course_id', $gc_marking_scheme_mst_course_id)
          ->first();

      $mst_course_id = $gcMstCourse->mst_course_id;
      $gc_marking_scheme_header_id = $gcMstCourse->gc_marking_scheme_header_id;
      $this->data['gc_marking_scheme_mst_course_id'] = $gc_marking_scheme_mst_course_id;

      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
    return response()->view(theme_admin.'.course.tabs.add_criteria_row', $this->data);
  }

    public function fetch_co(Request $request, $cid, $msid)
	{
		
	    if($request->isMethod('post')) {
            $selectedCos = $request->input('co_ids', []);

            try {
                $course = Course::findOrFail($cid);
                $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
                    ->first();
                $gcCourse = MarkingSchemeCourse::where('gc_marking_scheme_header_id', $markingScheme->gc_marking_scheme_header_id)
                    ->where('course_id', $cid)
                    ->first();
                
                if (!$gcCourse) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Course marking scheme not found'
                    ], 404);
                }

                
                $currentTime = Carbon::now();
                $userId = Auth::id();
                $clientId = Auth::user()->client_id;
                MarkingSchemeCo::where('tran_gc_marking_scheme_id', $msid)
                    ->where('gc_marking_scheme_course_id', $gcCourse->gc_marking_scheme_course_id)
                    ->delete();


                foreach ($selectedCos as $co_id) {
                    $existing = MarkingSchemeCo::where('tran_gc_marking_scheme_id', $msid)
                        ->where('gc_marking_scheme_course_id', $gcCourse->gc_marking_scheme_course_id)
                        ->where('co_id', $co_id)
                        ->first();

                    if ($existing) {
                       MarkingSchemeCo::where('marking_scheme_co_id', $existing->marking_scheme_co_id)
                            ->update([
                                'is_active' => 'y',
                                'updated_by' => $userId,
                                'updated_at' => $currentTime
                            ]);
                    } else {
                        
                        MarkingSchemeCo::create([
                            'co_id'                     => $co_id,
                            'tran_gc_marking_scheme_id' => $msid,
                            'gc_marking_scheme_course_id' => $gcCourse->gc_marking_scheme_course_id,
                            'client_id'                 => $clientId,
                            'erp_id'                    => null,
                            'is_active'                 => 'y',
                            'created_by' => $userId,
                            'created_at' => $currentTime,
                            'updated_by' => null,
                            'updated_at' => null
                        ]);
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Course outcomes saved successfully',
                    'redirect_url' => route('course.marking_scheme', ['id' => $cid]) 
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error saving course outcomes: ' . $e->getMessage()
                ], 500);
            }

        }  else {
            $course = Course::findOrFail($cid);
            $this->data['course'] = $course;
            $selectedCos = MarkingSchemeCo::where('tran_gc_marking_scheme_id', $msid)
                ->where('is_active', 'y')
                ->pluck('co_id')
                ->toArray();

            $this->data['selected_cos'] = $selectedCos;
			$this->data['co_list'] = CoModel::from('adm_mst_co as co')
                ->where('co.is_active', 'y')
                ->where('co.mst_courses_id', $course->mst_courses_id)
                ->orderBy('co.co_order', 'asc')
                ->selectRaw("
                    co.co_id,
                    co.name,
                    co.description,
                    co.co_order,
                    CONCAT('CO', co.co_order) as co_name
                ")
                ->get();
            $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $msid)
                ->first();

            $this->data['co_title'] = $markingScheme?->custom_name;
			$formHtml = view(theme_admin.'.marking-scheme.add_co_marking_scheme', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('course.marking_scheme.fetch_co', [$cid,  $msid])]);
		}
	}
}
