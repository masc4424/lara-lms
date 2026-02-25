<?php
namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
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
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;
use App\Course;
use App\Models\MarkingSchemeHeader;
use App\SectionModel;
use App\Models\ResultFormateMarksDivision;
use App\Models\MarkingSchemeCourse;
use App\Models\MarkingSchemeCourseMaster;
use App\Models\MarkingScheme;
use App\Models\IndGradeBook;
use App\Models\ActiveCourseStudentGrade;
use App\Models\ActivityLog;
use App\CourseStudentModel;

class GradeBookController extends Controller
{

    public function indexBack(Request $request,$id)
    {
        
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);     

        if(isset($request->percent)){
            $this->data['percent'] = $request->percent;
        } 
        

        $this->data['id'] = $id;
        // dd($this->data['id']);
        $this->data['row'] = Course::find($id);
        $this->data['title'] = __('adminstaticword.Gradebook');
        $this->data['custom_js'] = 'course_marking_scheme.js';
        $this->data['gd_scheme'] = ResultFormateMarksDivision::where('course_id', $id)->count();
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        $this->data['courses'] = Course::getClientCourse();
        $this->data['sections'] = SectionModel::programSectionConCatData($id);
        //dd($this->data['sections']);
        if(isset($request->section_id)){
            $this->data['section_id'] = $section_id = $request->section_id;
        } else {
            if(isset($this->data['sections']) && !empty($this->data['sections'])){
                $this->data['section_id']= $section_id = $this->data['sections'][0]->section_id;
            } else {
                $this->data['section_id']= $section_id = [];
            }
        }

        //dd($this->data['section_id']);
        

        $this->data['header_indexes'] = [];

        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_mst_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
        ->join('courses as c','c.mst_courses_id','msc.mst_course_id')->where('c.id', $id)->first();

        if(!empty($section_id)){
            $up_sec = explode(',',$section_id);
        } else {
            $up_sec[0] = 0;
        }

