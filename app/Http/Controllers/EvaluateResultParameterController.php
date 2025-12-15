<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use App\Terms;
use App\AcademicStructModel;

use DataTables;
use DB;
use Auth;
use Validator;
use App\common\Utils;

use App\QuestionModel;
use App\QuestionOptionModel;
use App\ParagraphContainModel;
use App\SectionModel;
use App\SemesterTypeModel;
use Session;
use App\UniversityProgramModel;
use App\CourseTypeModel;
use App\Course;
use App\MstCourse;
use App\ResultFormateHeaderModel;
use App\Models\MarkingSchemeHeader;
use App\Models\ResultFormateMarksDivision;
use App\Models\MarkingSchemeCourseMaster;
use App\CourseCategoryModel;
use App\CommonModel;
use App\Models\ActivityLog;

class EvaluateResultParameterController extends Controller
{
	public function index(Request $request)
  {
    if(!permissionCheck(['evaluate_result_parameter','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();   
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $program_id = $request->input('program_id');
    if ($request->ajax()) {
      try {
        $courses = MstCourse::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'adm_mst_courses.mst_courses_id')
          ->join('courses', 'courses.mst_courses_id', 'adm_mst_courses.mst_courses_id')
          ->leftjoin('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
          ->leftJoin('adm_mst_result_formate_marks_divition as rfmd', 'rfmd.course_id', '=', 'courses.id')
          ->leftJoin('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'rfmd.result_formate_header_id')
          ->leftJoin('adm_gc_marking_scheme_mst_course as msc', 'msc.mst_course_id', '=', 'courses.mst_courses_id')
          ->leftJoin('adm_mst_gc_marking_scheme_header as msh', 'msh.gc_marking_scheme_header_id', '=', 'msc.gc_marking_scheme_header_id')
          ->where('adm_mst_courses.client_id', Auth::User()->client_id)
          ->where('adm_mst_courses.is_exam_paper','y');
    
        if ($request->university_program_id) {
          $courses->where('upc.university_program_id', $request->university_program_id);
        }
        if ($request->program_id) {
          $courses->where('upcs.program_id', $request->program_id);
        }
        if($request->course_id) {
          $courses = $courses->where('courses.id', $request->course_id);
        }
        if($request->code) {
          $courses = $courses->where('adm_mst_courses.course_code','like','%'.$request->code.'%');
        }
        if($request->course_type) {
          $courses = $courses->where('adm_mst_courses.course_type_id',$request->course_type);
        }
        if($request->gc_marking_scheme_header_id) {
          if($request->gc_marking_scheme_header_id == 'no_marking_scheme_applied') {
            $courses = $courses->whereNull('msc.gc_marking_scheme_header_id');
          } else {
              $courses = $courses->where('msc.gc_marking_scheme_header_id', $request->gc_marking_scheme_header_id);
          }
        }
        if($request->result_formate_header_id) {
          if($request->result_formate_header_id == 'no_grading_scheme_applied') {
            $courses = $courses->whereNull('rfh.result_formate_header_id');
          } else {
              $courses = $courses->where('rfh.result_formate_header_id', $request->result_formate_header_id);
          }
        }
        if($request->course_category_id)
        {
          $courses =$courses->where('adm_mst_courses.course_category_id',$request->course_category_id);
        }

        $courses = $courses->select([
          'adm_mst_courses.mst_courses_id as id',
          'adm_mst_courses.academic_struct_id',
          'adm_mst_courses.course_code',
          'adm_mst_courses.title',
          'adm_mst_courses.is_active',
          'rfh.result_formate_header_id',
          //'rfmd.result_formate_marks_divition_id',
          'rfh.name as result_format_name',
          'msc.gc_marking_scheme_header_id',
          'msh.name as marking_scheme_name',
      ])
      ->groupBy('adm_mst_courses.mst_courses_id');
    if(permissionCheck(['evaluate_result_parameter_grading_scheme', 'All Permission'])){
      $evaluate_result_parameter_grading_scheme = true;
    } else{
      $evaluate_result_parameter_grading_scheme = false;
    }
    if(permissionCheck(['evaluate_result_parameter_marking_scheme', 'All Permission'])){
      $evaluate_result_parameter_marking_scheme = true;
    } else{
      $evaluate_result_parameter_marking_scheme = false;
    }
    return DataTables::of($courses)
      ->addIndexColumn()
      ->addColumn('title', function($row){
          return $row->title;
      })
      ->addColumn('grading_scheme', function($row) use($evaluate_result_parameter_grading_scheme){
        if($row->result_formate_header_id){
          return $row->result_format_name ?? '-';
        } else {
          if($evaluate_result_parameter_grading_scheme){
            return '<a href="javascript:void(0);" class="btn btn-sm btn-primary form-open" data-action="'.route("evaluate_result_parameter.add_grading_scheme",$row->id).'" data-title="'.__('adminstaticword.Add').' '.__('adminstaticword.Grading_Scheme').'">'.__('adminstaticword.Add').'</a>';
          }else{
            return '-';
          }
        }
      })
      ->addColumn('marking_scheme', function($row) use($evaluate_result_parameter_marking_scheme){
        if($row->gc_marking_scheme_header_id){
          return $row->marking_scheme_name ?? '-';
        } else {
          if($evaluate_result_parameter_marking_scheme){
            return '<a href="javascript:void(0);" class="btn btn-sm btn-primary form-open" data-action="'.route("evaluate_result_parameter.add_marking_scheme",$row->id).'" data-title="'.__('adminstaticword.Add').' '.__('adminstaticword.MarkingScheme').'">'.__('adminstaticword.Add').'</a>';
          } else{
            return '-';
          }
        }
      })
      ->rawColumns(['title','grading_scheme','marking_scheme'])
      ->make(true);
      } catch(Exception $e) {
          return null;
      }     
    }
    else {
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['course_types'] = CourseTypeModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      $this->data['grding_scheme'] = ResultFormateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      $this->data['marking_scheme'] = MarkingSchemeHeader::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      $this->data['course_category_list'] = CourseCategoryModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      $this->data['total_grading_scheme_course'] = Course::leftJoin('adm_mst_result_formate_marks_divition as rfmd', 'rfmd.course_id', '=', 'courses.id')
        ->where('courses.client_id', Auth::user()->client_id)
        ->whereNull('rfmd.result_formate_marks_divition_id')
        ->groupBy('courses.id')
        ->get()
        ->count();
      $this->data['total_marking_scheme_course'] = Course::leftJoin('adm_gc_marking_scheme_mst_course as msc', 'msc.mst_course_id', '=', 'courses.mst_courses_id')
          ->where('courses.client_id', Auth::user()->client_id)
          ->whereNull('msc.gc_marking_scheme_header_id')
          ->count();
      $this->data['program_id'] = $program_id;
      return view(theme_admin.'.evaluate_result_parameter.index', $this->data);
    }
  }

	public function gradingSchemeAdd(Request $request, $id)
  {
    if(!permissionCheck(['evaluate_result_parameter_grading_scheme','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if ($request->isMethod('post')) {
      $rule = [
        'result_formate_header_id' => 'required'
      ];

      $validator = Validator::make($request->all(), $rule);

      if ($validator->fails()) {
        if ($request->ajax()) {
          return response()->json([
            'errors' => $validator->errors()
          ]);
        }
        return back()->withErrors($validator)->withInput();
      } else {
          DB::beginTransaction();
          try {
              $course = Course::findOrFail($id);
              $query = MstCourse::where('mst_courses_id',$id)->update(['result_formate_header_id'=>$request->result_formate_header_id]);
              DB::commit();

              $successMsg = trans('flash.Assigned', ['module' => __('adminstaticword.Grading_Scheme')]);
              $successDetails = trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.Grading_Scheme') . ' for ' . $course->title]);

              if ($request->ajax()) {
                return response()->json([
                  'success' => trans('flash.Assigned', ['module' => __('adminstaticword.Grading_Scheme')]),
                  'success_details' => trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.Grading_Scheme') . ' for ' . $course->title]),
                  'redirect_url' => route('evaluate_result_parameter')
                ]);
              }

              Session::flash('success', $successMsg);
              Session::flash('success_details', $successDetails);
              return redirect()->route('evaluate_result_parameter');

            } catch (\Exception $e) {
                DB::rollBack();
                if ($request->ajax()) {
                  return response()->json(['error' => $e->getMessage()]);
                }
                return back()->with('error', $e->getMessage());
            }
        }
    } else {
        $this->data['grding_scheme'] = ResultFormateHeaderModel::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->get();
        $formHtml = view(theme_admin . '.evaluate_result_parameter.grading_form', $this->data)->render();
        return response()->json(['html' => $formHtml,'action' => route('evaluate_result_parameter.add_grading_scheme', $id)]);
    }
  }


  public function markingSchemeAdd(Request $request, $id)
  {
    if(!permissionCheck(['evaluate_result_parameter_marking_scheme','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if ($request->isMethod('post')) {
      $rule = [
        'gc_marking_scheme_header_id' => 'required'
      ];

      $validator = Validator::make($request->all(), $rule);

      if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
          DB::beginTransaction();
          try {
            $course = Course::findOrFail($id);
            $mstcourse_id = $course->mst_courses_id;

            $query = MarkingSchemeCourseMaster::create([
              'gc_marking_scheme_header_id' => $request->gc_marking_scheme_header_id,
              'mst_course_id' => $mstcourse_id,
              'client_id' => Auth::user()->client_id,
              'is_active' => 'y',
              'created_by' => Auth::id(),
              'created_at' => now(),
            ]);


            // dd($query);
            DB::commit();

            $successMsg = trans('flash.Assigned', ['module' => __('adminstaticword.MarkingScheme')]);
            $successDetails = trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.MarkingScheme') . ' for ' . $course->title]);

            if ($request->ajax()) {
              return response()->json([
                'success' => trans('flash.Assigned', ['module' => __('adminstaticword.MarkingScheme')]),
                'success_details' => trans('flash.AddedSuccessfully', ['title' => __('adminstaticword.MarkingScheme') . ' for ' . $course->title]),
                'redirect_url' => route('evaluate_result_parameter')
              ]);
            }

            Session::flash('success', $successMsg);
            Session::flash('success_details', $successDetails);
            return redirect()->route('evaluate_result_parameter');
          } catch (\Exception $e) {
              DB::rollBack();
              return back()->with('error', $e->getMessage());
          }
      }
    } else {
        $this->data['marking_scheme'] = MarkingSchemeHeader::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->get();
        $formHtml = view(theme_admin . '.evaluate_result_parameter.marking_form', $this->data)->render();
        return \Response::json(['html' => $formHtml, 'action' => route('evaluate_result_parameter.add_marking_scheme', $id)]);
    }
  }

}
