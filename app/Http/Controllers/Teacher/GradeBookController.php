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
use App\SectionModel;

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


            $this->data['scheme'] = 0;
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
            $this->data['programs'] = ProgramModel::getClientProgram();
            $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
            $this->data['courses'] = Course::getClientCourse();
            $this->data['sections'] = SectionModel::getClientSection();
            //return view(view_teacher.'.gradebook.index', $this->data);

            $this->data['tab_content'] = view(view_teacher.'.gradebook.tabs.list_gradebook', $this->data)->render();
            return view(view_teacher.'.gradebook.gradebook_form', $this->data);
        }   
    }

    public function edit_gradebook(Request $request,$id)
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
    }

    public function edit_gradebook_1(Request $request,$id)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        if($request->ajax()) 
        {
            try 
            {                
                $data = User::get();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('student_name', function($row) {
                        $btn = '';
                        $btn .= '<img 
                                src="../../../../images/default/user.png" 
                                alt="Theresa Webb" 
                                class="rounded-circle me-3" 
                                style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                <div>Theresa Webb</div>
                                <small class="text-muted">KHD7S6</small>
                                </div>';
                        return $btn;
                    })
                    ->addColumn('physics_quiz', function($row) {
                        $btn = '';
                        $btn .= '24/80';
                        return $btn;
                    })
                    ->addColumn('viva', function($row) {
                        $btn = '';
                        $btn .= '<div class="input-group">
                                    <input type="text" class="form-control" value="4" />
                                    <span class="input-group-text">/7</span>
                                </div>';
                        return $btn;
                    })
                    ->addColumn('lab_practicals', function($row) {
                        $btn = '';
                        $btn .= '<div class="input-group">
                                    <input type="text" class="form-control" value="4" />
                                    <span class="input-group-text">/5</span>
                                </div>';
                        return $btn;
                    })
                    ->addColumn('total_percentage', function($row) {
                        $btn = '';
                        $btn .= '24';
                        return $btn;
                    })
                    ->addColumn('grade', function($row) {
                        $btn = '';
                        $btn .= '<select id="select2Basic" class="select2 form-select">
                                    <option value="">Choose</option>
                                    <option value="1">O</option>
                                    <option value="2">A+</option>
                                    <option value="3">A</option>
                                    <option value="4">B</option>
                                    <option value="5">B+</option>
                                </select>';
                        return $btn;
                    })
                    ->rawColumns(['marksheet','student_name','physics_quiz','semester','viva','lab_practicals','lab_practicals','total_percentage','grade'])
                    ->make(true);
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
          $this->data['custom_js'] = 'edit_gradebook.js';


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
    }

}