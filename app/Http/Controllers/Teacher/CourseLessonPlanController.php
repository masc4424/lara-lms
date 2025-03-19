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

class CourseLessonPlanController extends Controller
{
  public function lessonPlan(Request $request, $id)
  {
    $user_id = Auth::id();

    $this->data['lesson_plans'] = DB::table('adm_tran_lesson_plan as lp')
        ->join('adm_tran_teacher_lesson_plan_course_session as cs', 'lp.lesson_plan_id', '=', 'cs.lesson_plan_id')
        ->join('adm_tran_teacher_lesson_plan_course as tlpc', 'cs.teacher_lesson_plan_course_id', '=', 'tlpc.teacher_lesson_plan_course_id')
        ->join('courses', 'courses.mst_courses_id', '=', 'tlpc.mst_courses_id') // Match courses.mst_courses_id
        ->leftJoin('adm_tran_lesson_plan_units as lu', 'lp.lesson_plan_id', '=', 'lu.lesson_plan_id')
        ->leftJoin('adm_tran_lesson_plan_cos as cos', 'lp.lesson_plan_id', '=', 'cos.lesson_plan_id')
        ->leftJoin('adm_tran_lesson_plan_blooms_taxonomy as bl', 'lp.lesson_plan_id', '=', 'bl.lesson_plan_id')
        ->where('lp.client_id', Auth::user()->client_id)
        ->where('courses.id', $id) // Ensure matching course id
        ->select(
            'lp.lesson_plan_id',
            'lp.module_title',
            DB::raw('COUNT(DISTINCT lu.lesson_plan_units_id) as unit_count'),
            DB::raw('COUNT(DISTINCT cos.lesson_plan_cos_id) as cos_count'),
            DB::raw('COUNT(DISTINCT bl.lesson_plan_blooms_taxonomy_id) as blooms_count')
        )
        ->groupBy('lp.lesson_plan_id', 'lp.module_title')
        ->get();

    $this->data['lesson_plan_count'] = $this->data['lesson_plans']->count();
    $this->data['custom_js'] = 'view_details.js';
    $this->data['row'] = Course::find($id);
    $this->data['mst_courses_id'] = $this->data['row']->mst_courses_id;
    $this->data['title'] = __('adminstaticword.LessonPlan');
    $this->data['tab_content'] = view(view_teacher.'.course.tabs.lesson_plan', $this->data)->render();
    
    return view(view_teacher.'.course.form', $this->data);
  }


  public function showSideModal(Request $request)
  {
    try {
      $returnHTML = view(view_teacher . '.course.tabs.view_details_side_modal')->render();
      return response()->json([ 'success' => true, 'html' => $returnHTML ]);
    } catch (Exception $e) {
      \Log::error('showSideModal Error: ' . $e->getMessage());
      return response()->json(['success' => false, 'errors' => 'Failed to load modal.'], 500);
    }
  }
}