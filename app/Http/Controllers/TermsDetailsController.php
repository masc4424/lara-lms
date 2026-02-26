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
use App\TermUpProgramSemesterModel;
use App\CommonModel;
use App\Course;
use App\ProgramStudentModel;
use App\CourseStudentModel;
use App\CourseUser;
use App\Models\UniversityProgramCourseSemesterModel;

class TermsDetailsController extends Controller
{
	public function index(Request $request)
	{

		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $terms = Terms::leftJoin('adm_mst_semester_type as st','st.semester_type_id','adm_trn_term.semester_type_id')
                  ->where('adm_trn_term.client_id', '=' , Auth::User()->client_id)
                  ->where('adm_trn_term.is_active', 'y');
			

						if(!empty($parentChildAccount))
						{
						  $terms = $terms->whereIn('adm_trn_term.academic_struct_id',$parentChildAccount);
						}
					if($request->term_name) {
		        $terms =$terms->where('adm_trn_term.term_name','like','%'.$request->term_name.'%');
		      }
					$terms =$terms->select(['adm_trn_term.term_id','adm_trn_term.term_serial_id','adm_trn_term.term_name','adm_trn_term.end_date','adm_trn_term.is_active','adm_trn_term.is_admission','st.name as semester_type']);
					$terms =$terms->orderBy('adm_trn_term.term_serial_id','ASC');
          //if($request->input('search.value')){
            $terms = $terms->get();
         // }

          $this->data['term_list'] = $terms;

				return view(theme_admin.'.terms_details.index', $this->data);
     
	}
	public function terms_wise_program_details(Request $request,$term_id)
	{
    $this->data['term_id'] = $term_id;
    $term_details = Terms::where(['term_id' => $term_id])->first();

		$programs = UniversityProgramModel::Join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
        ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')

        

        ->leftJoin('adm_tran_program_student as ps',function($join) use($term_id) { $join->on('ps.university_program_id', 'adm_mst_university_program.university_program_id')->where('ps.term_id', $term_id);} )
        ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->LeftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
        

          ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
          ->where('c.term_id', '=' , $term_id)
          ->groupBy('adm_mst_university_program.university_program_id');

          if($request->name)
          {
            $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
          }
          if($request->status!='')
          {
            $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
          }

          if($request->department_id){
            $programs = $programs->where('as.academic_struct_id',$request->department_id);
          }
          if($request->university_program_id){
            $programs = $programs->where('adm_mst_university_program.university_program_id',$request->university_program_id);
          }

          $programs = $programs ->select([
        'adm_mst_university_program.university_program_id',
        'adm_mst_university_program.name',
        'adm_mst_university_program.code',
        'as.name as department',
        'adm_mst_university_program.is_active',
        'a.name as award_name',
        'amp.name as duration',
        'c.term_id',
        DB::raw('count(DISTINCT ps.user_id) as number_student')
      ]);
          //->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'as.name as department', 'adm_mst_university_program.is_active','a.name as award_name','amp.name as duration,DB::raw(count("ps.user_id") as number_student)']);

                //  dd($programs->get());

              //  if($request->input('search.value')){
                  $programs = $programs->get();
             //   }
         $this->data['programs_list'] = $programs;
         $this->data['term_details'] = $term_details;

        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);        
        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);
        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }

        $this->data['departments'] = $department->select(['name', 'code','academic_struct_id'])->get();
        $this->data['programs'] = UniversityProgramModel::getClientProgram();
        $this->data['university_program_id'] = isset($request->university_program_id) ? $request->university_program_id : '';
        $this->data['department_id'] = isset($request->department_id) ? $request->department_id : '';
        
        

				return view(theme_admin.'.terms_details.term_wise_program_details', $this->data);
		 
	}

	public function course_view_by_program(Request $request,$program_id,$term_id)
	{


			$term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
      if(empty($term)){
        $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->first('term_id');
      }
        
      $program_name = UniversityProgramModel::find($program_id);

      $query = UniversityProgramCourseSemesterModel::from('adm_mst_university_program_course_semester as upcs')
      ->join('adm_mst_university_program_course as upc', function ($join) use ($program_id) {
      $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->where('upc.university_program_id', $program_id);
      })
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
      ->join('courses as c', function ($join)  use($term_id) {
      $join->on('c.mst_courses_id', '=', 'upc.mst_courses_id')
      ->where('c.term_id', $term_id);
      })
      ->select(
      'up.university_program_id',
      'up.name as program_name',
      'p.name as p_name',
      'p.program_id',
      'c.title',
      'c.course_code',
      'c.id as course_id',
      'c.term_id'
      )
      ->get();


      $this->data['course_list'] = $query;
      $this->data['program_id'] = $program_id;
      $this->data['program_name'] = $program_name;
      $this->data['term_id'] = $term_id;
      return view(theme_admin.'.terms_details.course_list_program_wise', $this->data);
	}

  public function student_view_by_program(Request $request,$program_id,$term_id)
	{
			$term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
      $program_name = UniversityProgramModel::find($program_id);
      $this->data['program_name'] = $program_name;
      $semester_wise_courses =  Terms::from('adm_trn_term as t')
      ->join('adm_mst_program as p', 't.semester_type_id', '=', 'p.semester_type_id')
      ->join('adm_mst_university_program_course_semester as upcs', 'upcs.program_id', '=', 'p.program_id')
      ->join('adm_mst_university_program_course as upc', function ($join) use($program_id) {
      $join->on('upc.university_program_course_id', '=', 'upcs.university_program_course_id')
      ->where('upc.university_program_id', '=', $program_id);
      })
      ->join('courses as c', function ($join) {
      $join->on('c.mst_courses_id', '=', 'upc.mst_courses_id')
      ->on('t.term_id', '=', 'c.term_id')
      ->on('c.program_id', '=', 'p.program_id');
      })
      ->where('t.term_id', $term_id)
      ->where('t.is_active', 'y')
      ->select('t.term_id', 'p.program_id as semester_id', 'p.name as semester_name', 'upc.university_program_id', 'c.*')
      ->orderBy('p.promote_from_id')
      ->get();
      $this->data['semester_wise_courses'] = [];
      foreach($semester_wise_courses as $key => $semester_wise_course)
      {
        $this->data['semester_wise_courses'][$semester_wise_course->semester_id]['semester_id'] = $semester_wise_course->semester_id;
        $this->data['semester_wise_courses'][$semester_wise_course->semester_id]['semester_name'] = $semester_wise_course->semester_name;
        $this->data['semester_wise_courses'][$semester_wise_course->semester_id]['courses'][] = array(
          'course_id' => $semester_wise_course->id,
          'course_title' => $semester_wise_course->title . ' (' . $semester_wise_course->course_code . ')',
        );
      }



      /*Student get course in a term*/

      $results = ProgramStudentModel::from('adm_tran_program_student as ps')
      ->select(
        'u.full_name',
        'u.email',
        'ps.program_student_id',
        'ps.user_id',
        'ps.term_id',
        'ps.program_id',
        'cs.course_id',
        't1.number_of_core_course',
        't1.number_of_elective_course',
        't1.get_course',
        't1.get_number_of_electriv',
        't1.get_number_of_core'
    )
    ->join('users as u', 'u.id', '=', 'ps.user_id')
    ->join('adm_tran_course_student as cs', function($join) {
        $join->on('cs.user_id', '=', 'ps.user_id')
             ->on('cs.term_id', '=', 'ps.term_id');
    })
    ->joinSub(
        ProgramStudentModel::from('adm_tran_program_student as ps')
            ->select(
                'ps.program_student_id',
                'cc.number_of_core_course',
                'cc.number_of_elective_course',
                DB::raw('COUNT(cs.course_student_id) as get_course'),
                DB::raw('SUM(IF(c.is_elective_course = "y", 1, 0)) as get_number_of_electriv'),
                DB::raw('SUM(IF(c.is_elective_course = "n", 1, 0)) as get_number_of_core')
            )
            ->join('users as u', 'u.id', '=', 'ps.user_id')
            ->join('adm_tran_course_criteria as cc', function($join) {
                $join->on('cc.program_id', '=', 'ps.program_id')
                     ->on('cc.university_program_id', '=', 'ps.university_program_id');
            })
            ->join('adm_tran_course_student as cs', function($join) {
                $join->on('cs.user_id', '=', 'ps.user_id')
                     ->on('cs.term_id', '=', 'ps.term_id');
            })
            ->join('courses as c', 'c.id', '=', 'cs.course_id')
            ->where('ps.university_program_id', '=', $program_id)
            ->where('ps.term_id', '=', $term_id)
            ->groupBy('ps.program_student_id'),
        't1',
        't1.program_student_id',
        '=',
        'ps.program_student_id'
    )
    ->get();
    


    foreach($results as $key=>$value)
    {

      $this->data['semester_wise_courses'][$value->program_id]['student'][$value->program_student_id]=[
        'program_student_id'=>$value->program_student_id,
        'full_name'=>$value->full_name,
        'email'=>$value->email,
        'number_of_core_course'=>$value->number_of_core_course,
        'number_of_elective_course'=>$value->number_of_elective_course,
        'get_course'=>$value->get_course,
        'get_number_of_electriv'=>$value->get_number_of_electriv,
        'get_number_of_core'=>$value->get_number_of_core,
        'total_course'=>($value->number_of_core_course+$value->number_of_elective_course)



      ];
      $this->data['student_course'][$value->program_student_id][$value->course_id]=$value->course_id;




    }

    //dd($this->data);

    
    return view(theme_admin.'.terms_details.student_list_program_wise', $this->data);
	}

	public function section_list_by_course(Request $request,$un_program_id,$course_id)
	{
      $course_name = Course::find($course_id);

        $section = CourseStudentModel::from('adm_tran_course_student as cu')
                  ->Join('adm_tran_program_student as ps', function($join) use($un_program_id) {
                  $join->on('ps.user_id', 'cu.user_id')
                  ->on('cu.term_id', 'ps.term_id')
                  ->where('ps.university_program_id',$un_program_id);
                  });
        $section = $section->join('adm_mst_section','cu.section_id','adm_mst_section.section_id');
        $section = $section->where('cu.course_id', $course_id);
        $section = $section->where('cu.client_id', '=' , Auth::User()->client_id);
        $section = $section->groupBy('adm_mst_section.section_id');
        $section = $section->select('adm_mst_section.name','adm_mst_section.section_id','ps.university_program_id');
        $section = $section->get();

        $this->data['section_list'] = $section;
        $this->data['course_id'] = $course_id;

        $this->data['course_name'] = $course_name;

        return view(theme_admin.'.terms_details.section_list_course_wise', $this->data);

	}

  public function getStudentsBySection(Request $request, $id, $sid,$university_program_id=null)
  {
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $students = CourseStudentModel::from('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) use($university_program_id) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id')
                       ->where('ps.university_program_id',$university_program_id);
              })
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $id)
              ->where('cs.section_id', $sid)
              ->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number'])
              ->selectRaw("u.full_name AS student_name")->get();


        $this->data['students_list'] = $students;
        
        return view(theme_admin.'.terms_details.student_list_section_wise', $this->data);
   
  }
  public function getTeacherBySection(Request $request, $id, $sid)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $this->data['teacher_list'] = CourseUser::from('adm_trn_course_user as cu')->join('users as u', 'u.id', 'cu.user_id')
    ->select(
        'cu.course_user_id',
        'cu.section_id',
        'u.full_name AS teacher_name', 'u.email'
       // DB::raw('GROUP_CONCAT(DISTINCT cu.user_id SEPARATOR ",") AS teacher_id')
    )
    ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
        $join->on('cu.section_id', '=', 'sec.section_id');
              if(!empty($parentChildAccount))
              {
               $join->where(function($query) use($parentChildAccount) {
                   $query->whereIn('sec.academic_struct_id', $parentChildAccount)
                         ->orWhereNull('sec.academic_struct_id');
               });
              }
    })
    
    ->where('cu.course_id',$id)
    ->where('cu.client_id', '=' , Auth::User()->client_id)
    ->where('cu.section_id',$sid)
    //->groupBy('cu.section_id')
    ->get();
//dd($this->data['course_users']);
    return view(theme_admin.'.terms_details.teacher_list_section_wise', $this->data);
  }
  public function getStudentsByCourse(Request $request, $course_id,$un_program_id=null)
  {

    $course_name = Course::find($course_id);
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $students = CourseStudentModel::from('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->Join('adm_tran_program_student as ps', function($join) use($un_program_id) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id')
                       ->where('ps.university_program_id',$un_program_id);
              })
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $course_id)
              ->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number'])
              ->selectRaw("u.full_name AS student_name")->get();


        $this->data['students_list'] = $students;
        $this->data['course_name'] = $course_name;
        
        return view(theme_admin.'.terms_details.student_list_course_wise', $this->data);
   
  }
}