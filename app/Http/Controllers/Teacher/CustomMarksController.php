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
        ->where('courses.client_id', '=' , Auth::User()->client_id)
        ->groupBy('courses.id');

        

        if($request->input('search.value')){
          $courses = $courses->get();
        }
        // ->get();

        // dd($courses);
        // if($request->is_elective_course)
        // {
        //   $courses =$courses->where('courses.is_elective_course',$request->is_elective_course);
        // }

        // if(!empty($parentChildAccount))
        // {
        //   $courses = $courses->whereIn('courses.academic_struct_id',$parentChildAccount);
        // }
                    
                    
        // $courses =  $courses->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
        //   ->selectRaw("'' as instructors")
        //   ->groupBy('courses.id');

          // if($request->input('search.value')){
          //   $courses = $courses->get();
          // }


      // $courses = Course::all();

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
            $btn = '<a href="'.route('teacher.custom-marks.assessment', ['cid' => $row->id, 'mshid' => $row->gc_marking_scheme_header_id]).'" class="btn btn-primary">View</a>';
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

  public function assessment(Request $request, $cid=Null, $mshid=Null)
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
            $btn = '<a href="'.route('teacher.custom-marks.assessment', ['course_id' => $row->id]).'" class="btn btn-primary">View</a>';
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
}