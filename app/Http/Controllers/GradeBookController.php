<?php
namespace App\Http\Controllers;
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
use Mail;
use App\CommonModel;
use App\Terms;
use App\Models\MarkingSchemeHeader;
use App\SectionModel;
use App\Models\MarkingSchemeCourse;
use App\CourseUser;
use App\Models\MarkingScheme;
use App\Models\ResultFormateMarksDivision;
use App\Models\ActiveCourseStudentGrade;
use App\CourseStudentModel;

class GradeBookController extends Controller
{
    public function index(Request $request, $type = null)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['active'] = 'provisional';
        $this->data['gd_scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();

        
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        if($request->ajax()) {
            if($type == 'provisional')
            {
                $studentGrade = CourseStudentModel::from('adm_tran_course_student as cs')
                        
                ->join('courses as c', 'c.id', 'cs.course_id')
                ->join('users as u', 'u.id', 'cs.user_id')

                
                ->Join('adm_tran_program_student as ps', function($join) {
                $join->on('ps.user_id', 'cs.user_id')
                ->on('c.term_id', 'ps.term_id');
                })
                ->Join('adm_tran_course_student_grade as sg','sg.student_id','cs.user_id')

                ->where('cs.client_id', Auth::User()->client_id)
                ->where('sg.process_status','p')
                ->groupBy('cs.user_id')->select('sg.*','u.full_name','u.email');
                if($request->course_id){
                    $studentGrade = $studentGrade->where('cs.course_id', $request->course_id);
                }
                if($request->university_program_id){
                    $studentGrade = $studentGrade->where('ps.university_program_id', $request->university_program_id);
                }
                if($request->term_id){
                    $studentGrade = $studentGrade->where('sg.term_id', $request->term_id);
                }

                /*$studentGrade = ActiveCourseStudentGrade::select('adm_tran_course_student_grade.*','u.full_name','u.email')
                ->join('courses as c', function($join){
                    $join->on('c.mst_courses_id', 'adm_tran_course_student_grade.mst_course_id')
                    ->on('c.term_id', 'adm_tran_course_student_grade.term_id');                    
                });
                $studentGrade = $studentGrade->join('users as u', 'u.id', 'adm_tran_course_student_grade.student_id');
                $studentGrade = $studentGrade->where('c.client_id', Auth::user()->client_id);
                if($request->course_id){
                    $studentGrade = $studentGrade->where('c.id', $request->course_id);
                }
                    */

                //dd($studentGrade);
                
                if(isset($request->search['value']) && !empty($request->search['value'])){
                $studentGrade = $studentGrade->get();
                }
                
                return DataTables::of($studentGrade)
                    ->make(true);
            }
            else
            {
    
                $studentGrade = CourseStudentModel::from('adm_tran_course_student as cs')
                        
                ->join('courses as c', 'c.id', 'cs.course_id')
                ->join('users as u', 'u.id', 'cs.user_id')

                
                ->Join('adm_tran_program_student as ps', function($join) {
                $join->on('ps.user_id', 'cs.user_id')
                ->on('c.term_id', 'ps.term_id');
                })
                ->Join('adm_tran_course_student_grade as sg','sg.student_id','cs.user_id')

                ->where('cs.client_id', Auth::User()->client_id)
                ->where('sg.process_status','p')
                ->groupBy('cs.user_id')->select('sg.*','u.full_name','u.email');
                if($request->course_id){
                    $studentGrade = $studentGrade->where('cs.course_id', $request->course_id);
                }
                if($request->university_program_id){
                    $studentGrade = $studentGrade->where('ps.university_program_id', $request->university_program_id);
                }
                if($request->term_id){
                    $studentGrade = $studentGrade->where('sg.term_id', $request->term_id);
                }

                if(isset($request->search['value']) && !empty($request->search['value'])){
                $studentGrade = $studentGrade->get();
                }
                
                return DataTables::of($studentGrade)
                    ->make(true);
            }        
  
            return response()->json($records);
        }

        $this->data['dt_ajax_url'] = route('grading-certificate.gradebook.index',['provisional']);
        $this->data['dt_ajax_url_new'] = route('grading-certificate.gradebook.index',['final']);
        
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        return view(theme_admin . '.gradebook.index_new', $this->data);     
    }
    public function indexBack(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;

        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['gd_scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
        $course_id = $request->input('course_id');
        // dd($course_id);
        $this->data['instructors'] = CourseUser::join('users', 'adm_trn_course_user.user_id', '=', 'users.id')
        ->where('adm_trn_course_user.course_id', $course_id)
        ->select('users.full_name', 'users.id as user_id', 'adm_trn_course_user.*','users.user_img')
        ->get();
        $instructor_id = optional($this->data['instructors']->first())->user_id;
        // dd($instructor_id);
        
        $this->data['sections'] = SectionModel::courseSection($course_id, $instructor_id);
        
        // if(isset($request->section_id)){
        //     $this->data['section_id'] = $section_id = $request->section_id;
        // } else {
        //     if(isset($this->data['sections']) && !empty($this->data['sections'])){
        //         $this->data['section_id']= $section_id = $this->data['sections'][0]->section_id;
        //     } else {
        //         $this->data['section_id']= $section_id = null;
        //     }
        // }

        $this->data['section_id'] = $section_id = $request->section_id;

        $this->data['header_indexes'] = [];

        $this->data['term_id'] = $request->input('term_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['course_id'] = $request->input('course_id');
        $this->data['section_id'] = $request->input('section_id');
        

        if($request->post())
        {
            $up_sec = explode(',', $section_id);
            
            //dd($up_sec);
            $course_id = $request->input('course_id');
            
            $mst_course_id = $course_id->mst_courses_id;
            $this->data['applied_course_count'] = MarkingSchemeCourseMaster::join('courses as c','c.mst_courses_id','adm_gc_marking_scheme_mst_course.mst_course_id')->where('c.id', $course_id)->count();

            $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_mst_course as msc', 'msc.gc_marking_scheme_header_id', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.mst_course_id', $course_id)->first();

            $this->data['instructors'] = CourseUser::join('users', 'adm_trn_course_user.user_id', '=', 'users.id')
                ->where('adm_trn_course_user.course_id', $course_id)
                ->where('adm_trn_course_user.section_id', $up_sec[0])
                ->select('users.full_name', 'users.id as user_id', 'adm_trn_course_user.*','users.user_img')
                ->groupBy('adm_trn_course_user.user_id')
                ->get();

                //dd($this->data['instructors']);
                
            if ($course_id) {
                // $this->data['header_data'] = DB::select('call active_course_grade_book_info(?)', [$course_id]);
                $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$course_id.','.$up_sec[0].')');

                //dd($this->data['header_data']);
                $hdata = collect($this->data['header_data']);
                $this->data['header_indexes'] = $hdata->keys()->toArray();


                $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$course_id.',0,'.$up_sec[0].')');

                $groupedData = array();
                if (isset($grade_student_data) && !empty($grade_student_data)) {
                    $dataCollection = collect($grade_student_data);
                    // Group by `user_id`
                    $groupedData = $dataCollection->groupBy('user_id');
                }
                $this->data['gd_student_list'] = $groupedData;
            }
            //dd($this->data['gd_student_list']);

            if(isset($request->percent)){
                $this->data['percent'] = $request->percent;
            }
            $this->data['course_id'] = $course_id;
        }
        
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        return view(theme_admin . '.gradebook.index', $this->data);     
    }

    public function schemeDetailsInfo(Request $request, $header_id=null, $course_id=null) {
        try {
            $client_id = Auth::user()->client_id;
            
            $markingSchemes = MarkingScheme::where('gc_marking_scheme_header_id', $header_id)
                ->leftJoin('adm_mst_examination_name as en', 
                    'en.examination_name_id', '=', 'adm_tran_gc_marking_scheme.examination_name_id')
                ->select(
                    'adm_tran_gc_marking_scheme.*',
                    'en.name as examination_name'
                )
                ->get();
    
            $examTypes = $markingSchemes->whereIn('nevigate_type', ['e', 'q', 'a'])
                ->map(function($item) {
                    $displayName = match($item->nevigate_type) {
                        'e' => $item->examination_name ?? 'Examination',
                        'q' => 'Quizzes',
                        'a' => 'Assignments',
                        default => $item->examination_name
                    };
                    return [
                        'name' => $displayName,
                        'weightage' => $item->weightage
                    ];
                });
    
            $customTypes = $markingSchemes->where('nevigate_type', 'c')
                ->map(function($item) {
                    return [
                        'name' => $item->custom_name,
                        'weightage' => $item->weightage
                    ];
                });

        
            $gradingSchemes = ResultFormateMarksDivision::where('course_id', $course_id)->get();

            $gradingData = $gradingSchemes->map(function ($item) {
                return [
                    'name' => $item->name,
                    'marks_from' => $item->marks_from,
                    'marks_to' => $item->marks_to,
                    'credit' => round($item->credit),
                    'description' => $item->description,
                ];
            });
            
            $this->data['gradingData'] = $gradingData;

            $this->data['examTypes'] = $examTypes;
            $this->data['customTypes'] = $customTypes;
            $this->data['examTypesTotal'] = $examTypes->sum('weightage');
            $this->data['customTypesTotal'] = $customTypes->sum('weightage');
            
            $returnHTML = view(theme_admin.'.course.tabs.gradebook_side_modal', $this->data)->render();
            return response()->json(['success' => true, 'html' => $returnHTML]);
        } catch (\Throwable $e) {    
            return response()->json(['errors' => $e->getMessage()], 404);
        }
    }
}
