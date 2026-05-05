<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarkCourseCompleteController extends Controller
{
    public function markComplete(Request $request)
    {
        $username  = $request->input('username');
        $courseIds = $request->input('course_ids') ?? $request->input('course_id');

        if (!$username) {
            return response()->json(['error' => 'username is required'], 400);
        }

        if (!$courseIds) {
            return response()->json(['error' => 'course_id or course_ids is required'], 400);
        }

        if (is_string($courseIds)) {
            $courseIds = [$courseIds];
        }

        // Find user by identification_number (username in the system)
        $user = DB::table('users')
            ->where('identification_number', $username)
            ->where('is_deleted', 'n')
            ->first();

        if (!$user) {
            return response()->json([
                'error' => "User '{$username}' not found"
            ], 404);
        }

        $clientId = $user->client_id;

        // Get latest active term for this user's client
        $latestTerm = DB::table('adm_trn_term')
            ->where('client_id', $clientId)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->first();

        if (!$latestTerm) {
            return response()->json(['error' => 'No active term found'], 404);
        }

        $results = [];
        $errors  = [];

        foreach ($courseIds as $courseCode) {
            try {
                // Find course by course_code in active term
                $course = DB::table('courses as c')
                    ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                    ->select('c.id', 'c.mst_courses_id', 'c.term_id', 'mc.name', 'c.course_code')
                    ->where('mc.course_code', $courseCode)
                    ->where('c.client_id', $clientId)
                    ->where('c.term_id', $latestTerm->term_id)
                    ->where('c.is_active', 'y')
                    ->first();

                if (!$course) {
                    $errors[] = ['course_id' => $courseCode, 'error' => 'Course not found in active term'];
                    continue;
                }

                // Check if user is enrolled
                $enrollment = DB::table('adm_tran_course_student')
                    ->where('user_id', $user->id)
                    ->where('course_id', $course->id)
                    ->where('client_id', $clientId)
                    ->first();

                if (!$enrollment) {
                    $errors[] = [
                        'course_id' => $courseCode,
                        'error'     => "User '{$username}' is not enrolled in this course",
                    ];
                    continue;
                }

                // Get all content sessions for this course
                $contentSessions = DB::table('adm_tran_course_structure as cs')
                    ->join('adm_tran_course_structure_content_session as cscs', 'cscs.course_structure_id', '=', 'cs.course_structure_id')
                    ->where('cs.course_id', $course->id)
                    ->where('cscs.is_active', 'y')
                    ->select('cscs.course_structure_content_session_id')
                    ->get();

                if ($contentSessions->isEmpty()) {
                    $errors[] = ['course_id' => $courseCode, 'error' => 'No content found for this course'];
                    continue;
                }

                // Mark each content session as completed
                foreach ($contentSessions as $session) {
                    $exists = DB::table('adm_tran_course_student_performance')
                        ->where('course_structure_content_session_id', $session->course_structure_content_session_id)
                        ->where('student_id', $user->id)
                        ->where('course_id', $course->id)
                        ->exists();

                    if (!$exists) {
                        DB::table('adm_tran_course_student_performance')->insert([
                            'course_structure_content_session_id' => $session->course_structure_content_session_id,
                            'student_id'             => $user->id,
                            'course_id'              => $course->id,
                            'performance_percentage' => 100,
                            'created_at'             => now(),
                            'updated_at'             => now(),
                        ]);
                    } else {
                        DB::table('adm_tran_course_student_performance')
                            ->where('course_structure_content_session_id', $session->course_structure_content_session_id)
                            ->where('student_id', $user->id)
                            ->where('course_id', $course->id)
                            ->update([
                                'performance_percentage' => 100,
                                'updated_at'             => now(),
                            ]);
                    }
                }

                // Issue certificate if not already issued
                $alreadyCertified = DB::table('adm_mst_ind_course_student_certification')
                    ->where('course_id', $course->id)
                    ->where('student_id', $user->id)
                    ->exists();

                $certData = null;

                if (!$alreadyCertified) {
                    $certificateHeaderId = DB::table('adm_mst_certificate_course_map')
                        ->where('course_id', $course->id)
                        ->value('certificate_header_id');

                    if ($certificateHeaderId) {
                        $certId = DB::table('adm_mst_ind_course_student_certification')->insertGetId([
                            'certificate_header_id' => $certificateHeaderId,
                            'course_id'             => $course->id,
                            'student_id'            => $user->id,
                            'is_publish'            => 'y',
                            'publish_date'          => now(),
                            'client_id'             => $clientId,
                            'created_by'            => $user->id,
                            'created_at'            => now(),
                        ]);

                        $certData = DB::table('adm_mst_ind_course_student_certification')
                            ->where('ind_course_student_certification_id', $certId)
                            ->first();
                    }
                } else {
                    $certData = DB::table('adm_mst_ind_course_student_certification')
                        ->where('course_id', $course->id)
                        ->where('student_id', $user->id)
                        ->first();
                }

                $results[] = [
                    'course_id'      => $courseCode,
                    'course_name'    => $course->name,
                    'status'         => 'completed',
                    'total_sessions' => $contentSessions->count(),
                    'certificate'    => $certData ? [
                        'view_url'     => $certData->view_url ?? null,
                        'download_url' => $certData->download_url ?? null,
                        'publish_date' => $certData->publish_date ?? null,
                    ] : null,
                    'message'        => "All {$contentSessions->count()} sessions marked complete for '{$username}'",
                ];

            } catch (\Exception $e) {
                $errors[] = [
                    'course_id' => $courseCode,
                    'error'     => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'user' => [
                'user_id'  => $user->id,
                'username' => $user->identification_number,
            ],
            'completed'       => $results,
            'failed'          => $errors,
            'total_completed' => count($results),
            'total_failed'    => count($errors),
        ]);
    }
}