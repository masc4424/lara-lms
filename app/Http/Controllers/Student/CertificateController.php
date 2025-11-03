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


class CertificateController extends Controller
{
  public function index(Request $request)
  {
    $user = Auth::user();

    $this->data['certificate'] = CourseStudentModel::join('courses as c', 'c.id', '=', 'adm_tran_course_student.course_id')
      ->join('adm_tran_marksheet_course_student as mcs', 'mcs.mst_course_id', '=', 'c.mst_courses_id')
      ->whereColumn('adm_tran_course_student.user_id', '=', 'mcs.student_id')
      ->where('mcs.marksheet_type', 'f')
      ->where('mcs.client_id', Auth::User()->client_id)
      ->where('mcs.student_id', Auth::User()->id)
      ->select(
          'c.mst_courses_id as course_id',
          'c.title',
          'adm_tran_course_student.section_id',
          'mcs.marksheet_type',
          'mcs.student_id'
      )
      ->get();

    // dd($this->data['certificate']);

    $this->data['upcoming_course'] = $this->data['certificate'];

    return view(theme_student.'.certificate.index', $this->data);
  }

  public function view(Request $request, $course_id)
  {
    $clientId = Auth::user()->client_id;
    $userId = Auth::user()->id;

    $certificate = DB::table('adm_tran_marksheet_course_student as mcs')
      ->join('courses as c', 'c.mst_courses_id', '=', 'mcs.mst_course_id')
      ->join('adm_trn_course_user as cu', function($join) {
          $join->on('cu.course_id', '=', 'c.id')
              ->on('cu.client_id', '=', 'mcs.client_id');
      })
      ->join('users as u', 'u.id', '=', 'cu.user_id')
      ->where('c.mst_courses_id', $course_id)
      ->where('mcs.client_id', $clientId)
      ->where('mcs.student_id', $userId)
      ->where('cu.is_active', 'y')
      ->select(
          'c.title as course_name',
          'mcs.marksheet_type',
          'mcs.student_id',
          'cu.user_id as instructor_id',
          'u.full_name as instructor_name',
          'mcs.created_at'
      )
      ->first();

    // dd($certificate);

    return view(theme_student . '.certificate.view', compact('certificate'));
  }

}