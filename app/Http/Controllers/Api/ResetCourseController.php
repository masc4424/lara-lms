<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResetCourseController extends Controller
{
    public function resetCourse(Request $request)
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

        // Find user by identification_number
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

        // Get latest active term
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

                // Delete all performance records (clears progress)
                $deletedPerformance = DB::table('adm_tran_course_student_performance')
                    ->where('student_id', $user->id)
                    ->where('course_id', $course->id)
                    ->delete();

                // Delete certificate if issued
                $deletedCert = DB::table('adm_mst_ind_course_student_certification')
                    ->where('student_id', $user->id)
                    ->where('course_id', $course->id)
                    ->delete();

                $results[] = [
                    'course_id'            => $courseCode,
                    'course_name'          => $course->name,
                    'status'               => 'reset',
                    'deleted_performance'  => $deletedPerformance,
                    'deleted_certificate'  => $deletedCert,
                    'message'              => "Course reset successfully for '{$username}'",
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
            'reset'        => $results,
            'failed'       => $errors,
            'total_reset'  => count($results),
            'total_failed' => count($errors),
        ]);
    }
}