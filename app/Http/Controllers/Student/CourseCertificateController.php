<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
use App\Course;
use App\CourseStudentModel;
use App\Models\StudentCertification;
use App\Models\CourseStudentCertification;
use App\Models\CertificateHeader;
use App\Helpers\ImageHelper;
use DataTables;

class CourseCertificateController extends Controller
{
    public function index(Request $request, $id)
    {
        $studentId = Auth::user()->id;

        if ($request->ajax()) {

            $query = CourseStudentCertification::where('course_id', $id)
                        ->where('student_id', $studentId)
                        ->where('is_publish', 'y')
                        ->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function($row){

                    $header = CertificateHeader::where(
                        'certificate_header_id',
                        $row->certificate_header_id
                    )->first();

                    if(!$header){
                        return '';
                    }

                    $imageUrl = ImageHelper::file_get_path(
                        'certificate_template/' . $header->image,
                        Auth::user()->client_id
                    );

                    return '<a href="'.$imageUrl.'" 
                                target="_blank" 
                                class="btn btn-sm btn-primary">
                                View Certificate
                            </a>';
                })
                ->rawColumns(['action'])
                ->make(true);

        } else {

            $courseCertificate = CourseStudentCertification::where('course_id', $id)
                        ->where('student_id', $studentId)
                        ->where('is_publish', 'y')
                        ->first();

            $header              = null;
            $details             = null;
            $html                = null;
            $certificateImageUrl = null;

            if ($courseCertificate) {

                $header = DB::table('adm_mst_certificate_header')
                            ->where('certificate_header_id', $courseCertificate->certificate_header_id)
                            ->first();

                $details = DB::table('adm_mst_certificate_details')
                            ->where('certificate_header_id', $courseCertificate->certificate_header_id)
                            ->first();

                if ($header) {
                    $certificateImageUrl = ImageHelper::file_get_path(
                        'certificate_template/' . $header->image,
                        Auth::user()->client_id
                    );
                }

                if ($details) {

                    $user = Auth::user();

                    // Build full name from fname, mname, lname
                    $studentName = trim(
                        $user->fname . 
                        (!empty($user->mname) ? ' ' . $user->mname : '') . 
                        ' ' . $user->lname
                    );

                    $course      = Course::find($id);
                    $courseTitle = $course ? $course->title : '';

                    $html = $details->sty_1;

                    // Build signature replacement value
                    $signatureReplacement = '';
                    if (!empty($user->signature_img)) {
                        $signatureUrl = ImageHelper::file_get_path(
                            'signature_img/' . $user->signature_img,
                            $user->client_id
                        );
                        $signatureReplacement = '<img src="' . $signatureUrl . '" 
                                                    alt="Student Signature" 
                                                    style="max-height:60px; max-width:150px;" />';
                    }

                    $html = str_replace(
                        ['STUDENT-NAME', 'ISSUE-DATE', 'Student Signature', 'COURSE-TITLE'],
                        [
                            $studentName,
                            date('d M Y', strtotime($courseCertificate->publish_date)),
                            $signatureReplacement,
                            $courseTitle
                        ],
                        $html
                    );
                }
            }

            // For form.blade.php banner block (uses StudentCertification with ind_student_certification_id)
            $courseStudent = CourseStudentModel::where('course_id', $id)->where('user_id', Auth::user()->id)->first();
            $this->data['certificate'] = null;

            if ($courseStudent) {
                $studentCertificate = StudentCertification::where('course_student_id', $courseStudent->course_student_id)->where('is_publish', 'y')->first();
                if ($studentCertificate) {
                    $this->data['certificate'] = $studentCertificate;
                }
            }
            $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

            $per_formance = DB::select('call test_student_course_performance_course_without_quiz(' . $id . ',' . $userId . ')');
            $this->data['course_completion_percentage'] = round($per_formance[0]->total_read_performance_percentage ?? 0);


            $this->data['course_certificate']    = $courseCertificate;
            $this->data['header']                = $header;
            $this->data['html']                  = $html;
            $this->data['certificate_image_url'] = $certificateImageUrl;
            $this->data['view_url']              = $courseCertificate->view_url ?? null;
            $this->data['download_url']          = $courseCertificate->download_url ?? null;

            $this->data['row']       = Course::find($id);
            $this->data['title']     = 'Course Certificate';
            $this->data['custom_js'] = 'course_certificate.js';

            $this->data['tab_content'] = view(
                view_student.'.course.tabs.course_certificate',
                $this->data
            )->render();

            return view(view_student.'.course.form', $this->data);
        }
    }
}