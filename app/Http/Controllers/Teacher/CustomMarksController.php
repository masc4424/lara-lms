<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use Validator;
use Image;
use DataTables;
use Illuminate\Http\Request;
use App\RoutineModel;
use App\RoutineHeaderModel;
use Carbon\Carbon;
use App\Course;
use App\OmpTransactionModel;
use App\OmpAttendanceModel;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\User;
use App\CommonModel;

use App\Helpers\ImageHelper;
use App\OMPRoutineModel;
use App\Terms;
use App\SemesterTypeModel;
use App\Models\MarkingScheme;
use App\SectionModel;
use App\Models\IndGradeBook;

class CustomMarksController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) 
    {
      $courses = Course::Join('adm_trn_course_user as cu','cu.course_id','courses.id')
        ->join('users as u','cu.user_id','u.id')
        ->join('adm_gc_marking_scheme_course as msc', 'msc.course_id', '=', 'courses.id')
        ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'courses.mst_courses_id')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->select(
            'courses.id as course_id',
            'courses.title',
            'courses.course_code',
            'msc.gc_marking_scheme_course_id',
            'msc.gc_marking_scheme_header_id'
        )
        ->where('cu.user_id',Auth::User()->id)
        ->where('courses.client_id', '=' , Auth::User()->client_id);

        if($request->term_id)
        {
          $courses =$courses->where('courses.term_id',$request->term_id);
        }

        if($request->university_program_id)
        {
          $courses =$courses->where('up.university_program_id',$request->university_program_id);
        }
        if($request->program_id)
        {
          $courses =$courses->where('courses.program_id',$request->program_id);
        }
        
        $courses = $courses->groupBy('courses.id');

        if($request->input('search.value')){
          $courses = $courses->get();
        }

        return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('code', function ($row) {
            return $row->course_code;
        })
        ->addColumn('course_name', function ($row) {
            return $row->title;
        })
        ->addColumn('action', function ($row) {
          $btn = '';
          if(permissionCheck(['teacher_custom_marks_view','All Permission'])){ 
            $btn = '<a href="'.route('teacher.custom-marks.assessment', ['cid' => $row->course_id, 'mshid' => $row->gc_marking_scheme_header_id]).'" class="btn btn-primary">View</a>';
          }
          return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    } 
    else 
    {
      $client_id = auth()->user()->client_id;
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      return view(view_teacher.'.custom_marks.index', $this->data);
    }
  }

  public function assessment(Request $request, $cid=Null, $mshid=Null)
  {
    if ($request->ajax()) 
    {
      $courses = MarkingScheme::where('gc_marking_scheme_header_id', $mshid)
        ->where('nevigate_type', 'c')
        ->get();
      
        return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('assessment_name', function ($row) {
            return $row->custom_name;
        })
        ->addColumn('action', function ($row) use ($cid, $mshid) {
            $btn = '';
            if(permissionCheck(['teacher_custom_marks_course_view','All Permission'])){ 
              // $btn = '<a href="'.route('teacher.custom-marks.assesment_student', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $row->tran_gc_marking_scheme_id]).'" class="btn btn-primary btn-sm">View</a>';
              $rubricExists = DB::table('adm_tran_rubric')
                ->where('tran_gc_marking_scheme_id', $row->tran_gc_marking_scheme_id)
                ->exists();

              $routeName = $rubricExists 
                  ? 'teacher.custom-marks.rubric_assessment_student' 
                  : 'teacher.custom-marks.assesment_student';

              $btn = '<a href="'.route($routeName, [
                  'cid' => $cid, 
                  'mshid' => $mshid, 
                  'msid' => $row->tran_gc_marking_scheme_id
              ]).'" class="btn btn-primary btn-sm">View</a>';
                  }
                  return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    
    }
    else 
    {
      $course = Course::find($cid);
      $this->data['cid'] = $cid;
      $this->data['mshid'] = $mshid;
      $this->data['course_title'] = $course->title;
      return view(view_teacher.'.custom_marks.assessment', $this->data);
    }
  }

  public function assessment_student(Request $request, $cid=Null, $mshid=Null, $msid=Null)
  {
    $teacherid = Auth::user()->id;
    // dd($teacherid);
    $course = Course::find($cid);
    $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
      ->where('tran_gc_marking_scheme_id', $msid)
      ->first();

    $this->data['cid'] = $cid;
    $this->data['mshid'] = $mshid;
    $this->data['msid'] = $msid;
    $this->data['marking_scheme'] = $marking_scheme;

    $sections = SectionModel::courseSection($cid);
    
    $selectedSectionId = $request->input('section_id', 0);
    
    if (!$selectedSectionId && !empty($sections) && count($sections) > 0) {
        $selectedSectionId = $sections[0]->section_id ?? 0;
    }
    
    $this->data['selectedSectionId'] = $selectedSectionId;

    $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid  .',0,'.$selectedSectionId.')');
         
    $groupedData = array();
    if (isset($grade_student_data) && !empty($grade_student_data)) {
        $dataCollection = collect($grade_student_data);
        // Group by `user_id`
        $groupedData = $dataCollection->groupBy('user_id');
    }

    //dd($groupedData);

    $this->data['gd_student_list'] = $groupedData;
    $this->data['course_title'] = $course->title;
    $this->data['custom_name'] = $marking_scheme->custom_name;
    $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

    return view(view_teacher.'.custom_marks.assessment_student', $this->data);
  }

  public function individualMarksUpdate(Request $request){
    try { 
        if($request->isMethod('post'))
        { 
            DB::beginTransaction();
             
            $custom_score = $request->custom_score;
            $course_id = $request->course_id;
            $gc_marking_scheme_header_id = $request->gc_marking_scheme_header_id;
            $client_id = Auth::user()->client_id; $user_id = Auth::user()->id;

            $gd_data_set = array();
            if(isset($custom_score) && !empty($custom_score)){
                foreach($custom_score as $key => $value){
                    $student_id = $key;
                    foreach($value as $key1 => $val){
                        $get_score = isset($val[0]) && $val[0] != null ? $val[0] : 0;

                        $gd_data_set['student_id'] = $student_id;
                        $gd_data_set['tran_gc_marking_scheme_id'] = $key1;
                        $gd_data_set['get_score'] = $get_score;
                        $gd_data_set['course_id'] = $course_id;
                        $gd_data_set['data_origin'] = 'm';
                        $gd_data_set['client_id'] = $client_id;   
                        $gd_data_set['created_by'] = $user_id;             

                        $checkBuplicate = IndGradeBook::where(['student_id' => $student_id, 'tran_gc_marking_scheme_id' => $key1, 'course_id' => $course_id])->exists();
                        if($checkBuplicate){ // update
                            IndGradeBook::where(['student_id' => $student_id, 'tran_gc_marking_scheme_id' => $key1, 'course_id' => $course_id])->update(['get_score' => $get_score]);
                        } else { // insert
                            IndGradeBook::insert($gd_data_set);
                        }

                    }
                }
            }

            DB::commit();
            
            return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.custom-marks.assessment',['cid' => $course_id, 'mshid'=>$gc_marking_scheme_header_id]), 'success'=> trans('flash.Updated',['module'=>'Marks']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>'Marks'])]);
        } 

        } catch (\Throwable $e) {   
            DB::rollBack(); 
            return response()->json(['errors' => "Some error occurred!"]);
        }
  }

 
//   public function rubric_assessment_student(Request $request, $cid=Null, $mshid=Null, $msid=Null)
//   {
//       if ($request->ajax()) {
//           if ($request->isMethod('post')) {
//               $rule = array(
//                   'student_id' => 'required|integer',
//                   'rubric_id' => 'required|integer',
//                   'gc_marking_scheme_custom_marks_indicators_id' => 'required|integer',
//               );

//               $validator = Validator::make($request->all(), $rule);

//               if ($validator->fails()) {
//                   return response()->json(['errors' => $validator->errors()]);
//               } else {
//                   DB::beginTransaction();
//                   try {
//                       $data = [
//                           'student_id' => $request->student_id,
//                           'rubric_id' => $request->rubric_id,
//                           'gc_marking_scheme_custom_marks_indicators_id' => $request->gc_marking_scheme_custom_marks_indicators_id,
//                           'client_id' => Auth::user()->client_id,
//                           'erp_id' => Auth::user()->erp_id ?? null,
//                           'is_active' => 'y',
//                           'created_by' => Auth::user()->id,
//                           'updated_by' => Auth::user()->id,
//                           'created_at' => now(),
//                           'updated_at' => now()
//                       ];

//                       DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')->updateOrInsert(
//                           [
//                               'student_id' => $request->student_id,
//                               'rubric_id' => $request->rubric_id,
//                           ],
//                           $data
//                       );

//                       DB::commit();

//                       return response()->json([
//                           'status' => 'true',
//                           'message' => 'Score saved successfully!'
//                       ]);
//                   } catch (\Exception $e) {
//                       DB::rollback();
//                       return response()->json([
//                           'status' => 'false',
//                           'message' => 'Something went wrong. Please try again.'
//                       ], 500);
//                   }
//               }
              
//           }
//       }
//       $teacherid = Auth::user()->id;
//       $course = Course::find($cid);
//       $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
//           ->where('tran_gc_marking_scheme_id', $msid)
//           ->first();
      
//       $rubrics = DB::table('adm_tran_rubric')
//           ->where('tran_gc_marking_scheme_id', $msid)
//           ->where('course_id', $cid)
//           ->where('is_active', 'y')
//           ->orderBy('orders', 'asc')
//           ->get();
      
//       $rubric_ids = $rubrics->pluck('rubric_id')->toArray();
      
//       $score_mappings = DB::table('adm_tran_gc_marking_scheme_custom_marks_score_mapping as mapping')
//           ->join('adm_tran_gc_marking_scheme_custom_marks_indicators as indicators', 
//                 'mapping.gc_marking_scheme_custom_marks_indicators_id', '=', 'indicators.gc_marking_scheme_custom_marks_indicators_id')
//           ->whereIn('mapping.rubric_id', $rubric_ids)
//           ->where('mapping.is_active', 'y')
//           ->where('indicators.is_active', 'y')
//           ->select(
//               'mapping.marking_scheme_custom_marks_score_mapping_id',
//               'mapping.rubric_id',
//               'mapping.gc_marking_scheme_custom_marks_indicators_id as indicator_id',
//               'mapping.points',
//               'indicators.name as indicator_name',
//               'indicators.description as indicator_description',
//               'indicators.orders'
//           )
//           ->orderBy('mapping.rubric_id')
//           ->orderBy('indicators.orders', 'asc')
//           ->get();
      
//       $rubric_indicators = [];
//       foreach ($score_mappings as $mapping) {
//           $rubric_indicators[$mapping->rubric_id][$mapping->indicator_id] = [
//               'mapping_id' => $mapping->marking_scheme_custom_marks_score_mapping_id,
//               'indicator_name' => $mapping->indicator_name,
//               'indicator_description' => $mapping->indicator_description,
//               'points' => $mapping->points
//           ];
//       }
      
//       $this->data['rubrics'] = $rubrics;
//       $this->data['rubric_indicators'] = $rubric_indicators;

//       $saved_assessments = DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
//           ->whereIn('rubric_id', $rubric_ids)
//           ->where('is_active', 'y')
//           ->get();

//       $student_rubric_selections = [];
//       foreach ($saved_assessments as $assessment) {
//           $student_rubric_selections[$assessment->student_id][$assessment->rubric_id] = $assessment->gc_marking_scheme_custom_marks_indicators_id;
//       }

//       $this->data['student_rubric_selections'] = $student_rubric_selections;
//       $this->data['cid'] = $cid;
//       $this->data['mshid'] = $mshid;
//       $this->data['msid'] = $msid;
//       $this->data['marking_scheme'] = $marking_scheme;
      
//       $sections = SectionModel::courseSection($cid);
//       $selectedSectionId = $request->input('section_id', 0);
//       if (!$selectedSectionId && !empty($sections) && count($sections) > 0) {
//           $selectedSectionId = $sections[0]->section_id ?? 0;
//       }
//       $this->data['selectedSectionId'] = $selectedSectionId;
      
//       $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid .',0,'.$selectedSectionId.')');
//       $groupedData = array();
//       if (isset($grade_student_data) && !empty($grade_student_data)) {
//           $dataCollection = collect($grade_student_data);
//           $groupedData = $dataCollection->groupBy('user_id');
//       }
      
//       $this->data['gd_student_list'] = $groupedData;
//       $this->data['course_title'] = $course->title;
//       $this->data['custom_name'] = $marking_scheme->custom_name;
//       $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);
      
//       return view(view_teacher.'.custom_marks.rubric_assessment_student', $this->data);
//   }


// public function submit_rubric_assessment(Request $request, $cid, $mshid, $msid)
// {
//     if ($request->isMethod('post')) {
//         try {
//             $formType = $request->input('form_type', 'submit');
//             $rubrics = DB::table('adm_tran_rubric')
//                 ->where('tran_gc_marking_scheme_id', $msid)
//                 ->where('course_id', $cid)
//                 ->where('is_active', 'y')
//                 ->get();

//             $rubric_ids = $rubrics->pluck('rubric_id')->toArray();

//             $sections = SectionModel::courseSection($cid);
//             $selectedSectionId = $request->input('section_id', 0);
//             if (!$selectedSectionId && !empty($sections) && count($sections) > 0) {
//                 $selectedSectionId = $sections[0]->section_id ?? 0;
//             }

//             $grade_student_data = DB::select('call active_course_indi_grade_book_info(?,0,?)', [$cid, $selectedSectionId]);
            
//             if (empty($grade_student_data)) {
//                 return redirect()->back()->with('error', 'No students found for assessment. Please check if students are enrolled in the selected section.');
//             }

//             $student_ids = collect($grade_student_data)->pluck('user_id')->toArray();
//             if ($formType === 'cancel') {
//                 DB::beginTransaction();

//                 DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
//                     ->whereIn('student_id', $student_ids)
//                     ->whereIn('rubric_id', $rubric_ids)
//                     ->where('is_active', 'y')
//                     ->delete();

//                 DB::commit();
//                 return redirect()->back()->with('success', 'All assessment scores have been cancelled.');
//             }


//             $missing_assessments = [];
            
//             foreach ($student_ids as $student_id) {
//                 foreach ($rubric_ids as $rubric_id) {
//                     $assessment_exists = DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
//                         ->where('student_id', $student_id)
//                         ->where('rubric_id', $rubric_id)
//                         ->where('is_active', 'y')
//                         ->exists();
                    
//                     if (!$assessment_exists) {
//                         $student_data = collect($grade_student_data)->where('user_id', $student_id)->first();
//                         $student_name = $student_data ? explode(' | ', $student_data->igd_get_score)[0] : 'Student ID: '.$student_id;
                        
//                         $rubric_name = $rubrics->where('rubric_id', $rubric_id)->first()->name ?? 'Rubric ID: '.$rubric_id;
                        
//                         $missing_assessments[] = $student_name . ' - ' . $rubric_name;
//                     }
//                 }
//             }

//             if (!empty($missing_assessments)) {
//               return redirect()->back()->with('error', 'You cannot submit without giving all the marks for the students.');
//             }

//             DB::beginTransaction();

//             $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
//                 ->where('tran_gc_marking_scheme_id', $msid)
//                 ->first();

//             $gc_header_id = $marking_scheme->gc_header_id ?? 0; 

//             DB::select('CALL rubric_indicator_value_to_real_value(?, ?, ?)', [
//                 $cid,
//                 $gc_header_id, 
//                 $msid 
//             ]);

//             DB::commit();

//             return redirect()->route('teacher.custom-marks.after_submit_fetch_data', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid])
//                 ->with('success', 'Assessment submitted successfully!');

//         } catch (\Exception $e) {
//             if (DB::transactionLevel() > 0) {
//                 DB::rollback();
//             }
//             return redirect()->back()->with('error', 'Failed to submit assessment. Please try again. Error: ' . $e->getMessage());
//         }
//     }
    
//     return redirect()->back();
// }

// public function after_submit_fetch_data(Request $request, $cid, $mshid, $msid)
// {
//     $teacherid = Auth::user()->id;
//       $course = Course::find($cid);
//       $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
//           ->where('tran_gc_marking_scheme_id', $msid)
//           ->first();
      
//       $rubrics = DB::table('adm_tran_rubric')
//           ->where('tran_gc_marking_scheme_id', $msid)
//           ->where('course_id', $cid)
//           ->where('is_active', 'y')
//           ->orderBy('orders', 'asc')
//           ->get();
      
//       $rubric_ids = $rubrics->pluck('rubric_id')->toArray();
      
//       $score_mappings = DB::table('adm_tran_gc_marking_scheme_custom_marks_score_mapping as mapping')
//           ->join('adm_tran_gc_marking_scheme_custom_marks_indicators as indicators', 
//                 'mapping.gc_marking_scheme_custom_marks_indicators_id', '=', 'indicators.gc_marking_scheme_custom_marks_indicators_id')
//           ->whereIn('mapping.rubric_id', $rubric_ids)
//           ->where('mapping.is_active', 'y')
//           ->where('indicators.is_active', 'y')
//           ->select(
//               'mapping.marking_scheme_custom_marks_score_mapping_id',
//               'mapping.rubric_id',
//               'mapping.gc_marking_scheme_custom_marks_indicators_id as indicator_id',
//               'mapping.points',
//               'indicators.name as indicator_name',
//               'indicators.description as indicator_description',
//               'indicators.orders'
//           )
//           ->orderBy('mapping.rubric_id')
//           ->orderBy('indicators.orders', 'asc')
//           ->get();
      
//       $rubric_indicators = [];
//       foreach ($score_mappings as $mapping) {
//           $rubric_indicators[$mapping->rubric_id][$mapping->indicator_id] = [
//               'mapping_id' => $mapping->marking_scheme_custom_marks_score_mapping_id,
//               'indicator_name' => $mapping->indicator_name,
//               'indicator_description' => $mapping->indicator_description,
//               'points' => $mapping->points
//           ];
//       }
      
//       $this->data['rubrics'] = $rubrics;
//       $this->data['rubric_indicators'] = $rubric_indicators;
//       $student_points_raw = DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator as indi')
//           ->join('adm_tran_gc_marking_scheme_custom_marks_score_mapping as mapping', 'indi.gc_marking_scheme_custom_marks_indicators_id', '=', 'mapping.gc_marking_scheme_custom_marks_indicators_id')
//           ->where('indi.is_active', 'y')
//           ->where('mapping.is_active', 'y')
//           ->select('indi.student_id', 'indi.rubric_id', 'mapping.points')
//           ->get();

//       $student_rubric_points = [];
//       foreach ($student_points_raw as $row) {
//           $student_rubric_points[$row->student_id][$row->rubric_id] = $row->points;
//       }
//       $this->data['student_rubric_points'] = $student_rubric_points;


  
//       $this->data['cid'] = $cid;
//       $this->data['mshid'] = $mshid;
//       $this->data['msid'] = $msid;
//       $this->data['marking_scheme'] = $marking_scheme;
    //   $final_scores = DB::table('adm_mst_ind_student_custom_marking_scheme_val')
    //     ->where('tran_gc_marking_scheme_id', $msid)
    //     ->where('course_id', $cid)
    //     ->where('is_active', 'y')
    //     ->pluck('get_score', 'student_id'); // returns [student_id => score]

    //  $this->data['final_scores'] = $final_scores;

//       $sections = SectionModel::courseSection($cid);
//       $selectedSectionId = $request->input('section_id', 0);
//       if (!$selectedSectionId && !empty($sections) && count($sections) > 0) {
//           $selectedSectionId = $sections[0]->section_id ?? 0;
//       }
//       $this->data['selectedSectionId'] = $selectedSectionId;
      
//       $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid .',0,'.$selectedSectionId.')');
//       $groupedData = array();
//       if (isset($grade_student_data) && !empty($grade_student_data)) {
//           $dataCollection = collect($grade_student_data);
//           $groupedData = $dataCollection->groupBy('user_id');
//       }
      
//       $this->data['gd_student_list'] = $groupedData;
//       $this->data['course_title'] = $course->title;
//       $this->data['custom_name'] = $marking_scheme->custom_name;
//       $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);
      
//     return view(view_teacher.'.custom_marks.submit_rubric_assessment', $this->data);
// }


    public function rubric_assessment_student(Request $request, $cid = null, $mshid = null, $msid = null)
    {
        if ($request->ajax()) {
            if ($request->isMethod('post')) {
                $rule = [
                    'student_id' => 'required|integer',
                    'rubric_id' => 'required|integer',
                    'gc_marking_scheme_custom_marks_indicators_id' => 'required|integer',
                ];

                $validator = Validator::make($request->all(), $rule);

                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->errors()]);
                } else {
                    DB::beginTransaction();
                    try {
                        $data = [
                            'student_id' => $request->student_id,
                            'rubric_id' => $request->rubric_id,
                            'gc_marking_scheme_custom_marks_indicators_id' => $request->gc_marking_scheme_custom_marks_indicators_id,
                            'client_id' => Auth::user()->client_id,
                            'erp_id' => Auth::user()->erp_id ?? null,
                            'is_active' => 'y',
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];

                        DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')->updateOrInsert(
                            [
                                'student_id' => $request->student_id,
                                'rubric_id' => $request->rubric_id,
                            ],
                            $data
                        );

                        DB::commit();

                        return response()->json([
                            'status' => 'true',
                            'message' => 'Score saved successfully!'
                        ]);
                    } catch (\Exception $e) {
                        DB::rollback();
                        return response()->json([
                            'status' => 'false',
                            'message' => 'Something went wrong. Please try again.'
                        ], 500);
                    }
                }
            }
        }

        $teacherid = Auth::user()->id;
        $course = Course::find($cid);
        $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $gc_course = DB::table('adm_gc_marking_scheme_course')
            ->where('gc_marking_scheme_header_id', $mshid)
            ->where('course_id', $cid)
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_course_id = $gc_course->gc_marking_scheme_course_id;


        $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_course_id', $gc_marking_scheme_course_id)
            ->where('is_active', 'y')
            ->first();

        if (!$custom_mark_record) {
            $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_course_id')
                ->where('is_active', 'y')
                ->first();
        }


        if (!$custom_mark_record) {
            return back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = DB::table('adm_tran_rubric')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();
        $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $score_mappings = DB::select("
            SELECT
                ms.tran_gc_marking_scheme_id,
                mscmsm.rubric_id,
                mscmsm.gc_marking_scheme_custom_marks_indicators_id,
                imscmi.`student_id`,
                msc.`course_id`,
                mscmsm.points,
                -- SUM(mscmsm.points) AS points,
                ms.`client_id`,
                ms.client_id AS `created_by`
            FROM
                    `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` AS imscmi
                JOIN adm_tran_gc_marking_scheme_custom_marks_score_mapping AS mscmsm
                ON
                    mscmsm.rubric_id = imscmi.rubric_id AND mscmsm.gc_marking_scheme_custom_marks_indicators_id = imscmi.gc_marking_scheme_custom_marks_indicators_id
                
            JOIN adm_tran_gc_marking_scheme_custom_marks_indicators AS mscmi
            ON
                mscmsm.gc_marking_scheme_custom_marks_indicators_id = mscmi.gc_marking_scheme_custom_marks_indicators_id
            JOIN adm_tran_rubric AS r
            ON
                r.rubric_id = mscmsm.rubric_id
            JOIN adm_tran_gc_marking_scheme_ind_total_custom_marks AS msitcm
            ON
                msitcm.gc_marking_scheme_ind_total_custom_marks_id = r.gc_marking_scheme_ind_total_custom_marks_id AND msitcm.gc_marking_scheme_ind_total_custom_marks_id = mscmi.gc_marking_scheme_ind_total_custom_marks_id
            JOIN adm_tran_gc_marking_scheme AS ms
            ON
                ms.tran_gc_marking_scheme_id = msitcm.tran_gc_marking_scheme_id AND ms.tran_gc_marking_scheme_id = $msid
            JOIN adm_mst_gc_marking_scheme_header AS msh
            ON
                msh.gc_marking_scheme_header_id = ms.gc_marking_scheme_header_id
            JOIN adm_gc_marking_scheme_course AS msc
            ON
                msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id AND msc.course_id = $cid AND msh.gc_marking_scheme_header_id = $mshid;
            
        ");
        $rubric_indicators = [];
        foreach ($score_mappings as $mapping) {
            $rubric_indicators[$mapping->student_id][$mapping->rubric_id] = $mapping;
        }

        $this->data['rubrics'] = $rubrics;
        $this->data['indicators'] = $indicators;
        $this->data['student_rubric_selections'] = $rubric_indicators;
        
        

        


        $this->data['cid'] = $cid;
        $this->data['mshid'] = $mshid;
        $this->data['msid'] = $msid;
        $this->data['marking_scheme'] = $marking_scheme;

        $sections = SectionModel::courseSection($cid);
        $selectedSectionId = $request->input('section_id', 0);
        if (!$selectedSectionId && !empty($sections)) {
            $selectedSectionId = $sections[0]->section_id ?? 0;
        }
        $this->data['selectedSectionId'] = $selectedSectionId;


      
        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
        $students = DB::table('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id');
              })
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $cid)
              ->where('cs.section_id',$selectedSectionId)
              ->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id'
                ])
              ->selectRaw("u.full_name AS student_name")
              ->get();
        


        $this->data['gd_student_list'] = $students;
        $this->data['course_title'] = $course->title;
        $this->data['custom_name'] = $marking_scheme->custom_name;
        $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

        return view(view_teacher.'.custom_marks.rubric_assessment_student', $this->data);
    }



    public function submit_rubric_assessment(Request $request, $cid, $mshid, $msid)
    {
        if ($request->isMethod('post')) {
            try {
                $formType = $request->input('form_type', 'submit');

                $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->whereNotNull('gc_marking_scheme_course_id')
                    ->where('is_active', 'y')
                    ->first();

                if (!$custom_mark_record) {
                    $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                        ->where('tran_gc_marking_scheme_id', $msid)
                        ->whereNull('gc_marking_scheme_course_id')
                        ->where('is_active', 'y')
                        ->first();
                }


                if (!$custom_mark_record) {
                    return redirect()->back()->with('error', 'Custom marking scheme not found.');
                }

                $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

                $rubrics = DB::table('adm_tran_rubric')
                    ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
                    ->where('is_active', 'y')
                    ->get();

                $rubric_ids = $rubrics->pluck('rubric_id')->toArray();

                $sections = SectionModel::courseSection($cid);
                $selectedSectionId = $request->input('section_id', 0);
                if (!$selectedSectionId && !empty($sections)) {
                    $selectedSectionId = $sections[0]->section_id ?? 0;
                }

                $grade_student_data = DB::select('call active_course_indi_grade_book_info(?,0,?)', [$cid, $selectedSectionId]);

                if (empty($grade_student_data)) {
                    return redirect()->back()->with('error', 'No students found for assessment. Please check if students are enrolled in the selected section.');
                }

                $student_ids = collect($grade_student_data)->pluck('user_id')->toArray();

                if ($formType === 'cancel') {
                    DB::beginTransaction();

                    DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
                        ->whereIn('student_id', $student_ids)
                        ->whereIn('rubric_id', $rubric_ids)
                        ->where('is_active', 'y')
                        ->delete();

                    DB::commit();
                    return redirect()->back()->with('success', 'All assessment scores have been cancelled.');
                }

                $missing_assessments = [];

                foreach ($student_ids as $student_id) {
                    foreach ($rubric_ids as $rubric_id) {
                        $assessment_exists = DB::table('adm_tran_gc_indi_marking_scheme_custom_marks_indicator')
                            ->where('student_id', $student_id)
                            ->where('rubric_id', $rubric_id)
                            ->where('is_active', 'y')
                            ->exists();

                        if (!$assessment_exists) {
                            $student_data = collect($grade_student_data)->where('user_id', $student_id)->first();
                            $student_name = $student_data ? explode(' | ', $student_data->igd_get_score)[0] : 'Student ID: '.$student_id;

                            $rubric_name = $rubrics->where('rubric_id', $rubric_id)->first()->name ?? 'Rubric ID: '.$rubric_id;

                            $missing_assessments[] = $student_name . ' - ' . $rubric_name;
                        }
                    }
                }

                if (!empty($missing_assessments)) {
                    return redirect()->back()->with('error', 'You cannot submit without giving all the marks for the students.');
                }

                DB::beginTransaction();

                $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
                    ->where('tran_gc_marking_scheme_id', $msid)
                    ->first();

                $gc_header_id = $marking_scheme->gc_marking_scheme_header_id ?? 0;


                DB::select('CALL rubric_indicator_value_to_real_value(?, ?, ?)', [
                    $cid,
                    $gc_header_id,
                    $msid
                ]);

                DB::commit();

                return redirect()->route('teacher.custom-marks.after_submit_fetch_data', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $msid])
                    ->with('success', 'Assessment submitted successfully!');
            } catch (\Exception $e) {
                if (DB::transactionLevel() > 0) {
                    DB::rollback();
                }
                return redirect()->back()->with('error', 'Failed to submit assessment. Please try again. Error: ' . $e->getMessage());
            }
        }

        return redirect()->back();
    }


    public function after_submit_fetch_data(Request $request, $cid, $mshid, $msid)
    {
         $teacherid = Auth::user()->id;
        $course = Course::find($cid);
        $marking_scheme = DB::table('adm_tran_gc_marking_scheme')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->first();

        $gc_course = DB::table('adm_gc_marking_scheme_course')
            ->where('gc_marking_scheme_header_id', $mshid)
            ->where('course_id', $cid)
            ->where('is_active', 'y')
            ->first();

        $gc_marking_scheme_course_id = $gc_course->gc_marking_scheme_course_id;


        $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
            ->where('tran_gc_marking_scheme_id', $msid)
            ->where('gc_marking_scheme_course_id', $gc_marking_scheme_course_id)
            ->where('is_active', 'y')
            ->first();

        if (!$custom_mark_record) {
            $custom_mark_record = DB::table('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                ->where('tran_gc_marking_scheme_id', $msid)
                ->whereNull('gc_marking_scheme_course_id')
                ->where('is_active', 'y')
                ->first();
        }


        if (!$custom_mark_record) {
            return back()->with('error', 'Custom marking scheme not found.');
        }

        $custom_marks_id = $custom_mark_record->gc_marking_scheme_ind_total_custom_marks_id;

        $rubrics = DB::table('adm_tran_rubric')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();
        $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
            ->where('gc_marking_scheme_ind_total_custom_marks_id', $custom_marks_id)
            ->where('is_active', 'y')
            ->orderBy('orders', 'asc')
            ->get();

        $score_mappings = DB::select("
            SELECT
                ms.tran_gc_marking_scheme_id,
                mscmsm.rubric_id,
                mscmsm.gc_marking_scheme_custom_marks_indicators_id,
                imscmi.`student_id`,
                msc.`course_id`,
                mscmsm.points,
                -- SUM(mscmsm.points) AS points,
                
                ms.`client_id`,
                ms.client_id AS `created_by`

            FROM
                    `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` AS imscmi
                JOIN adm_tran_gc_marking_scheme_custom_marks_score_mapping AS mscmsm
                ON
                    mscmsm.rubric_id = imscmi.rubric_id AND mscmsm.gc_marking_scheme_custom_marks_indicators_id = imscmi.gc_marking_scheme_custom_marks_indicators_id
                
            JOIN adm_tran_gc_marking_scheme_custom_marks_indicators AS mscmi
            ON
                mscmsm.gc_marking_scheme_custom_marks_indicators_id = mscmi.gc_marking_scheme_custom_marks_indicators_id
            JOIN adm_tran_rubric AS r
            ON
                r.rubric_id = mscmsm.rubric_id
            JOIN adm_tran_gc_marking_scheme_ind_total_custom_marks AS msitcm
            ON
                msitcm.gc_marking_scheme_ind_total_custom_marks_id = r.gc_marking_scheme_ind_total_custom_marks_id AND msitcm.gc_marking_scheme_ind_total_custom_marks_id = mscmi.gc_marking_scheme_ind_total_custom_marks_id
            JOIN adm_tran_gc_marking_scheme AS ms
            ON
                ms.tran_gc_marking_scheme_id = msitcm.tran_gc_marking_scheme_id AND ms.tran_gc_marking_scheme_id = $msid
            JOIN adm_mst_gc_marking_scheme_header AS msh
            ON
                msh.gc_marking_scheme_header_id = ms.gc_marking_scheme_header_id
            JOIN adm_gc_marking_scheme_course AS msc
            ON
                msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id AND msc.course_id = $cid AND msh.gc_marking_scheme_header_id = $mshid;
            
               ");
        $rubric_indicators = [];
        foreach ($score_mappings as $mapping) {
            $rubric_indicators[$mapping->student_id][$mapping->rubric_id] = $mapping;
        }

        $this->data['rubrics'] = $rubrics;
        $this->data['indicators'] = $indicators;
        $this->data['student_rubric_selections'] = $rubric_indicators;
        
        

        


        $this->data['cid'] = $cid;
        $this->data['mshid'] = $mshid;
        $this->data['msid'] = $msid;
        $this->data['marking_scheme'] = $marking_scheme;

        $sections = SectionModel::courseSection($cid);
        $selectedSectionId = $request->input('section_id', 0);
        if (!$selectedSectionId && !empty($sections)) {
            $selectedSectionId = $sections[0]->section_id ?? 0;
        }
        $this->data['selectedSectionId'] = $selectedSectionId;


      
        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
        $students = DB::table('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id');
              })
              ->leftJoin('adm_mst_ind_student_custom_marking_scheme_val as scmsv', function($join) use($msid) {
                $join->on('scmsv.student_id', 'cs.user_id')
                    ->on('scmsv.course_id','cs.course_id')
                    ->where('scmsv.tran_gc_marking_scheme_id', $msid);
              })
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $cid)
              ->where('cs.section_id',$selectedSectionId)
              ->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number', 'u.id', 'scmsv.get_score'
                ])
              ->selectRaw("u.full_name AS student_name")
              ->get();
        


        $this->data['gd_student_list'] = $students;
        $this->data['course_title'] = $course->title;
        $this->data['custom_name'] = $marking_scheme->custom_name;
        $this->data['sections'] = SectionModel::courseSection($cid, $teacherid);

        return view(view_teacher.'.custom_marks.submit_rubric_assessment', $this->data);
    }


    public function rubric_indicator_details(Request $request)
  {
      $tran_gc_marking_scheme_id = $request->tran_gc_marking_scheme_id;
      $course_title = $request->course_title;
      $custom_name = $request->custom_name;

      $rubrics = DB::table('adm_tran_rubric')
          ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->where('is_active', 'y')
          ->orderBy('orders')
          ->get();

      $indicators = DB::table('adm_tran_gc_marking_scheme_custom_marks_indicators')
          ->where('gc_marking_scheme_ind_total_custom_marks_id', function($query) use ($tran_gc_marking_scheme_id) {
              $query->select('gc_marking_scheme_ind_total_custom_marks_id')
                    ->from('adm_tran_rubric')
                    ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->limit(1);
          })
          ->where('is_active', 'y')
          ->orderBy('orders')
          ->get();

      // dd($rubrics);

      $returnHTML = view(view_teacher . '.custom_marks.rubric_assessment_side_modal', [
            'rubrics' => $rubrics,
            'indicators' => $indicators,
            'course_title' => $course_title,
            'custom_name' => $custom_name,
        ])->render();

      return response()->json(['success' => true, 'html' => $returnHTML]);
  }




}