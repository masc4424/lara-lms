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

class GradeBookController extends Controller
{
    public function index(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $course_id = $request->input('course_id');

        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['gd_scheme'] = MarkingSchemeHeader::where(['client_id' => Auth::User()->client_id])->count();
        $this->data['sections'] = SectionModel::getClientSection();
        //$this->data['msh_details'] = MarkingSchemeCourse::where('course_id', $course_id)->first();
        $this->data['msh_details'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc', 'msc.gc_marking_scheme_header_id', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')->where('msc.course_id', $course_id)->first();
        //dd($this->data['msh_details']);
        $this->data['instructors'] = DB::table('adm_trn_course_user')
            ->join('users', 'adm_trn_course_user.user_id', '=', 'users.id')
            ->where('adm_trn_course_user.course_id', $course_id)
            ->select('users.full_name', 'users.id as user_id', 'adm_trn_course_user.*')
            ->get();

            $this->data['scheme'] = MarkingSchemeHeader::join('adm_gc_marking_scheme_course as msc', 
            'msc.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
            ->join('adm_tran_gc_marking_scheme as ms', 
                'ms.gc_marking_scheme_header_id', '=', 'adm_mst_gc_marking_scheme_header.gc_marking_scheme_header_id')
            ->leftJoin('adm_mst_examination_name as en', 
                'en.examination_name_id', '=', 'ms.examination_name_id')
            ->where('adm_mst_gc_marking_scheme_header.client_id', $client_id)
            ->where('msc.course_id', $course_id)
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
            // dd($this->data['scheme']);
        if ($course_id) {
            $this->data['header_data'] = DB::select('call active_course_grade_book_info(?)', [$course_id]);
    
            // $grade_student_data = DB::select('call active_course_indi_grade_book_info(?)', [$course_id]);
            $grade_student_data = DB::select('call active_course_indi_grade_book_info('.$course_id.',0)');

            $groupedData = array();
            if (isset($grade_student_data) && !empty($grade_student_data)) {
                $dataCollection = collect($grade_student_data);
                // Group by `user_id`
                $groupedData = $dataCollection->groupBy('user_id');
            }
            $this->data['gd_student_list'] = $groupedData;
        }

        if(isset($request->percent)){
            $this->data['percent'] = $request->percent;
        }
        $this->data['course_id'] = $course_id;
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
