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
use App\ProgramStudentModel;
use App\CourseStudentModel;
use App\SectionModel;
use App\AcademicStructModel;
use App\Models\CertificateHeader;
use App\Models\CertificateParameters;
use App\Models\CertificateDetails;
Use App\Models\StudentCertification;
use App\Models\ResultFormateMarksDivision;
Use App\ResultFormateHeaderModel;
use App\MstCourse;
use App\ClientSettingsValueModel;

use App\Helpers\ImageHelper;

use Session;

class CertificatesController extends Controller
{
  public function index(Request $request)
  {
    $this->data['segment'] = $segment = request()->segment(3); 
    $this->data['programs'] = StudentCertification::getProgramsData();
    $this->data['courses'] = StudentCertification::getCoursesData();
    $this->data['certificate'] = StudentCertification::where(['client_id' => Auth::User()->client_id])->count();
    $this->data['templates'] = CertificateHeader::where(['client_id' => Auth::User()->client_id])->get();
    $this->data['scheme'] = 0;
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    $this->data['resultformateheaders'] = ResultFormateHeaderModel::all();
    
    if ($segment === 'template') {
      return view(theme_admin . '.certificates.template', $this->data);
    } else {
      return view(theme_admin . '.certificates.index', $this->data);
    }
  }

  public function course_certificate(Request $request)
  { 
    $this->data['lest_term_id'] = Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id ?? -1;
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);

    $this->data['scheme'] = 0;
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    $this->data['courses'] = Course::getClientCourse();
    $this->data['templates'] = CertificateHeader::where(['type'=> 'c', 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get();
    
    $clientSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('course_certificate_publish_for');
		$failMarksTo = ResultFormateMarksDivision::where('client_id', Auth::user()->client_id)->whereNull('course_id')->where('is_fail', 'y')->value('marks_to') ?? 40;
    
    $term_id = $request->input('term_id');
    $course_id = $request->input('course_id');
    $section_id = $request->input('section_id');

    if ($request->ajax()) 
    {
      $sectionParts = explode(',', $request->input('section_id'));
      $section_id = $sectionParts[0] ?? null;
      $university_program_id = $sectionParts[1] ?? null;

      $students = CourseStudentModel::from('adm_tran_course_student as ats')
        ->join('users as u', 'ats.user_id', '=', 'u.id')
        ->join('courses as c', 'c.id', '=', 'ats.course_id')
        // ->join('adm_tran_course_student_grade as acsg', function ($join) {
        //     $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
        //         ->on('acsg.student_id', '=', 'ats.user_id');
        // })
        // ->join('adm_tran_marksheet_course_student as amcs', function ($join) {
        //     $join->on('amcs.student_id', '=', 'ats.user_id')
        //         ->on('amcs.mst_course_id', '=', 'c.mst_courses_id')
        //         ->where('amcs.marksheet_type', '=', 'f')
        //         ->where('amcs.is_deleted', '=', 'n')
        //         ->where('amcs.is_active', '=', 'y');
        // })
        ->leftJoin('adm_mst_ind_student_certification as ams', 'ats.course_student_id', '=', 'ams.course_student_id')
        ->where('ats.course_id', $course_id)
        ->where('ats.section_id', $section_id)
        // ->where('ats.university_program_id', $university_program_id)
        ->whereNull('ams.course_student_id');
        // ->whereIn('acsg.course_student_grade_id', function ($query) {
        //     $query->select(DB::raw('MIN(course_student_grade_id)'))
        //           ->from('adm_tran_course_student_grade')
        //           ->groupBy('student_id', 'mst_course_id');
        // })
        // ->when($clientSetting === 'op' && !is_null($failMarksTo), function ($query) use ($failMarksTo) {
        //   $query->where('acsg.actual_get_score', '>', $failMarksTo);
        // });

        if (!empty($university_program_id)) {
          $students->where('ats.university_program_id', $university_program_id);
        }
        $this->data['students'] = $students->select(
            'ats.course_student_id',
            'ats.course_id',
            'ats.section_id',
            'ats.user_id',
            'ats.client_id',
            'u.full_name',
            'ams.ind_student_certification_id',
            'u.identification_number',
            'u.user_img'
            // 'acsg.actual_get_score',
            // 'acsg.name'
        )
        ->get();

      return DataTables::of($this->data['students'])
        ->addIndexColumn()
        ->addColumn('full_name', function ($row) {
            // $students = explode(',', $row->full_name);
            // $shortname = !empty($students[1]) ? strtoupper(substr($students[1], 0, 1)) : strtoupper(substr($row->full_name, 0, 1));
            // $image_path = default_user_profile_image($shortname, "rounded-circle");

            // if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/' . $row->user_img)) {
            //     $image_path = '<img src="' . ImageHelper::file_get_path('profile_img/' . $row->user_img) . '" alt="Avatar" class="rounded-circle">';
            // } else {
            //     $image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
            // }

            // return '<div class="d-flex align-items-center gap-2">
            //             <div class="avatar me-2">' . $image_path . '</div>
            //             <div class="d-flex flex-column">
            //                 <a href="' . route('student.course_details', $row->user_id) . '" class="fw-semibold text-decoration-none">' . $row->full_name . '</a>
            //                 <small class="text-muted">' . $row->identification_number . '</small>
            //             </div>
            //         </div>';
            return '<div class="d-flex align-items-center gap-2">
                      <div class="d-flex flex-column">
                        <a href="' . route('student.course_details', $row->user_id) . '" class="fw-semibold text-decoration-none">' . $row->full_name . '</a>
                        <small class="text-muted">' . $row->identification_number . '</small>
                      </div>
                  </div>';
        })
        ->addColumn('score', fn($row) => $row->actual_get_score ? $row->actual_get_score . '%' : 'N/A')
        ->addColumn('grade', fn($row) => $row->name ?: 'N/A')
        ->rawColumns(['full_name'])
        ->make(true);
    }

    $this->data['course_id'] = $course_id;
    $this->data['scheme_name'] = ResultFormateHeaderModel::where('client_id', Auth::user()->client_id)->value('name');

    return view(theme_admin . '.certificates.course.generate_certificate', $this->data);
  }

  public function schemeDetailsInfo(Request $request, $result_formate_header_id, $course_id)
  {
    $mst_course_id = Course::where('id', $course_id)->value('mst_courses_id');

    $this->data['gradingData'] = ResultFormateMarksDivision::from('adm_mst_result_formate_marks_divition as rfmd')
      ->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'rfmd.result_formate_header_id')
      ->join('adm_mst_courses as mc', 'rfh.result_formate_header_id', 'mc.result_formate_header_id')
      ->select(
          'rfmd.name',
          'rfmd.marks_from',
          'rfmd.marks_to',
          'rfmd.credit',
          'rfmd.description',
          'rfh.name as result_formate_name',
          DB::raw("CONCAT(mc.course_name, ' (', mc.course_code, ')') as course_name")
      )
      ->where('rfmd.result_formate_header_id', $result_formate_header_id)
      ->where('mc.mst_courses_id', $mst_course_id)
      ->get();

    $returnHTML = view(theme_admin . '.certificates.side_modal', $this->data)->render();

    return response()->json(['success' => true,'html' => $returnHTML]);
  }

