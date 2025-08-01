<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use App\CommonModel;
use App\Terms;
use Carbon;
use Session;
use DB;
use Auth;
use DataTables;

use App\Models\ActivityLog;

class SemesterSubjectApplicationController extends Controller
{
    // public function index(Request $request)
    // {
    //     $client_id = Auth::user()->client_id;
    //     $user_id = Auth::user()->id;
    //     $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    //     $core_program_student = DB::table('adm_tran_program_student as ps')
    //         ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
    //         ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'ps.university_program_id')
    //         ->join('adm_mst_university_program_course_semester as upcs', function($join){
    //             $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
    //                 ->on('upcs.program_id', '=', 'ps.program_id');
    //         })
    //         ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
    //         ->join('adm_mst_courses as amc', 'amc.mst_courses_id', '=', 'upc.mst_courses_id')
    //         ->join('courses as c', function($join){
    //             $join->on('c.term_id', '=', 'ps.term_id')
    //                 ->on('c.mst_courses_id', '=', 'upc.mst_courses_id');
    //         })
    //         ->leftJoin('adm_tran_course_student as cs', function($join) use($user_id) {
    //             $join->on('cs.course_id', '=', 'c.id')
    //                 ->where('cs.user_id', '=', $user_id);
    //         })
    //         ->leftJoin('adm_tran_student_semester_subject_application as ssa', function ($join) use ($user_id) {
    //             $join->on('ssa.course_id', '=', 'c.id')
    //                 ->on('ssa.university_program_id', '=', 'ps.university_program_id')
    //                 ->where('ssa.user_id', '=', $user_id);
    //         })
    //         ->where('ps.is_active', 'y')
    //         ->where('ps.user_id', $user_id)
    //         ->orderBy('ps.university_program_id', 'asc')
    //         ->select(
    //             'ps.program_student_id',
    //             'ps.program_id',
    //             'ps.university_program_id',
    //             'ps.section_id',
    //             'ps.term_id',
    //             'upc.mst_courses_id',
    //             'amc.name as course_name',
    //             'p.name as program_name',
    //             'up.name as university_program_name',
    //             'cs.course_student_id',
    //             'amc.is_elective_course',
    //             'c.id as course_id',
    //             'ssa.student_semester_subject_application_id as application_id',
    //             'ssa.status',
    //         )
    //         ->get()
    //         ->groupBy('university_program_id')
    //         ->orderByRaw("CASE 
    //                 WHEN ssa.status = 'r' THEN 1 
    //                 WHEN ssa.status = 'a' THEN 2 
    //                 WHEN ssa.status = 'ap' THEN 3 
    //                 ELSE 4 
    //             END ASC")
    //         ->map(function ($group) {
    //             $first = $group->first();
    //             $primary_status = $group->where('status', '!=', null)->first()->status;

    //             $core_courses = $group->filter(function ($course) {
    //                 return $course->is_elective_course === 'n' && $course->course_student_id !== null;
    //             })->map(function ($course) {
    //                 return [
    //                     'mst_courses_id' => $course->mst_courses_id,
    //                     'course_name' => $course->course_name,
    //                     'course_student_id' => $course->course_student_id,
    //                     'course_id' => $course->course_id,
    //                     'application_id' => $course->application_id,
    //                 ];
    //             })->values()->all();

    //             $elective_courses = $group->filter(function ($course) {
    //                 return $course->is_elective_course === 'y';
    //             })->map(function ($course) {
    //                 return [
    //                     'mst_courses_id' => $course->mst_courses_id,
    //                     'course_name' => $course->course_name,
    //                     'course_student_id' => $course->course_student_id,
    //                     'course_id' => $course->course_id,
    //                     'application_id' => $course->application_id,
    //                     'status' => $course->status,
    //                 ];
    //             })->values()->all();

    //             return [
    //                 'program_student_id' => $first->program_student_id,
    //                 'program_id' => $first->program_id,
    //                 'university_program_id' => $first->university_program_id,
    //                 'section_id' => $first->section_id,
    //                 'term_id' => $first->term_id,
    //                 'program_name' => $first->program_name,
    //                 'university_program_name' => $first->university_program_name,
    //                 'primary_status' => $primary_status,
    //                 'core_courses' => $core_courses,
    //                 'elective_courses' => $elective_courses,
    //             ];
    //         })
    //         ->values();

    //         // dd($core_program_student);

    //     $this->data['core_program_student'] = $core_program_student;
    //     return view(theme_student . '.semester_subject_application.index', $this->data);     
    // }

