<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;


use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use App\Course;
use App\Models\MarkingSchemeHeader;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeCourse;
use DB;
use DataTables;
use Log;
use App\RubricModel;


use Illuminate\Http\Request;

class CourseMarkingSchemeController extends Controller
{
  public function evaluation_marking(Request $request, $id)
  {

    $this->data['scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();

    $this->data['row'] = Course::find($id);
    $this->data['selected_marking_scheme'] = MarkingSchemeCourse::select(
      'adm_gc_marking_scheme_course.*',
      'adm_mst_gc_marking_scheme_header.name as scheme_name'
    )
    ->join('adm_mst_gc_marking_scheme_header', 'adm_gc_marking_scheme_course.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
    ->where('course_id', $id)
    ->first();
   
    if ($this->data['selected_marking_scheme']) {
      $marking_scheme_data = MarkingScheme::getMarschemeDetails($this->data['selected_marking_scheme']->gc_marking_scheme_header_id, $id);
      $this->data['initial_marking_scheme'] = view(view_teacher.'.course.tabs.course_marking_scheme_ajax', [
          'marking_scheme' => $marking_scheme_data,
          'course_id' => $id,
      ])->render();
    }

    $this->data['marking_scheme_count'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
    $this->data['title'] = __('adminstaticword.MarkingScheme');
    $this->data['custom_js'] = 'course_marking_scheme.js';
    $this->data['tab_content'] = view(view_teacher.'.course.tabs.course_marking_scheme', $this->data)->render();

    return view(view_teacher.'.course.form', $this->data); 
  }

  public function create_rubric(Request $request, $id, $tran_gc_marking_scheme_id=null)
  {
    if($request->isMethod('post')) {
      $request->validate([
        'course_id' => 'required',
        'tran_gc_marking_scheme_id' => 'required',
        'criterion_name' => 'required',
        'criterion_point' => 'required',
        'criterion_description' => 'required',
      ]);

      try {           
        $data = [];
        foreach ($request->criterion_name as $key => $name) {
          $data[] = [
            'course_id' => $request->course_id,
            'tran_gc_marking_scheme_id' => $request->tran_gc_marking_scheme_id,
            'name' => $name,
            'points' => $request->criterion_point[$key],
            'description' => $request->criterion_description[$key],
            'client_id' => Auth::user()->client_id,
            'created_by' => Auth::user()->id,
          ];
        }

        // dd($data);
        DB::table('adm_tran_rubric')->insert($data);

        return response()->json([
          'success' => true,
          'message' => 'Rubric saved successfully',
          'redirect_url' => route('teacher.course.evaluation_marking', $request->course_id)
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
      $this->data['id'] = $id;
      $cor = Course::find($id);
      $this->data['row'] = $cor;
      $this->data['title'] = __('adminstaticword.Settings');
      $this->data['custom_js'] = 'course_marking_rubric.js';
      $this->data['tran_gc_marking_scheme_id'] = $tran_gc_marking_scheme_id;
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_rubric', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function getRubricRowTemplate(Request $request, $id)
  {
    $this->data['i'] = $request->i;
    $this->data['id'] = $id;
    return view(view_teacher.'.course.tabs.get_rubric_row_template', $this->data);
  }

  public function rubricDetailsInfo(Request $request, $msc_id = null)
  {
    try {
        $course_id = $request->course_id;
        $course_details = Course::where('id', $course_id)->select('title')->first();
        $nevigate_type = $request->nevigate_type;
        $singleMscDetails = MarkingScheme::singleMscDetails($msc_id, $nevigate_type);
        $rubrics = DB::table('adm_tran_rubric')
          ->where('tran_gc_marking_scheme_id', $msc_id)
          ->select(
              'rubric_id',
              'name',
              'description',
              'points'
          )
          ->get();

        if ($rubrics->isEmpty()) {
          $returnHTML = view(view_teacher.'.course.tabs.msc_rubrics_side_modal', [
              'singleMscDetails' => $singleMscDetails,
              'rubrics' => collect([]),
              'course' => $course_details
          ])->render();
        } else {
          $returnHTML = view(view_teacher.'.course.tabs.msc_rubrics_side_modal', [
              'singleMscDetails' => $singleMscDetails,
              'rubrics' => $rubrics,
              'course' => $course_details
          ])->render();
        }

        return response()->json([
          'success' => true,
          'html' => $returnHTML,
          'marking_scheme' => $singleMscDetails,
          'rubrics' => $rubrics
        ]);

    } catch (Exception $e) {
        \Log::error('SchemeDetailsInfo Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'errors' => "An error occurred while fetching scheme details."
        ], 500);
    }
  }

  public function schemeDetailsInfo(Request $request, $msc_id= null){
    try {
      $nevigate_type = $request->nevigate_type;
      $this->data['singleMscDetails'] = MarkingScheme::singleMscDetails($msc_id,$nevigate_type);
      //dd($this->data['singleMscDetails']);
      $returnHTML = view(view_teacher.'.course.tabs.msc_side_modal', $this->data)->render();
      return response()->json(array('success' => true, 'html'=>$returnHTML) );
    } catch (\Throwable $e) {    
      return response()->json(['errors' => "Some error occurred!"]);
    }
  }
}
