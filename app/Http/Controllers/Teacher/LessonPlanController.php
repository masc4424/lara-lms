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

}