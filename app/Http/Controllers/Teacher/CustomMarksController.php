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

use App\Helpers\ImageHelper;
use App\OMPRoutineModel;
use App\Terms;
use App\SemesterTypeModel;


class CustomMarksController extends Controller
{
  public function index(Request $request)
  {
    if ($request->ajax()) 
    {
      $courses = Course::all();

      return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('code', function ($row) {
            return $row->course_code;
        })
        ->addColumn('course_name', function ($row) {
            return $row->title;
        })
        ->addColumn('action', function ($row) {
            // $btn = '<a href="'.route('teacher.custom-marks.assessment', $row->id).'" class="btn btn-primary" data-id="'.$row->id.'" data-action="'.route('teacher.custom-marks.assessment', $row->id).'">View</a>';\
            $btn = '<a href="'.route('teacher.custom-marks.assessment', ['course_id' => $row->id]).'" class="btn btn-primary">View</a>';
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    } 
    else 
    {
      $client_id = auth()->user()->client_id;
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['semesters'] = SemesterTypeModel::where(['client_id' => $client_id, 'is_active' => 'y'])->get();

      return view(view_teacher.'.custom_marks.index', $this->data);
    }
  }

  public function assessment(Request $request)
  {
    if ($request->ajax()) 
    {
      $courses = Course::all();

      return DataTables::of($courses)
        ->addIndexColumn()
        ->addColumn('assessment_name', function ($row) {
            return $row->title;
        })
        ->addColumn('status', function ($row) {
            return $row->status;
        })
        ->addColumn('action', function ($row) {
            $btn = '<a href="'.route('teacher.custom-marks.assesment_student', ['course_id' => $row->id]).'" class="btn btn-primary">View</a>';
            return $btn;
        })
        ->rawColumns(['action'])
        ->make(true);
    }
    else 
    {
      $courseId = $request->input('course_id');
      $selectedCourse = Course::find($courseId);
      $this->data['courseName'] = $selectedCourse->title;

      return view(view_teacher.'.custom_marks.assessment', $this->data);
    }
  }

  public function assessment_student(Request $request)
  {
    // if ($request->ajax()) 
    // {
    //   $courses = Course::all();

    //   return DataTables::of($courses)
    //     ->addIndexColumn()
    //     ->addColumn('assessment_name', function ($row) {
    //         return $row->title;
    //     })
    //     ->addColumn('status', function ($row) {
    //         return $row->status;
    //     })
    //     ->addColumn('action', function ($row) {
    //         $btn = '<a href="'.route('teacher.custom-marks.assessment', ['course_id' => $row->id]).'" class="btn btn-primary">View</a>';
    //         return $btn;
    //     })
    //     ->rawColumns(['action'])
    //     ->make(true);
    // }
    // else 
    // {
      $courseId = $request->input('course_id');
      $selectedCourse = Course::find($courseId);
      $this->data['courseName'] = $selectedCourse->title;

      return view(view_teacher.'.custom_marks.assessment_student', $this->data);
    // }
  }
}