        $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$id.','.$up_sec[0].')');
        //dd($this->data['header_data']);
        $hdata = collect($this->data['header_data']);
        $this->data['header_indexes'] = $hdata->keys()->toArray();
        //dd($indexes);
        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$id.',0,'.$up_sec[0].')');

        //dd($grade_student_data);
        $groupedData = array();
        if(isset($grade_student_data) && !empty($grade_student_data)){
            $dataCollection = collect($grade_student_data);
            // Group by `user_id`
            $groupedData = $dataCollection->groupBy('user_id');
        }
        $this->data['gd_student_list'] = $groupedData;
        //dd($this->data['gd_student_list']);
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.list_gradebook', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data); 
          
    }


    public function index(Request $request,$id, $type = null)
    {
        
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['row'] = Course::find($id);
        
        if($request->ajax()) {
            if($type == 'provisional')
            {

                /*$studentGrade = ActiveCourseStudentGrade::select('adm_tran_course_student_grade.*','u.full_name','u.email')
                ->join('courses as c', function($join){
                    $join->on('c.mst_courses_id', 'adm_tran_course_student_grade.mst_course_id')
                    ->on('c.term_id', 'adm_tran_course_student_grade.term_id');                    
                });
                $studentGrade = $studentGrade->join('users as u', 'u.id', 'adm_tran_course_student_grade.student_id');
                $studentGrade = $studentGrade->where('c.id', $id)->where('adm_tran_course_student_grade.process_status','p');*/



                $students = CourseStudentModel::from('adm_tran_course_student as cs')
                    
                      ->join('courses as c', 'c.id', 'cs.course_id')
                      ->join('users as u', 'u.id', 'cs.user_id')

                      ->join('adm_trn_course_user as cu',function($join){
                        $join->on('cu.course_id','cs.course_id')
                        ->on('cu.university_program_id','cs.university_program_id');
                      })
                      ->Join('adm_tran_program_student as ps', function($join) {
                        $join->on('ps.user_id', 'cs.user_id')
                        ->on('c.term_id', 'ps.term_id');
                      })
                      ->Join('adm_tran_course_student_grade as sg','sg.student_id','cs.user_id')

                      ->where('cs.client_id', Auth::User()->client_id)
                      ->where('cu.user_id',Auth::User()->id)
                      ->where('cs.course_id', $id)
                      ->where('sg.process_status','p')
                      ->groupBy('cs.user_id')->select('sg.*','u.full_name','u.email');

                //dd($students );

                if(isset($request->search['value']) && !empty($request->search['value'])){
                $students = $students->get();
                }
                
                return DataTables::of($students)
                    ->make(true);
            }
            else
            {
                
                $students = CourseStudentModel::from('adm_tran_course_student as cs')
                        
                ->join('courses as c', 'c.id', 'cs.course_id')
                ->join('users as u', 'u.id', 'cs.user_id')

                ->join('adm_trn_course_user as cu',function($join){
                $join->on('cu.course_id','cs.course_id')
                ->on('cu.university_program_id','cs.university_program_id');
                })
                ->Join('adm_tran_program_student as ps', function($join) {
                $join->on('ps.user_id', 'cs.user_id')
                ->on('c.term_id', 'ps.term_id');
                })
                ->Join('adm_tran_course_student_grade as sg','sg.student_id','cs.user_id')

                ->where('cs.client_id', Auth::User()->client_id)
                ->where('cu.user_id',Auth::User()->id)
                ->where('cs.course_id', $id)
                ->where('sg.process_status','f')
                ->groupBy('cs.user_id')->select('sg.*','u.full_name','u.email');

                if(isset($request->search['value']) && !empty($request->search['value'])){
                $students = $students->get();
                }
                
                return DataTables::of($students)
                    ->make(true);
            }        
  
            return response()->json($records);
        }

        $this->data['dt_ajax_url'] = route('teacher.gradebook.index',[$id,'provisional']);
        $this->data['dt_ajax_url_new'] = route('teacher.gradebook.index',[$id,'final']);

        //dd($this->data['gd_student_list']);
        $this->data['active'] = 'provisional';
        $this->data['title'] = __('adminstaticword.Gradebook');
        $this->data['custom_js'] = 'edit_gradebook.js';
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.list_gradebook_new', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data); 
          
    }

 

    public function edit_gradebook(Request $request,$cid = null, $msh_id = null)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        if(isset($request->percent)){
            $this->data['percent'] = $request->percent;
        } 
        if(isset($request->section_id)){
            $this->data['section_id'] = $request->section_id;
        } 

        $this->data['sections'] = SectionModel::courseSection($cid, $user_id);
        if(isset($request->section_id)){
            $this->data['section_id'] = $section_id = $request->section_id;
        } else {
            if(isset($this->data['sections']) && !empty($this->data['sections'])){
                $this->data['section_id'] = $section_id = $this->data['sections'][0]->section_id;
            } else {
                $this->data['section_id'] = $section_id = null;
            }
        }

        //dd($section_id);

        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_mst_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
         ->join('courses as c','c.mst_courses_id','msc.mst_course_id')->where('c.id', $cid)->first();

        $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$cid.','.$section_id.')');
        //dd($this->data['header_data']);
        //$grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.')');

        //$grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.','.$section_id.',0)');
        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.',0,'.$section_id.')');
        $groupedData = array();
        if(isset($grade_student_data) && !empty($grade_student_data)){
            $dataCollection = collect($grade_student_data);
            // Group by `user_id`
            $groupedData = $dataCollection->groupBy('user_id');
        }
        $this->data['gd_student_list'] = $groupedData;

        //dd($this->data['gd_student_list']);
        $grade_html = '<option>Grade</option>';
        $this->data['get_course_grade'] = ResultFormateMarksDivision::where(['course_id'=> $cid, 'client_id' => Auth::user()->client_id])->orderBy('name', 'asc')->get('name');
        
        //dd($grade_html);
        $this->data['grade_html'] = $grade_html;
        $this->data['id'] = $cid;
        $this->data['msh_id'] = $msh_id;
        $this->data['row'] = Course::find($cid);
        $this->data['title'] = __('adminstaticword.Gradebook');
        $this->data['custom_js'] = 'edit_gradebook.js';
        $this->data['gd_scheme'] = ResultFormateMarksDivision::where('course_id', $cid)->count();
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        $this->data['courses'] = Course::getClientCourse();
        

        $this->data['tab_content'] = view(view_teacher.'.course.tabs.edit_gradebook', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data); 
         
    }

    public function updatebook(Request $request,$id)
    {   
        try { 
        if($request->isMethod('post'))
        { 
            DB::beginTransaction();
             
            $custom_score = $request->custom_score;
            $grade = $request->grade;
            $course_id = $request->course_id;
            $gc_marking_scheme_header_id = $request->gc_marking_scheme_header_id;
            $apply_grades_automatically = $request->apply_grades_automatically;

            $client_id = Auth::user()->client_id; $user_id = Auth::user()->id;
            //dd($custom_score);
            $grading_process = $request->grading_process;


            if(isset($grading_process) && $grading_process != 'i'){
                if($apply_grades_automatically == 'on'){
                    $grading_porcess = 's';
                    $data_origin = 's';
                } else {
                    $grading_porcess = 'm';
                    $data_origin = 'm';
                }
            } else {
                $grading_porcess = 's';
                $data_origin = 's';
            }

           
            //dd($apply_grades_automatically);
            // will delete this custom marks code //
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
                        $gd_data_set['data_origin'] = $data_origin;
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
            // will delete this code after confirmation with Satyajit //

            if($grading_porcess == "m"){
                //dd(2234324);
                $grade_data = array();
                if(isset($grade) && !empty($grade)){
                    foreach($grade as $key => $gd){
                        $student_id = $key;                    
                        foreach($gd as $key2 => $val){
                            $grade_data['student_id'] = $student_id;
                            $grade_data['gc_marking_scheme_header_id'] = $key2;
                            $grade_data['name'] = $val[0];
                            $grade_data['mst_course_id'] = $course_id;
                            $grade_data['data_origin'] = $data_origin;
                            $grade_data['client_id'] = $client_id;
                            $grade_data['created_by'] = $user_id;     

                            $checkBuplicateGrade = ActiveCourseStudentGrade::where(['student_id' => $student_id, 'gc_marking_scheme_header_id' => $key2, 'mst_course_id' => $course_id])->exists();
                            if($checkBuplicateGrade){ // update
                                ActiveCourseStudentGrade::where(['student_id' => $student_id, 'gc_marking_scheme_header_id' => $key2, 'mst_course_id' => $course_id])->update(['name' => $val[0]]);
                            } else { // insert
                                if($val[0] != null){
                                    ActiveCourseStudentGrade::insert($grade_data);
                                }                                
                            }
                        }                    
                    }
                }
            } 

            //
            
            //MarkingSchemeCourseMaster::where(['gc_marking_scheme_header_id' => $gc_marking_scheme_header_id, 'course_id' => $course_id])->update(['grading_process' => $grading_porcess]);

            MarkingSchemeCourseMaster::join('courses as c','c.mst_courses_id','adm_gc_marking_scheme_mst_course.mst_course_id')->
            where(['adm_gc_marking_scheme_mst_course.gc_marking_scheme_header_id' => $gc_marking_scheme_header_id, 'c.id' => $course_id])->update(['adm_gc_marking_scheme_mst_course.grading_process' => $grading_porcess]);


            ActivityLog::create_activity_log('update', 'Marking Scheme', '-100'); 

            DB::commit();

            if($grading_porcess == 's' || $grading_porcess == 'i'){
                // SP Call (if system grade generate is enabled) //
                $auto_course_student_grade = DB::select('call auto_course_student_grade('.$course_id.')');
            }            
            
            return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.gradebook.index',$course_id), 'success'=> trans('flash.Updated',['module'=>'Gradebook']), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>'Gradebook'])]);
        } 

        } catch (\Throwable $e) {  
            dd($e);
            DB::rollBack(); 
            return response()->json(['errors' => "Some error occurred!"]);
        }

        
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
            })->sortByDesc('credit')->values();
            
            $this->data['gradingData'] = $gradingData;

            $this->data['examTypes'] = $examTypes;
            $this->data['customTypes'] = $customTypes;
            $this->data['examTypesTotal'] = $examTypes->sum('weightage');
            $this->data['customTypesTotal'] = $customTypes->sum('weightage');
            
            $returnHTML = view(view_teacher.'.course.tabs.gradebook_side_modal', $this->data)->render();
            return response()->json(['success' => true, 'html' => $returnHTML]);
        } catch (\Throwable $e) {    
            return response()->json(['errors' => $e->getMessage()], 404);
        }
    }
}