<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;
use DataTables;
use App\Course;
use App\CommonModel;
use App\Models\MarkingScheme;
use App\Models\MarkingSchemeHeader;
use DB;



use Illuminate\Http\Request;

class MarkingSchemeController extends Controller
{
    public function index(Request $request){
        $this->data['marking_schemes'] = MarkingSchemeHeader::getMarkingScheme();
        //dd($this->data['marking_schemes']);
        return view(theme_admin.'.marking-scheme.index', $this->data);
    }

    public function create(Request $request){
        $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
        return view(theme_admin.'.marking-scheme.create', $this->data);
    }

    public function course_apply(Request $request)
    {
        // Fetch data for DataTables
        $courses =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                          ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                          ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                          ->leftJoin('users as u','cu.user_id','u.id')
                          
                          ->where('courses.client_id', '=' , Auth::User()->client_id)
                          ->where('adm_trn_term.is_active','y');

        if(!empty($parentChildAccount))
        {
          $courses = $courses->whereIn('up.academic_struct_id',$parentChildAccount);
        }                  
        if($request->name)
        {
          $courses =$courses->where('courses.title','like','%'.$request->name.'%');
        }

        if($request->code)
        {
          $courses =$courses->where('courses.course_code','like','%'.$request->code.'%');
        }

        if($request->university_program_id)
        {
          $courses =$courses->where('up.university_program_id',$request->university_program_id);
        }

        if($request->program_id)
        {
          $courses =$courses->where('courses.program_id',$request->program_id);
        }

        // return DataTables::of($courses)
        //     ->addIndexColumn()
        //     // ->addColumn('checkbox', function ($row) {
        //     //     return '<input type="checkbox" class="form-check-input all_select" name="" value="' . $row->assign_exam_student_id . '">';
        //     // })
        //     // ->rawColumns()
        //     ->make(true);

        $this->data['dt_ajax_url'] = route('grading-certificate.marking-scheme.new_course');
        $this->data['dt_ajax_url_new'] = route('grading-certificate.marking-scheme.assign_course');

        $this->data['is_new'] = AssignExamStudentModel::all()->count() ? 'assign' : 'new';
        $this->data['active'] = $this->data['is_new'];
        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

        return view(theme_admin . '.marking-scheme.apply_course', $this->data);
    }

    public function remove_course(Request $request)
    {
        $formHtml = view(theme_admin.'.marking-scheme.remove-form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.course_remove')]);
    }

    public function delete_scheme(Request $request)
    {
        $formHtml = view(theme_admin.'.marking-scheme.delete-form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('grading-certificate.marking-scheme.delete_scheme')]);
    }

}
