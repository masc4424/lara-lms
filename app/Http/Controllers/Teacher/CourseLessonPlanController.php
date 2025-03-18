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
    $userId = Auth::User()->id;
    $course = Course::find($id);
  
    $this->data['custom_js'] = 'view_details.js';
    $this->data['row'] = $course;
    $this->data['title'] = __('adminstaticword.LessonPlan');

    if ($request->ajax()) {
      
        return \Response::json(['html' => 'Your HTML content here']);
    } else {
    
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.lesson_plan', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data);
    }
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