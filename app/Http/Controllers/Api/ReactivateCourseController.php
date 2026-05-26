<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReactivateCourseController extends Controller
{
    public function reactivate(Request $request)
    {
        $username   = $request->input('username');
        $courseCode = $request->input('course_code');
        $today      = Carbon::today()->toDateString();

        // ── Case 3: No params → run for all due today ──────────────────────
        if (!$username && !$courseCode) {
            return $this->reactivateAll($today);
        }

        // ── Case 1 & 2: username given (with or without course_code) ────────
        if ($username) {
            return $this->reactivateForUser($username, $courseCode, $today);
        }

        return response()->json(['error' => 'Invalid parameters'], 400);
    }

    // ────────────────────────────────────────────────────────────────────────
    // Case 1 & 2: Specific user, specific or all courses
    // ────────────────────────────────────────────────────────────────────────
    private function reactivateForUser($username, $courseCode, $today)
    {
        // Find user
        $user = DB::table('users')
            ->where('identification_number', $username)
            ->where('is_deleted', 'n')
            ->first();

        if (!$user) {
            return response()->json([
                'error' => "User '{$username}' not found"
            ], 404);
        }

        // Build query for reactive records
        $query = DB::table('adm_tran_course_student_reactive as r')
            ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'r.course_student_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'r.mst_course_id')
            ->join('courses as c', function ($join) use ($user) {
                $join->on('c.mst_courses_id', '=', 'mc.mst_courses_id')
                     ->where('c.client_id', '=', $user->client_id);
            })
            ->select(
                'r.course_student_reactive_id',
                'r.course_student_id',
                'r.mst_course_id',
                'r.student_id',
                'r.calculated_reactivate_date',
                'r.completion_date',
                'r.reactivate_course_yr',
                'r.client_id',
                'mc.name as course_name',
                'mc.course_code',
                'c.id as course_id',
                DB::raw('(SELECT COUNT(*) FROM adm_tran_course_student_reactive_history WHERE course_student_id = r.course_student_id AND mst_course_id = r.mst_course_id) as cycle_count')
            )
            ->where('r.student_id', $user->id)
            ->where('r.is_reactivated', 'n');

        // Filter by course_code if provided
        if ($courseCode) {
            $query->where('mc.course_code', $courseCode);
        }

        $records = $query->get();

        if ($records->isEmpty()) {
            return response()->json([
                'error' => $courseCode
                    ? "No reactive record found for user '{$username}' and course '{$courseCode}'"
                    : "No reactive records found for user '{$username}'"
            ], 404);
        }

        $reactivated = [];
        $notReady    = [];

        foreach ($records as $record) {
            $reactivateDate = Carbon::parse($record->calculated_reactivate_date);
            $currentDate    = Carbon::parse($today);

            // Check if reactivation date has been reached
            if ($currentDate->lt($reactivateDate)) {
                $notReady[] = [
                    'course_code'  => $record->course_code,
                    'course_name'  => $record->course_name,
                    'message'      => "The reset date is not yet reached. Please try after the reset date equals to current date or passes the current date. The reset date is {$reactivateDate->format('d F, Y')}",
                ];
                continue;
            }

            // Reactivation date reached — reset the course
            try {
                DB::transaction(function () use ($record, $today) {

                    // 1. Save to history
                    DB::table('adm_tran_course_student_reactive_history')->insert([
                        'course_student_reactive_id' => $record->course_student_reactive_id,
                        'course_student_id'          => $record->course_student_id,
                        'mst_course_id'              => $record->mst_course_id,
                        'student_id'                 => $record->student_id,
                        'cycle_number'               => $record->cycle_count + 1,
                        'completion_date'            => $record->completion_date,
                        'reactivated_at'             => now(),
                        'reactivate_course_yr'       => $record->reactivate_course_yr,
                        'client_id'                  => $record->client_id,
                        'created_at'                 => now(),
                    ]);

                    // 2. Delete performance (reset progress to 0%)
                    DB::table('adm_tran_course_student_performance')
                        ->where('student_id', $record->student_id)
                        ->where('course_id', $record->course_id)
                        ->delete();

                    // 3. Deactivate certificate
                    DB::table('adm_mst_ind_course_student_certification')
                        ->where('student_id', $record->student_id)
                        ->where('course_id', $record->course_id)
                        ->update([
                            'is_publish' => 'n',
                            'updated_at' => now(),
                        ]);

                    // 4. Update reactive row with next cycle date
                    $nextReactivateDate = Carbon::parse($today)
                        ->addMonths((int) ($record->reactivate_course_yr * 12))
                        ->toDateString();

                    DB::table('adm_tran_course_student_reactive')
                        ->where('course_student_reactive_id', $record->course_student_reactive_id)
                        ->update([
                            'calculated_reactivate_date' => $nextReactivateDate,
                            'completion_date'            => null,
                            'is_reactivated'             => 'n',
                            'reactivated_at'             => now(),
                            'updated_at'                 => now(),
                        ]);
                });

                $reactivated[] = [
                    'course_code'         => $record->course_code,
                    'course_name'         => $record->course_name,
                    'status'              => 'reactivated',
                    'next_reactivate_date'=> Carbon::parse($today)
                        ->addMonths((int) ($record->reactivate_course_yr * 12))
                        ->format('d F, Y'),
                ];

            } catch (\Exception $e) {
                $notReady[] = [
                    'course_code' => $record->course_code,
                    'course_name' => $record->course_name,
                    'message'     => 'Error: ' . $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'user' => [
                'username' => $user->identification_number,
                'email'    => $user->email,
            ],
            'reactivated'       => $reactivated,
            'not_ready'         => $notReady,
            'total_reactivated' => count($reactivated),
            'total_not_ready'   => count($notReady),
        ]);
    }

    // ────────────────────────────────────────────────────────────────────────
    // Case 3: No params — run for all due today, return only skipped ones
    // ────────────────────────────────────────────────────────────────────────
    private function reactivateAll($today)
    {
        $records = DB::table('adm_tran_course_student_reactive as r')
            ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'r.course_student_id')
            ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'r.mst_course_id')
            ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
            ->join('users as u', 'u.id', '=', 'r.student_id')
            ->select(
                'r.course_student_reactive_id',
                'r.course_student_id',
                'r.mst_course_id',
                'r.student_id',
                'r.calculated_reactivate_date',
                'r.completion_date',
                'r.reactivate_course_yr',
                'r.client_id',
                'mc.name as course_name',
                'mc.course_code',
                'c.id as course_id',
                'u.identification_number as username',
                'u.email',
                DB::raw('(SELECT COUNT(*) FROM adm_tran_course_student_reactive_history WHERE course_student_id = r.course_student_id AND mst_course_id = r.mst_course_id) as cycle_count')
            )
            ->where('r.is_reactivated', 'n')
            ->where('r.calculated_reactivate_date', '=', $today)
            ->get();

        $reactivated = 0;
        $failed      = [];

        foreach ($records as $record) {
            try {
                DB::transaction(function () use ($record, $today) {

                    // 1. Save to history
                    DB::table('adm_tran_course_student_reactive_history')->insert([
                        'course_student_reactive_id' => $record->course_student_reactive_id,
                        'course_student_id'          => $record->course_student_id,
                        'mst_course_id'              => $record->mst_course_id,
                        'student_id'                 => $record->student_id,
                        'cycle_number'               => $record->cycle_count + 1,
                        'completion_date'            => $record->completion_date,
                        'reactivated_at'             => now(),
                        'reactivate_course_yr'       => $record->reactivate_course_yr,
                        'client_id'                  => $record->client_id,
                        'created_at'                 => now(),
                    ]);

                    // 2. Delete performance
                    DB::table('adm_tran_course_student_performance')
                        ->where('student_id', $record->student_id)
                        ->where('course_id', $record->course_id)
                        ->delete();

                    // 3. Deactivate certificate
                    DB::table('adm_mst_ind_course_student_certification')
                        ->where('student_id', $record->student_id)
                        ->where('course_id', $record->course_id)
                        ->update([
                            'is_publish' => 'n',
                            'updated_at' => now(),
                        ]);

                    // 4. Update next cycle date
                    $nextReactivateDate = Carbon::parse($today)
                        ->addMonths((int) ($record->reactivate_course_yr * 12))
                        ->toDateString();

                    DB::table('adm_tran_course_student_reactive')
                        ->where('course_student_reactive_id', $record->course_student_reactive_id)
                        ->update([
                            'calculated_reactivate_date' => $nextReactivateDate,
                            'completion_date'            => null,
                            'is_reactivated'             => 'n',
                            'reactivated_at'             => now(),
                            'updated_at'                 => now(),
                        ]);
                });

                $reactivated++;

            } catch (\Exception $e) {
                // Only failed ones returned
                $failed[] = [
                    'username'    => $record->username,
                    'email'       => $record->email,
                    'course_code' => $record->course_code,
                    'error'       => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'total_processed'   => $records->count(),
            'total_reactivated' => $reactivated,
            'total_failed'      => count($failed),
            'failed'            => $failed,
        ]);
    }
}