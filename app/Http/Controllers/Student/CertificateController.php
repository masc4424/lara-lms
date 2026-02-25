<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;

use App\Models\MarksheetCourseStudent;
use App\CourseStudentModel;
use App\Models\StudentCertification;
use App\Models\CertificateHeader;
use App\Models\CertificateParameters;
use App\Models\CertificateDetails;


class CertificateController extends Controller
{
  public function index(Request $request)
  {
    $user = Auth::user();

    // $this->data['certificates'] = StudentCertification::from('adm_mst_ind_student_certification as isc')
    //   ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
    //   ->join('courses as c', 'c.id', '=', 'cs.course_id')
    //   ->join('adm_tran_marksheet_course_student as mcs', function($join) {
    //       $join->on('mcs.mst_course_id', '=', 'c.mst_courses_id')
    //           ->on('mcs.student_id', '=', 'cs.user_id');
    //   })
    //   ->where('mcs.marksheet_type', 'f')
    //   ->where('isc.is_publish', 'y')
    //   ->where('mcs.client_id', Auth::user()->client_id)
    //   ->where('mcs.student_id', Auth::user()->id)
    //   ->select(
    //       'isc.ind_student_certification_id',
    //       'isc.course_student_id',
    //       'c.mst_courses_id as course_id',
    //       'c.title',
    //       'cs.section_id',
    //       'mcs.marksheet_type',
    //       'mcs.student_id',
    //       'isc.certificate_no'
    //   )
    //   ->get();

    $this->data['certificates'] = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
      ->join('courses as c', 'c.id', '=', 'cs.course_id')
      ->join('adm_tran_marksheet_course_student as mcs', function($join) {
          $join->on('mcs.mst_course_id', '=', 'c.mst_courses_id')
              ->on('mcs.student_id', '=', 'cs.user_id');
      })
      ->where('mcs.marksheet_type', 'f')
      ->where('isc.is_publish', 'y')
      ->where('mcs.client_id', Auth::user()->client_id)
      ->where('mcs.student_id', Auth::user()->id)
      ->select(
          'isc.ind_student_certification_id',
          'isc.course_student_id',
          'c.mst_courses_id as course_id',
          'c.title',
          'c.course_code',
          'cs.section_id',
          'mcs.marksheet_type',
          'mcs.student_id',
          'isc.certificate_no'
      )
      ->groupBy(
          'isc.course_student_id',
          'isc.ind_student_certification_id',
          'c.mst_courses_id',
          'c.title',
          'cs.section_id',
          'mcs.marksheet_type',
          'mcs.student_id',
          'isc.certificate_no'
      )
      ->get();

    // $this->data['certificate'] = StudentCertification::where(['is_publish' => 'y','client_id' => Auth::user()->client_id])->count();
    $this->data['certificate'] = $this->data['certificates']->count();
    return view(theme_student.'.certificate.index', $this->data);
  }

  public function view(Request $request, $ind_student_certification_id)
  {
    $per_record_info = StudentCertification::where('ind_student_certification_id', $ind_student_certification_id)->first();
    $template_id = $per_record_info->certificate_header_id;
    $course_id = CourseStudentModel::where('course_student_id', $per_record_info->course_student_id)->value('course_id');

    $this->data['certificate'] = StudentCertification::from('adm_mst_ind_student_certification as isc')
      ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
      ->join('courses as c', 'c.id', '=', 'cs.course_id')
      ->join('adm_tran_marksheet_course_student as mcs', function($join) {
          $join->on('mcs.mst_course_id', '=', 'c.mst_courses_id')
              ->on('mcs.student_id', '=', 'cs.user_id');
      })
      ->join(
          DB::raw('(
              SELECT course_id, client_id, MIN(user_id) AS user_id
              FROM adm_trn_course_user
              WHERE is_active = "y"
              GROUP BY course_id, client_id
          ) as cu'),
          function($join) {
              $join->on('cu.course_id', '=', 'c.id')
                  ->on('cu.client_id', '=', 'mcs.client_id');
          }
      )
      ->join('users as u', 'u.id', '=', 'cu.user_id')
      ->where('mcs.marksheet_type', 'f')
      ->where('isc.is_publish', 'y')
      ->where('mcs.client_id', Auth::user()->client_id)
      ->where('mcs.student_id', Auth::user()->id)
      ->select(
          'isc.ind_student_certification_id',
          'isc.course_student_id',
          'c.mst_courses_id as course_id',
          'c.title as course_name',
          'c.course_code',
          'cs.section_id',
          'isc.publish_date',
          'mcs.marksheet_type',
          'mcs.student_id',
          'isc.certificate_no',
          'u.full_name as instructor_name'
      )
      ->first();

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

        $certificate_detail = CertificateDetails::where('client_id', Auth::user()->client_id)->where('certificate_header_id', $template_id)->first();
        $original = $preview = $certificate_detail ? $certificate_detail->sty_1 : '';
        foreach ($certificate_parameters as $certificate_parameter) {
          $preview = str_replace($certificate_parameter->name, $certificate_parameter->default_value, $preview);
        }

        $this->data['template'] = CertificateHeader::where('client_id', Auth::user()->client_id)->where('certificate_header_id', $template_id)->first();
        $this->data['original'] = $original;
        $this->data['preview'] = $preview;
        $this->data['certificate_parameters'] = $certificate_parameters;

      return view(theme_student . '.certificate.view', $this->data);
    }

  public function course_certificate_preview(Request $request, $ind_student_certification_id)
  {
    $this->data['back_url'] = url()->previous();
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

        return view(theme_student . '.certificate.certificate_preview', $this->data);
      }
  }
}