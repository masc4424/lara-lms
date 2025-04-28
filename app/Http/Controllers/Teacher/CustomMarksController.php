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
              $btn = '<a href="'.route('teacher.custom-marks.assesment_student', ['cid' => $cid, 'mshid' => $mshid, 'msid' => $row->tran_gc_marking_scheme_id]).'" class="btn btn-primary btn-sm">View</a>';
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



}