  public function schemeInfo(Request $request, $course_id)
  {
    $mst_course_id = Course::where('id', $course_id)->value('mst_courses_id');

    $this->data['gradingData'] = ResultFormateMarksDivision::from('adm_mst_result_formate_marks_divition as rfmd')
      ->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'rfmd.result_formate_header_id')
      ->join('adm_mst_courses as mc', 'rfh.result_formate_header_id', 'mc.result_formate_header_id')
      ->select(
          'rfmd.name',
          'rfmd.marks_from',
          'rfmd.marks_to',
          'rfmd.credit',
          'rfmd.description',
          'rfh.name as result_formate_name',
          'mc.course_name'
      )
      ->where('mc.mst_courses_id', $mst_course_id)
      ->get();

    $returnHTML = view(theme_admin . '.certificates.side_modal', $this->data)->render();

    return response()->json(['success' => true,'html' => $returnHTML]);
  }

  public function certificate_demo(Request $request) 
  {
    $returnHTML = view(theme_admin.'.certificates.certificate_demo_modal')->render();
    return response()->json(['success' => true, 'html' => $returnHTML]);
    
  }

  public function getCourseTemplate(Request $request)
  {
    $courseId = $request->input('course_id');
    $termId = $request->input('term_id');

    $template = StudentCertification::from('adm_mst_ind_student_certification as isc')
        ->join('adm_tran_course_student as cs', 'isc.course_student_id', '=', 'cs.course_student_id')
        ->where('cs.course_id', $courseId)
        ->where('cs.term_id', $termId)
        ->select('isc.certificate_header_id')
        ->first();

    return response()->json([
      'certificate_header_id' => $template ? $template->certificate_header_id : null,
    ]);
  }

  public function generate_certificate(Request $request)
  {
    try {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'students' => 'required|array',
                'certificate_header_id' => 'required'
            ]);

            $students = $request->input('students');
            $certificateHeaderId = $request->input('certificate_header_id');

            $existingTemplate = StudentCertification::from('adm_mst_ind_student_certification as isc')
                ->join('adm_tran_course_student as cs', 'isc.course_student_id', '=', 'cs.course_student_id')
                ->where('cs.course_id', $request->input('course_id'))
                ->where('cs.term_id', $request->input('term_id'))
                ->select('isc.certificate_header_id')
                ->first();

            if ($existingTemplate) {
                $certificateHeaderId = $existingTemplate->certificate_header_id;
            }

            foreach ($students as $course_student_id) {
                StudentCertification::from('adm_mst_ind_student_certification')->insert([
                    'course_student_id' => $course_student_id,
                    'client_id' => Auth::user()->client_id,
                    'created_by' => Auth::user()->id,
                    'certificate_header_id' => $certificateHeaderId
                ]);
            }

            return response()->json([
                'success' => 'Certificate Generated Successfully!',
                'redirect_url' => route('grading-certificate.certificates.index')
            ]);
        } else {
            $formHtml = view(theme_admin.'.certificates.course.form')->render();
            return response()->json([
                'html' => $formHtml,
                'action' => route('grading-certificate.certificates.course_certificate.generate_certificate')
            ]);
        }
    } catch (\Exception $e) {
        return response()->json([
          'error' => 'Need to choose course template to generate certificate'
        ], 422);
    }
  }

  public function view_publish_course_students(Request $request, $course_id)
  {
    $tab = $request->get('type', 'qualified');
    $clientSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('course_certificate_publish_for');
		$failMarksTo = ResultFormateMarksDivision::where('client_id', Auth::user()->client_id)->whereNull('course_id')->where('is_fail', 'y')->value('marks_to') ?? 40;
    
    $query = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
      ->join('users as u', 'cs.user_id', '=', 'u.id')
      ->join('courses as c', 'cs.course_id', '=', 'c.id')
      ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
      //->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'mc.result_formate_header_id')
      ->join('adm_trn_term as t', 'cs.term_id', '=', 't.term_id')
      // ->join('adm_tran_course_student_grade as acsg', function($join) {
      //     $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
      //    ->on('cs.user_id', '=', 'acsg.student_id');
      //   })
      //   ->whereIn('acsg.course_student_grade_id', function ($query) {
      //       $query->select(DB::raw('MIN(course_student_grade_id)'))
      //             ->from('adm_tran_course_student_grade')
      //             ->groupBy('student_id', 'mst_course_id');
      //   })
      ->where('cs.course_id', $course_id)
      ->where('isc.is_publish', 'y');

    // if ($tab === 'non-qualified') {
    //   if ($clientSetting !== 'op' && !is_null($failMarksTo)) {
    //     $query->where('acsg.actual_get_score', '<=', $failMarksTo);
    //   } else if ($clientSetting === 'op') {
    //       $query->whereRaw('1 = 0');
    //   }
    // } else {
    //   if (!is_null($failMarksTo)) {
    //     $query->where('acsg.actual_get_score', '>', $failMarksTo);
    //   }
    // }

    $this->data['data'] = $query->select(
      'isc.*',
      'u.full_name',
      'u.user_img',
      'u.identification_number',
      'cs.user_id',
      'isc.certificate_header_id',
      'c.title as course_title',
      't.term_name'
      // 'acsg.actual_get_score',
      // 'acsg.name',
      // 'rfh.name as result_formate_name',
      // 'rfh.result_formate_header_id'
    )->get();

    if ($request->ajax()) {
      return Datatables::of($this->data['data'])
        ->addIndexColumn()
        ->addColumn('full_name', function($row) {
            // $students = explode(',', $row->full_name);
            // $shortname = !empty($students[1]) ? strtoupper(substr($students[1], 0, 1)) : strtoupper(substr($row->full_name, 0, 1)); 
            // $image_path = default_user_profile_image($shortname, "rounded-circle");

            // if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
            //     $image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
            // } else {
            //     $image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
            // }

            // return '<div class="d-flex align-items-center gap-2">
            //           <div class="avatar me-2">'.$image_path.'</div>
            //           <div class="d-flex flex-column">
            //             <a href="'.route('student.course_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->full_name.'</a>
            //             <small class="text-muted">'.$row->identification_number.'</small>
            //           </div>
            //         </div>';

            return '<div class="d-flex align-items-center gap-2">
                      <div class="d-flex flex-column">
                        <a href="'.route('student.course_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->full_name.'</a>
                        <small class="text-muted">'.$row->identification_number.'</small>
                      </div>
                    </div>';
        })
        ->addColumn('score', function ($row) {
          return $row->actual_get_score ? $row->actual_get_score . '%' : 'N/A';
        })
        ->addColumn('grade', function ($row) {
            return $row->name ? $row->name : 'N/A';
        })
        ->addColumn('action', function($row) {
            return '<a href="'.route('grading-certificate.certificates.course_certificate_preview', ['ind_student_certification_id' => $row->ind_student_certification_id]).'" class="btn btn-sm btn-primary">View</a>';
        })
        ->rawColumns(['full_name','action'])
        ->make(true);
      } else {
        $this->data['course'] = Course::where('id', $course_id)->select('title')->first();
        $this->data['term'] = CourseStudentModel::from('adm_tran_course_student as cs')
          ->join('adm_trn_term as t', 'cs.term_id', '=', 't.term_id')
          ->where('cs.course_id', $course_id)
          ->select('t.term_name')
          ->first();

        // $resultFormateHeader = MstCourse::join('courses as c', 'c.mst_courses_id', '=', 'adm_mst_courses.mst_courses_id')
        //     ->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'adm_mst_courses.result_formate_header_id')
        //     ->where('c.id', $course_id)
        //     ->select('rfh.result_formate_header_id', 'rfh.name')
        //     ->first();

        // $this->data['result_formate_header_id'] = $resultFormateHeader->result_formate_header_id ?? null;
        // $this->data['result_formate_name'] = $resultFormateHeader->name ?? 'N/A';
        $this->data['course_id'] = $course_id;
        $this->data['tab'] = $tab;
    }

    return view(theme_admin . '.certificates.course.view_publish_students', $this->data);
  }

  public function view_unpublish_course_students(Request $request, $course_id)
  {
    $tab = $request->get('type', 'qualified');
    $clientSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('course_certificate_publish_for');
		$failMarksTo = ResultFormateMarksDivision::where('client_id', Auth::user()->client_id)->whereNull('course_id')->where('is_fail', 'y')->value('marks_to') ?? 40;
    
    $query = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
      ->join('users as u', 'cs.user_id', '=', 'u.id')
      ->join('courses as c', 'cs.course_id', '=', 'c.id')
      ->join('adm_mst_courses as mc', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
      //->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'mc.result_formate_header_id')
      ->join('adm_trn_term as t', 'cs.term_id', '=', 't.term_id')
      // ->join('adm_tran_course_student_grade as acsg', function($join) {
      //     $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
      //    ->on('cs.user_id', '=', 'acsg.student_id');
      //   })
      //   ->whereIn('acsg.course_student_grade_id', function ($query) {
      //       $query->select(DB::raw('MIN(course_student_grade_id)'))
      //             ->from('adm_tran_course_student_grade')
      //             ->groupBy('student_id', 'mst_course_id');
      //   })
      ->where('cs.course_id', $course_id)
      ->where('isc.is_publish', 'n');

    // if ($tab === 'non-qualified') {
    //   if ($clientSetting !== 'op' && !is_null($failMarksTo)) {
    //     $query->where('acsg.actual_get_score', '<=', $failMarksTo);
    //   } else if ($clientSetting === 'op') {
    //       $query->whereRaw('1 = 0');
    //   }
    // } else {
    //   if (!is_null($failMarksTo)) {
    //     $query->where('acsg.actual_get_score', '>', $failMarksTo);
    //   }
    // }

    $this->data['data'] = $query->select(
      'isc.*',
      'u.full_name',
      'u.user_img',
      'u.identification_number',
      'cs.user_id',
      'isc.certificate_header_id',
      'c.title as course_title',
      't.term_name'
      // 'acsg.actual_get_score',
      // 'acsg.name',
      // 'rfh.name as result_formate_name',
      // 'rfh.result_formate_header_id'
    )->get();

    if ($request->ajax()) {
      return Datatables::of($this->data['data'])
        ->addIndexColumn()
        ->addColumn('full_name', function($row) {
            // $students = explode(',', $row->full_name);
            // $shortname = !empty($students[1]) ? strtoupper(substr($students[1], 0, 1)) : strtoupper(substr($row->full_name, 0, 1)); 
            // $image_path = default_user_profile_image($shortname, "rounded-circle");

            // if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
            //     $image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
            // } else {
            //     $image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
            // }

            // return '<div class="d-flex align-items-center gap-2">
            //           <div class="avatar me-2">'.$image_path.'</div>
            //           <div class="d-flex flex-column">
            //             <a href="'.route('student.course_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->full_name.'</a>
            //             <small class="text-muted">'.$row->identification_number.'</small>
            //           </div>
            //         </div>';

            return '<div class="d-flex align-items-center gap-2">
                      <div class="d-flex flex-column">
                        <a href="'.route('student.course_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->full_name.'</a>
                        <small class="text-muted">'.$row->identification_number.'</small>
                      </div>
                    </div>';
        })
        ->addColumn('score', fn($row) => $row->actual_get_score ? $row->actual_get_score . '%' : 'N/A')
        ->addColumn('grade', fn($row) => $row->name ?? 'N/A')
        ->rawColumns(['full_name'])
        ->make(true);
      } else {
        $this->data['course'] = Course::where('id', $course_id)->select('title')->first();
        $this->data['term'] = CourseStudentModel::from('adm_tran_course_student as cs')
          ->join('adm_trn_term as t', 'cs.term_id', '=', 't.term_id')
          ->where('cs.course_id', $course_id)
          ->select('t.term_name')
          ->first();

        // $resultFormateHeader = MstCourse::join('courses as c', 'c.mst_courses_id', '=', 'adm_mst_courses.mst_courses_id')
        //     ->join('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'adm_mst_courses.result_formate_header_id')
        //     ->where('c.id', $course_id)
        //     ->select('rfh.result_formate_header_id', 'rfh.name')
        //     ->first();

        // $this->data['result_formate_header_id'] = $resultFormateHeader->result_formate_header_id ?? null;
        // $this->data['result_formate_name'] = $resultFormateHeader->name ?? 'N/A';
        $this->data['course_id'] = $course_id;
        $this->data['tab'] = $tab;
    }

    return view(theme_admin . '.certificates.course.view_unpublish_students', $this->data);
  }

  public function course_certificate_preview(Request $request, $ind_student_certification_id)
  {
    $client_id = Auth::user()->client_id;
    $per_record_info = StudentCertification::where('ind_student_certification_id', $ind_student_certification_id)->first();
    $template_id = $per_record_info->certificate_header_id;
    $course_id = CourseStudentModel::where('course_student_id', $per_record_info->course_student_id)->value('course_id');

    if ($request->isMethod('post')) {
        $data = ['preview' => 'required'];
        $validator = Validator::make($request->all(), $data, [
          'preview.required' => 'You must set at least one parameter',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()]);
        } else {
            $preview = $request->preview;

            $certificate_parameters = CertificateParameters::from('adm_mst_certificate_parameter as cp')
              ->join('adm_mst_ind_student_certification as isc', DB::raw('1'), DB::raw('1'))
              ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
              ->join('users as u', 'u.id', '=', 'cs.user_id')
              ->select(
                  'cp.certificate_parameter_id',
                  'cp.name',
                  'cp.type',
                  DB::raw("CASE 
                              WHEN cp.name = 'STUDENT-NAME' THEN u.full_name
                              ELSE cp.default_value
                          END as default_value")
              )
              ->where('isc.ind_student_certification_id', $ind_student_certification_id)
              // ->where('cp.client_id', $client_id)
              ->where('cp.is_active', 'y')
              ->get();

            foreach ($certificate_parameters as $certificate_parameter) {
              $preview = str_replace($certificate_parameter->name, $certificate_parameter->default_value, $preview);
            }

            return response()->json(['status' => 'true', 'html' => $preview]);
        }
    } else {
        $certificate_parameters = CertificateParameters::from('adm_mst_certificate_parameter as cp')
          ->join('adm_mst_ind_student_certification as isc', DB::raw('1'), DB::raw('1'))
          ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
          ->join('courses as c', 'c.id','cs.course_id')
          ->join('users as u', 'u.id', '=', 'cs.user_id')
          ->join('adm_tran_course_student_grade as acsg', function($join) {
              $join->on('acsg.mst_course_id', '=', 'c.mst_courses_id')
                  ->on('cs.user_id', '=', 'acsg.student_id');
          })
          ->select(
              'cp.certificate_parameter_id',
              'cp.name',
              'cp.type',
              DB::raw("CASE 
                          WHEN cp.name = 'STUDENT-NAME' THEN u.full_name
                          WHEN cp.name = 'COURSE-TITLE' THEN CONCAT(c.title, ' (', c.course_code, ')') 
                          WHEN cp.name = 'COURSE-ID' THEN c.course_code
                          WHEN cp.name = 'GRADE' THEN CONCAT('GRADE - ',acsg.name)
                          WHEN cp.name = 'ISSUE-DATE' THEN DATE_FORMAT(isc.created_at, '%d-%m-%Y')
                          ELSE cp.default_value
                      END as default_value")
          )
          ->where('isc.ind_student_certification_id', $ind_student_certification_id)
          // ->where('cp.client_id', $client_id)
          ->where('cp.is_active', 'y')
          ->get();

          //dd($certificate_parameters->toArray());

        $certificate_detail = CertificateDetails::where('client_id', $client_id)->where('certificate_header_id', $template_id)->first();
        $original = $preview = $certificate_detail ? $certificate_detail->sty_1 : '';
        foreach ($certificate_parameters as $certificate_parameter) {
          $preview = str_replace($certificate_parameter->name, $certificate_parameter->default_value, $preview);
        }

        $this->data['template'] = CertificateHeader::where('client_id', $client_id)->where('certificate_header_id', $template_id)->first();
        $this->data['original'] = $original;
        $this->data['preview'] = $preview;
        $this->data['certificate_parameters'] = $certificate_parameters;
        $this->data['course_id'] = $course_id;

        return view(theme_admin . '.certificates.certificate_preview', $this->data);
      }
  }

  public function view_program_students(Request $request, $university_program_id)
  { 
    $data = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'isc.program_student_id')
      ->join('users as u', 'ps.user_id', '=', 'u.id')
      ->join('adm_mst_university_program as up', 'ps.university_program_id', '=', 'up.university_program_id')
      ->join('adm_trn_term as t', 'ps.term_id', '=', 't.term_id')
      ->where('ps.university_program_id', $university_program_id)
      ->select(
          'isc.*', 
          'u.full_name', 
          'u.identification_number',
          'u.user_img', 
          'ps.user_id',
          'isc.certificate_header_id',
          'up.name as university_program_name',
          't.term_name'
      )
      ->get();

      $university_program = UniversityProgramModel::where('university_program_id', $university_program_id)->select('name', 'code')->first();
      $university_program_name = $university_program->name . ' (' . $university_program->code . ')';
      $term = ProgramStudentModel::from('adm_tran_program_student as ps')->join('adm_trn_term as t', 'ps.term_id', '=', 't.term_id')->where('ps.university_program_id', $university_program_id)->select('t.term_name')->first();

      if ($request->ajax()) {
        if ($request->ajax()) {
          return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('full_name', function($row) {
                // $students = explode(',', $row->full_name);
                // $shortname = !empty($students[1]) ? strtoupper(substr($students[1], 0, 1)) : strtoupper(substr($row->full_name, 0, 1)); 
                // $image_path = default_user_profile_image($shortname, "rounded-circle");
    
                // if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
                //     $image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
                // } else {
                //     $image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
                // }
    
                // return '<div class="d-flex align-items-center gap-2">
                //           <div class="avatar me-2">'.$image_path.'</div>
                //           <div class="d-flex flex-column">
                //             <a href="'.route('student.program_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->full_name.'</a>
                //             <small class="text-muted">'.$row->identification_number.'</small>
                //           </div>
                //         </div>';

                return '<div class="d-flex align-items-center gap-2">
                          <div class="d-flex flex-column">
                            <a href="'.route('student.program_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->full_name.'</a>
                            <small class="text-muted">'.$row->identification_number.'</small>
                          </div>
                        </div>';
            })
            ->addColumn('credit', function ($row) {
              return '33';
            })
            ->addColumn('cgpa', function ($row) {
              return '2.3';
            })
            ->addColumn('score', function ($row) {
              return '31.3%';
            })
            ->addColumn('action', function($row) {
              $viewButton = '<a href="' . route('grading-certificate.certificates.program_certificate_preview', ['ind_student_certification_id' => $row->ind_student_certification_id]) . '" class="btn btn-primary btn-sm">View</a>';
              $dropdown = '';
              if (permissionCheck(['under_development', 'All Permission'])) {
                $dropdown = '
                  <div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="text-primary ti ti-dots-vertical"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="#" class="dropdown-item" data-id="' . $row->ind_student_certification_id . '" data-action="terminate">Terminate</a>
                      </div>
                  </div>';
              }
              return '
                <div class="d-flex justify-content-center align-items-center gap-2">
                    ' . $viewButton . '
                    ' . $dropdown . '
                </div>';
            })
            ->rawColumns(['full_name', 'action'])
            ->make(true);
        }  
      }
    return view(theme_admin . '.certificates.program.view_students')->with(['university_program_id' => $university_program_id, 'university_program_name' => $university_program_name, 'term_name' => $term->term_name]);
  }

  public function program_certificate_preview(Request $request, $ind_student_certification_id)
  {
    $client_id = Auth::user()->client_id;
    $per_record_info = StudentCertification::where('ind_student_certification_id', $ind_student_certification_id)->first();
    $template_id = $per_record_info->certificate_header_id;
    $university_program_id = ProgramStudentModel::from('adm_tran_program_student')->where('program_student_id', $per_record_info->program_student_id)->value('university_program_id');

    if ($request->isMethod('post')) {
        $data = ['preview' => 'required'];
        $validator = Validator::make($request->all(), $data, [
          'preview.required' => 'You must set at least one parameter',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()]);
        } else {
            $preview = $request->preview;

            $certificate_parameters = CertificateParameters::from('adm_mst_certificate_parameter as cp')
              ->join('adm_mst_ind_student_certification as isc', DB::raw('1'), DB::raw('1'))
              ->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'isc.program_student_id')
              ->join('users as u', 'u.id', '=', 'ps.user_id')
              ->select(
                  'cp.certificate_parameter_id',
                  'cp.name',
                  'cp.type',
                  DB::raw("CASE 
                              WHEN cp.name = 'STUDENT-NAME' THEN u.full_name
                              ELSE cp.default_value
                          END as default_value")
              )
              ->where('isc.ind_student_certification_id', $ind_student_certification_id)
              // ->where('cp.client_id', $client_id)
              ->where('cp.is_active', 'y')
              ->get();

            foreach ($certificate_parameters as $certificate_parameter) {
              $preview = str_replace($certificate_parameter->name, $certificate_parameter->default_value, $preview);
            }

            return response()->json(['status' => 'true', 'html' => $preview]);
        }
    } else {
        $certificate_parameters = CertificateParameters::from('adm_mst_certificate_parameter as cp')
          ->join('adm_mst_ind_student_certification as isc', DB::raw('1'), DB::raw('1'))
          ->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'isc.program_student_id')
          ->join('users as u', 'u.id', '=', 'ps.user_id')
          ->select(
              'cp.certificate_parameter_id',
              'cp.name',
              'cp.type',
              DB::raw("CASE 
                          WHEN cp.name = 'STUDENT-NAME' THEN u.full_name
                          ELSE cp.default_value
                      END as default_value")
          )
          ->where('isc.ind_student_certification_id', $ind_student_certification_id)
          // ->where('cp.client_id', $client_id)
          ->where('cp.is_active', 'y')
          ->get();

        $certificate_detail = CertificateDetails::where('client_id', $client_id)->where('certificate_header_id', $template_id)->first();
        $original = $preview = $certificate_detail ? $certificate_detail->sty_1 : '';
        foreach ($certificate_parameters as $certificate_parameter) {
          $preview = str_replace($certificate_parameter->name, $certificate_parameter->default_value, $preview);
        }

        $this->data['template'] = CertificateHeader::where('client_id', $client_id)->where('certificate_header_id', $template_id)->first();
        $this->data['original'] = $original;
        $this->data['preview'] = $preview;
        $this->data['certificate_parameters'] = $certificate_parameters;
        $this->data['university_program_id'] = $university_program_id;

        return view(theme_admin . '.certificates.program.program_preview', $this->data);
      }
  }

  public function view_non_published_program_students(Request $request)
  {
    if ($request->ajax())
    {
      $data = [
          [
              'name' => 'Guy Hawkins',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%'
              
          ],
          [
              'name' => 'Eleanor Pena',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%'
          ],
          [
              'name' => 'Robert Fox',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%'
          ],
          [
              'name' => 'Kathryn Murphy',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%'
          ],
          [
              'name' => 'Cameron Williamson',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'credit' => '105',
              'cgpa' => '8.9',
              'score' => '92%'
          ]
      ];

      return Datatables::of($data)
        ->addIndexColumn()
        ->addColumn('name_with_avatar', function($row){
          return '<div class="d-flex align-items-center">
                  <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                  <div>
                    <div>'.$row['name'].'</div>
                    <small class="text-muted">'.$row['roll'].'</small>
                  </div>
                  </div>';
        })
        ->addColumn('action', function($row){
          return '<div class="d-flex">
                    <button class="btn btn-primary btn-sm me-2">View</button>
                    <div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:void(0);" class="dropdown-item">Terminate</a>
                      </div>
                    </div>
                  </div>';
        })
        ->rawColumns(['name_with_avatar','action'])
        ->make(true);
    }
    return view(theme_admin . '.certificates.program.view_non_published_students');
  }

  public function view_non_published_course_students(Request $request)
  {
    if ($request->ajax())
    {
      $data = [
          [
              'name' => 'Guy Hawkins',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'score' => '33%',
              'grade' => 'F'
              
          ],
          [
              'name' => 'Eleanor Pena',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'score' => '33%',
              'grade' => 'Ab'
          ],
          [
              'name' => 'Robert Fox',
              'avatar' => asset('images/default/user.png'),
              'roll' => '29384',
              'score' => '33%',
              'grade' => 'F'
          ],
      ];

      return Datatables::of($data)
        ->addIndexColumn()
        ->addColumn('name_with_avatar', function($row){
          return '<div class="d-flex align-items-center">
                  <img src="'.$row['avatar'].'" class="rounded-circle me-3" width="32" height="32">
                  <div>
                    <div>'.$row['name'].'</div>
                    <small class="text-muted">'.$row['roll'].'</small>
                  </div>
                  </div>';
        })
        ->addColumn('action', function($row){
          return '<div class="d-flex">
                    <button class="btn btn-primary btn-sm me-2">View</button>
                    <div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:void(0);" class="dropdown-item">Terminate</a>
                      </div>
                    </div>
                  </div>';
        })
        ->rawColumns(['name_with_avatar','action'])
        ->make(true);
    }
    return view(theme_admin . '.certificates.course.view_non_published_students');
  }

  public function template_create(Request $request)
  {
    if($request->isMethod('post')) 
    {
        $validator = Validator::make($request->all(),[
          'name' => 'required',
          'image' => 'required'
        ]);
        
        if (CertificateHeader::where('client_id', Auth::user()->client_id)
                ->where('name', 'like', '%'.$request->name.'%')
                ->where('type', 'p')
                ->count()
        ) {
            return response()->json([
                'errors' => ['name' => ['A template with the same name already exists.']]
            ], 422); 
        }

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->all()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $file = $request->file('image');

            $filename = ImageHelper::file_upload($file,'certificate_template');
            $certificateData = [
              'name' => $request->name,
              'image' => $filename,
              'type' => 'p',
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
              'is_active' => 'y',
            ];

            $certificateId = CertificateHeader::insertGetId($certificateData);


            $certificateDetailsData = [
              'certificate_header_id' => $certificateId,
              'client_id'             => Auth::user()->client_id,
              'created_by'            => Auth::user()->id,
            ];

            $certificateDetailsId = CertificateDetails::insertGetId($certificateDetailsData);

            DB::commit();

          return response()->json([
            'success' => true,
            'redirect' => Route('grading-certificate.certificates.set_parameters', ['template_id' => $certificateId])
        ]);
    } catch (\Throwable $e) {
        DB::rollback();
        return response()->json([
            'errors' => $e->getMessage()
        ], 500);
      }
    } else {
        return view(theme_admin . '.certificates.template_create');
    }
  }

  public function templateDetailsInfo(Request $request) 
  {
    $returnHTML = view(theme_admin.'.certificates.template_details_side_modal')->render();
    return response()->json(['success' => true, 'html' => $returnHTML]);
  }

  public function set_parameters(Request $request, $template_id)
  {
    $this->data = [];
    if($request->isMethod('post')) {
      $data = ['preview'=>'required'];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) 
      {
        return back()->withErrors('You must set atleast one parameter')->withInput();
      } 
      else 
      {
        DB::beginTransaction();
        try{
          $template = CertificateHeader::where('client_id',Auth::User()->client_id)->where('certificate_header_id',$template_id)->first();
          $certificate_details = CertificateDetails::where('certificate_header_id',$template_id)->update([
            'sty_1'     => $request->preview,
            'is_active' => 'y',
            'updated_by'=> Auth::user()->id,
          ]);
          DB::commit(); 
          Session::flash('success',trans('flash.Added',['module'=>'Template']));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$template->name]));
          return redirect()->route('grading-certificate.certificates.template');
        }
        catch(Exception $e){
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['template'] = CertificateHeader::where('client_id',Auth::User()->client_id)->where('certificate_header_id',$template_id)->first();
      // $this->data['certificate_parameters'] = CertificateParameters::where('client_id',Auth::User()->client_id)->get();
      if ($this->data['template']->type == 'p') {
        $this->data['title'] = 'Program';
      } elseif ($this->data['template']->type == 'c') {
        $this->data['title'] = 'Course';
      }
      $this->data['certificate_parameters'] = CertificateParameters::where('type', $this->data['template']->type)->get();
      return view(theme_admin.'.certificates.set_parameters',$this->data);
    }
  }

  public function preview(Request $request, $template_id)
  {
    if($request->isMethod('post')) {
      $data = ['preview'=>'required'];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) 
      {
        return \Response::json(['error'=>'You must set atleast one parameter']);
      } 
      else 
      {
        $certificate_header = CertificateHeader::where('client_id',Auth::User()->client_id)->where('certificate_header_id',$template_id)->first();
        $preview = $request->preview;
        $certificate_parameters = CertificateParameters::where('type',$certificate_header->type)->get();
        foreach($certificate_parameters as $certificate_parameter)
        {
          $preview = str_replace($certificate_parameter->name,$certificate_parameter->default_value,$preview);
        }
        return \Response::json(['status' => 'true', 'html' => $preview]);
      }
    } else {
      $certificate_detail = CertificateDetails::from('adm_mst_certificate_details as cd')
                                              ->join('adm_mst_certificate_header as ch','ch.certificate_header_id','cd.certificate_header_id')
                                              ->where('cd.client_id',Auth::User()->client_id)
                                              ->where('cd.certificate_header_id',$template_id)->first(['cd.*','ch.type']);
      $certificate_parameters = CertificateParameters::where('type',$certificate_detail->type)->get();
      
      $original = '';
      $preview = '';
      if($certificate_detail)
      {
        $original = $preview = $certificate_detail->sty_1;
        foreach($certificate_parameters as $certificate_parameter)
        {
          $preview = str_replace($certificate_parameter->name,$certificate_parameter->default_value,$preview);
        }
      }
      $this->data['template'] = CertificateHeader::where('client_id',Auth::User()->client_id)->where('certificate_header_id',$template_id)->first();
      $this->data['original'] = $original;
      $this->data['preview'] = $preview;
      $this->data['certificate_parameters'] = $certificate_parameters;
      return view(theme_admin.'.certificates.preview',$this->data);
    }
  }

  public function course_template_create(Request $request)
  {
    if($request->isMethod('post')) 
    {
        $validator = Validator::make($request->all(),[
          'name' => 'required',
        ]);
        
        if (CertificateHeader::where('client_id', Auth::user()->client_id)
                ->where('name', 'like', '%'.$request->name.'%')
                ->where('type', 'c')
                ->count()
        ) {
            return response()->json([
                'errors' => ['name' => ['A template with the same name already exists.']]
            ], 422); 
        }

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->all()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $file = $request->file('image');

            $filename = ImageHelper::file_upload($file,'certificate_template');
            $certificateData = [
              'name' => $request->name,
              'image' => $filename,
              'type' => 'c',
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id,
              'is_active' => 'y',
            ];

            $certificateId = CertificateHeader::insertGetId($certificateData);


            $certificateDetailsData = [
              'certificate_header_id' => $certificateId,
              'client_id'             => Auth::user()->client_id,
              'created_by'            => Auth::user()->id,
            ];

            $certificateDetailsId = CertificateDetails::insertGetId($certificateDetailsData);

            DB::commit();

          return response()->json([
            'success' => true,
            'redirect' => Route('grading-certificate.certificates.set_parameters', ['template_id' => $certificateId])
        ]);
      } catch (\Throwable $e) {
          DB::rollback();
          return response()->json([
              'errors' => [$e->getMessage()],
              'file'   => $e->getFile(),
              'line'   => $e->getLine(),
          ], 500);
      }
    } else {
        return view(theme_admin . '.certificates.course_template_create');
    }
  }

  // public function course_set_parameters(Request $request, $template_id)
  // {
  //   $this->data = [];
  //   if($request->isMethod('post')) {
  //     $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
  //     $preview = str_replace("COURSE-TITLE","Advanced Data Analysis",$preview);
  //     $preview = str_replace("COURSE-ID","DSH10102",$preview);
  //     $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
  //     $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
  //     $preview = str_replace("GRADE","A",$preview);
  //     Session::put('course_certificate_preview', $preview);
  //     return redirect()->route('grading-certificate.certificates.course_preview',2);
  //   }
  //   return view(theme_admin.'.certificates.course_set_parameters',$this->data);
  // }

  // public function course_preview(Request $request, $template_id)
  // {
  //   $this->data = [];
  //   if($request->isMethod('post')) {
  //     $preview = str_replace("STUDENT-NAME","Kaustav Chowdhury Bhattacharya",$request->preview);
  //     $preview = str_replace("COURSE-TITLE","Advanced Data Analysis",$preview);
  //     $preview = str_replace("COURSE-ID","DSH10102",$preview);
  //     $preview = str_replace("ISSUE-DATE","01.01.2025",$preview);
  //     $preview = str_replace("CERTIFICATE-ID","1001-9001",$preview);
  //     $preview = str_replace("GRADE","A",$preview);
  //     Session::put('course_certificate_preview', $preview);
  //     return redirect()->route('grading-certificate.certificates.course_preview',2);
  //   }
  //   $certificate_preview = Session::get('course_certificate_preview');
  //   $this->data['preview'] = $certificate_preview;
  //   return view(theme_admin.'.certificates.course_preview',$this->data);
  // }

  public function getProgramTemplate(Request $request)
  {
    $centerId = $request->input('centre_id');
    $academicstructId = $request->input('academic_struct_id');
    $structId = $request->input('structId');

    $template = StudentCertification::from('adm_mst_ind_student_certification as isc')
        ->join('adm_tran_program_student as ps', 'isc.program_student_id', '=', 'ps.program_student_id')
        ->where('ps.university_program_id', $structId)
        ->select('isc.certificate_header_id')
        ->first();

    return response()->json([
      'certificate_header_id' => $template ? $template->certificate_header_id : null,
    ]);
  }

  public function program_certificate(Request $request)
  {
    $client_id = Auth::user()->client_id;
    $user_id = Auth::user()->id;
    $structId = $request->input('structId');

    $this->data['lest_term_id'] = Terms::where('client_id', $client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id ?? -1;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);

    $this->data['accounts'] = AcademicStructModel::get_structures($client_id);

    $this->data['centres'] = array_filter($this->data['accounts'], function ($item) {
      return isset($item->academic_type_id) && $item->academic_type_id == '1';
    });

    $this->data['templates'] = CertificateHeader::where(['type'=> 'p', 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get();


    $this->data['students'] = ProgramStudentModel::from('adm_tran_program_student as ats')
    ->leftJoin('adm_mst_ind_student_certification as ams', 'ats.program_student_id', '=', 'ams.program_student_id')
    ->leftJoin('users as u', 'ats.user_id', '=', 'u.id')
    ->where('ats.university_program_id', $structId)
    ->whereNull('ams.program_student_id')
    ->select(
        'ats.program_student_id', 
        'ats.university_program_id', 
        'ats.program_id', 
        'ats.user_id', 
        'ats.client_id', 
        'u.full_name', 
        'ams.ind_student_certification_id', 
        'u.identification_number', 
        'u.user_img', 
        DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"), 
        DB::raw("CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name")
    )
    ->get();

    // dd($this->data['students']);

    if ($request->ajax()) {
      return DataTables::of($this->data['students'])
        ->addIndexColumn()
        ->addColumn('full_name', function($row) {
          $shortname = strtoupper(substr($row->student_short_name, 0, 2));
          $image_path = default_user_profile_image($shortname, "rounded-circle");
      
          if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
              $image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
          } else {
              $image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
          }
      
          return '<div class="d-flex align-items-center gap-2">
                      <div class="avatar-wrapper">
                          <div class="avatar me-2">'.$image_path.'</div>
                      </div>
                      <div class="d-flex flex-column">
                          <a href="'.route('student.program_details', $row->user_id).'" class="fw-semibold text-decoration-none">'.$row->student_name.'</a>
                          <small class="text-muted">'.$row->identification_number.'</small>
                      </div>
                  </div>';
          })
      
        ->addColumn('credit', function($row){
          return '105';
        })
        ->addColumn('cgpa', function($row){
          return '8.9';
        })
        ->addColumn('score', function($row){
          return '92%';
        })
        ->addColumn('action', function($row) {
          $btn = '<a href="'.route('grading-certificate.certificates.program_certificate.transcript', ['program_student_id' => $row->program_student_id]).'" class="btn btn-sm btn-primary">Transcript</a>';
          // $btn .= '<div class="d-inline-block">
          //             <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
          //             <div class="dropdown-menu dropdown-menu-end m-0 p-3">
          //               <a href="">'.__('adminstaticword.View').' '.__('adminstaticword.Profile').'</a>
          //             </div>
          //         </div>';
      
          return $btn;
        })   

        ->rawColumns(['action', 'full_name'])
        ->make(true);
    }
    return view(theme_admin . '.certificates.program.generate_certificate', $this->data);
  }

  public function generate_program_certificate(Request $request)
  {
      try {
          if ($request->isMethod('post')) {
              $validated = $request->validate([
                  'students' => 'required', 
                  'certificate_header_id' => 'required'
              ]);
  
              $students = $request->input('students');
              $certificateHeaderId = $request->input('certificate_header_id');
  
              $existingTemplate = StudentCertification::from('adm_mst_ind_student_certification as isc')
                  ->join('adm_tran_program_student as ps', 'isc.program_student_id', '=', 'ps.program_student_id')
                  ->where('ps.university_program_id', $request->input('structId'))
                  ->select('isc.certificate_header_id')
                  ->first();
  
              if ($existingTemplate) {
                  $certificateHeaderId = $existingTemplate->certificate_header_id;
              }
  
              foreach ($students as $program_student_id) {
                  StudentCertification::create([
                      'program_student_id' => $program_student_id,
                      'client_id' => Auth::user()->client_id,
                      'created_by' => Auth::user()->id,
                      'certificate_header_id' => $certificateHeaderId
                  ]);

              }
  
              return response()->json([
                  'success' => 'Certificate Generated Successfully!',
                  'redirect_url' => route('grading-certificate.certificates.index')
              ]);
          } else {
              $formHtml = view(theme_admin . '.certificates.program.form')->render();
              return response()->json([
                  'html' => $formHtml,
                  'action' => route('grading-certificate.certificates.program_certificate.generate_program_certificate')
              ]);
          }
      } catch (\Exception $e) {
        \Log::error('Certificate generation error: ' . $e->getMessage());
        
        if ($e instanceof \Illuminate\Validation\ValidationException && 
            isset($e->errors()['certificate_header_id'])) {
          return response()->json([
            'error' => 'Need to choose program template to generate certificate'
          ], 422);
        }
        
        return response()->json([
          'error' => 'Need to choose program template to generate certificate'
        ], 422);
      }
  }

  public function getDepartmentbycentre(Request $request)
  {
    $centre_id = $request->input('centre_id');

    $department = AcademicStructModel::from('adm_tran_academic_struct as as')
      ->where('as.parent_academic_struct_id', $centre_id)
      ->where('as.client_id', Auth::user()->client_id)
      ->pluck('as.name', 'as.academic_struct_id');

    return response()->json($department);
  }

  public function getUniversityprogramBydept(Request $request)
  {
    $academic_struct_id = $request->input('structId');

    $childAcademicStruct = AcademicStructModel::where('academic_struct_id', $academic_struct_id)
        ->where('client_id', Auth::user()->client_id)
        ->pluck('academic_struct_id');

    $universityPrograms = UniversityProgramModel::whereIn('academic_struct_id', $childAcademicStruct)
        ->pluck('name', 'university_program_id');

    return response()->json($universityPrograms);
  }

  public function getProgramByTermAndUniversityProgram(Request $request)
  {
    $term_id = $request->input('term_id');
    $university_program_id = $request->input('structId');

    $programs = UniversityProgramModel::from('adm_mst_university_program AS up')
        ->join('adm_mst_university_program_course AS upc', 'upc.university_program_id', '=', 'up.university_program_id')
        ->join('adm_mst_university_program_course_semester AS upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->join('courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_program AS p', 'p.program_id', '=', 'upcs.program_id')
        ->where('c.term_id', $term_id)
        ->where('upc.university_program_id', $university_program_id)
        ->where('upc.client_id', Auth::user()->client_id)
        ->where('p.is_active', 'y')
        ->distinct()
        ->pluck('p.name', 'p.program_id');

    return response()->json($programs);
  }

  public function transcript(Request $request, $program_student_id)
  {
    $client_id = Auth::user()->client_id;
    $user_id = Auth::user()->id;
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);

    $this->data['results']  = ProgramStudentModel::from('adm_tran_program_student as ps')
    ->join('adm_tran_program_student as ps_', function ($join) {
        $join->on('ps_.university_program_id', '=', 'ps.university_program_id')
             ->on('ps_.user_id', '=', 'ps.user_id');
    })
    // ->join('adm_tran_course_student as cs', function ($join) {
    //     $join->on('cs.course_id', '=', 'acsg.course_id')
    //          ->on('acsg.student_id', '=', 'cs.user_id')
    //          ->on('cs.term_id', '=', 'ps_.term_id');
    // })
    ->join('adm_tran_course_student as cs', function ($join) {
        $join->on('cs.user_id', '=', 'ps_.user_id')
             ->on('cs.term_id', '=', 'ps_.term_id');
    })
    ->join('courses as c', 'c.id', '=', 'cs.course_id')
    ->join('adm_tran_course_student_grade as acsg', 'ps_.user_id', '=', 'acsg.student_id')
    // ->join('adm_mst_program as p', 'p.program_id', '=', 'ps_.program_id')
    ->join('adm_mst_program as p', function($join) {
        $join->on('p.program_id', '=', 'ps_.program_id')
            ->on('acsg.mst_course_id', '=', 'c.mst_courses_id');
    })

    ->join('adm_mst_result_formate_marks_divition as rfmd', function ($join) {
        $join->on('rfmd.course_id', '=', 'c.id')
             ->on('rfmd.name', '=', 'acsg.name');
    })
    ->where('ps.program_student_id', $program_student_id)
    ->select([
        'p.program_id',
        'p.name as semester',
        'c.title as course_name',
        DB::raw("IF(c.is_elective_course = 'y', 'Elective', 'Core') as course_type"),
        'c.course_code',
        'rfmd.credit',
        'acsg.*'
    ])
    ->get();

    $this->data['program_details'] = ProgramStudentModel::from('adm_tran_program_student as ps')
      ->join('adm_mst_university_program as up', 'ps.university_program_id', '=', 'up.university_program_id')
      ->join('adm_trn_term as t', 'ps.term_id', '=', 't.term_id')
      ->where('ps.program_student_id', $program_student_id)
      ->select(
          'up.name as university_program_name',
          't.term_name'
      )
      ->first();

    $this->data['programs'] = ProgramStudentModel::from('adm_tran_program_student as ps')
        ->join('adm_tran_program_student as ps_', function ($join) {
          $join->on('ps_.university_program_id', '=', 'ps.university_program_id')
              ->on('ps_.user_id', '=', 'ps.user_id');
      })
      ->join('adm_mst_program as p', 'ps_.program_id', '=', 'p.program_id')
      ->where('ps.program_student_id', $program_student_id)
      ->select('p.program_id', 'p.name')
      ->get();

      $new_result_set =[];
      
      foreach ($this->data['results'] as $students ) 
      {
        $new_result_set[$students->program_id][]=$students;
        
      }
      $this->data['new_result']=$new_result_set;

      $this->data['students'] = ProgramStudentModel::from('adm_tran_program_student as atps')
        ->leftJoin('users as u', 'atps.user_id', '=', 'u.id')
        ->where('atps.program_student_id', $program_student_id)
        ->select(
            'u.full_name as full_name', 
            'u.user_img', 
            DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"), 
            DB::raw("CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name")
        )->first();

      $program_id = ProgramStudentModel::where('program_student_id', $program_student_id)
        ->value('program_id');

      $this->data['program_users'] = ProgramStudentModel::from('adm_tran_program_student as atps')
      ->leftJoin('users as u', 'atps.user_id', '=', 'u.id')
      ->where('atps.program_id', $program_id)
      ->select(
          'atps.program_student_id',
          'u.full_name as full_name', 
          DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"), 
      )
      ->get();

      $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', $client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id ?? -1;
      $this->data['transcript'] = SectionModel::where(['client_id' => Auth::User()->client_id])->count();
    
    return view(theme_admin . '.certificates.program.transcript', $this->data);
  }

  public function template_delete($id)
  {
    try {
      $certificate = CertificateHeader::where('certificate_header_id', $id)->first();
      CertificateDetails::where('certificate_header_id', $id)->delete();
      $certificate->delete();
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>'Certificate Template']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$certificate->name])]);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
      }
  }

  public function template_change_status(Request $request)
  {
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
        'certificate_header_id' => 'required',
        'status' => 'required',
      ]);

      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = CertificateHeader::findOrFail($request->certificate_header_id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
							$status_change = ['module'=>'Certificate Template','title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function certificateChangeStatus(Request $request)
  {
    $validated = $request->validate([
      'id' => 'required',
      'status' => 'required',
    ]);

    try {
      $programStudentIds = ProgramStudentModel::where('university_program_id', $validated['id'])
          ->pluck('program_student_id');

      if ($programStudentIds->isNotEmpty()) {
        $certificationCount = StudentCertification::whereIn('program_student_id', $programStudentIds)
            ->count();

        if ($certificationCount > 0) {
            $programcertificate = StudentCertification::whereIn('program_student_id', $programStudentIds)
                ->update(['is_publish' => $validated['status']]);

            return response()->json([
                'status' => 'success',
                'message' => $validated['status'] === 'y' 
                    ? 'Program certification published successfully' 
                    : 'Program certification unpublished successfully',
            ]);
        }
      }

      return response()->json([
          'status' => 'error',
          'message' => 'No certification records found to update status'
      ], 400);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
  }

  public function coursecertificateChangeStatus(Request $request)
  {
    $courseStudentIds = $request->input('course_student_ids', []);

    $lastCert = StudentCertification::whereNotNull('certificate_no')
        ->orderBy('certificate_no', 'desc')
        ->first();

    $nextNumber = 1;
    if ($lastCert && preg_match('/(\d+)$/', $lastCert->certificate_no, $matches)) {
        $nextNumber = (int)$matches[1] + 1;
    }

    foreach ($courseStudentIds as $courseStudentId) {
      $certificate_no = 'cer-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

      StudentCertification::where('course_student_id', $courseStudentId)
        ->update([
            'is_publish' => 'y',
            'publish_date' => now(),
            'certificate_no' => $certificate_no,
        ]);
      $nextNumber++;
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Course Certificates published successfully.'
    ]);
  }
}
