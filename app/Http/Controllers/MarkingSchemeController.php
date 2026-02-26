<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use DB;
use DataTables;
use Route;
use Validator;
use Session;
use App\Course;
use App\CommonModel;
use App\RemarkSearchKeyModel;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingSchemeCourse;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\MarkingSchemeCourseMaster;
use App\MstCourse;
use App\CourseCategoryModel;
use App\CategoryCalenderActivityModel;
use App\ClientSettingsValueModel;
use App\RubricModel;
use App\Models\GcMarkingSchemeIndTotalCustomMarks;
use App\Models\GcMarkingSchemeCustomMarksIndicators;
use App\Models\GcMarkingSchemeCustomMarksScoreMapping;

class MarkingSchemeController extends Controller
{
  public function index(Request $request){
    $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme();
    $this->data['show_percentage'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('marking_scheme_value');
    //dd($this->data['marking_schemes']);
    return view(theme_admin.'.marking-scheme.index', $this->data);
  }

  public function create(Request $request, $id = null)
  {
    if ($request->isMethod('post')) {
      // dd($request->all());
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'cards' => 'required',
        'cards.*.type' => 'required',
        'cards.*.weightage' => 'required',
        'cards.*.examination_name_id' => 'required_if:cards.*.type,e',
        'cards.*.custom_name' => 'required_if:cards.*.type,c',
      ]);

      // Check if the name already exists for the current client
      $duplicate = MarkingSchemeHeader::where('client_id', Auth::user()->client_id);
      if($request->gc_marking_scheme_header_id){
        $duplicate = $duplicate->where('name', '=',trim($request->name))->where('gc_marking_scheme_header_id','!=', $request->gc_marking_scheme_header_id);
      } else {
        $duplicate = $duplicate->where('name', '=',trim($request->name));
      }
      
      $duplicate = $duplicate->exists();

      if ($duplicate) {
          $validator->after(function ($validator) {
              $validator->errors()->add('name', 'Name already exists.');
          });
      }

      // NEW: Check for duplicate examination_name_id within the same request
      $card_data = json_decode($request->cards);
      $exam_ids = [];
      $duplicate_exams = [];
      
      foreach ($card_data as $index => $card) {
          if (isset($card->type) && $card->type === 'e' && !empty($card->examination_name_id)) {
              if (in_array($card->examination_name_id, $exam_ids)) {
                  // Get examination name for better error message
                  $examName = ExaminationNameModel::where('examination_name_id', $card->examination_name_id)
                                  ->value('name');
                  $duplicate_exams[] = $examName;
              } else {
                  $exam_ids[] = $card->examination_name_id;
              }
          }
      }

      // Add validation error if duplicates found
      if (!empty($duplicate_exams)) {
          $validator->after(function ($validator) use ($duplicate_exams) {
              $examNames = implode(', ', array_unique($duplicate_exams));
              $validator->errors()->add('cards', "The following examination(s) are selected multiple times: <strong>" . $examNames . "</strong>. Each examination can only be selected once.");
          });
      }

      if ($validator->fails()) {
        if ($request->ajax()) {
          return response()->json(['errors' => $validator->errors()->all()]);
        } else {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }

      DB::beginTransaction();
      try {
          // Insert / Update marking scheme header
          if($request->gc_marking_scheme_header_id){
            $markingSchemeHeader = MarkingSchemeHeader::findOrFail($request->gc_marking_scheme_header_id);
            $markingSchemeHeader->update([
                'name' => trim($request->name),
                'course_category_id' => $request->course_category_id,
                'is_rcc_top_concept' => $request->input('is_rcc_top_concept') === 'y' ? 'y' : 'n',
                'updated_by' => Auth::user()->id,
            ]);
            ActivityLog::create_activity_log('update', 'Marking Scheme Header', $request->gc_marking_scheme_header_id);
          // Delete existing data //
          $deleteMC = MarkingScheme::where('gc_marking_scheme_header_id', $request->gc_marking_scheme_header_id)->delete();
          ActivityLog::create_activity_log('delete', 'Marking Scheme', '-100');
          } else {
            $markingschemeHeader = MarkingSchemeHeader::create([
              'name' => trim($request->name),
              'course_category_id' => $request->course_category_id,
              'is_rcc_top_concept' => $request->input('is_rcc_top_concept', 'n'),
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
            ]);
            // dd($markingschemeHeader);
            ActivityLog::create_activity_log('create', 'Marking Scheme Header', $markingschemeHeader->gc_marking_scheme_header_id);
          }
          

          $markingschemeDataSet = array(); 
          $is_weightage = true; 
          
          // Insert marking scheme details (cards)
          foreach ($card_data as $card) {
            if(empty($card->weightage) || isset($card->custom_name) && empty($card->custom_name)){
              $is_weightage = false;
            }

            $customName = null;
            $categoryActivityId = null;
            if ($card->type === 'c' && !empty($card->category_calender_activity_id)) {
              $customName = CategoryCalenderActivityModel::where('category_calender_activity_id', $card->category_calender_activity_id)
                                ->value('name');
              $categoryActivityId = $card->category_calender_activity_id;
            }

            $markingschemeDataSet[] = [
              'gc_marking_scheme_header_id' => isset($request->gc_marking_scheme_header_id) && $request->gc_marking_scheme_header_id != '' ? $request->gc_marking_scheme_header_id : $markingschemeHeader->gc_marking_scheme_header_id,
              'nevigate_type' => $card->type,
              'weightage' => $card->weightage,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
              'examination_name_id' => isset($card->type) && $card->type === 'e' ? $card->examination_name_id : null,
              'custom_name' => $customName,
              'category_calender_activity_id' => $categoryActivityId, 
            ];           
            
          }
          //dd($markingschemeDataSet);
          if(isset($markingschemeDataSet) && !empty($markingschemeDataSet) && $is_weightage == true){
            MarkingScheme::insert($markingschemeDataSet);
            ActivityLog::create_activity_log('create', 'Marking Scheme', '-100');
          } else {
            DB::rollback();            
            return response()->json(['errors' => "All the fields are mandatory!"]);
          }         

          DB::commit();
          //return redirect()->route('grading-certificate.marking-scheme')->with('success', 'Marking scheme created successfully.');
          if($request->gc_marking_scheme_header_id){
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.MarkingScheme')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
          }else{
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.MarkingScheme')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->name])]);
          }

      } catch (\Exception $e) {
          DB::rollback();
          return response()->json([
              'status' => false,
              'message' => 'An error occurred: ' . $e->getMessage(),
          ], 500);
      }
    }
    if($id != null){
      $this->data['id'] = $id;
      $this->data['markingSchemeHeader'] = MarkingSchemeHeader::findOrFail($id);
      $this->data['markingScheme'] = MarkingScheme::where('gc_marking_scheme_header_id', $id)->select('adm_tran_gc_marking_scheme.*')->selectRaw('SUM(adm_tran_gc_marking_scheme.weightage) OVER () as total_weightage')->get();
      //dd($this->data['markingScheme']);
    }
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    $this->data['course_category_list'] = CourseCategoryModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
    $this->data['show_percentage'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('marking_scheme_value');
    $this->data['show_top_concept'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('over_all_result_process_method', 'rcc')->exists();
    $this->data['internal_activity_list'] = CategoryCalenderActivityModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
    return view(theme_admin . '.marking-scheme.create', $this->data);
  }

  public function course_apply(Request $request, $mch_id, $type=null)
  {

      $assignedcoursescount = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mch_id)->count();
      $assignedMstcoursescount = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mch_id)->count();

      if($request->ajax()) {
        if($type == 'new')
        {
          $courses = new Course;

          $courses = $courses->join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                ->leftJoin('adm_gc_marking_scheme_mst_course as gmscm','gmscm.mst_course_id','courses.mst_courses_id')
                ->whereNull('gmscm.gc_marking_scheme_header_id')
                ->where('courses.client_id', '=' , Auth::User()->client_id)
                ->where('adm_trn_term.is_active','y')
                ->groupBy('courses.id');
            
            if($request->input('term_id'))
            {
              $courses = $courses->where('courses.term_id',$request->input('term_id'));
            }
            if($request->input('university_program_id'))
            {
              $courses = $courses->where('upc.university_program_id',$request->input('university_program_id'));
            }
            if($request->input('program_id'))
            {
              $courses = $courses->where('courses.program_id',$request->input('program_id'));
            }
            
            $courses = $courses->selectRaw('courses.id as id, courses.course_code as code, courses.title as name, up.name as university_program,p.name as semester');

            if(isset($request->search['value']) && !empty($request->search['value'])){
              $courses = $courses->get();
            }
            
            return DataTables::of($courses)
                  ->make(true);
         }
        else
        {
  
          $assignedcourses = new MarkingSchemeCourseMaster;
          

          $assignedcourses = $assignedcourses->join('courses','courses.mst_courses_id','adm_gc_marking_scheme_mst_course.mst_course_id')
                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                ->where('adm_gc_marking_scheme_mst_course.client_id', '=' , Auth::User()->client_id)
                ->where('adm_gc_marking_scheme_mst_course.gc_marking_scheme_header_id', '=' , $mch_id)
                ->groupBy('adm_gc_marking_scheme_mst_course.gc_marking_scheme_mst_course_id');
        
            
            $assignedcourses = $assignedcourses->selectRaw('adm_gc_marking_scheme_mst_course.gc_marking_scheme_mst_course_id as id, courses.course_code as code, courses.title as name, up.name as university_program, p.name as semester');

            if(isset($request->search['value']) && !empty($request->search['value'])){
              $assignedcourses = $assignedcourses->get();
            }
            return DataTables::of($assignedcourses)
                  ->make(true);
        }        
  
        return response()->json($records);
      }
      
      $this->data['mc_details'] = MarkingScheme::getMarschemeDetails($mch_id);
      

      //dd($this->data['marking_schemes']);

      $this->data['dt_ajax_url'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'assing']);
      $this->data['dt_ajax_url_new'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'new']);

      $this->data['dt_ajax_urlMstcourse'] = route('grading-certificate.marking-scheme.course_master_apply',[$mch_id,'assing']);
      $this->data['dt_ajax_url_mstCourse_new'] = route('grading-certificate.marking-scheme.course_master_apply',[$mch_id,'new']);


      $courseCount = MarkingSchemeCourseMaster::where('is_active', 'y')->count();

      $this->data['active'] = $courseCount ? 'assing' : 'new';

      $this->data['assignedcoursescount'] = $assignedcoursescount;
      $this->data['assignedMstcoursescount'] = $assignedMstcoursescount;
      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['mch_id'] = $mch_id;

      $markingSchemeName = MarkingSchemeHeader::where('gc_marking_scheme_header_id', $mch_id)
      ->value('name');
      $this->data['markingSchemeName'] = $markingSchemeName;
      $this->data['show_percentage'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('marking_scheme_value');

      return view(theme_admin . '.marking-scheme.apply_course', $this->data);
  }

  public function course_master_apply(Request $request, $mch_id, $type=null)
  {

      $assignedcoursescount = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mch_id)->count();

      if($request->ajax()) {
        if($type == 'new')
        {
          $courses = new MstCourse;
          
          $courses = $courses->leftJoin('adm_gc_marking_scheme_mst_course as gmsmc','gmsmc.mst_course_id','adm_mst_courses.mst_courses_id')
                    ->whereNull('gmsmc.gc_marking_scheme_header_id')
                    ->where('adm_mst_courses.client_id', '=' , Auth::User()->client_id)
                    ->groupBy('adm_mst_courses.mst_courses_id');
            
            
            
            $courses = $courses->selectRaw('adm_mst_courses.mst_courses_id as id, adm_mst_courses.course_code as code, adm_mst_courses.name');

            if(isset($request->search['value']) && !empty($request->search['value'])){
              $courses = $courses->get();
            }
            
            return DataTables::of($courses)
                  ->make(true);
         }
        else
        {
          
          $assignedcourses = new MarkingSchemeCourseMaster;
          
          $assignedcourses = $assignedcourses->join('adm_mst_courses as mc','mc.mst_courses_id','adm_gc_marking_scheme_mst_course.mst_course_id')
                            
                            ->where('adm_gc_marking_scheme_mst_course.client_id', '=' , Auth::User()->client_id)
                            ->where('adm_gc_marking_scheme_mst_course.gc_marking_scheme_header_id', '=' , $mch_id)
                            ->groupBy('adm_gc_marking_scheme_mst_course.gc_marking_scheme_mst_course_id');
            
            $assignedcourses = $assignedcourses->selectRaw('adm_gc_marking_scheme_mst_course.gc_marking_scheme_mst_course_id as id, mc.course_code as code, mc.name');

            if(isset($request->search['value']) && !empty($request->search['value'])){
              $assignedcourses = $assignedcourses->get();
            }
            return DataTables::of($assignedcourses)
                  ->make(true);
        }        
  
        return response()->json($records);
      }
      
      
  }

  public function view(Request $request, $mch_id, $type=null)
  {

      if(!permissionCheck(['marking_scheme_view','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $assignedcoursescount = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mch_id)->count();

    
      $this->data['mc_details'] = MarkingScheme::getMarschemeDetails($mch_id);
      
      if (!empty($this->data['mc_details']['custom'])) {
          foreach ($this->data['mc_details']['custom'] as $index => $val) {
              $exists = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $val['tran_gc_marking_scheme_id'])
                  ->exists();

              $this->data['mc_details']['custom'][$index]['is_custom_marks_exist'] = $exists;
          }
      }


      //dd($this->data['marking_schemes']);

      $this->data['dt_ajax_url'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'assing']);
      $this->data['dt_ajax_url_new'] = route('grading-certificate.marking-scheme.course_apply',[$mch_id,'new']);

      $courseCount = MarkingSchemeCourseMaster::where('is_active', 'y') 
        ->count();

      $this->data['active'] = $courseCount ? 'assing' : 'new';
      $this->data['assignedcoursescount'] = $assignedcoursescount;
      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['mch_id'] = $mch_id;

      $markingSchemeName = MarkingSchemeHeader::where('gc_marking_scheme_header_id', $mch_id)
      ->value('name');
      $this->data['markingSchemeName'] = $markingSchemeName;
      $this->data['show_percentage'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('marking_scheme_value');
      $this->data['dt_ajax_urlMstcourse'] = route('grading-certificate.marking-scheme.course_master_apply',[$mch_id,'assing']);
      $this->data['dt_ajax_url_mstCourse_new'] = route('grading-certificate.marking-scheme.course_master_apply',[$mch_id,'new']);


      return view(theme_admin . '.marking-scheme.view', $this->data);
  }

  public function create_rubric(Request $request, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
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
        $totalMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
            ->whereNull('gc_marking_scheme_mst_course_id')
            ->first();

        if ($totalMarks) {
            $totalMarksId = $totalMarks->gc_marking_scheme_ind_total_custom_marks_id;
            GcMarkingSchemeIndTotalCustomMarks::where('gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId)
                ->update([
                    'points' => $request->total_marks,
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->id
                ]);
        } else {
           
            $totalMarks = GcMarkingSchemeIndTotalCustomMarks::create([
                'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
                'gc_marking_scheme_mst_course_id' => null,
                'points' => $request->total_marks,
                'client_id' => Auth::user()->client_id,
                'created_by' => Auth::user()->id,
                'created_at' => now()
            ]);
            $totalMarksId = $totalMarks->gc_marking_scheme_ind_total_custom_marks_id;

            
        }
        $submittedRubricIds = array_filter($request->rubric_id ?? []);
        RubricModel::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
          ->where('gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId)
          ->when(!empty($submittedRubricIds), function ($query) use ($submittedRubricIds) {
              $query->whereNotIn('rubric_id', $submittedRubricIds);
          })
          ->delete();



        foreach ($request->criterion_name as $key => $name) {
          $rubricId = $request->rubric_id[$key] ?? null;

          if ($rubricId) {
              // Update existing rubric
              RubricModel::where('rubric_id', $rubricId)
                  ->update([
                      'name' => $name,
                      'points' => $request->criterion_point[$key],
                      'description' => $request->criterion_description[$key],
                      'orders' => $key + 1,
                      'updated_at' => now(),
                      'updated_by' => Auth::user()->id
                  ]);
          } else {
              RubricModel::create([
                  'tran_gc_marking_scheme_id'                  => $request->tran_gc_marking_scheme_id,
                  'gc_marking_scheme_ind_total_custom_marks_id'=> $totalMarksId,
                  'name'                                       => $name,
                  'points'                                     => $request->criterion_point[$key],
                  'description'                                => $request->criterion_description[$key],
                  'orders'                                     => $key + 1,
                  'client_id'                                  => Auth::user()->client_id,
                  'created_by'                                 => Auth::user()->id,
                  'created_at'                                 => now(),
              ]);


              
          }
      }


        return response()->json([
            'success' => true,
            'message' => 'Evaluation Criteria saved successfully',
            'redirect_url' => route('marking_scheme.performance_indicators', $request->tran_gc_marking_scheme_id)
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
      if(!permissionCheck(['marking_scheme_rubrics_create_or_edit','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      // $this->data['id'] = $id;
      // $cor = Course::find($id);
      // $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'create_rubric.js';
      $this->data['active_tab'] = 1;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;

      $marking_scheme_header_id = $markingScheme->gc_marking_scheme_header_id;
      $this->data['marking_scheme_header_id'] = $marking_scheme_header_id;
      $existingTotalMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->whereNull('gc_marking_scheme_mst_course_id')
          ->first();

      $existingRubrics = collect();
      if ($existingTotalMarks) {
          $existingRubrics = RubricModel::where('gc_marking_scheme_ind_total_custom_marks_id', $existingTotalMarks->gc_marking_scheme_ind_total_custom_marks_id)
              ->orderBy('orders')
              ->get();
              
      }
      

      $is_complete = $existingTotalMarks->is_complete ?? 'n';
      $this->data['is_complete'] = $is_complete;



      $this->data['existing_total_marks'] = $existingTotalMarks;
      $this->data['existing_rubrics'] = $existingRubrics;

      // Check if next step has data
      $hasPerformanceIndicators = GcMarkingSchemeCustomMarksIndicators::whereExists(function($query) use ($tran_gc_marking_scheme_id) {
              $query->select(DB::raw(1))
                    ->from('adm_tran_gc_marking_scheme_ind_total_custom_marks')
                    ->where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
                    ->whereColumn('adm_tran_gc_marking_scheme_custom_marks_indicators.gc_marking_scheme_ind_total_custom_marks_id', 
                                'adm_tran_gc_marking_scheme_ind_total_custom_marks.gc_marking_scheme_ind_total_custom_marks_id');
          })->exists();

      $this->data['can_proceed'] = $hasPerformanceIndicators;

      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin . '.marking-scheme.create_rubric', $this->data);
    }
  }
  public function rubric_performance_indicators(Request $request, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        'tran_gc_marking_scheme_id' => 'required',
        'indicator_title' => 'required|array',
        'indicator_description' => 'required|array',
        'indicator_id' => 'array'
      ]);

      try {   
        $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $request->tran_gc_marking_scheme_id)
            ->whereNull('gc_marking_scheme_mst_course_id')
            ->first();

        if (!$totalCustomMarks) {
            throw new \Exception("Custom marks record not found.");
        }

        $totalMarksId = $totalCustomMarks->gc_marking_scheme_ind_total_custom_marks_id;
        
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
                        'updated_at' => now(),
                        'updated_by' => Auth::user()->id
                    ]);
            } else {

                GcMarkingSchemeCustomMarksIndicators::create([
                    'orders'                                     => $key + 1,
                    'gc_marking_scheme_ind_total_custom_marks_id'=> $totalMarksId,
                    'name'                                       => $title,
                    'description'                                => $description,
                    'client_id'                                  => Auth::user()->client_id,
                    'created_by'                                 => Auth::user()->id,
                    'created_at'                                 => now(),
                ]);

            }
        }

        $submittedIds = $request->indicator_id ?? [];


        $indicatorsToDelete = GcMarkingSchemeCustomMarksIndicators::where('gc_marking_scheme_ind_total_custom_marks_id', $totalMarksId);

        if (!empty($submittedIds)) {
            $indicatorsToDelete->whereNotIn('gc_marking_scheme_custom_marks_indicators_id', $submittedIds);
        }

        $indicators = $indicatorsToDelete->get();

        foreach ($indicators as $indicator) {
            GcMarkingSchemeCustomMarksScoreMapping::where('gc_marking_scheme_custom_marks_indicators_id', $indicator->gc_marking_scheme_custom_marks_indicators_id)
                ->delete();
        }

        GcMarkingSchemeCustomMarksIndicators::whereIn('gc_marking_scheme_custom_marks_indicators_id', $indicators->pluck('gc_marking_scheme_custom_marks_indicators_id'))
            ->delete();


        return response()->json([
          'success' => true,
          'message' => 'Performance Indicators saved successfully',
          'redirect_url' => route('marking_scheme.score_mapping', $request->tran_gc_marking_scheme_id)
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
      // $this->data['id'] = $id;
      // $cor = Course::find($id);
      // $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      // $this->data['custom_js'] = 'create_rubric.js';
      $this->data['active_tab'] = 2;
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;

      $marking_scheme_header_id = $markingScheme->gc_marking_scheme_header_id;
      $this->data['marking_scheme_header_id'] = $marking_scheme_header_id;
     $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
      ->whereNull('gc_marking_scheme_mst_course_id')
      ->first();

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

      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.marking-scheme.rubric_performance_indicators', $this->data);
    }
  }

  public function rubric_score_mapping(Request $request, $tran_gc_marking_scheme_id=null)
  {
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
                              'rubric_id' => $rubricId,
                              'gc_marking_scheme_custom_marks_indicators_id' => $indicatorId,
                              'points' => $points,
                              'client_id' => Auth::user()->client_id,
                              'created_by' => Auth::user()->id,
                              'created_at' => now(),
                          ]);

                      }
                  }
              }
          }

            return response()->json([
                'success' => true,
                'message' => 'Score mapping saved successfully',
                'redirect_url' => route('marking_scheme.review_save', $tran_gc_marking_scheme_id)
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
      // $this->data['id'] = $id;
      // $cor = Course::find($id);
      // $this->data['row'] = $cor;
      $this->data = []; 
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $this->data['tran_gc_marking_scheme_id'])->first();
      $this->data['marking_scheme'] = $markingScheme;
   
      $marking_scheme_header_id = $markingScheme->gc_marking_scheme_header_id;
      $this->data['marking_scheme_header_id'] = $marking_scheme_header_id;
      $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
        ->whereNull('gc_marking_scheme_mst_course_id')
        ->first();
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
          // dd($scoreMappings);
      }

      $this->data['existing_score_mapping'] = $mapping_result;


      $canProceed = $totalCustomMarks && $totalCustomMarks->is_complete === 'y';
      $this->data['can_proceed'] = $canProceed;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'create_rubric.js';
      $this->data['active_tab'] = 3;
      
      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.marking-scheme.rubric_score_mapping', $this->data);
    }
  }

  public function rubric_review_save(Request $request, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        // 'course_id' => 'required',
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
                'redirect_url' => route('grading-certificate.marking-scheme') 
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
      // $this->data['id'] = $id;
      // $cor = Course::find($id);
      // $this->data['row'] = $cor;
      $this->data = [];
        $this->data['title'] = __('adminstaticword.Settings');
        $this->data['custom_js'] = 'create_rubric.js';
        $this->data['active_tab'] = 4;
        $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;

        $markingScheme = MarkingScheme::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
            ->first();
        $this->data['marking_scheme'] = $markingScheme;

        
        $marking_scheme_header_id = $markingScheme->gc_marking_scheme_header_id;
        $this->data['marking_scheme_header_id'] = $marking_scheme_header_id;

        $totalCustomMarks = GcMarkingSchemeIndTotalCustomMarks::where('tran_gc_marking_scheme_id', $tran_gc_marking_scheme_id)
          ->whereNull('gc_marking_scheme_mst_course_id')
          ->first();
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


      // $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(theme_admin.'.marking-scheme.rubric_review_save', $this->data);
    }
  }
    public function addIndicatorRow()
  {
    return response()->view(theme_admin.'.marking-scheme.add_indicator_row');
  }
   public function addPerformanceRow()
  {
    return response()->view(theme_admin.'.marking-scheme.add_criteria_row');
  }

  public function remove_course(Request $request, $mch_id)
  {
    $courses = MarkingSchemeCourseMaster::where('gc_marking_scheme_header_id', $mch_id)
       ->get();
      $formHtml = view(theme_admin.'.marking-scheme.remove-form',
        [
          'mch_id' => $mch_id,
          'courses' => $courses,
          'action' => route('grading-certificate.marking-scheme.course_delete', $mch_id)
        ]
      )->render();

      return response()->json(['html' => $formHtml]);
      // return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.course_remove')]);
  }

  public function delete_scheme(Request $request)
  {
     if($request->ajax()) {
        DB::beginTransaction();
        try {
          $header_id = $request->header_id;
          
          $msdetails = MarkingSchemeHeader::where('gc_marking_scheme_header_id', $header_id)->first('name');

          $result =  DB::statement("
            DELETE adm_mst, adm_tran 
            FROM adm_mst_gc_marking_scheme_header AS adm_mst
            LEFT JOIN adm_tran_gc_marking_scheme AS adm_tran 
            ON adm_tran.gc_marking_scheme_header_id = adm_mst.gc_marking_scheme_header_id
            WHERE adm_mst.gc_marking_scheme_header_id = ?", [$header_id]
          );
          ActivityLog::create_activity_log('delete', 'Marking Scheme Header', $header_id);
          ActivityLog::create_activity_log('delete', 'Marking Scheme', '-100');
          
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'Marking Scheme']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$msdetails->name])]);
        }   
        catch(Exception $e) {   
          DB::rollback(); 
          return back();
        }
      }
  }

  public function assign_course(Request $request,$mch_id)
  {
    $this->data['mch'] = MarkingSchemeHeader::where('gc_marking_scheme_header_id',$mch_id)->first();
    if($request->isMethod('post')) {
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'gc_marking_scheme_header_id' => 'required',
        'course_id' => 'required|array|min:1',
      ]);

      $courseIds = $request->course_id ?? [];

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json(['error' => $validator->errors()->all()]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        $course_id_array = $request->input('course_id');
        foreach ($course_id_array as $key => $value) {
          $courseSubject[]=[
            'gc_marking_scheme_header_id'=>$request->input('gc_marking_scheme_header_id'),
            'mst_course_id' => $value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
        }
        $MarkingSchemeCourseId = MarkingSchemeCourseMaster::insert($courseSubject);
        if($MarkingSchemeCourseId)
        {
          ActivityLog::create_activity_log('update', 'Marking Scheme Course', '-100');
          DB::commit();
          if($request->ajax()) {
            return true;
          }
          else {
            $text_course = count($course_id_array)>1 ? __('adminstaticword.Courses') : __('adminstaticword.Course');
            Session::flash('success',trans('flash.Assigned',['module'=>'Course']));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>count($course_id_array).' '.$text_course]));
            return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id]));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id]));
        }
      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
      }
    }
    else
    {
			return redirect()
			->back();
    }
  }

  public function assign_course_master(Request $request,$mch_id)
  {
    $this->data['mch'] = MarkingSchemeHeader::where('gc_marking_scheme_header_id',$mch_id)->first();
    if($request->isMethod('post')) {
     // dd($request->all());
      $validator = Validator::make($request->all(), [
        'gc_marking_scheme_header_id' => 'required',
        'mst_courses_id' => 'required|array|min:1',
      ]);

      $courseIds = $request->mst_courses_id ?? [];

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json(['error' => $validator->errors()->all()]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {
        $course_id_array = $request->input('mst_courses_id');
        foreach ($course_id_array as $key => $value) {
          $courseSubject[]=[
            'gc_marking_scheme_header_id'=>$request->input('gc_marking_scheme_header_id'),
            'mst_course_id'=>$value,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
        }
        $MarkingSchemeCourseId = MarkingSchemeCourseMaster::insert($courseSubject);
        if($MarkingSchemeCourseId)
        {
          ActivityLog::create_activity_log('update', 'Marking Scheme Course Master', '-100');
          DB::commit();
          if($request->ajax()) {
            return true;
          }
          else {
            $text_course = count($course_id_array)>1 ? __('adminstaticword.Courses') : __('adminstaticword.Course');
            Session::flash('success',trans('flash.Assigned',['module'=>'Course']));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>count($course_id_array).' '.$text_course]));
            return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id]));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('grading-certificate.marking-scheme.course_apply',[$mch_id]));
        }
      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
      }
    }
    else
    {
			return redirect()
			->back();
    }
  }


