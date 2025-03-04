<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\Course;
use App\common\Utils;
use DateTime;
use DataTables;


class LessonPlanController extends Controller
{
    public function index(Request $request)
    {
      return view(view_teacher.'.lesson_plan.index'); 
          
    }
    public function course_select(Request $request)
    {
      return view(view_teacher.'.lesson_plan.course_selection'); 
          
    }
    public function lesson_plan_index(Request $request)
    {
      return view(view_teacher.'.lesson_plan.lesson_plan_index'); 
          
    }
    public function create_lesson_plan(Request $request)
    {
      return view(view_teacher.'.lesson_plan.create_lesson_plan'); 
          
    }
    public function pop_quiz(Request $request)
    {
      return view(view_teacher.'.lesson_plan.pop_quiz_create'); 
          
    }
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