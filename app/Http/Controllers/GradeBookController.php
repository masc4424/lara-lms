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
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;
use App\Course;
use App\SectionModel;

class GradeBookController extends Controller
{
    public function index(Request $request)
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
            $this->data['scheme'] = 0;
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
            $this->data['programs'] = ProgramModel::getClientProgram();
            $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
            $this->data['courses'] = Course::getClientCourse();
            $this->data['sections'] = SectionModel::getClientSection();
            return view(theme_admin.'.gradebook.index', $this->data);
        }   
    }

}
