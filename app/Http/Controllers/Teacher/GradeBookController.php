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

class GradeBookController extends Controller
{
    public function index(Request $request,$id)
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
            $this->data['gd_scheme'] = ResultFormateMarksDivision::where('course_id', $id)->count();
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
            $this->data['programs'] = ProgramModel::getClientProgram();
            $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
            $this->data['courses'] = Course::getClientCourse();
            $this->data['sections'] = SectionModel::getClientSection();
            //return view(view_teacher.'.gradebook.index', $this->data);            

            $this->data['msh_details'] = MarkingSchemeCourse::where('course_id', $id)->first();
            $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.course_id', $id)->first();
            
            $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$id.')');

            $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$id.')');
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

        
        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.course_id', $cid)->first();

        $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$cid.')');

        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.')');

        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$cid.')');
        $groupedData = array();
        if(isset($grade_student_data) && !empty($grade_student_data)){
            $dataCollection = collect($grade_student_data);
            // Group by `user_id`
            $groupedData = $dataCollection->groupBy('user_id');
        }
        $this->data['gd_student_list'] = $groupedData;


        $grade_html = '<option>Grade</option>';
        $get_course_grade = ResultFormateMarksDivision::where('course_id', $cid)->orderBy('name', 'asc')->get('name');
        if(isset($get_course_grade) && !empty($get_course_grade)){            
            foreach($get_course_grade as $value){
                $grade_html .= '<option>'.$value->name.'</option>';
            }
        }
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
        if($request->isMethod('post'))
        {
            dd($request);
            return \Response::json(['status' => 'true', 'redirect_url' => route('teacher.gradebook.updatebook',$id), 'success'=> trans('flash.Added',['module'=>'Grade book']), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'test'])]);
        } 
    }

}