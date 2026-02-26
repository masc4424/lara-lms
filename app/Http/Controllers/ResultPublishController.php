<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Auth;
use Redirect;
use Session;

use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;
use App\SectionModel;

use App\CommonModel;
use App\Models\UniversityProgramCourseModel;
use App\Models\ActiveCourseStudentGrade;
use App\AcademicStructModel;

class ResultPublishController extends Controller
{
  public function index(Request $request, $param = null)
  { 
    $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
      try
      {
        if (!$request->term_id || !$request->university_program_id || !$request->program_id) {
          return DataTables::of(collect([]))
            ->addIndexColumn()
            ->rawColumns([])
            ->make(true);
        }

        $data = ActiveCourseStudentGrade::join('adm_tran_course_student as cs', function($join) {
                  $join->on('cs.term_id', '=', 'adm_tran_course_student_grade.term_id')
                    ->on('cs.user_id', '=', 'adm_tran_course_student_grade.student_id');
                })
                ->join('courses', function ($join) {
                    $join->on('courses.id', '=', 'cs.course_id')
                      ->on('courses.mst_courses_id', '=', 'adm_tran_course_student_grade.mst_course_id');
                })
                ->join('adm_trn_term as t', 't.term_id', '=', 'adm_tran_course_student_grade.term_id')
                ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'adm_tran_course_student_grade.university_program_id')
                ->join('adm_mst_program as p', 'p.program_id', '=', 'adm_tran_course_student_grade.program_id')
                ->join('users as u', 'u.id', '=', 'adm_tran_course_student_grade.student_id')
                ->where('adm_tran_course_student_grade.is_publish', 'n')
                ->where('adm_tran_course_student_grade.process_status', 'f')
                ->where('adm_tran_course_student_grade.client_id', Auth::user()->client_id)
                ->select([
                  'adm_tran_course_student_grade.*',
                  't.term_name',
                  't.term_id as t_term_id',
                  'up.name as program_name',
                  'p.name as semester_name',
                  'u.full_name as student_name',
                  DB::raw('SUM(adm_tran_course_student_grade.grade_point) as total_grade_point')
                ])
                ->groupBy(
                    'adm_tran_course_student_grade.term_id',
                    'adm_tran_course_student_grade.university_program_id',
                    'adm_tran_course_student_grade.program_id'
                );

        if(!empty($parentChildAccount))
        {
          $data = $data->whereIn('up.academic_struct_id',$parentChildAccount);
        }

        if($request->term_id)
        {
          $data =$data->where('adm_tran_course_student_grade.term_id',$request->term_id);
        }
        if($request->university_program_id)
        {
          $data =$data->where('adm_tran_course_student_grade.university_program_id',$request->university_program_id);
        }

        if($request->program_id)
        {
          $data =$data->where('adm_tran_course_student_grade.program_id',$request->program_id);
        }

        if($request->academic_struct_id)
        {
          $data =$data->where('u.academic_struct_id',$request->academic_struct_id);
        }

        if($request->section_id)
        {
          $data =$data->where('cs.section_id',$request->section_id);
        }

        if($request->input('search.value')){
          $data = $data->get();
        }

        return DataTables::of($data)
          ->addIndexColumn()
          
          ->rawColumns([])
          ->make(true);
      }
    catch(Exception $e)
    {
      return null;
    }
    } else {
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['sections'] = SectionModel::where('client_id', Auth::user()->client_id)->get();
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      return view(theme_admin.'.result_process.index',$this->data);
    }
  }

  public function publishAll(Request $request)
  {
    try {
      $term_id = $request->input('term_id');
      $university_program_id = $request->input('university_program_id');
      $program_id = $request->input('program_id');
      $section_id = $request->input('section_id');
      $academic_struct_id = $request->input('academic_struct_id');

      if (!$term_id || !$university_program_id || !$program_id) {
          return response()->json(['error' => 'Please select Term, University Program, and Program.']);
      }

      $query = ActiveCourseStudentGrade::from('adm_tran_course_student_grade as csg')
            ->join('adm_tran_course_student as cs', function ($join) {
                    $join->on('cs.term_id', '=', 'csg.term_id')
                      ->on('cs.user_id', '=', 'csg.student_id');
            })
            ->join('courses', function ($join) {
                $join->on('courses.id', '=', 'cs.course_id')
                  ->on('courses.mst_courses_id', '=', 'csg.mst_course_id');
            })
            ->join('users as u', 'u.id', '=', 'csg.student_id')
            ->join('adm_tran_academic_struct as ats', function ($join) {
                $join->on('ats.academic_struct_id', '=', 'u.academic_struct_id')
                    ->where('ats.is_active', 'y');
            })
            ->where('csg.client_id', Auth::user()->client_id)
            ->where('csg.term_id', $term_id)
            ->where('csg.university_program_id', $university_program_id)
            ->where('csg.program_id', $program_id)
            ->where('csg.is_publish', 'n');

      if (!empty($section_id)) {
        $query->where('cs.section_id', $section_id);
      }

      if (!empty($academic_struct_id)) {
        $query->where('u.academic_struct_id', $academic_struct_id);
      }

      $ids = $query->pluck('csg.course_student_grade_id');

      $updated = ActiveCourseStudentGrade::whereIn('course_student_grade_id', $ids)->update(['is_publish' => 'y']);

      return response()->json([
        'success' => 'Results Published Successfully!'
      ]);

    } catch (\Exception $e) {
        return response()->json([
          'error' => 'Something went wrong: ' . $e->getMessage()
        ]);
    }
  }
}