    public function index(Request $request)
{
    $client_id = Auth::user()->client_id;
    $user_id = Auth::user()->id;
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $core_program_student = DB::table('adm_tran_program_student as ps')
        ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
        ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'ps.university_program_id')
        ->join('adm_mst_university_program_course_semester as upcs', function($join){
            $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                ->on('upcs.program_id', '=', 'ps.program_id');
        })
        ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
        ->join('adm_mst_courses as amc', 'amc.mst_courses_id', '=', 'upc.mst_courses_id')
        ->join('courses as c', function($join){
            $join->on('c.term_id', '=', 'ps.term_id')
                ->on('c.mst_courses_id', '=', 'upc.mst_courses_id');
        })
        ->leftJoin('adm_tran_course_student as cs', function($join) use($user_id) {
            $join->on('cs.course_id', '=', 'c.id')
                ->where('cs.user_id', '=', $user_id);
        })
        ->leftJoin('adm_tran_student_semester_subject_application as ssa', function ($join) use ($user_id) {
            $join->on('ssa.course_id', '=', 'c.id')
                ->on('ssa.university_program_id', '=', 'ps.university_program_id')
                ->where('ssa.user_id', '=', $user_id);
        })
        ->where('ps.is_active', 'y')
        ->where('ps.user_id', $user_id)
        ->orderBy('ps.university_program_id', 'asc')
        ->orderByRaw("CASE 
            WHEN ssa.status = 'r' THEN 1 
            WHEN ssa.status = 'a' THEN 2 
            WHEN ssa.status = 'ap' THEN 3 
            ELSE 4 
        END ASC")
        ->select(
            'ps.program_student_id',
            'ps.program_id',
            'ps.university_program_id',
            'ps.section_id',
            'ps.term_id',
            'upc.mst_courses_id',
            'amc.name as course_name',
            'p.name as program_name',
            'up.name as university_program_name',
            'cs.course_student_id',
            'amc.is_elective_course',
            'c.id as course_id',
            'ssa.student_semester_subject_application_id as application_id',
            'ssa.status',
        )
        ->get()
        ->groupBy('university_program_id')
        ->map(function ($group) {
            $first = $group->first();

            // Get the first status based on our custom ordering (r, a, ap)
            // Since we already ordered by status priority in the query, the first record will have the highest priority status
            $primary_status = $group->where('status', '!=', null)->first()->status ?? null;

            $core_courses = $group->filter(function ($course) {
                return $course->is_elective_course === 'n' && $course->course_student_id !== null;
            })->map(function ($course) {
                return [
                    'mst_courses_id' => $course->mst_courses_id,
                    'course_name' => $course->course_name,
                    'course_student_id' => $course->course_student_id,
                    'course_id' => $course->course_id,
                    'application_id' => $course->application_id,
                ];
            })->values()->all();

            $elective_courses = $group->filter(function ($course) {
                return $course->is_elective_course === 'y';
            })->map(function ($course) {
                return [
                    'mst_courses_id' => $course->mst_courses_id,
                    'course_name' => $course->course_name,
                    'course_student_id' => $course->course_student_id,
                    'course_id' => $course->course_id,
                    'application_id' => $course->application_id,
                    'status' => $course->status,
                ];
            })->values()->all();

            return [
                'program_student_id' => $first->program_student_id,
                'program_id' => $first->program_id,
                'university_program_id' => $first->university_program_id,
                'section_id' => $first->section_id,
                'term_id' => $first->term_id,
                'program_name' => $first->program_name,
                'university_program_name' => $first->university_program_name,
                'primary_status' => $primary_status, // Add this to access in blade
                'core_courses' => $core_courses,
                'elective_courses' => $elective_courses,
            ];
        })
        ->values();

    $this->data['core_program_student'] = $core_program_student;
    return view(theme_student . '.semester_subject_application.index', $this->data);     
}

    public function apply_course(Request $request)
    {
        $user_id = Auth::user()->id;

        $request->validate([
            'course_ids' => 'required|array',
            'course_ids.*' => 'integer',
            'university_program_id' => 'required|integer',
        ]);

        // Get user's program student data for the specific university program
        $programStudent = DB::table('adm_tran_program_student')
            ->where('user_id', $user_id)
            ->where('university_program_id', $request->university_program_id)
            ->where('is_active', 'y')
            ->first();

        if (!$programStudent) {
            return back()->with('error', 'No active program found for the selected university program.');
        }

        DB::beginTransaction();
        try {
            foreach ($request->course_ids as $courseId) { 
                DB::table('adm_tran_student_semester_subject_application')->insert([
                    'course_id'             => $courseId,
                    'user_id'               => $user_id,
                    'term_id'               => $programStudent->term_id,
                    'client_id'             => Auth::user()->client_id,
                    'university_program_id' => $programStudent->university_program_id,
                    'created_by'            => $user_id,
                    'created_at'            => now(),
                ]);
            }
            DB::commit();
            return back()->with('success', 'Subject applied successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again. Error: ' . $e->getMessage());
        }
    }

    public function show(Request $request)
    {
        $formHtml = view(theme_student.'.semester_subject_application.form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('student.semester_subject_application.show')]);
    }
}
