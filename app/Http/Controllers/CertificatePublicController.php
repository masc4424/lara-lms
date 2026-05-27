<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\CourseStudentCertification;
use App\Helpers\ImageHelper;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificatePublicController extends Controller
{
    /**
     * Base dimensions of the certificate builder canvas (in pixels).
     * Must match the drag-and-drop editor canvas size.
     */
    // private int $baseWidth  = 1122;
    // private int $baseHeight = 794;

    // /**
    //  * Convert any hardcoded px left/top values in the HTML to percentages.
    //  * This ensures correct positioning in the PDF regardless of DPI/resolution.
    //  */
    // private function sanitizeHtml(string $html): string
    // {
    //     // Convert left: Xpx → %
    //     $html = preg_replace_callback(
    //         '/left:\s*([\d.]+)px/i',
    //         fn($m) => 'left: ' . round(($m[1] / $this->baseWidth) * 100, 4) . '%',
    //         $html
    //     );

    //     // Convert top: Xpx → %
    //     $html = preg_replace_callback(
    //         '/top:\s*([\d.]+)px/i',
    //         fn($m) => 'top: ' . round(($m[1] / $this->baseHeight) * 100, 4) . '%',
    //         $html
    //     );

    //     return $html;
    // }

    private float $baseWidth  = 1122.0; // 841pt in editor px
    private float $baseHeight = 695.0; // 595pt = 595px in editor (1:1)

    private function sanitizeHtml(string $html): string
    {
        // Convert any px left → %
        $html = preg_replace_callback(
            '/left:\s*([\d.]+)px/i',
            fn($m) => 'left: ' . round(($m[1] / $this->baseWidth) * 100, 4) . '%',
            $html
        );

        // Convert any px top → %
        $html = preg_replace_callback(
            '/top:\s*([\d.]+)px/i',
            fn($m) => 'top: ' . round(($m[1] / $this->baseHeight) * 100, 4) . '%',
            $html
        );

        return $html;
    }

    /**
     * Build certificate data from token — shared by view and download
     */
    private function getCertificateData($token): array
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
                                            alt="Learner Signature" 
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

        return [
            'cert'                  => $cert,
            'header'                => $header,
            'html'                  => $html,
            'certificate_image_url' => $certificateImageUrl,
        ];
    }

    public function view($token)
    {
        $data = $this->getCertificateData($token);

        return view('certificate.public_view', $data);
    }

    public function download($token)
    {
        $data = $this->getCertificateData($token);

        // Sanitize HTML — convert any px positions to % before PDF rendering
        if (!empty($data['html'])) {
            $data['html'] = $this->sanitizeHtml($data['html']);
        }

        $cert     = $data['cert'];
        $student  = DB::table('users')->where('id', $cert->student_id)->first();
        $course   = DB::table('courses')->where('id', $cert->course_id)->first();

        $studentName    = trim($student->fname . (!empty($student->mname) ? ' ' . $student->mname : '') . ' ' . $student->lname);
        $courseTitle    = $course ? $course->title : 'Certificate';
        $completionDate = date('d-M-Y', strtotime($cert->publish_date));

        // Clean filename — remove special characters
        $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $courseTitle . '_' . $studentName . '_' . $completionDate) . '.pdf';

        $pdf = Pdf::loadView('certificate.public_download', $data)
                    ->setPaper('a4', 'landscape')
                    ->setOption('margin_top', 0)
                    ->setOption('margin_bottom', 0)
                    ->setOption('margin_left', 0)
                    ->setOption('margin_right', 0)
                    ->setOption('isHtml5ParserEnabled', true)
                    ->setOption('isRemoteEnabled', true)
                    ->setOption('dpi', 96)
                    ->setOption('defaultFont', 'sans-serif')
                    ->setOption('enable_css_float', true)
                    ->setOption('enable_html5_parser', true);

        return $pdf->download($filename);
    }
}