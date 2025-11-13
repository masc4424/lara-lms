<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Session;
use Redirect;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\Course;
use App\common\Utils;
use DateTime;
use DataTables;
use App\ExaminationModel;
use App\ExaminationConfigurationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\AssignExamTeacherModel;
use App\AssignExamTeacherStudentModel;
use App\ExaminationQuestionModel;
use App\ExaminationResultDetailsModel;
use App\LibraryModel;
use App\ExaminationNameModel;
use App\SectionModel;
use App\CourseContentModel;
use App\Models\ActivityLog;
use App\QuestionDifficultyModel;
use App\QuestionTypeModel;
use App\Terms;
use App\QuestionModel;
use App\QuestionOptionModel;
use App\Models\LessonPlanCourse;
use App\Models\LessonPlan;
use App\Models\LessonPlanUnits;
use App\Models\LessonPlanBloomsTaxonomy;
use App\Models\LessonPlanCos;
use App\Models\LessonPlanCourseSession;
use App\MstCourse;
use App\CoModel;
use Illuminate\Support\Facades\Log;
use App\Models\ExamLessonPlan;
use App\Models\RoutineLessonPlanSession;
use App\ClientSettingsValueModel;
use App\Models\BloomsTaxonomyLevel;
use App\Models\TeacherLessonPlanCourse;
use App\Models\TeacherLessonPlanCourseSession;
use App\CommonModel;
use App\AcademicStructModel;
use App\UniversityProgramModel;
class LessonPlanController extends Controller
{
  public function index(Request $request)
  {
    if(!permissionCheck(['lesson_plan_list','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['courses'] = TeacherLessonPlanCourse::from('adm_tran_teacher_lesson_plan_course as lp')
        ->join('adm_mst_courses as mc', 'lp.mst_courses_id', '=', 'mc.mst_courses_id')
        ->leftJoin('adm_tran_teacher_lesson_plan_course_session as ls', 'lp.teacher_lesson_plan_course_id', '=', 'ls.teacher_lesson_plan_course_id')
        ->where('lp.client_id', Auth::user()->client_id)
        ->where('lp.user_id', Auth::user()->id)
        ->select(
            'lp.teacher_lesson_plan_course_id',
            'mc.mst_courses_id',
            'mc.course_name',
            'mc.course_code',
            DB::raw('COUNT(DISTINCT ls.lesson_plan_id) as lesson_plan_count'),
            DB::raw('COUNT(ls.teacher_lesson_plan_course_id) as session_count')
        )
        ->groupBy('mc.mst_courses_id', 'mc.course_name', 'mc.course_code', 'lp.teacher_lesson_plan_course_id')
        ->get();

    $this->data['lesson_plan'] = LessonPlanCourse::where(['client_id' => Auth::User()->client_id,'user_id' => Auth::User()->id])->count();
    return view(view_teacher.'.lesson_plan.index', $this->data);       
  }
  
  public function course_select(Request $request)
  {
    if ($request->isMethod('post')) {
      $request->validate([
        'mst_courses_id' => 'required',
      ]);
      
      $existingPlan = LessonPlanCourse::where('user_id', Auth::id())->where('mst_courses_id', $request->mst_courses_id)->first();
      
      if ($existingPlan) {
        return redirect()->back()->withInput()->with('error', 'Lesson plan for this course has already been created.');
      }
      
      $lessonPlanCourse = lessonPlanCourse::create([
        'user_id' => Auth::id(),
        'mst_courses_id' => $request->mst_courses_id,
        'client_id' => Auth::user()->client_id,
        'created_by' => Auth::id(),
      ]);
      
      return redirect()->route('teacher.lesson_plan.lesson_plan_index', ['tlpc_id' => $lessonPlanCourse->teacher_lesson_plan_course_id]);
    }
    if(!permissionCheck(['lesson_plan_choose_course','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);  

    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    $this->data['course_list'] = MstCourse::teacherSpacificCoursemaste();
    return view(view_teacher.'.lesson_plan.course_selection', $this->data);
  }

  public function lesson_plan_index(Request $request, $tlpc_id)
  {
    if(!permissionCheck(['lesson_plan_view_plan','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    $this->data['back_url'] = url()->previous();
    $lessonPlanCourse = TeacherLessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)
        ->where('user_id', Auth::id())
        ->where('client_id', Auth::user()->client_id)
        ->first();

    if (!$lessonPlanCourse) {
        return redirect()->back()->with('error', 'Lesson plan course not found.');
    }

    // Then, get the course details from mst_courses
    $this->data['course'] = MstCourse::where('mst_courses_id', $lessonPlanCourse->mst_courses_id)->first();

    // $this->data['course'] = MstCourse::where('mst_courses_id', $mst_courses_id)->first();

    $this->data['lesson_plans'] = TeacherLessonPlanCourse::from('adm_tran_teacher_lesson_plan_course as tlc')
      ->join('adm_tran_teacher_lesson_plan_course_session as cs', 'tlc.teacher_lesson_plan_course_id', '=', 'cs.teacher_lesson_plan_course_id')
      ->join('adm_tran_lesson_plan as lp', 'cs.lesson_plan_id', '=', 'lp.lesson_plan_id')
      ->leftJoin('adm_tran_lesson_plan_units as lu', 'lp.lesson_plan_id', '=', 'lu.lesson_plan_id')
      ->leftJoin('adm_tran_lesson_plan_cos as cos', 'lp.lesson_plan_id', '=', 'cos.lesson_plan_id')
      ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as bl', 'lp.lesson_plan_id', '=', 'bl.lesson_plan_id')
      ->where('lp.client_id', Auth::user()->client_id)
      ->where('tlc.teacher_lesson_plan_course_id', $tlpc_id)
      ->where('tlc.user_id', Auth::user()->id)
      ->select(
          'lp.lesson_plan_id',
          'cs.teacher_lesson_plan_course_session_id',
          'lp.module_title',
          DB::raw('COUNT(DISTINCT lu.lesson_plan_units_id) as unit_count'),
          DB::raw('COUNT(DISTINCT cos.lesson_plan_cos_id) as cos_count'),
          DB::raw('COUNT(DISTINCT bl.lesson_plan_blooms_taxonomy_id) as blooms_count')
      )
      ->groupBy('lp.lesson_plan_id', 'lp.module_title')
      ->get();
      
    // $this->data['mst_courses_id'] = $mst_courses_id;
    $this->data['tlpc_id'] = $tlpc_id;


    // dd($this->data['lessonPlanCourse']);

    $this->data['lesson_plan_count'] = $this->data['lesson_plans']->count();

    return view(view_teacher . '.lesson_plan.lesson_plan_index', $this->data);
  }

  public function create_lesson_plan(Request $request, $tlpc_id)
  {
    $this->data['back_url'] = url()->previous();
    $this->data['is_blooms_required'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
      ->value('is_blooms_required');
    if ($request->isMethod('post')) {
      $request->validate([
        'module_title' => 'required',
        'learning_outcome' => 'required',
        'unit_title.*' => 'required',
        'unit_learning_outcome.*' => 'required',
      ]);
          
      try {
        $lessonPlan = [
          'module_title' => $request->input('module_title'),
          'learning_outcome' => $request->input('learning_outcome'),
          'resource' => $request->input('resource'),
          'client_id' => Auth::User()->client_id,
          'created_by' => Auth::User()->id
        ];

        $lessonPlanId = LessonPlan::insertGetId($lessonPlan);

        $unitTitles = $request->input('unit_title', []);
        $unitLearningOutcomes = $request->input('unit_learning_outcome', []);
        $unitBloomsTaxonomyLevels = $request->input('unit_blooms_taxonomy_level_id', []);

        // bloom taxonomy for each module
        if ($request->has('blooms_taxonomy_level_id') && is_array($request->input('blooms_taxonomy_level_id'))) {
          foreach ($request->input('blooms_taxonomy_level_id') as $bloomsId) {
            $lessonPlanBloomsTaxonomy = [
              'lesson_plan_id' => $lessonPlanId,
              'blooms_taxonomy_level_id' => $bloomsId,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            ];
            
            LessonPlanBloomsTaxonomy::insert($lessonPlanBloomsTaxonomy);
          }
        }

        if ($request->has('co_id') && is_array($request->input('co_id'))) {
          foreach ($request->input('co_id') as $coId) {
            $lessonPlanCO = [
              'lesson_plan_id' => $lessonPlanId,
              'co_id' => $coId,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            ];

            LessonPlanCos::insert($lessonPlanCO);
          }
        }

        foreach ($unitTitles as $index => $unitTitle) {
          // unit
          $lessonPlanUnit = [
            'lesson_plan_id' => $lessonPlanId,
            'unit_title' => $unitTitle,
            'learning_outcome' => isset($unitLearningOutcomes[$index]) ? $unitLearningOutcomes[$index] : '',
            'description' => isset($request->description[$index]) ? $request->description[$index] : '',
            'order_of_units' => $index + 1,
            'client_id' => Auth::User()->client_id,
            'created_by' => Auth::User()->id
          ];

          $lessonPlanUnitId = LessonPlanUnits::insertGetId($lessonPlanUnit);

          // bloom taxonomy for each unit
          if (isset($unitBloomsTaxonomyLevels[$index]) && is_array($unitBloomsTaxonomyLevels[$index])) {
            foreach ($unitBloomsTaxonomyLevels[$index] as $bloomsId) {
              $lessonPlanBloomsTaxonomy = [
                'lesson_plan_id' => $lessonPlanId,
                'blooms_taxonomy_level_id' => $bloomsId,
                'lesson_plan_units_id' => $lessonPlanUnitId,
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id
              ];
              
              LessonPlanBloomsTaxonomy::insert($lessonPlanBloomsTaxonomy);
            }
          }
        }

        

        $lessonPlanCourse = LessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)->where('client_id', Auth::User()->client_id)->where('user_id', Auth::User()->id)->first();

        if ($lessonPlanCourse) {
          $lessonPlanSession = [
            'lesson_plan_id' => $lessonPlanId,
            'teacher_lesson_plan_course_id' => $lessonPlanCourse->teacher_lesson_plan_course_id,
            'client_id' => Auth::User()->client_id,
            'created_by' => Auth::User()->id
          ];
          LessonPlanCourseSession::insert($lessonPlanSession);
        }

        if ($request->input('action_type') == 'interactive') {
          return redirect()->route('teacher.lesson_plan.interactive_activity', [
            'tlpc_id' => $tlpc_id,
            'lesson_plan_id' => $lessonPlanId
          ]);
        }

        return redirect()->route('teacher.lesson_plan.lesson_plan_index', $tlpc_id)->with('success', 'Lesson Plan Created Successfully!');

      } catch (\Exception $e) {
          \Log::error('Error saving lesson plan: ' . $e->getMessage());
          return redirect()->back()->with('error', 'Error creating lesson plan: ' . $e->getMessage());
      }
    } else {
        if(!permissionCheck(['lesson_plan_create','All Permission']))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        // $this->data['cos'] = CoModel::where('client_id', Auth::user()->client_id)->where('mst_courses_id', $mst_courses_id)->get(['co_id', 'name']);

        $lessonPlanCourse = LessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)
            ->where('client_id', Auth::user()->client_id)
            ->where('user_id', Auth::user()->id)
            ->first();

        $mst_courses_id = $lessonPlanCourse->mst_courses_id;

        // dd($mst_courses_id);

        $this->data['course'] = MstCourse::find($mst_courses_id);
        $this->data['tlpc_id'] = $tlpc_id;

        $this->data['cos'] = CoModel::where('client_id', Auth::user()->client_id)
            ->where('mst_courses_id', $mst_courses_id)
            ->groupBy('co_id')
            ->orderBy('co_order', 'asc')
            ->selectRaw("
                co_id,
                CONCAT('CO', co_order) as name
            ")
            ->get();

        $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id', Auth::User()->client_id)->get(['blooms_taxonomy_level_id', 'name']);
        $this->data['mst_courses_id'] = $mst_courses_id;
        // $this->data['course'] = MstCourse::where('mst_courses_id', $mst_courses_id)->first();
        
        return view(view_teacher . '.lesson_plan.create_lesson_plan', $this->data);
    }
  }

  public function edit_lesson_plan(Request $request, $tlpc_id, $id)
  {
    $this->data['is_blooms_required'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
      ->value('is_blooms_required');
    if ($request->isMethod('post')) {
      $request->validate([
        'module_title' => 'required',
        'learning_outcome' => 'required',
        'unit_title.*' => 'required',
        'unit_learning_outcome.*' => 'required',
      ]);

      try {
        $lessonPlan = [
            'module_title' => $request->input('module_title'),
            'learning_outcome' => $request->input('learning_outcome'),
            'resource' => $request->input('resource'),
            'client_id' => Auth::User()->client_id,
            'updated_by' => Auth::User()->id
        ];

        LessonPlan::where('lesson_plan_id', $id)->update($lessonPlan);

        $unitTitles = $request->input('unit_title', []);
        $unitLearningOutcomes = $request->input('unit_learning_outcome', []);
        $unitDescription = $request->input('description', []);
        $unitBloomsTaxonomyLevels = $request->input('unit_blooms_taxonomy_level_id', []);

        $existingUnits = LessonPlanUnits::where('lesson_plan_id', $id)->pluck('lesson_plan_units_id')->toArray();
        $newUnitIds = [];

        foreach ($unitTitles as $index => $unitTitle) {
          $unitData = [
            'lesson_plan_id' => $id,
            'unit_title' => $unitTitle,
            'learning_outcome' => $unitLearningOutcomes[$index] ?? '',
            'description' => $unitDescription[$index] ?? '',
            'order_of_units' => $index + 1,
            'client_id' => Auth::User()->client_id,
            'updated_by' => Auth::User()->id
          ];

          if (isset($existingUnits[$index])) {
            LessonPlanUnits::where('lesson_plan_units_id', $existingUnits[$index])->update($unitData);
            $lessonPlanUnitId = $existingUnits[$index];
          } else {
            $unitData['created_by'] = Auth::User()->id;
            $lessonPlanUnitId = LessonPlanUnits::insertGetId($unitData);
          }

          $newUnitIds[] = $lessonPlanUnitId;

          // Handle unit-level Blooms taxonomy associations
          if (isset($unitBloomsTaxonomyLevels[$index]) && is_array($unitBloomsTaxonomyLevels[$index])) {
            // Get current blooms taxonomy for this unit
            $existingBloomIds = LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
              ->where('lesson_plan_units_id', $lessonPlanUnitId)
              ->pluck('blooms_taxonomy_level_id')
              ->toArray();
            
            // Add new blooms taxonomy associations
            $bloomsToAdd = array_diff($unitBloomsTaxonomyLevels[$index], $existingBloomIds);
            foreach ($bloomsToAdd as $bloomsId) {
              LessonPlanBloomsTaxonomy::insert([
                'lesson_plan_id' => $id, 
                'lesson_plan_units_id' => $lessonPlanUnitId, 
                'blooms_taxonomy_level_id' => $bloomsId,
                'client_id' => Auth::User()->client_id, 
                'created_by' => Auth::User()->id,
                'updated_by' => Auth::User()->id
              ]);
            }
            
            // Remove blooms taxonomy associations that were unselected
            $bloomsToRemove = array_diff($existingBloomIds, $unitBloomsTaxonomyLevels[$index]);
            if (!empty($bloomsToRemove)) {
              LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
                ->where('lesson_plan_units_id', $lessonPlanUnitId)
                ->whereIn('blooms_taxonomy_level_id', $bloomsToRemove)
                ->delete();
            }
          } else {
            // If no blooms taxonomy selected, remove all for this unit
            LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
              ->where('lesson_plan_units_id', $lessonPlanUnitId)
              ->delete();
          }
        }

        // Delete units that were removed
        if (!empty($existingUnits)) {
          $unitsToRemove = array_diff($existingUnits, $newUnitIds);
          if (!empty($unitsToRemove)) {
            // Also delete associated blooms taxonomy for these units
            LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
              ->whereIn('lesson_plan_units_id', $unitsToRemove)
              ->delete();
              
            LessonPlanUnits::whereIn('lesson_plan_units_id', $unitsToRemove)
              ->where('lesson_plan_id', $id)
              ->delete();
          }
        }

        // Handle module-level Blooms taxonomy
        $moduleBloomIds = $request->input('blooms_taxonomy_level_id', []);
        $existingModuleBloomIds = LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
          ->whereNull('lesson_plan_units_id')
          ->pluck('blooms_taxonomy_level_id')
          ->toArray();
        
        // Add new module blooms
        $moduleBloomsToAdd = array_diff($moduleBloomIds, $existingModuleBloomIds);
        foreach ($moduleBloomsToAdd as $bloomsId) {
          LessonPlanBloomsTaxonomy::insert([
            'lesson_plan_id' => $id, 
            'blooms_taxonomy_level_id' => $bloomsId,
            'client_id' => Auth::User()->client_id, 
            'created_by' => Auth::User()->id,
            'updated_by' => Auth::User()->id
          ]);
        }
        
        // Remove unselected module blooms
        $moduleBloomsToRemove = array_diff($existingModuleBloomIds, $moduleBloomIds);
        if (!empty($moduleBloomsToRemove)) {
          LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
            ->whereNull('lesson_plan_units_id')
            ->whereIn('blooms_taxonomy_level_id', $moduleBloomsToRemove)
            ->delete();
        }

        // Handle COs associations
        $coIds = $request->input('co_id', []);
        $existingCoIds = LessonPlanCos::where('lesson_plan_id', $id)
          ->pluck('co_id')
          ->toArray();
        
        // Add new COs
        $cosToAdd = array_diff($coIds, $existingCoIds);
        foreach ($cosToAdd as $coId) {
          LessonPlanCos::insert([
            'lesson_plan_id' => $id, 
            'co_id' => $coId,
            'client_id' => Auth::User()->client_id, 
            'created_by' => Auth::User()->id,
            'updated_by' => Auth::User()->id
          ]);
        }
        
        // Remove unselected COs
        $cosToRemove = array_diff($existingCoIds, $coIds);
        if (!empty($cosToRemove)) {
          LessonPlanCos::where('lesson_plan_id', $id)
            ->whereIn('co_id', $cosToRemove)
            ->delete();
        }

        $tab = $request->input('tab', 'pop_quiz');

        if ($request->input('action_type') == 'interactive') {
          return redirect()->route('teacher.lesson_plan.interactive_activity', [
            'tlpc_id' => $tlpc_id,
            'lesson_plan_id' => $id,
            'tab' => $tab
          ]);
        }

        return redirect()->route('teacher.lesson_plan.lesson_plan_index', $tlpc_id)->with('success', 'Lesson Plan Updated Successfully!');

      } catch (\Exception $e) {
        \Log::error('Error saving lesson plan: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error updating lesson plan: ' . $e->getMessage());
      }
    } else {
      if(!permissionCheck(['lesson_plan_edit','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['lesson_plan'] = LessonPlan::where('lesson_plan_id', $id)->first();
      $this->data['lesson_plan_units'] = LessonPlanUnits::where('lesson_plan_id', $id)->get();
      $this->data['lesson_plan_blooms_taxonomy'] = LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)->get();
     



      // $this->data['cos'] = CoModel::where('client_id', Auth::user()->client_id)->where('mst_courses_id', $mst_courses_id)->get(['co_id', 'name']);

      $lessonPlanCourse = LessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)
          ->where('client_id', Auth::user()->client_id)
          ->where('user_id', Auth::user()->id)
          ->first();

      $mst_courses_id = $lessonPlanCourse->mst_courses_id;

      $this->data['lesson_plan_cos'] = CoModel::from('adm_mst_co as co')->leftJoin('adm_tran_lesson_plan_cos',function($join) use($id){
        $join->on('co.co_id','adm_tran_lesson_plan_cos.co_id')
        ->where('adm_tran_lesson_plan_cos.lesson_plan_id',$id);
      })
      ->where('co.client_id',Auth::User()->client_id)
      ->where('co.mst_courses_id',$mst_courses_id)

      ->groupBy('co.co_id')
      ->orderBy('co.co_order', 'asc')
      ->selectRaw("
        adm_tran_lesson_plan_cos.lesson_plan_cos_id,
        co.co_id,
        CONCAT('CO', co.co_order) as name,
        co.description
      ")
      ->get();

        // dd($this->data['lesson_plan_cos']);

      $this->data['course'] = MstCourse::find($mst_courses_id);
      $this->data['tlpc_id'] = $tlpc_id;

     

        // dd($this->data['cos']);

      $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id', Auth::User()->client_id)->get(['blooms_taxonomy_level_id', 'name']);
      $this->data['module_blooms_taxonomy'] = LessonPlanBloomsTaxonomy::where('lesson_plan_id', $id)
          ->whereNull('lesson_plan_units_id')
          ->pluck('blooms_taxonomy_level_id')
          ->toArray();
      $this->data['mst_courses_id'] = $mst_courses_id;
      $this->data['id'] = $id;
      $this->data['course'] = MstCourse::where('mst_courses_id', $mst_courses_id)->first();

      return view(view_teacher . '.lesson_plan.edit_lesson_plan', $this->data);
    }
  }

  public function delete_lesson_plan(Request $request, $teacher_lesson_plan_course_session_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
			try {

        $count = RoutineLessonPlanSession::join('adm_tran_teacher_lesson_plan_course_session as tlpcs','tlpcs.teacher_lesson_plan_course_session_id','adm_mst_routine_lesson_plan_session.teacher_lesson_plan_course_session_id')->where('adm_mst_routine_lesson_plan_session.teacher_lesson_plan_course_session_id',$teacher_lesson_plan_course_session_id)->count();
        if($count > 0)
        {
          return response()->json(['status' => 'countfalse','error' => 'This lesson plan is already attached with a routine.']);
        }

        $data = LessonPlanCourseSession::findOrFail($teacher_lesson_plan_course_session_id);
        $old_data = $data;
        $data->delete();
        ActivityLog::create_activity_log('delete', 'Lesson Plan', $teacher_lesson_plan_course_session_id);
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.LessonPlan')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>''])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }

  public function delete_course_lesson_plan(Request $request, $teacher_lesson_plan_course_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {


        $count = LessonPlanCourse::join('adm_tran_teacher_lesson_plan_course_session as tlpcs','tlpcs.teacher_lesson_plan_course_id','adm_tran_teacher_lesson_plan_course.teacher_lesson_plan_course_id')->where('adm_tran_teacher_lesson_plan_course.teacher_lesson_plan_course_id',$teacher_lesson_plan_course_id)->count();

        if($count > 0)
        {
          return response()->json(['status' => 'countfalse','error' => 'Please remove the associated plans before deleting this Course Lesson Plan.']);
        }

        $data = LessonPlanCourse::findOrFail($teacher_lesson_plan_course_id);
        $old_data = $data;
        $data->delete();
        ActivityLog::create_activity_log('delete', 'Course Lesson Plan', $teacher_lesson_plan_course_id);
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.LessonPlan').' Course']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>''])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function delete_pop_quiz_lesson_plan(Request $request, $examination_lesson_plan_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
        $data = ExamLessonPlan::findOrFail($examination_lesson_plan_id);
        $old_data = $data;
        $data->delete();
        ActivityLog::create_activity_log('delete', 'Pop Quizzes Lesson Plan', $examination_lesson_plan_id);
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'Pop Quizzes']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>''])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function delete_assignment_lesson_plan(Request $request, $examination_lesson_plan_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
        $data = ExamLessonPlan::findOrFail($examination_lesson_plan_id);
        $old_data = $data;
        $data->delete();
        ActivityLog::create_activity_log('delete', 'Assignment Lesson Plan', $examination_lesson_plan_id);
        DB::commit();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'Assignment Lesson Plan']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>''])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }

  public function getUnitBox(Request $request)
  {
    $this->data['index'] = $request->input('index', 0);
    $this->data['blooms_taxonomy_levels'] = BloomsTaxonomyLevel::where('client_id', Auth::User()->client_id)->get(['blooms_taxonomy_level_id', 'name']);
    $this->data['is_blooms_required'] = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
      ->value('is_blooms_required');
    return view(view_teacher.'.lesson_plan.unit_box', $this->data)->render();
  }

  public function viewdetailsLessonPlan(Request $request, $tlpc_id, $lesson_plan_id)
  {
    // dd($tlpc_id);
    if(!permissionCheck(['lesson_plan_view_details','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    $mst_course_id = TeacherLessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)
        ->value('mst_courses_id');

    // dd($mst_course_id);

    // $this->data['course'] = MstCourse::where('mst_courses_id', $mst_courses_id)->first();
    $this->data['lesson_plan'] = LessonPlan::find($lesson_plan_id);
    $this->data['lesson_plan_units_blooms'] = LessonPlanUnits::from('adm_tran_lesson_plan_units as atlp')
      ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as atlpbt', 'atlp.lesson_plan_units_id', '=', 'atlpbt.lesson_plan_units_id')
      ->leftJoin('adm_mst_blooms_taxonomy_level as btl', 'atlpbt.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
      ->select(
          'atlp.lesson_plan_units_id',
          'atlp.unit_title as unit_name',
          'atlp.learning_outcome as description',
          'atlp.description as desc',
          DB::raw('COALESCE(btl.name, "") as blooms_taxonomy_level_name')
      )
      ->where('atlp.lesson_plan_id', $lesson_plan_id)
      ->get()
      ->groupBy('lesson_plan_units_id');

    $this->data['lesson_plan_blooms_taxonomy'] = LessonPlanBloomsTaxonomy::join(
      'adm_mst_blooms_taxonomy_level as btl', 
      'adm_tran_lesson_plan_blooms_taxonomy.blooms_taxonomy_level_id', '=', 
      'btl.blooms_taxonomy_level_id'
      )
      ->where('lesson_plan_id', $lesson_plan_id)
      ->whereNull('adm_tran_lesson_plan_blooms_taxonomy.lesson_plan_units_id')
      ->get();

    $this->data['lesson_plan_cos'] = LessonPlanCos::join('adm_mst_co as co', 'adm_tran_lesson_plan_cos.co_id', '=', 'co.co_id')
      ->leftJoin('adm_mst_co_blooms_taxonomy as co_blooms', 'co_blooms.co_id', '=', 'co.co_id')
      ->leftJoin('adm_mst_blooms_taxonomy_level as blooms', 'blooms.blooms_taxonomy_level_id', '=', 'co_blooms.blooms_taxonomy_level_id')
      ->where('adm_tran_lesson_plan_cos.lesson_plan_id', $lesson_plan_id)
      ->where('co.client_id', Auth::user()->client_id)
      ->where('co.mst_courses_id', $mst_course_id)
      ->groupBy('co.co_id', 'co.co_order')
      ->orderBy('co.co_order', 'asc')
      ->selectRaw("
          co.co_id,
          CONCAT('CO', co.co_order) as name,
          co.description
      ")
      ->get();

      // dd($this->data['lesson_plan_cos']);

    $this->data['lesson_plan_reason'] = TeacherLessonPlanCourseSession::from('adm_tran_teacher_lesson_plan_course_session as atlpcs')
      ->join('adm_mst_routine_lesson_plan_session as arlps', 'atlpcs.teacher_lesson_plan_course_session_id', '=', 'arlps.teacher_lesson_plan_course_session_id')
      ->join('adm_mst_lesson_plan_reason as alpr', 'arlps.routine_lesson_plan_session_id', '=', 'alpr.routine_lesson_plan_session_id')
      ->where('atlpcs.lesson_plan_id', $lesson_plan_id)
      ->orderBy('alpr.created_at', 'desc')
      ->select('alpr.reason', 'alpr.created_at')
      ->first();

      // dd($this->data['lesson_plan_reason']);

    $this->data['PopQuiz'] = ExamLessonPlan::getPopQuiz($lesson_plan_id);
    $this->data['PopQuizCount'] = $this->data['PopQuiz']->count();
    $this->data['assesment'] = ExamLessonPlan::getAssesment($lesson_plan_id);
    $this->data['assesmentCount'] = $this->data['assesment']->count();

    $returnHTML = view(view_teacher.'.lesson_plan.add_lesson_view', $this->data)->render();
    return response()->json(array('success' => true, 'html'=>$returnHTML) );        
  }

  // public function viewunitdetailsLessonPlan(Request $request, $tlpc_id, $lesson_plan_id, $routine_id)
  // {
  //   $mst_course_id = TeacherLessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)->value('mst_courses_id');

  //   $this->data['lesson_plan'] = LessonPlan::find($lesson_plan_id);

  //   $this->data['lesson_plan_units_blooms'] = LessonPlanUnits::from('adm_tran_lesson_plan_units as atlp')
  //     ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as atlpbt', 'atlp.lesson_plan_units_id', '=', 'atlpbt.lesson_plan_units_id')
  //     ->leftJoin('adm_mst_blooms_taxonomy_level as btl', 'atlpbt.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
  //     ->select(
  //         'atlp.lesson_plan_units_id',
  //         'atlp.unit_title as unit_name',
  //         'atlp.learning_outcome as description',
  //         'atlp.description as desc',
  //         DB::raw('COALESCE(btl.name, "") as blooms_taxonomy_level_name')
  //     )
  //     ->where('atlp.lesson_plan_id', $lesson_plan_id)
  //     ->get()
  //     ->groupBy('lesson_plan_units_id');

  //   if ($request->isMethod('post')) {
  //     $request->validate([
  //       'teacher_lesson_plan_course_session_id' => 'required',
  //       'routine_id' => 'required',
  //       'unit_checkbox' => 'required',
  //     ]);

  //     foreach ($request->unit_checkbox as $lesson_plan_units_id) {
  //       RoutineLessonPlanSession::create([
  //         'teacher_lesson_plan_course_session_id' => $request->teacher_lesson_plan_course_session_id,
  //         'routine_id' => $routine_id,
  //         'lesson_plan_units_id' => $lesson_plan_units_id,
  //         'client_id' => Auth::user()->client_id,
  //         'created_by' => Auth::id()
  //       ]);
  //     }

  //     if ($request->ajax()) {
  //         return response()->json([
  //             'success' => true,
  //             'message' => 'Units applied to routine successfully!'
  //         ]);
  //     }

  //     return redirect()->back()->with('success', 'Units applied to routine successfully!');
  //   }

  //   $this->data['tlpc_id'] = $tlpc_id;
  //   $this->data['routine_id'] = $routine_id;
  //   $this->data['lesson_plan_id'] = $lesson_plan_id;

  //   // Get units already added to this routine session
  //   $existingUnitIds = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $tlpc_id)
  //       ->where('routine_id', $routine_id)
  //       ->pluck('lesson_plan_units_id')
  //       ->toArray();

  //   $this->data['existingUnitIds'] = $existingUnitIds;


  //   $returnHTML = view(view_teacher . '.lesson_plan.add_unit_lesson_view', $this->data)->render();
  //   return response()->json(['success' => true, 'html' => $returnHTML]);
  // }

  public function viewunitdetailsLessonPlan(Request $request, $tlpc_id, $lesson_plan_id, $routine_id)
  {
    $lessonPlanUnits = LessonPlanUnits::where('lesson_plan_id', $lesson_plan_id)->get();

    // If no units exist, directly create RoutineLessonPlanSession
    if ($lessonPlanUnits->isEmpty()) {
      $lessonPlanSession = RoutineLessonPlanSession::create([
        'teacher_lesson_plan_course_session_id' => $tlpc_id,
        'routine_id' => $routine_id,
        'client_id' => Auth::user()->client_id,
        'created_by' => Auth::id(),
      ]);

      if ($request->ajax()) {
        return response()->json([
          'success' => true,
          'message' => 'Lesson Plan applied successfully',
          'redirect' => route('teacher.myclass.scheduled.index')
        ]);
      }
    }

    // If units exist
    if ($request->isMethod('post')) {
      $request->validate([
        'teacher_lesson_plan_course_session_id' => 'required',
        'unit_checkbox' => 'required|array',
      ]);
      
      foreach ($request->unit_checkbox as $lesson_plan_units_id) {
        RoutineLessonPlanSession::create([
          'teacher_lesson_plan_course_session_id' => $request->teacher_lesson_plan_course_session_id,
          'routine_id' => $routine_id,
          'lesson_plan_units_id' => $lesson_plan_units_id,
          'client_id' => Auth::user()->client_id,
          'created_by' => Auth::id()
        ]);
      }
      
      if ($request->ajax()) {
        return response()->json([
          'success' => true,
          'message' => 'Selected units applied to routine successfully!',
          'redirect' => route('teacher.myclass.scheduled.index')
        ]);
      }
    }

    $this->data['lesson_plan'] = LessonPlan::find($lesson_plan_id);

    $this->data['lesson_plan_units_blooms'] = LessonPlanUnits::from('adm_tran_lesson_plan_units as atlp')
      ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as atlpbt', 'atlp.lesson_plan_units_id', '=', 'atlpbt.lesson_plan_units_id')
      ->leftJoin('adm_mst_blooms_taxonomy_level as btl', 'atlpbt.blooms_taxonomy_level_id', '=', 'btl.blooms_taxonomy_level_id')
      ->select(
          'atlp.lesson_plan_units_id',
          'atlp.unit_title as unit_name',
          'atlp.learning_outcome as description',
          'atlp.description as desc',
          DB::raw('COALESCE(btl.name, "") as blooms_taxonomy_level_name')
      )
      ->where('atlp.lesson_plan_id', $lesson_plan_id)
      ->get()
      ->groupBy('lesson_plan_units_id');

    $this->data['tlpc_id'] = $tlpc_id;
    $this->data['routine_id'] = $routine_id;
    $this->data['lesson_plan_id'] = $lesson_plan_id;

    $existingUnitIds = RoutineLessonPlanSession::where('teacher_lesson_plan_course_session_id', $tlpc_id)
        ->where('routine_id', $routine_id)
        ->pluck('lesson_plan_units_id')
        ->toArray();

    $this->data['existingUnitIds'] = $existingUnitIds;

    $returnHTML = view(view_teacher . '.lesson_plan.add_unit_lesson_view', $this->data)->render();
    return response()->json(['success' => true, 'html' => $returnHTML]);
  }

  public function interactive_activity(Request $request, $tlpc_id, $lesson_plan_id, $tab=null)
  {
    $lessonPlanCourse = LessonPlanCourse::where('teacher_lesson_plan_course_id', $tlpc_id)->where('client_id', Auth::user()->client_id)->where('user_id', Auth::user()->id)->first();

    $mst_courses_id = $lessonPlanCourse->mst_courses_id;

    $this->data['course'] = MstCourse::where('mst_courses_id', $mst_courses_id)->first();

    // dd($this->data['course']);

    $moduleTitle = LessonPlan::from('adm_tran_lesson_plan as lp')
      ->join('adm_tran_teacher_lesson_plan_course_session as ls', 'lp.lesson_plan_id', '=', 'ls.lesson_plan_id')
      ->join('adm_tran_teacher_lesson_plan_course as lc', 'ls.teacher_lesson_plan_course_id', '=', 'lc.teacher_lesson_plan_course_id')
      ->where('lp.lesson_plan_id', $lesson_plan_id)
      ->where('lc.mst_courses_id', $mst_courses_id)
      ->where('lc.teacher_lesson_plan_course_id', $tlpc_id)
      ->where('lc.client_id', Auth::User()->client_id)
      ->where('lc.user_id', Auth::User()->id)
      ->select('lp.module_title')
      ->first();

      // dd($moduleTitle);

    $this->data['module_title'] = $moduleTitle ? $moduleTitle->module_title : '';
    $this->data['lesson_plan_id'] = $lesson_plan_id;
    $this->data['tlpc_id'] = $tlpc_id;


    if ($tab === null) {
      $currentRoute = request()->route()->getName();
      $tab = ($currentRoute === 'teacher.lesson_plan.assignment') ? 'assignment' : 'pop_quiz';
    }
    
    $this->data['mst_courses_id'] = $mst_courses_id;
    if($tab == "pop_quiz"){

      $this->data['getPopQuiz'] = ExamLessonPlan::getPopQuiz($lesson_plan_id);
      //dd($this->data['getPopQuiz']);

      $this->data['tab_page'] = view(view_teacher.'.lesson_plan.pop_quiz', $this->data)->render();
    } else {
      $this->data['get_assesment'] = ExamLessonPlan::getAssesment($lesson_plan_id);
      $this->data['tab_page'] = view(view_teacher.'.lesson_plan.assignment', $this->data)->render();
    }

    $this->data['tab'] = $tab;

    return view(view_teacher.'.lesson_plan.interactive_activity', $this->data);
  }

  public function assignment_create(Request $request, $tlpc_id, $lesson_plan_id){
    $slug = $request->segments();

    //$this->data['course'] = MstCourse::where('mst_courses_id', $mst_courses_id)->first();
    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();
    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'total_marks' => 'required',
        // 'exam_review_by_student' => 'required',
      ]);

      // if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      // {
      //   $validator->after(function ($validator){
      //     $validator->errors()->add('name', 'Name already exist');
      //   });
      // }

      // Add validation for pass_marks
      if ($request->has('pass_marks') && $request->has('total_marks')) {
        foreach ($request->input('pass_marks') as $index => $pass_mark) {
            $total_marks = $request->input('total_marks') ?? 0;
            if ($pass_mark > $total_marks) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('pass_marks', 'Pass marks cannot exceed total marks');
                });
                break;
            }
        }
      }

      if ($request->has('max_attempt_question') && $request->has('total_number_question')) {
        foreach ($request->input('max_attempt_question') as $index => $max_attempt_question) {
            $total_number_question = $request->input('total_number_question')[$index] ?? 0;
            if ($max_attempt_question > $total_number_question) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('max_attempt_question', 'Max Attempt Questions cannot exceed Total number of Questions');
                });
                break;
            }
        }
      }

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {

        $sum_of_duration = $request->input('duration') ? array_sum($request->input('duration')) : null;

    		$examConfigurationData = [
    			'examination_name_id'=>$request->input('examination_name_id'),
    			'exam_template_type'=>$request->input('exam_template_type'),
    			'configuration_name'=>$request->input('name'),
    			'schedule_type'=> !empty($request->input('schedule_type'))?$request->input('schedule_type'):'nt', //$request->input('schedule_type'),
    			'description'=>$request->input('description'),
    			'question_navigation'=>$request->input('question_navigation'),
    			
          'shuffle_question'=>'n',
    			// 'exam_review_by_student'=>'n',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'is_graded_exam' => $request->input('is_graded_exam', 'n'),
          'attachment_allow_for_subjective_exam' => !empty($request->input('attachment_allow_for_subjective_exam')) ? 'y' : 'n',
          //'is_template'=>'y',
          'duration'=>$sum_of_duration,
          'map_template_id'=>$request->input('template_name'),

          'total_marks'=>$request->input('total_marks'),
          'integrated_course_id'=>null,

          'publish_date'=> !empty($request->input('publish_date')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_date'))) : null,
          'end_date'=> !empty($request->input('end_date')) ? date('Y-m-d H:i:s', strtotime($request->input('end_date'))) : null,

          'submission_type'=> $request->input('submission_type'),


    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
    		];

        //dd($examConfigurationData);
        $examConfigurationId = ExaminationConfigurationModel::insertGetId($examConfigurationData);

    		$examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'publish_time'=>$request->input('publish_time') ? $request->input('publish_time') : null,
    			'exam_configuration_id'=>$examConfigurationId,
    			'exam_type'=>$request->input('exam_type'),
    			'name'=>$request->input('name'),
    			'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
    			'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
    			'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
    			'duration'=>$sum_of_duration,
    			'instruction'=>$request->input('instruction'),
          'result_publish_type'=>'ba',

          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'is_lesson_plan' => 'y'
    		];

    		//Insert exam data and return insert id
    		$examId = ExaminationModel::insertGetId($examData);
        ActivityLog::create_activity_log('create', 'Exam', $examId);

        $AssesmentData = [
          'lesson_plan_id'=> $lesson_plan_id,
          'examination_id'=> $examId,
          'pop_quiz_order_number'=> null,
          'exam_type'=> 'a',
          'validity_type'=> $request->validity_type,
          'validity'=> $request->validity,
          'status'=> 'y',
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
        ];

        $result = ExamLessonPlan::insertGetId($AssesmentData);

    		$totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
    		$examConfigurationDetailsId = [];

    		for($i=0;$i<$totalSection;$i++)
    		{

          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
          }

    			//Set exam configuration details data
    			$examConfigurationDetailsData = [
    				'examination_configuration_id'=>$examConfigurationId,
    				'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
    				'course_id'=> null,
    				'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,
    				'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
    				'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,

            'no_of_attempt'=>!empty($request->input('no_of_attempt')[$i])?$request->input('no_of_attempt')[$i]:NULL,

    				'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,

            'duration_in_minutes'=>$duration_in_minutes,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

    				'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
            		//'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
    				'client_id'=>Auth::User()->client_id,
    				'created_by'=>Auth::User()->id
    			];
    			//Insert exam configuration details data and return insert id
    			$examConfigurationDetailsId[] = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
          ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationId);
    		}

        if($examConfigurationId && $examId && $examConfigurationDetailsId)
        {
          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect(Route('teacher.lesson_plan.assignQuestionSelectionAssesment',['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id,'exam_id' => $examId, 'type' => 'assesment']));
          }
        }
        else
        {
          DB::rollback(); 
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('teacher.lesson_plan.assignment',['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id]));
        }
      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('teacher.lesson_plan.assignment',['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id]));
      }
    }
  	
  	$this->data['exam_config_ajax_url'] = route('teacher.lesson_plan.examConfiguationAjax');
    // $this->data['mst_courses_id'] = $mst_courses_id;
    $this->data['tlpc_id'] = $tlpc_id;
    $this->data['lesson_plan_id'] = $lesson_plan_id;
    return view(view_teacher.'.lesson_plan.assignment_create',$this->data);
  }

  // -------- //

  public function assignment_edit(Request $request,$tlpc_id, $lesson_plan_id, $examination_id = null)
  {
    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->join('adm_mst_examination_lesson_plan as elp','elp.examination_id','adm_tran_examination.examination_id')
    ->select('adm_tran_examination.*','ec.examination_configuration_id','ec.exam_template_type','ec.map_template_id','ec.schedule_type','ec.total_marks','ec.publish_date','ec.end_date','ec.submission_type','ec.attachment_allow_for_subjective_exam','ec.is_graded_exam','elp.validity_type','elp.validity')->find($examination_id);

    //dd($this->data['per_info']);

    

    if($request->isMethod('post')) {
      
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'total_marks' => 'required',
        // 'exam_review_by_student' => 'required',
      ]);

      // if(ExaminationConfigurationModel::where('client_id',Auth::User()->client_id)->where('examination_configuration_id','!=',$this->data['per_info']->examination_configuration_id)->where('configuration_name','like','%'.$request->name.'%')->where('is_template','n')->count())
      // {
      //   $validator->after(function ($validator){
      //     $validator->errors()->add('name', 'Name already exist');
      //   });
      // }

      // Add validation for pass_marks
      if ($request->has('pass_marks') && $request->has('total_marks')) {
        foreach ($request->input('pass_marks') as $index => $pass_mark) {
            $total_marks = $request->input('total_marks') ?? 0;
            if ($pass_mark > $total_marks) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('pass_marks', 'Pass marks cannot exceed total marks');
                });
                break;
            }
        }
      }

      if ($request->has('max_attempt_question') && $request->has('total_number_question')) {
        foreach ($request->input('max_attempt_question') as $index => $max_attempt_question) {
            $total_number_question = $request->input('total_number_question')[$index] ?? 0;
            if ($max_attempt_question > $total_number_question) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('max_attempt_question', 'Max Attempt Questions cannot exceed Total number of Questions');
                });
                break;
            }
        }
      }

      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([
            'error' => $validator->errors()->all()
          ]);
        }
        else
        {
          return redirect()->back()->withErrors($validator)->withInput();
        }
      }
      DB::beginTransaction();
      try {


        //Set exam configuration data
        $examConfigurationData = [
    			'examination_name_id'=>$request->input('examination_name_id'),
    			'exam_template_type'=>$request->input('exam_template_type'),
    			'configuration_name'=>$request->input('name'),
    			'schedule_type'=> !empty($request->input('schedule_type'))?$request->input('schedule_type'):'nt', //$request->input('schedule_type'),
    			'description'=>$request->input('description'),
    			'question_navigation'=>$request->input('question_navigation'),
    			
          'shuffle_question'=>'n',
    			// 'exam_review_by_student'=>'n',

          'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
          'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,

          'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
          'is_graded_exam' => $request->input('is_graded_exam', 'n'),
          'attachment_allow_for_subjective_exam' => !empty($request->input('attachment_allow_for_subjective_exam')) ? 'y' : 'n',
          //'is_template'=>'y',
          'duration'=> null,
          'map_template_id'=>$request->input('template_name'),

          'total_marks'=>$request->input('total_marks'),
          'integrated_course_id'=>null,

          'publish_date'=> !empty($request->input('publish_date')) ? date('Y-m-d H:i:s', strtotime($request->input('publish_date'))) : null,
          'end_date'=> !empty($request->input('end_date')) ? date('Y-m-d H:i:s', strtotime($request->input('end_date'))) : null,

          'submission_type'=> $request->input('submission_type'),


    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id
    		];

        //Insert exam configuration data and return insert id
        $examConfigurationId = ExaminationConfigurationModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->update($examConfigurationData);
        //dd($examConfigurationData);
        ActivityLog::create_activity_log('update', 'Exam Configuration', $this->data['per_info']->examination_configuration_id);


        //Set exam data
        $examData = [
          'examination_name_id'=>$request->input('examination_name_id'),
          'publish_time'=>$request->input('publish_time') ? $request->input('publish_time') : null,
    			'exam_configuration_id'=>$this->data['per_info']->examination_configuration_id,
    			'exam_type'=>$request->input('exam_type'),
    			'name'=>$request->input('name'),
    			'have_grace_time'=>!empty($request->input('have_grace_time'))?$request->input('have_grace_time'):'off',
    			'grace_time'=>(!empty($request->input('have_grace_time')) && $request->input('have_grace_time')=='on')?$request->input('grace_time'):null,
    			'is_fixed_end_time'=>!empty($request->input('is_fixed_end_time'))?$request->input('is_fixed_end_time'):'off',
    			'duration'=>null,
    			'instruction'=>$request->input('instruction'),
          'result_publish_type'=>'ba',

          'publish_time' => $request->publish_time ? Carbon::createFromFormat('d-m-Y H:i',$request->publish_time)->format('Y-m-d H:i:0') : null,
    			'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'is_lesson_plan' => 'y'
    		];
      
        //Insert exam data and return insert id
        $examId = ExaminationModel::where('examination_id', $this->data['per_info']->examination_id)->update($examData);
        ActivityLog::create_activity_log('update', 'Exam', $this->data['per_info']->examination_id);


        $AssesmentData = [
          'lesson_plan_id'=> $lesson_plan_id,
          'examination_id'=> $this->data['per_info']->examination_id,
          'pop_quiz_order_number'=> null,
          'exam_type'=> 'a',
          'validity_type'=> $request->validity_type,
          'validity'=> $request->validity,
          'status'=> 'y',
          'client_id'=>Auth::User()->client_id,
          'updated_by'=>Auth::User()->id
        ];

        $result = ExamLessonPlan::where('examination_id',$this->data['per_info']->examination_id)->update($AssesmentData);


        $totalSection = $request->input('exam_template_type')=='ns' ? 1 : $request->input('number_of_section');
        $examConfigurationDetailsId = [];
        $ch = 0;
       
        for($i=0;$i<$totalSection;$i++)
        {

          $examination_configuration_details_id = !empty($request->input('examination_configuration_details_id')[$i])?$request->input('examination_configuration_details_id')[$i]:NULL;
          //dd($examination_configuration_details_id);
          if($request->input('exam_template_type') != 'st')
          {
            $duration_in_minutes=!empty($request->input('duration')[0])?$request->input('duration')[0]:NULL;
          }
          else
          {
            $duration_in_minutes=!empty($request->input('duration')[$i])?$request->input('duration')[$i]:NULL;
          }

          //Set exam configuration details data
          $examConfigurationDetailsData = [
            'examination_configuration_id'=>$this->data['per_info']->examination_configuration_id,
            'group_name'=>!empty($request->input('group_name')[$i])?$request->input('group_name')[$i]:NULL,
            'course_id'=> $request->input('cid'),
            'pass_marks'=>!empty($request->input('pass_marks')[$i])?$request->input('pass_marks')[$i]:NULL,
            'question_marks'=>!empty($request->input('question_marks')[$i])?$request->input('question_marks')[$i]:NULL,
            'negative_marks'=>!empty($request->input('negative_marks')[$i])?$request->input('negative_marks')[$i]:NULL,
            'partial_marks'=>!empty($request->input('partial_marks')[$i])?$request->input('partial_marks')[$i]:NULL,

            'duration_in_minutes'=>$duration_in_minutes,

            'max_attempt_question'=>!empty($request->input('max_attempt_question')[$i])?$request->input('max_attempt_question')[$i]:NULL,

            'total_number_question'=>!empty($request->input('total_number_question')[$i])?$request->input('total_number_question')[$i]:NULL,
            //'note'=>!empty($request->input('note')[$i])?$request->input('note')[$i]:NULL,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];

          //dd($examConfigurationDetailsData);
          //Insert exam configuration details data and return insert id
          if($examination_configuration_details_id)
          {
            $examConfigurationDetailsId = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->update($examConfigurationDetailsData);
            ActivityLog::create_activity_log('update', 'Exam Configuration Details', $examination_configuration_details_id);
          }
          else
          {
            $examConfigurationDetailsId = ExaminationConfigurationDetailsModel::insertGetId($examConfigurationDetailsData);
            ActivityLog::create_activity_log('create', 'Exam Configuration Details', $examConfigurationDetailsId);
          }
          
          if($examConfigurationDetailsId)
          {
            $ch = 1;
          }
        }
        if($examConfigurationId || $examId)
        {

          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.UpdatedSuccessfully'));
            return redirect(Route('teacher.lesson_plan.assignQuestionSelectionAssesment',['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id,'exam_id' => $examination_id, 'type' => 'assesment']));
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
           return redirect(Route('teacher.lesson_plan.assignment',['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id]));
        }
      }
      catch(\Throwable  $e){ 
       //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
         return redirect(Route('teacher.lesson_plan.assignment',['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id]));
      }
    }


    


    $this->data['number_of_section'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->count();

    $this->data['section_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();



    $this->data['template_list']=ExaminationConfigurationModel::getSelectOption();

   

    $this->data['title']="Create new question paper";
    $this->data['course_list'] = Course::getInfo();
    $this->data['exam_type'] = $this->data['per_info']->exam_type;
    $this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.Exam');

    $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();

    $this->data['exam_config_ajax_url'] = route('teacher.lesson_plan.examConfiguationAjax');
    // $this->data['mst_courses_id'] = $mst_courses_id;
    $this->data['tlpc_id'] = $tlpc_id;
    $this->data['lesson_plan_id'] = $lesson_plan_id;   

    if($this->data['per_info']->exam_type == 'q') {
      $this->data['exam_type_text'] = __('adminstaticword.Quiz');
      return view(theme_admin.'.course_quiz.edit',$this->data);
    } else if($this->data['per_info']->exam_type == 'a') {
      $this->data['exam_type_text'] = __('adminstaticword.Assignment');

      $this->data['examination_configuration_details'] = NULL;

      if(!empty($this->data['per_info']->examination_configuration_id))
      {
        $examination_configuration_id = $this->data['per_info']->examination_configuration_id;
        $this->data['exam_info'] =  ExaminationConfigurationModel::leftJoin('adm_tran_examination as e','e.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')->select('adm_mst_examination_configuration.*','e.exam_type','e.name')->find($examination_configuration_id);
      

        $this->data['examination_configuration_details'] = array();
      
        if($this->data['exam_info']->exam_template_type == 'ns')
        {
          $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->first();
        }
        else
        {
          $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->get();
        }
      
      }
      
      return view(view_teacher.'.lesson_plan.assignment_edit',$this->data);
    }
    
  }


  //----------//
  

  // POP Quiz //
  public function assignQuestionSelection(Request $request, $tlpc_id, $lesson_plan_id, $examination_id = null, $type = null)
  {
    //dd($examination_id);
    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id','ec.examination_configuration_id')->join('adm_mst_examination_lesson_plan as elp', 'elp.examination_id','adm_tran_examination.examination_id')->where('adm_tran_examination.examination_id', $examination_id)->first();

    $examination_configuration_id = $this->data['per_info']->examination_configuration_id;
    $examination_configuration_details_id = $this->data['per_info']->examination_configuration_details_id;
    //dd($this->data['per_info']);
    

    if($request->ajax()) {   
    	if($type == 'new')
    	{
				$examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
        //dd($examination_configuration_details);
        $marks = isset($examination_configuration_details->question_marks) ? $examination_configuration_details->question_marks : 100;

				$questions = new QuestionModel;
				if($request->input('library_id'))
				{
				  $library_id = $request->input('library_id');
				  $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
				    $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

				  });
				}
				$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

				//$examination_configuration_id = $examination_configuration_details->examination_configuration_id;

				/*$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
				  $join->on('ec.examination_name_id','tqt.examination_name_id')
				  ->where('ec.examination_configuration_id',$examination_configuration_id);
				});*/

				if($examination_configuration_details->course_id)
				{

				  $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
            $join->on('ecd.course_id','tqt.courses_id')
            ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
				  });

				}

				$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

				$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
				$join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
				});


				$questions = $questions->whereNull('eq.question_id');
				$questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);


				if($request->input('marks'))
				{
				  $questions = $questions->where('tqt.marks',$request->input('marks'));
				}

				if($request->input('question_difficulty_id'))
				{
				  $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
				}

				// if($cid)
				// {
				//   $questions = $questions->where('tqt.courses_id',$cid);
				// }

        if ($request->input('term_id')) {
          $filteredCourse = Course::from('courses as c')
              ->join('courses as s_c', 'c.mst_courses_id', '=', 's_c.mst_courses_id')
              ->join('adm_trn_term as t', 't.term_id', '=', 's_c.term_id')
              //->where('c.id', $cid)
              ->where('t.term_id', $request->input('term_id'))
              ->pluck('s_c.id'); 
      
          $questions = $questions->whereIn('tqt.courses_id', $filteredCourse);
        }

				if($request->input('question_type_id'))
				{
				  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
				}

        

        if($this->data['per_info']->exam_type != "a"){
          $questions = $questions->where('adm_tran_question.question_type_id','!=', 6);
        }else{
          $questions = $questions->where('adm_tran_question.question_type_id', 6);
        }

        //$lebel_result_arr = DB::select('call Child_to_parent_course_structure('.$lid.')');

        // Infuture Needed // Dont delete

				/*question label checking*/
				/*if(!empty($lebel_result_arr[0]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-0', $lebel_result_arr[0]->course_structure_id);
				}
				if(!empty($lebel_result_arr[1]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-1',$lebel_result_arr[1]->course_structure_id);
				}
				if(!empty($lebel_result_arr[2]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-2',$lebel_result_arr[2]->course_structure_id);
				}
				if(!empty($lebel_result_arr[3]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-3',$lebel_result_arr[3]->course_structure_id);
				}
				if(!empty($lebel_result_arr[4]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-4',$lebel_result_arr[4]->course_structure_id);
				}
				if(!empty($lebel_result_arr[5]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-5',$lebel_result_arr[5]->course_structure_id);
				}
				if(!empty($lebel_result_arr[6]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-6',$lebel_result_arr[6]->course_structure_id);
				}
				if(!empty($lebel_result_arr[7]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-7',$lebel_result_arr[7]->course_structure_id);
				}*/


				//$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,tqt.marks')->get();

        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks')->groupBy('adm_tran_question.question_id')->get(); 

	      //dd($programs);

	      return DataTables::of($programs)	        
	              	->addColumn('marks', function($row){
	                    $btn = '<input type="text" class="form-control" name="weightage['.$row->question_id.']" value="'.$row->marks.'">';
	                    return $btn;
	                })
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    return $btn;
	                })
	              ->addColumn('action', function($row){
	                  $btn = '<div class="d-inline-block">
	                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
	                            <div class="dropdown-menu dropdown-menu-end m-0">
	                              <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.View').' '.__('adminstaticword.Question').'"><i class="text-primary ti ti-eye"></i> View Question</a>
	                            </div>
	                          </div>';	                  
	                  return $btn;
	              })
	              ->rawColumns(['action','question','marks'])
	              ->make(true);
      }
      else
      {
        $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();

        $questions = new QuestionModel;
        if($request->input('library_id'))
        {
          $library_id = $request->input('library_id');
          $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
            $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

          });
        }
        //$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

        //$examination_configuration_id = $examination_configuration_details->examination_configuration_id;
        /*
        $questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
          $join->on('ec.examination_name_id','tqt.examination_name_id')
          ->where('ec.examination_configuration_id',$examination_configuration_id);
        });
        */
        $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

        $questions = $questions->Join('adm_tran_examination_question as eq',function($join) use ($examination_id){
        $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
        });

        $questions = $questions->whereNotNull('eq.question_id');
        $questions = $questions->where('eq.examination_configuration_details_id',$examination_configuration_details_id);
        if($request->input('question_difficulty_id'))
        {
          $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
        }
        if($request->input('course_id'))
        {

          $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
        }
        if($request->input('question_type_id'))
        {
          $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
        }

        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,eq.examination_question_id,eq.weightage as marks')->get(); //tqt.marks,      

        return DataTables::of($programs)
	              ->addIndexColumn()
	              ->addColumn('checkbox', function($row){
	                    $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';	                    
	                    return $btn;
	                })	              
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    
	                    return $btn;
	                })
                  ->addColumn('action', function($row){
                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="javascript:void(0);" class="dropdown-item form-open_question_show" data-action="'.route("ajax.viewQuestion",$row->question_id).'" data-title="'.__('adminstaticword.view_question').'"><i class="text-primary ti ti-eye"></i> View Question</a>
                                <div class="dropdown-divider"></div>

                                <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="'.$row->examination_question_id.'" action="'.route('exam_setup.removeExamQuestion',$row->examination_question_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>
                              </div>
                            </div>';

              
              return $btn;
          })
          ->rawColumns(['action','checkbox','question'])
          ->make(true);
      }        


