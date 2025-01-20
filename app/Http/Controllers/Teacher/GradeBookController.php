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
use App\Models\MarkingScheme;
use App\Models\IndGradeBook;
use App\Models\ActiveCourseStudentGrade;

class GradeBookController extends Controller
{
    public function index(Request $request,$id)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);     

        if(isset($request->percent)){
            $this->data['percent'] = $request->percent;
        } 

        $this->data['id'] = $id;
        $this->data['row'] = Course::find($id);
        $this->data['title'] = __('adminstaticword.Gradebook');
        $this->data['custom_js'] = 'course_marking_scheme.js';
        $this->data['gd_scheme'] = ResultFormateMarksDivision::where('course_id', $id)->count();
        $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        $this->data['courses'] = Course::getClientCourse();
        $this->data['sections'] = SectionModel::getClientSection();
        //return view(view_teacher.'.gradebook.index', $this->data);            

        $this->data['msh_details'] = MarkingSchemeCourse::where('course_id', $id)->first();
        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.course_id', $id)->first();

        $this->data['scheme'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc', 
        'msc.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
        ->join('adm_tran_gc_marking_scheme as ms', 
            'ms.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
        ->leftJoin('adm_mst_examination_name as en', 
            'en.examination_name_id', '=', 'ms.examination_name_id')
        ->where('adm_mst_gc_marking_scheme_header.client_id', $client_id)
        ->where('msc.course_id', $id)
        ->where('adm_mst_gc_marking_scheme_header.is_active', 'y')
        ->select(
            'ms.tran_gc_marking_scheme_id',
            'ms.nevigate_type',
            'ms.custom_name',
            'ms.weightage',
            'en.name as examination_name',
            'adm_mst_gc_marking_scheme_header.name as header_name',
            'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id'
        )
        ->get();

        $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$id.')');

        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$id.',0)');
        $groupedData = array();
        if(isset($grade_student_data) && !empty($grade_student_data)){
            $dataCollection = collect($grade_student_data);
            // Group by `user_id`
            $groupedData = $dataCollection->groupBy('user_id');
        }
        $this->data['gd_student_list'] = $groupedData;
        $this->data['tab_content'] = view(view_teacher.'.gradebook.tabs.list_gradebook', $this->data)->render();
        return view(view_teacher.'.gradebook.gradebook_form', $this->data);
          
    }

    /*public function edit_gradebook(Request $request,$id)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        if ($request->ajax()) 
        {
            try 
            {                
               
            }
            catch(Exception $e)
            {
                return null;
            }     
        } 
        else 
        {

          $this->data['id'] = $id;
          $this->data['row'] = Course::find($id);
          $this->data['title'] = __('adminstaticword.Gradebook');
          $this->data['custom_js'] = 'course_marking_scheme.js';


            $this->data['scheme'] = 0;
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
            $this->data['programs'] = ProgramModel::getClientProgram();
            $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
            $this->data['courses'] = Course::getClientCourse();
            $this->data['sections'] = SectionModel::getClientSection();
            //return view(view_teacher.'.gradebook.index', $this->data);

            $this->data['tab_content'] = view(view_teacher.'.gradebook.tabs.edit_gradebook', $this->data)->render();
            return view(view_teacher.'.gradebook.gradebook_form', $this->data);
        }   
    }*/

    public function edit_gradebook(Request $request,$cid = null, $msh_id = null)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        if(isset($request->percent)){
            $this->data['percent'] = $request->percent;
        } 

        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.course_id', $cid)->first();

        $this->data['scheme'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc', 
        'msc.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
        ->join('adm_tran_gc_marking_scheme as ms', 
            'ms.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
        ->leftJoin('adm_mst_examination_name as en', 
            'en.examination_name_id', '=', 'ms.examination_name_id')
        ->where('adm_mst_gc_marking_scheme_header.client_id', $client_id)
        ->where('msc.course_id', $cid)
        ->where('adm_mst_gc_marking_scheme_header.is_active', 'y')
        ->select(
            'ms.tran_gc_marking_scheme_id',
            'ms.nevigate_type',
            'ms.custom_name',
            'ms.weightage',
            'en.name as examination_name',
            'adm_mst_gc_marking_scheme_header.name as header_name',
            'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id'
        )
        ->get();
        //dd($this->data['msh_details']);
        $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$cid.')');

        //$grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.')');

        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.',0)');
        $groupedData = array();
        if(isset($grade_student_data) && !empty($grade_student_data)){
            $dataCollection = collect($grade_student_data);
            // Group by `user_id`
            $groupedData = $dataCollection->groupBy('user_id');
        }
        $this->data['gd_student_list'] = $groupedData;


        $grade_html = '<option>Grade</option>';
        $this->data['get_course_grade'] = ResultFormateMarksDivision::where('course_id', $cid)->orderBy('name', 'asc')->get('name');
        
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
        $this->data['sections'] = SectionModel::getClientSection();
        //return view(view_teacher.'.gradebook.index', $this->data);

        $this->data['tab_content'] = view(view_teacher.'.gradebook.tabs.edit_gradebook', $this->data)->render();
        return view(view_teacher.'.gradebook.gradebook_form', $this->data);
         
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

            if($grading_porcess == "m"){
                $grade_data = array();
                if(isset($grade) && !empty($grade)){
                    foreach($grade as $key => $gd){
                        $student_id = $key;                    
                        foreach($gd as $key2 => $val){
                            $grade_data['student_id'] = $student_id;
                            $grade_data['gc_marking_scheme_header_id'] = $key2;
                            $grade_data['name'] = $val[0];
                            $grade_data['course_id'] = $course_id;
                            $grade_data['data_origin'] = $data_origin;
                            $grade_data['client_id'] = $client_id;
                            $grade_data['created_by'] = $user_id;     

                            $checkBuplicateGrade = ActiveCourseStudentGrade::where(['student_id' => $student_id, 'gc_marking_scheme_header_id' => $key2, 'course_id' => $course_id])->exists();
                            if($checkBuplicateGrade){ // update
                                ActiveCourseStudentGrade::where(['student_id' => $student_id, 'gc_marking_scheme_header_id' => $key2, 'course_id' => $course_id])->update(['name' => $val[0]]);
                            } else { // insert
                                ActiveCourseStudentGrade::insert($grade_data);
                            }
                        }                    
                    }
                }
            } 

            //
            
            MarkingSchemeCourse::where(['gc_marking_scheme_header_id' => $gc_marking_scheme_header_id, 'course_id' => $course_id])->update(['grading_process' => $grading_porcess]);

            DB::commit();

            if($grading_porcess == 's' || $grading_porcess == 'i'){
                // SP Call (if system grade generate is enabled) //
                $auto_course_student_grade = DB::select('call auto_course_student_grade('.$course_id.')');
            }            
            
            return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.gradebook.index',$course_id), 'success'=> trans('flash.Added',['module'=>'Grade book']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Gradebook'])]);
        } 

        } catch (\Throwable $e) {   
            DB::rollBack(); 
            return response()->json(['errors' => "Some error occurred!"]);
        }

        
    }

    // public function schemeDetailsInfo(Request $request, $msc_id= null){
    //     try {
    //         $nevigate_type = $request->nevigate_type;
    //         $this->data['singleMscDetails'] = MarkingScheme::singleMscDetails($msc_id,$nevigate_type);
    //         //dd($this->data['singleMscDetails']);
    //         $returnHTML = view(view_teacher.'.course.tabs.gradebook_side_modal', $this->data)->render();
    //         return response()->json(array('success' => true, 'html'=>$returnHTML) );
    //     } catch (\Throwable $e) {    
    //         return response()->json(['errors' => "Some error occurred!"]);
    //     }
    // }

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
                    'credit' => $item->credit,
                    'description' => $item->description,
                ];
            });
            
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