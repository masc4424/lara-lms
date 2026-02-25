<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\CourseStudentCertification;
use App\Helpers\ImageHelper;

class CertificatePublicController extends Controller
{
    public function view($token)
    {
        $certId = CourseStudentCertification::decodeToken($token);

        if (!$certId) {
            abort(404);
        }

        $cert = DB::table('adm_mst_ind_course_student_certification')
                    ->where('ind_course_student_certification_id', $certId)
                    ->where('is_publish', 'y')
                    ->first();

        if (!$cert) {
            abort(404);
        }

        $header = DB::table('adm_mst_certificate_header')
                    ->where('certificate_header_id', $cert->certificate_header_id)
                    ->first();

        if (!$header) {
            abort(404);
        }

        $details = DB::table('adm_mst_certificate_details')
                    ->where('certificate_header_id', $cert->certificate_header_id)
                    ->first();

        $certificateImageUrl = ImageHelper::file_get_path(
            'certificate_template/' . $header->image,
            $cert->client_id
        );

        $html = null;

        if ($details) {

            $student = DB::table('users')->where('id', $cert->student_id)->first();

            $studentName = trim(
                $student->fname .
                (!empty($student->mname) ? ' ' . $student->mname : '') .
                ' ' . $student->lname
            );

            $course      = DB::table('courses')->where('id', $cert->course_id)->first();
            $courseTitle = $course ? $course->title : '';

            $html = $details->sty_1;

            $signatureReplacement = '';
            if (!empty($student->signature_img)) {
                $signatureUrl = ImageHelper::file_get_path(
                    'signature_img/' . $student->signature_img,
                    $cert->client_id
                );
                $signatureReplacement = '<img src="' . $signatureUrl . '" 
                                            alt="Student Signature" 
                                            style="max-height:60px; max-width:150px;" />';
            }

            $html = str_replace(
                ['STUDENT-NAME', 'ISSUE-DATE', 'Student Signature', 'COURSE-TITLE'],
                [
                    $studentName,
                    date('d M Y', strtotime($cert->publish_date)),
                    $signatureReplacement,
                    $courseTitle
                ],
                $html
            );
        }

        return view('certificate.public_view', [
            'cert'                  => $cert,
            'header'                => $header,
            'html'                  => $html,
            'certificate_image_url' => $certificateImageUrl,
        ]);
    }

    public function download($token)
    {
        $certId = CourseStudentCertification::decodeToken($token);

        if (!$certId) {
            abort(404);
        }

        $cert = DB::table('adm_mst_ind_course_student_certification')
                    ->where('ind_course_student_certification_id', $certId)
                    ->where('is_publish', 'y')
                    ->first();

        if (!$cert) {
            abort(404);
        }

        $header = DB::table('adm_mst_certificate_header')
                    ->where('certificate_header_id', $cert->certificate_header_id)
                    ->first();

        if (!$header) {
            abort(404);
        }

        $certificateImageUrl = ImageHelper::file_get_path(
            'certificate_template/' . $header->image,
            $cert->client_id
        );

        return redirect($certificateImageUrl);
    }
}