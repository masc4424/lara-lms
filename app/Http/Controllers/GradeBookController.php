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

class GradeBookController extends Controller
{
    // public function index(Request $request)
    // {
    //     $client_id = Auth::user()->client_id;
    //     $user_id = Auth::user()->id;
    //     $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

    //     $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    //     if ($request->ajax()) 
    //     {
    //         try 
    //         {                
               
    //         }
    //         catch(Exception $e)
    //         {
    //             return null;
    //         }     
    //     } 
    //     else 
    //     {
    //         $this->data['gd_scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
    //         $this->data['sections'] = SectionModel::getClientSection();
    //         // $this->data['scheme'] = 0;
    //         $this->data['msh_details'] = MarkingSchemeCourse::where('course_id', $id)->first();
    //         $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc','msc.gc_marking_scheme_header_id','adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.course_id', $id)->first();
            
    //         $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$id.')');

    //         $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$id.')');
    //         $groupedData = array();
    //         if(isset($grade_student_data) && !empty($grade_student_data)){
    //             $dataCollection = collect($grade_student_data);
    //             // Group by `user_id`
    //             $groupedData = $dataCollection->groupBy('user_id');
    //         }
    //         $this->data['gd_student_list'] = $groupedData;
    //         $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    //         return view(theme_admin.'.gradebook.index', $this->data);
    //     }   
    // }

    public function index(Request $request)
{
    $client_id = Auth::user()->client_id;
    $user_id = Auth::user()->id;

    // Get the selected course_id from the request
    $course_id = $request->input('course_id');  // Get the course_id

    // Assuming you are using this course_id in the logic below
    $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
        ->where('is_active', 'y')
        ->orderBy('ordering_key', 'DESC')
        ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) 
    {
        try 
        {                
            // AJAX code here (if applicable)
        }
        catch(Exception $e)
        {
            return null;
        }
    } 
    else 
    {
        // Fetch details related to the selected course_id
        $this->data['gd_scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
        $this->data['sections'] = SectionModel::getClientSection();
        $this->data['msh_details'] = MarkingSchemeCourse::where('course_id', $course_id)->first();
        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc', 'msc.gc_marking_scheme_header_id', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
            ->where('msc.course_id', $course_id)->first();
            
        $this->data['header_data'] = DB::select('call active_course_grade_book_info('.$course_id.')');

        $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$course_id.')');
        $groupedData = array();
        if(isset($grade_student_data) && !empty($grade_student_data)){
            $dataCollection = collect($grade_student_data);
            // Group by `user_id`
            $groupedData = $dataCollection->groupBy('user_id');
        }
        $this->data['gd_student_list'] = $groupedData;
        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        
        return view(theme_admin . '.gradebook.index', $this->data);
    }
}

}
