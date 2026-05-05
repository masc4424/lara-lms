<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseListController extends Controller
{
    public function index(Request $request)
    {
        $clientId = $request->query('client_id');

        if (!$clientId) {
            return response()->json([
                'error' => 'client_id is required'
            ], 400);
        }

        // Get latest active term for this client (same logic as existing course listing)
        $latestTerm = DB::table('adm_trn_term')
            ->where('client_id', $clientId)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->first();

        if (!$latestTerm) {
            return response()->json([
                'results'    => [],
                'pagination' => [
                    'next'      => null,
                    'previous'  => null,
                    'count'     => 0,
                    'num_pages' => 1,
                ],
            ]);
        }

        $courses = DB::table('adm_mst_courses as mc')
            ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
            ->select(
                'mc.mst_courses_id',
                'mc.name',
                'mc.course_code',
                'mc.short_detail',
                'mc.slug',
                'mc.duration',
                'mc.duration_type',
                'c.id as courses_table_id',
                'c.preview_image'
            )
            ->where('mc.client_id', $clientId)
            ->where('mc.is_active', 'y')
            ->where('c.is_active', 'y')
            ->where('c.term_id', $latestTerm->term_id)
            ->groupBy('mc.mst_courses_id')
            ->get();

        $baseUrl = config('app.url');

        $results = $courses->map(function ($course) use ($baseUrl, $clientId) {

            $imageUri = $course->preview_image
                ? "/lms_media/course/{$course->preview_image}"
                : null;
            $imageAbsolute = $imageUri ? "{$baseUrl}{$imageUri}" : null;

            return [
                'blocks_url'        => "{$baseUrl}/api/courses/v2/blocks/?course_id=" . urlencode($course->course_code),
                'effort'            => $course->duration ? "{$course->duration} {$course->duration_type}" : null,
                'end'               => null,
                'enrollment_start'  => null,
                'enrollment_end'    => null,
                'id'                => $course->course_code,
                'media'             => [
                    'banner_image' => [
                        'uri'          => $imageUri,
                        'uri_absolute' => $imageAbsolute,
                    ],
                    'course_image' => [
                        'uri' => $imageUri,
                    ],
                    'course_video' => [
                        'uri' => null,
                    ],
                    'image' => [
                        'raw'   => $imageAbsolute,
                        'small' => $imageAbsolute,
                        'large' => $imageAbsolute,
                    ],
                ],
                'name'              => $course->name,
                'number'            => $course->mst_courses_id,
                'org'               => $clientId,
                'short_description' => $course->short_detail ?? '',
                'start'             => null,
                'start_display'     => null,
                'start_type'        => 'empty',
                'pacing'            => 'instructor',
                'mobile_available'  => false,
                'hidden'            => false,
                'invitation_only'   => false,
                'course_id'         => $course->course_code,
                'courses_table_id'  => $course->courses_table_id,
            ];
        });

        return response()->json([
            'results'    => $results,
            'pagination' => [
                'next'      => null,
                'previous'  => null,
                'count'     => $results->count(),
                'num_pages' => 1,
            ],
        ]);
    }
}