     return response()->json($records);
    }


    if($request->isMethod('post')) {
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'examination_id' => 'required',
      ]);
      
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }
      DB::beginTransaction();
      try {
        
          $courseSubject=[
            'status'=>'c',
            'validity_type' => 'm',
            'validity' => $request->duration,
            'status' => 'y',
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
       
        $ExaminationQuestionId = ExamLessonPlan::where('examination_id',$examination_id)->update($courseSubject);

        if($ExaminationQuestionId)
        {
          // Course content logic //
          //$sp_call = DB::select("CALL 	cour_exam_examascontain($examination_id, ".$request->input('cid').",  )",array($examination_id, $request->input('cid'), $request->input('lid'), Auth::User()->id));
          /*id = $request->input("cid");
          $lid = $request->input("lid");
          $created_by = Auth::User()->id;
          $exam_course_exam = DB::select('call cour_exam_examascontain('.$examination_id.','.$cid.','.$lid.','.Auth::User()->id.')');
          $updateDate = DB::table('adm_tran_examination as ate')
                      ->join('adm_mst_examination_configuration as amec', 'ate.exam_configuration_id', '=', 'amec.examination_configuration_id')
                      ->where('ate.examination_id', $examination_id)
                      ->update([
                          'ate.start_time' => DB::raw('amec.publish_date'),
                          'ate.end_at' => DB::raw('amec.end_date')
                      ]); 
          */      

          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',"You have successfuly added a quiz");
            return redirect(Route('teacher.lesson_plan.pop_quiz', [$tlpc_id,$lesson_plan_id]));
          }

        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          //return redirect(Route('course_contain_exam_setup'));
          return redirect()->back();
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect()->back();
      }

    }




    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    $this->data['course_list'] = Course::getInfo();
    $this->data['library_list']=LibraryModel::getSelectOption();
    $this->data['title']="Create new question paper";
    $this->data['examination_id'] = $examination_id;
    // $this->data['mst_courses_id'] = $mst_courses_id;
    $this->data['lesson_plan_id'] = $lesson_plan_id;
    $this->data['tlpc_id'] = $tlpc_id;

    
    //$this->data['exam_type'] = $this->data['per_info']->exam_type;
    //$this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');


    $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();

    //dd($this->data['examination_configuration_details']);

    $this->data['examination_configuration_details_get'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

    $this->data['examination_configuration_details_id'] = $this->data['examination_configuration_details']->examination_configuration_details_id;

    $this->data['group_question'] = ExaminationConfigurationDetailsModel::getGroupQuestion($this->data['per_info']->exam_configuration_id,$examination_id);

    //dd($this->data['group_question']);

    $this->data['active'] = count($this->data['group_question'][$this->data['examination_configuration_details_id']]) ? 'assing' : 'new';
    //dd($this->data['active']);
    $this->data['dt_ajax_url'] = route('teacher.lesson_plan.assignQuestionSelection',[$tlpc_id, $lesson_plan_id, $examination_id,'assing']);

    $this->data['dt_ajax_url_new'] = route('teacher.lesson_plan.assignQuestionSelection',[$tlpc_id, $lesson_plan_id, $examination_id,'new']);

    $this->data['terms'] = Terms::getUserTerms('t');

    return view(view_teacher.'.lesson_plan.question_selection',$this->data);
  }

  public function addQuestionSelection(Request $request,$examination_configuration_details_id)
  {
    $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();



    $this->data['course_list'] = Course::getSelectOptionQBank($this->data['examination_configuration_details']->course_id);


    

    $this->data['examination_configuration'] = ExaminationConfigurationModel::join('adm_tran_examination as exa','exa.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')
    ->where('examination_configuration_id', $this->data['examination_configuration_details']->examination_configuration_id)
    ->first();

    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'examination_configuration_details_id' => 'required',
        'question_id' => 'required|array|min:1'], 
        [
          'question_id.required' => 'You must select at least one question.', // Custom error message
          'question_id.min' => 'You must select at least one question.', // Custom error message
        ]);
      if ($validator->fails()) {
        
        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {

          // Session::flash('error',trans('flash.AddErorr'));
          // return redirect(Route('library'));

          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }
      DB::beginTransaction();
      try {
        $examination_id = $request->input('examination_id');
        $weightage_array = $request->input('weightage');
        $question_id_array = $request->input('question_id');

        //dd($weightage_array);

        $cid = $request->input('cid');
        $lid = $request->input('lid');
        foreach ($question_id_array as $key => $value) {
          $courseSubject[]=[
            'examination_configuration_details_id'=>$request->input('examination_configuration_details_id'),
            'examination_id'=>$examination_id,
            'question_id'=>$value,
            'weightage'=>$weightage_array[$key],
            'client_id'=>Auth::User()->client_id,
             'created_by'=>Auth::User()->id
          ];
        }

        $ExaminationQuestionId = ExaminationQuestionModel::insert($courseSubject);
        if($ExaminationQuestionId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',"You have successfuly added a question");
            return redirect()->back()->with('error', trans('flash.AddErorr'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect()->back()->with('error', trans('flash.AddErorr'));
        }

      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect()->back()->with('error', trans('flash.AddErorr'));
      }

    }
    else
    {
			return redirect()
			->back();
    }

   
  }
  // End POP Quiz //

  // Assesment //
  public function assignQuestionSelectionAssesment(Request $request, $tlpc_id, $lesson_plan_id, $examination_id = null, $type = null)
  {
    //dd($examination_id);
    $this->data['per_info'] = ExaminationModel::join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','adm_tran_examination.exam_configuration_id')->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id','ec.examination_configuration_id')->where('adm_tran_examination.examination_id', $examination_id)->first();

    $examination_configuration_id = $this->data['per_info']->examination_configuration_id;
    $examination_configuration_details_id = $this->data['per_info']->examination_configuration_details_id;
    //dd($this->data['per_info']);
    

    if($request->ajax()) {   
    	if($type == 'new')
    	{
				$examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
        //dd($examination_configuration_details);
        $marks = isset($examination_configuration_details->question_marks) ? $examination_configuration_details->question_marks : 100;

				$questions = new QuestionModel;
				if($request->input('library_id'))
				{
				  $library_id = $request->input('library_id');
				  $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
				    $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

				  });
				}
				$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

				//$examination_configuration_id = $examination_configuration_details->examination_configuration_id;

				/*$questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
				  $join->on('ec.examination_name_id','tqt.examination_name_id')
				  ->where('ec.examination_configuration_id',$examination_configuration_id);
				});*/

				if($examination_configuration_details->course_id)
				{

				  $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
            $join->on('ecd.course_id','tqt.courses_id')
            ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
				  });

				}

				$questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

				$questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
				$join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
				});


				$questions = $questions->whereNull('eq.question_id');
				$questions = $questions->where('adm_tran_question.client_id',Auth::User()->client_id);


				if($request->input('marks'))
				{
				  $questions = $questions->where('tqt.marks',$request->input('marks'));
				}

				if($request->input('question_difficulty_id'))
				{
				  $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
				}

				// if($cid)
				// {
				//   $questions = $questions->where('tqt.courses_id',$cid);
				// }

        if ($request->input('term_id')) {
          $filteredCourse = Course::from('courses as c')
              ->join('courses as s_c', 'c.mst_courses_id', '=', 's_c.mst_courses_id')
              ->join('adm_trn_term as t', 't.term_id', '=', 's_c.term_id')
              //->where('c.id', $cid)
              ->where('t.term_id', $request->input('term_id'))
              ->pluck('s_c.id'); 
      
          $questions = $questions->whereIn('tqt.courses_id', $filteredCourse);
        }

				if($request->input('question_type_id'))
				{
				  $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
				}

        

        if($this->data['per_info']->exam_type != "a"){
          $questions = $questions->where('adm_tran_question.question_type_id','!=', 6);
        }else{
          $questions = $questions->where('adm_tran_question.question_type_id', 6);
        }

        //$lebel_result_arr = DB::select('call Child_to_parent_course_structure('.$lid.')');

        // Infuture Needed // Dont delete

				/*question label checking*/
				/*if(!empty($lebel_result_arr[0]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-0', $lebel_result_arr[0]->course_structure_id);
				}
				if(!empty($lebel_result_arr[1]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-1',$lebel_result_arr[1]->course_structure_id);
				}
				if(!empty($lebel_result_arr[2]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-2',$lebel_result_arr[2]->course_structure_id);
				}
				if(!empty($lebel_result_arr[3]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-3',$lebel_result_arr[3]->course_structure_id);
				}
				if(!empty($lebel_result_arr[4]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-4',$lebel_result_arr[4]->course_structure_id);
				}
				if(!empty($lebel_result_arr[5]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-5',$lebel_result_arr[5]->course_structure_id);
				}
				if(!empty($lebel_result_arr[6]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-6',$lebel_result_arr[6]->course_structure_id);
				}
				if(!empty($lebel_result_arr[7]->course_structure_id))
				{
				  $questions =$questions->where('tqt.label-7',$lebel_result_arr[7]->course_structure_id);
				}*/


				//$programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,tqt.marks')->get();

        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,if('.$marks.' <> 100,'.$marks.',tqt.marks) as marks')->groupBy('adm_tran_question.question_id')->get(); 

	      //dd($programs);

	      return DataTables::of($programs)	        
	              	->addColumn('marks', function($row){
	                    $btn = '<input type="text" class="form-control" name="weightage['.$row->question_id.']" value="'.$row->marks.'">';
	                    return $btn;
	                })
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    return $btn;
	                })
	              ->addColumn('action', function($row){
	                  $btn = '';	                  
	                  return $btn;
	              })
	              ->rawColumns(['action','question','marks'])
	              ->make(true);
      }
      else
      {
        $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();

        $questions = new QuestionModel;
        if($request->input('library_id'))
        {
          $library_id = $request->input('library_id');
          $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
            $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

          });
        }
        //$questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

        //$examination_configuration_id = $examination_configuration_details->examination_configuration_id;
        /*
        $questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
          $join->on('ec.examination_name_id','tqt.examination_name_id')
          ->where('ec.examination_configuration_id',$examination_configuration_id);
        });
        */
        $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

        $questions = $questions->Join('adm_tran_examination_question as eq',function($join) use ($examination_id){
        $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
        });

        $questions = $questions->whereNotNull('eq.question_id');
        $questions = $questions->where('eq.examination_configuration_details_id',$examination_configuration_details_id);
        if($request->input('question_difficulty_id'))
        {
          $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
        }
        if($request->input('course_id'))
        {

          $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
        }
        if($request->input('question_type_id'))
        {
          $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
        }

        $programs = $questions->selectRaw('adm_tran_question.question_txt as question_db,qutype.name as type,adm_tran_question.question_id,eq.examination_question_id,eq.weightage as marks')->get(); //tqt.marks,      

        return DataTables::of($programs)
	              ->addIndexColumn()
	              ->addColumn('checkbox', function($row){
	                    $btn = '<input type="checkbox" class="form-check-input all_select" name="question_id['.$row->question_id.']" value="'.$row->question_id.'">';	                    
	                    return $btn;
	                })	              
	               ->addColumn('question', function($row){
	                    $btn = Utils::getReadModeStrOnly(strip_tags($row->question_db)).'</div>';
	                    
	                    return $btn;
	                })
          ->addColumn('action', function($row){
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->question_id.'" </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$row->examination_question_id.'" data-title="'.$row->examination_question_id.'" action="'.route('teacher.lesson_plan.removeExamQuestion',$row->examination_question_id).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>
                        </div>
                      </div>';

              
              return $btn;
          })
          ->rawColumns(['action','checkbox','question'])
          ->make(true);
      }        


     return response()->json($records);
    }


    if($request->isMethod('post')) {
      //dd($request->all());
      $validator = Validator::make($request->all(), [
        'examination_id' => 'required',
      ]);

      $validator->after(function ($validator) use($examination_id,$examination_configuration_id)
      {

        $group_question = ExaminationConfigurationDetailsModel::getGroupQuestion($examination_configuration_id,$examination_id);

        $examination_configuration_details_get = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$examination_configuration_id)->get();
        foreach ($examination_configuration_details_get as $key_psd => $value_psd) {

          if($value_psd->total_number_question != count($group_question[$value_psd->examination_configuration_details_id]))
          {
            $validator->errors()->add('question_count', 'Please assign the required no of questions before generating the exam');

          }
        }

        
      });
      
      if ($validator->fails()) {
        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }
      DB::beginTransaction();
      try {
        
          $courseSubject=[
            'is_examination_paper_generate'=>'on',
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
       
        $ExaminationQuestionId = ExaminationModel::where('examination_id',$examination_id)->update($courseSubject);

        if($ExaminationQuestionId)
        {
          // Course content logic //
          //$sp_call = DB::select("CALL 	cour_exam_examascontain($examination_id, ".$request->input('cid').",  )",array($examination_id, $request->input('cid'), $request->input('lid'), Auth::User()->id));
          /*id = $request->input("cid");
          $lid = $request->input("lid");
          $created_by = Auth::User()->id;
          $exam_course_exam = DB::select('call cour_exam_examascontain('.$examination_id.','.$cid.','.$lid.','.Auth::User()->id.')');*/ 

          // $updateDate = DB::table('adm_tran_examination as ate')
          //   ->join('adm_mst_examination_configuration as amec', 'ate.exam_configuration_id', '=', 'amec.examination_configuration_id')
          //   ->where('ate.examination_id', $examination_id)
          //   ->update([
          //       'ate.start_time' => DB::raw('amec.publish_date'),
          //       'ate.end_at' => DB::raw('amec.end_date')
          //   ]); 
               

          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',"You have successfuly added a assesment");
            return redirect(Route('teacher.lesson_plan.assignment', [$tlpc_id,$lesson_plan_id]));
          }

        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          //return redirect(Route('course_contain_exam_setup'));
          return redirect()->back();
        }

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect()->back();
      }

    }




    $this->data['question_type_option'] = QuestionTypeModel::getSelectOption();
    $this->data['question_difficulty_option'] = QuestionDifficultyModel::getSelectOptionQBank();
    $this->data['course_list'] = Course::getInfo();
    $this->data['library_list']=LibraryModel::getSelectOption();
    $this->data['title']="Create new question paper";
    $this->data['examination_id'] = $examination_id;
    // $this->data['mst_courses_id'] = $mst_courses_id;
    $this->data['tlpc_id'] = $tlpc_id;
    $this->data['lesson_plan_id'] = $lesson_plan_id;
    
    //$this->data['exam_type'] = $this->data['per_info']->exam_type;
    //$this->data['exam_type_arr'] = ['e'=>'e','q'=>'q','a'=>'a'];

    $this->data['exam_type_text'] = __('adminstaticword.exam');

    // if($this->data['per_info']->exam_type == 'q') {
    //   $this->data['exam_type_text'] = __('adminstaticword.Quiz');
    // } else if($this->data['per_info']->exam_type == 'a') {
    //   $this->data['exam_type_text'] = __('adminstaticword.Assignment');
    // }


    $this->data['exam_type_text'] = __('adminstaticword.Assignment');
     $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->first();

     //dd($this->data['examination_configuration_details']);

     $this->data['examination_configuration_details_get'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['per_info']->examination_configuration_id)->get();

    $this->data['examination_configuration_details_id'] = $this->data['examination_configuration_details']->examination_configuration_details_id;

    $this->data['group_question'] = ExaminationConfigurationDetailsModel::getGroupQuestion($this->data['per_info']->exam_configuration_id,$examination_id);

    //dd($this->data['group_question']);

    $this->data['active'] = count($this->data['group_question'][$this->data['examination_configuration_details_id']]) ? 'assing' : 'new';
    //dd($this->data['active']);
    $this->data['dt_ajax_url'] = route('teacher.lesson_plan.assignQuestionSelection',[$tlpc_id, $lesson_plan_id, $examination_id,'assing']);

    $this->data['dt_ajax_url_new'] = route('teacher.lesson_plan.assignQuestionSelection',[$tlpc_id, $lesson_plan_id, $examination_id,'new']);

    $this->data['terms'] = Terms::getUserTerms('t');

    return view(view_teacher.'.lesson_plan.question_selection_assesment',$this->data);
  }

  public function addQuestionSelectionAssesment(Request $request,$examination_configuration_details_id)
  {
    $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();
    //$this->data['course_list'] = Course::getSelectOptionQBank($this->data['examination_configuration_details']->course_id);    

    $this->data['examination_configuration'] = ExaminationConfigurationModel::join('adm_tran_examination as exa','exa.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')
    ->where('examination_configuration_id', $this->data['examination_configuration_details']->examination_configuration_id)
    ->first();

    if($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'examination_configuration_details_id' => 'required',
        'question_id' => 'required|array|min:1'], 
        [
          'question_id.required' => 'You must select at least one question.', // Custom error message
          'question_id.min' => 'You must select at least one question.', // Custom error message
        ]);
      if ($validator->fails()) {
        
        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {
          
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
          
        }
      }
      DB::beginTransaction();
      try {
        $examination_id = $request->input('examination_id');
        $weightage_array = $request->input('weightage');
        $question_id_array = $request->input('question_id');

        //$cid = $request->input('cid');
        //$lid = $request->input('lid');
        foreach ($question_id_array as $key => $value) {
          $courseSubject[]=[
            'examination_configuration_details_id'=>$request->input('examination_configuration_details_id'),
            'examination_id'=>$examination_id,
            'question_id'=>$value,
            'weightage'=>$weightage_array[$key],
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];
        }

        $ExaminationQuestionId = ExaminationQuestionModel::insert($courseSubject);
        if($ExaminationQuestionId)
        {
          DB::commit();

          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.AddedSuccessfully'));
            return redirect()->back()->with('error', trans('flash.AddErorr'));
          }
         
        }
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect()->back()->with('error', trans('flash.AddErorr'));
        }

      }
      catch(\Throwable  $e){ 
        //dd($e);
        DB::rollback(); 
        Session::flash('error',trans('flash.AddErorr'));
        return redirect()->back()->with('error', trans('flash.AddErorr'));
      }

    }
    else
    {
			return redirect()
			->back();
    }

   
  }

  // End Assesment question //


  public function getAjaxQuestion(Request $request,$examination_configuration_details_id)
  {

      $examination_configuration_details = ExaminationConfigurationDetailsModel::where('examination_configuration_details_id',$examination_configuration_details_id)->first();

      $per_info = ExaminationConfigurationModel::join('adm_tran_examination as exa','exa.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')
      ->where('examination_configuration_id', $examination_configuration_details->examination_configuration_id)
      ->first();
      $examination_id = $per_info->examination_id;

     
      if($request->ajax()) {


            $column_list = [
                "1" => 'question_id',
                
                ];
    
            $order = (isset($_REQUEST['order']))?$_REQUEST['order'][0]:['column'=>1, 'dir'=>'desc'];
            //if($order['column']==1) $order['column'] = 2; // skip actions column while ordering
            $orderColumn = $column_list[$order['column']];
    
            $records = array();
            $records["data"] = array();
    
            /* 
             * Custom Actions
             */
            if ($request->input('customActionType') == "group_action") {
                $records["customActionStatus"] = "OK";
                $records["customActionMessage"] = "Group action has been successfully completed. Well done!";
            }
    
            $questions = new QuestionModel;
            if($request->input('library_id'))
            {
              $library_id = $request->input('library_id');
              $questions = $questions->join('adm_trn_library_integrate_question as liq',function($join) use ($library_id){
                $join->on('liq.question_id','adm_tran_question.question_id')->where('liq.library_id',$library_id);

              });
            }
            $questions = $questions->Join('adm_tran_question_tagging as tqt','tqt.question_id','adm_tran_question.question_id');

            $examination_configuration_id = $examination_configuration_details->examination_configuration_id;

            $questions = $questions->Join('adm_mst_examination_configuration as ec',function($join) use($examination_configuration_id){
              $join->on('ec.examination_name_id','tqt.examination_name_id')
              ->where('ec.examination_configuration_id',$examination_configuration_id);
            });

            if($examination_configuration_details->course_id)
            {

              $questions = $questions->Join('adm_mst_examination_configuration_details as ecd',function($join) use($examination_configuration_details_id){
              $join->on('ecd.course_id','tqt.courses_id')
              ->where('ecd.examination_configuration_details_id',$examination_configuration_details_id);
            });

            }

            $questions = $questions->leftJoin('adm_mst_question_type as qutype','qutype.question_type_id','adm_tran_question.question_type_id');

            $questions = $questions->leftJoin('adm_tran_examination_question as eq',function($join) use ($examination_id){
            $join->on('eq.question_id','adm_tran_question.question_id')->where('eq.examination_id',$examination_id);
          });


            $questions = $questions->whereNull('eq.question_id');

            // if($examination_configuration_details->course_id)
            // {
            //   $questions = $questions->where('tqt.courses_id',$examination_configuration_details->course_id);
            // }
            

           


            
            if($request->input('question_difficulty_id'))
            {
              $questions = $questions->where('tqt.question_difficulty_id',$request->input('question_difficulty_id'));
            }

            if($request->input('course_id'))
            {

              $questions = $questions->where('tqt.courses_id',$request->input('course_id'));
            }
            


            if($request->input('question_type_id'))
            {
              $questions = $questions->where('adm_tran_question.question_type_id',$request->input('question_type_id'));
            }


            /*question label checking*/
            if($request->input('label0'))
            {
              $questions =$questions->where('tqt.label-0',$request->input('label0'));
            }
            if($request->input('label1'))
            {
              $questions =$questions->where('tqt.label-1',$request->input('label1'));
            }
            if($request->input('label2'))
            {
              $questions =$questions->where('tqt.label-2',$request->input('label2'));
            }
            if($request->input('label3'))
            {
              $questions =$questions->where('tqt.label-3',$request->input('label3'));
            }
            if($request->input('label4'))
            {
              $questions =$questions->where('tqt.label-4',$request->input('label4'));
            }
            if($request->input('label5'))
            {
              $questions =$questions->where('tqt.label-5',$request->input('label5'));
            }
            if($request->input('label6'))
            {
              $questions =$questions->where('tqt.label-6',$request->input('label6'));
            }
            if($request->input('label7'))
            {
              $questions =$questions->where('tqt.label-7',$request->input('label7'));
            }

           


            $preXhrDt = array();
             
            
    
            $iTotalRecords = $questions->count();
            $iDisplayLength = intval($request->input('length'));
            $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength; 
            $iDisplayStart = intval($request->input('start'));
            $sEcho = intval($request->input('draw'));
    
            $end = $iDisplayStart + $iDisplayLength;
            $end = $end > $iTotalRecords ? $iTotalRecords : $end; 


            $preXhrDt['order'] = $request->order[0]['column'];
            $preXhrDt['order_type'] = $request->order[0]['dir'];
            $preXhrDt['start'] = $request->start;
            $preXhrDt['length'] = $request->length;


            $queryString = http_build_query($preXhrDt);
    
           
            $questions = $questions->orderBy($orderColumn, $order['dir'])->limit($iDisplayLength)->offset($iDisplayStart)->select('adm_tran_question.*','qutype.name as qutype_name','tqt.marks')->groupBy('adm_tran_question.question_id')->get();

            //print_r($questions);die;
            $i = $iDisplayStart;
            $status_list = [
            'y' => ['color'=>'green','label'=>'Active'],
            'n' => ['color'=>'red','label'=>'Inactive'],
            ];

            foreach ($questions as $key => $question) {

                $actions = "";
                $view = "";
                $edit ="";
                $delete = "";
                $status = $status_list[$question->is_active];
                

                  $view .='<a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="'.$question->question_id.'">
                   <i class="fa fa-binoculars" aria-hidden="true"></i></a>';
                  $edit .= '';

                  $delete .= '';

                  $marks = $examination_configuration_details->question_marks ? $examination_configuration_details->question_marks : $question->marks;
                

                $records["data"][] = [
               
                  
                  '<input type="checkbox" name="question_id['.$key.']" class="all_check checkBox" value="'.$question->question_id.'">',

                  '<h5>'.$question->qutype_name.'</h5><br><div class="math-equation">'.Utils::getReadModeStrOnly(strip_tags($question->question_txt)).'</div>',

                  '<input value="'.$marks.'"  name="weightage['.$key.']" type="text" class="form-control clear_txt" placeholder=""/>',
                  
                  
                         

                 
                  $delete.' '.$view.' '.$edit
                ];
            }
    
            $records["draw"] = $sEcho;
            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;
    
           // echo json_encode($records);

           return response()->json($records);
        }
  }

  public function removeExamQuestion(Request $request,$examination_question_id)
  {

    if($request->ajax() || $request->isMethod('post'))
    {

      $per_info=ExaminationQuestionModel::find($examination_question_id);
      $question = QuestionModel::where('question_id', $per_info->question_id)
                    ->first();
      DB::beginTransaction();
      try {
        $is_delete = ExaminationQuestionModel::where('examination_question_id',$examination_question_id)->delete();

        if($is_delete)
        {
          ActivityLog::create_activity_log('delete', 'Exam Question', $examination_question_id);
          DB::commit();
          $success_message = 'You have successfully deleted the question: ' . strip_tags($question->question_txt);

          if($request->ajax())
          {
            return response()->json(['success_details' => $success_message]);
          }
          else
          {
            Session::flash('success',trans('flash.DeletedSuccessfully'));
            return redirect(Route('teacher.lesson_plan.assignQuestionSelection',$per_info->examination_id));

          }
        }
        else
        {
          if($request->ajax())
          {
            return false;
          }

          Session::flash('error',trans('flash.DeletedError'));
          return redirect(Route('teacher.lesson_plan.assignQuestionSelection',$per_info->examination_id));
        }  

      }
      catch(\Throwable  $e){ 
        DB::rollback(); 
        return back();
      }
    }
    else
    {
      Session::flash('error',trans('flash.DeletedError'));
      return redirect(Route('teacher.course_contain_exam_setup'));
    };
  }

  public function examConfiguationAjax(Request $request)
  {

    $this->data = array(
      'examination_name' => $request->examination_name,
      'exam_config_type' => $request->exam_config_type,
      'exam_template_type' => $request->exam_template_type,
      'schedule_type'=>$request->schedule_type,
      'number_of_section' => $request->number_of_section?$request->number_of_section:2,
    );
  	$this->data['examination_configuration_details'] = NULL;
  	$this->data['exam_info'] = NULL;
     /* Edit info */


  	if(!empty($request->examination_configuration_id))
  	{
  		$examination_configuration_id = $request->examination_configuration_id;
  		$this->data['exam_info'] =  ExaminationConfigurationModel::leftJoin('adm_tran_examination as e','e.exam_configuration_id','adm_mst_examination_configuration.examination_configuration_id')->select('adm_mst_examination_configuration.*','e.exam_type','e.name')->find($examination_configuration_id);
     

  		$this->data['examination_configuration_details'] = array();
  	
  		if($this->data['exam_info']->exam_template_type == 'ns')
  		{
  		  $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->first();
  		}
  		else
  		{
  		  $this->data['examination_configuration_details'] = ExaminationConfigurationDetailsModel::where('examination_configuration_id',$this->data['exam_info']->examination_configuration_id)->get();
  		}
  	}

   
  	$this->data['exam_type'] = $request->exam_type;
  	$this->data['exam_type_text'] = __('adminstaticword.exam');
  	if($request->exam_type == 'quiz') {
  		$this->data['exam_type_text'] = __('adminstaticword.Quiz');
  	} else if($request->exam_type == 'assignment') {
  		$this->data['exam_type_text'] = __('adminstaticword.Assignment');
  	}

    $this->data['client_course'] = Course::getClientCourse();

    //dd($request->examination_name_id,$request->exam_config_type,$request->exam_template_type);
    if($request->exam_config_type && $request->exam_template_type)
    {
      if($request->exam_type == 'q'){
        $returnHTML = view(view_teacher.'.lesson_plan.exam_configuration', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
      } else if($request->exam_type == 'a') {
        $returnHTML = view(view_teacher.'.lesson_plan.exam_configuration_for_assignment', $this->data)->render();// or method that you prefere to return data + RENDER is the key here
      }
      
      return response()->json(array('success' => true, 'html'=>$returnHTML) );
    }
  	else
  	{
  		return response()->json(array('success' => false, 'html'=>'') );
  	}   
  }

  public function createPOPQuiz(Request $request, $tlpc_id, $lesson_plan_id)
  {
    
    $client_id = Auth::user()->client_id;
    $user_id = Auth::user()->id;
    try { 
      $pendingQuiz = ExaminationModel::join('adm_mst_examination_lesson_plan as elp','elp.examination_id','adm_tran_examination.examination_id')->where(['elp.lesson_plan_id' => $lesson_plan_id, 'elp.status' => 'p','elp.client_id' => Auth::user()->client_id, 'elp.exam_type' => 'q'])->first();
      //dd($pendingQuiz);
      if(isset($pendingQuiz) && !empty($pendingQuiz)){
        return redirect()->route('teacher.lesson_plan.assignQuestionSelection', [$tlpc_id, $lesson_plan_id, $pendingQuiz->examination_id]);
      }
      
      DB::beginTransaction();      
      // One configuration will be set predefined statically for POP Quiz.
      $checkConfig = ExaminationConfigurationModel::where(['is_pop_quiz' => 'y', 'client_id' => 1])->first();
      
      if(!empty($checkConfig)){

        $getPOPQuiz = ExamLessonPlan::where(['lesson_plan_id' => $lesson_plan_id,'adm_mst_examination_lesson_plan.client_id' => Auth::user()->client_id, 'adm_mst_examination_lesson_plan.exam_type' => 'q' ])->orderBy('examination_lesson_plan_id', 'desc')->first();
        if(!empty($getPOPQuiz)){
          $name = $getPOPQuiz->pop_quiz_order_number + 1;
        } else {
          $name = 1;
        }

        $examData = [
          'examination_name_id'=> 1,
          'publish_time'=> null,
          'exam_configuration_id'=> $checkConfig->examination_configuration_id,
          'exam_type'=>'q',
          'name'=>'Quiz '.$name,
          'client_id'=>Auth::User()->client_id,
          'created_by'=>Auth::User()->id,
          'is_lesson_plan' => 'y'
        ];

    		//Insert exam data and return insert id
    		$examId = ExaminationModel::insertGetId($examData);

        if($examId){

          $popQuizData = [
            'lesson_plan_id'=> $lesson_plan_id,
            'examination_id'=> $examId,
            'pop_quiz_order_number'=> $name,
            'client_id'=>Auth::User()->client_id,
            'created_by'=>Auth::User()->id
          ];

          $result = ExamLessonPlan::insertGetId($popQuizData);         

        } 

        if($result){
          DB::commit();
          return redirect()->route('teacher.lesson_plan.assignQuestionSelection', [$tlpc_id, $lesson_plan_id, $examId]);
        } else {
          Session::flash('error',"MIssing Configuration");
          return redirect()->back()->with('error', 'MIssing Configuration!');
        }

      } else {
        Session::flash('error',"MIssing Configuration");
        return redirect()->back()->with('error', 'MIssing Configuration!');
      }

    }
    catch(\Throwable  $e){
      //dd($e);
      DB::rollback(); 
      Session::flash('error',"MIssing Configuration");
      return redirect()->back()->with('error', 'MIssing Configuration!');
    }
    
  
  }

  public function getCoDesc(Request $request)
  {
    try {
      $mst_courses_id = $request->input('mst_courses_id');
      $lesson_plan_id = $request->input('lesson_plan_id');

      $lesson_plan_cos = CoModel::from('adm_mst_co as co')
          ->Leftjoin('adm_tran_lesson_plan_cos', function($join) use ($lesson_plan_id) {
              $join->on('co.co_id', '=', 'adm_tran_lesson_plan_cos.co_id')
                ->where('adm_tran_lesson_plan_cos.lesson_plan_id', $lesson_plan_id);
          })
          ->where('co.client_id', Auth::user()->client_id)
          ->where('co.mst_courses_id', $mst_courses_id)
          ->groupBy('co.co_id', 'adm_tran_lesson_plan_cos.lesson_plan_cos_id', 'co.co_order', 'co.description')
          ->orderBy('co.co_order', 'asc')
          ->selectRaw("
              adm_tran_lesson_plan_cos.lesson_plan_cos_id,
              co.co_id,
              CONCAT('CO', co.co_order) as name,
              co.description
          ")
          ->get();

            // dd($lesson_plan_cos);

        $data = [
          'cos' => $lesson_plan_cos
        ];

        $formHtml = view(view_teacher . '.lesson_plan.co', $data)->render();

        return response()->json([
            'html' => $formHtml, 
            'action' => route('ajax.getCoDesc'),
            'success' => true
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to load course outcomes: ' . $e->getMessage(),
            'success' => false
        ]);
    }
  }


}