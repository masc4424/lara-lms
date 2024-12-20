<?php

namespace App\Http\Controllers;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\UniversityProgramModel;
use App\ProgramModel;
use Auth;


use Illuminate\Http\Request;

class MarkingSchemeController extends Controller
{
    public function index(Request $request){
        return view(theme_admin.'.marking-scheme.index');
    }

    public function create(Request $request){
        $this->data['exam_name'] = ExaminationNameModel::getClientExaminationName();
        return view(theme_admin.'.marking-scheme.create', $this->data);
    }

    public function course_apply(Request $request){
        $this->data['is_new'] = AssignExamStudentModel::all()->count() ? 'assign' : 'new';
        $this->data['active'] = $this->data['is_new'];
        $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses','courses.mst_courses_id','upc.mst_courses_id')
        ->Join('adm_trn_term as t','courses.term_id','t.term_id')
        ->where('t.is_admission','y')
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_university_program.is_active','y')
        ->select('adm_mst_university_program.*')
        ->groupBy('adm_mst_university_program.university_program_id')
        ->orderBy("adm_mst_university_program.name")
        ->get();
        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms();
        return view(theme_admin.'.marking-scheme.apply_course', $this->data);
    }
}