public function delete_courses(Request $request, $mch_id)
{
  
    // Validate the incoming request
    $validator = Validator::make($request->all(), [
        'gc_marking_scheme_mst_course_id' => 'required|array|min:1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    DB::beginTransaction();
    try {

        $coursesToDelete = MarkingSchemeCourseMaster::whereIn('gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id) 
                          ->get();

        if ($coursesToDelete->isEmpty()) {
            Session::flash('error', 'No matching courses found to delete.');
            return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
        }
        // Perform the deletion
        //$deleted = MarkingSchemeCourse::whereIn('gc_marking_scheme_course_id', $request->gc_marking_scheme_course_id)->delete();

        $deleted = MarkingSchemeCourseMaster::from('adm_gc_marking_scheme_mst_course AS g')
          ->leftJoin('courses AS c', 'c.mst_courses_id', '=', 'g.mst_course_id')
          ->leftJoin('adm_tran_course_student_grade AS a', function($join) {
              $join->on('a.gc_marking_scheme_header_id', '=', 'g.gc_marking_scheme_header_id')
                  ->on('c.mst_courses_id', '=', 'a.mst_course_id');
          })
          ->leftJoin('adm_tran_ind_grade_book AS b', 'b.course_id', '=', 'c.id')
          ->whereIn('g.gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id) 
          ->whereNull('a.mst_course_id')
          ->whereNull('b.course_id')
          ->delete();


        if ($deleted) {
          ActivityLog::create_activity_log('delete', 'Marking Scheme Course', '-100'); // Said by satyajit array replace with (-100)
            DB::commit();
            Session::flash('success', 'Selected courses deleted successfully.');
            return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
        } else {
            DB::rollBack();
            Session::flash('error', 'Failed to delete selected courses.');
            return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
        }
    } catch (\Throwable $e) {
     // dd($e);
        DB::rollBack();
        Session::flash('error', 'An error occurred: ' . $e->getMessage());
        return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
      }
}

// public function mst_course_delete(Request $request, $mch_id)
// {
//     // Validate the incoming request
//     $validator = Validator::make($request->all(), [
//         'gc_marking_scheme_mst_course_id' => 'required|array|min:1',
//     ]);

//     if ($validator->fails()) {
//         return redirect()->back()->withErrors($validator)->withInput();
//     }

//     DB::beginTransaction();
//     try {

//         $coursesToDelete = MarkingSchemeCourseMaster::whereIn('gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id) 
//                           ->get();

//         if ($coursesToDelete->isEmpty()) {
//             Session::flash('error', 'No matching courses found to delete.');
//             return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
//         }
//         // Perform the deletion
//         $deleted = MarkingSchemeCourseMaster::whereIn('gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id) // Handle multiple values
//           ->delete();

//         if ($deleted) {
//           ActivityLog::create_activity_log('delete', 'Marking Scheme Master Course', '-100'); // Said by satyajit array replace with (-100)
//             DB::commit();
//             Session::flash('success', 'Selected courses deleted successfully.');
//             return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
//         } else {
//             DB::rollBack();
//             Session::flash('error', 'Failed to delete selected courses.');
//             return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
//         }
//     } catch (\Throwable $e) {
//      // dd($e);
//         DB::rollBack();
//         Session::flash('error', 'An error occurred: ' . $e->getMessage());
//         return redirect(Route('grading-certificate.marking-scheme.course_apply', [$mch_id]));
//       }
// }

  public function mst_course_delete(Request $request, $mch_id)
  {
    $validator = Validator::make($request->all(), [
      'gc_marking_scheme_mst_course_id' => 'required|array|min:1',
    ]);

    if ($validator->fails()) {
      return back()->withErrors($validator)->withInput();
    }

    DB::beginTransaction();
    try {
      $errors = [];

      $mstCourseIds = DB::table('adm_gc_marking_scheme_mst_course')->whereIn('gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id)->where('client_id', Auth::user()->client_id)->pluck('mst_course_id')->toArray();
      $hasCustomMarkingData = DB::table('adm_mst_ind_student_custom_marking_scheme_val')->whereIn('mst_courses_id', $mstCourseIds)->where('client_id', Auth::user()->client_id)->exists();

      if ($hasCustomMarkingData) {
        $errors[] = 'You can not delete courses because student custom marks data already exists for this course.';
      }

      $hasPresentStudent = DB::table('adm_gc_marking_scheme_mst_course as mc')
        ->join('adm_mst_gc_marking_scheme_header as mh', 'mh.gc_marking_scheme_header_id', '=', 'mc.gc_marking_scheme_header_id')
        ->join('adm_tran_gc_marking_scheme as gms', 'gms.gc_marking_scheme_header_id', '=', 'mh.gc_marking_scheme_header_id')
        ->join('adm_tran_examination as e', 'e.examination_name_id', '=', 'gms.examination_name_id')
        ->join('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
        ->whereIn('mc.gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id)
        ->where('mc.client_id', Auth::user()->client_id)
        ->where('aes.attendence_status', 'p')
        ->exists();

      if ($hasPresentStudent) {
        $errors[] = 'One or more students already attended this marking scheme based exam.';
      }

      if (!empty($errors)) {
        DB::rollBack();
        Session::flash('error', implode(' ', $errors));
        return redirect()->route('grading-certificate.marking-scheme.course_apply', [$mch_id]);
      }

      MarkingSchemeCourseMaster::whereIn('gc_marking_scheme_mst_course_id', $request->gc_marking_scheme_mst_course_id)->delete();

      ActivityLog::create_activity_log('delete', 'Marking Scheme Master Course', '-100');

      DB::commit();
      Session::flash('success', 'Selected courses deleted successfully.');
      return redirect()->route('grading-certificate.marking-scheme.course_apply', [$mch_id]);

    } catch (\Throwable $e) {
        DB::rollBack();
        Session::flash('error', $e->getMessage());
        return back();
    }
  }

  public function schemeDetailsInfo(Request $request, $msc_id= null){
    try {
      $nevigate_type = $request->nevigate_type;
      $this->data['singleMscDetails'] = MarkingScheme::singleMscDetails($msc_id,$nevigate_type);
      $this->data['show_percentage'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('marking_scheme_value');
      //dd($this->data['singleMscDetails']);
      $returnHTML = view(theme_admin.'.marking-scheme.msc_side_modal', $this->data)->render();
      return response()->json(array('success' => true, 'html'=>$returnHTML) );
    } catch (\Throwable $e) {    
      return response()->json(['errors' => "Some error occurred!"]);
    }
  }
}