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
    //     if(!permissionCheck(['student_semester_subject_application_list','All Permission']))
    //     {
    //       return redirect()->back()->withErrors(trans('flash.NoPermission'));
    //     }
    //     $client_id = Auth::user()->client_id;
    //     $user_id = Auth::user()->id;
    //     $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    //     if($request->ajax()) {
	// 		try {
    //             $data = DB::table('adm_tran_program_student as ps')
    //                 ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
    //                 ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'ps.university_program_id')
    //                 ->join('adm_mst_university_program_course_semester as upcs', function($join){
    //                     $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
    //                         ->on('upcs.program_id', '=', 'ps.program_id');
    //                 })
    //                 ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
    //                 ->join('adm_mst_courses as amc', 'amc.mst_courses_id', '=', 'upc.mst_courses_id')
    //                 ->join('courses as c', function($join){
    //                     $join->on('c.term_id', '=', 'ps.term_id')
    //                         ->on('c.mst_courses_id', '=', 'upc.mst_courses_id');
    //                 })
    //                 ->leftJoin('adm_tran_course_student as cs', function($join) use($user_id) {
    //                     $join->on('cs.course_id', '=', 'c.id')
    //                         ->where('cs.user_id', '=', $user_id);
    //                 })
    //                 ->leftJoin('adm_tran_student_semester_subject_application as ssa', function ($join) use ($user_id) {
    //                     $join->on('ssa.course_id', '=', 'c.id')
    //                         ->on('ssa.university_program_id', '=', 'ps.university_program_id')
    //                         ->where('ssa.user_id', '=', $user_id);
    //                 })
    //                 ->where('ps.is_active', 'y')
    //                 ->where('ps.user_id', $user_id)
    //                 ->orderBy('ps.university_program_id', 'asc')
    //                 ->orderByRaw("CASE 
    //                     WHEN ssa.status = 'r' THEN 1 
    //                     WHEN ssa.status = 'a' THEN 2 
    //                     WHEN ssa.status = 'ap' THEN 3 
    //                     ELSE 4 
    //                 END ASC")
    //                 ->select(
    //                     'ps.program_student_id',
    //                     'ps.program_id',
    //                     'ps.university_program_id',
    //                     'ps.section_id',
    //                     'ps.term_id',
    //                     'upc.mst_courses_id',
    //                     'amc.name as course_name',
    //                     'amc.course_code as course_code',
    //                     'p.name as program_name',
    //                     'up.name as university_program_name',
    //                     'cs.course_student_id',
    //                     'amc.is_elective_course',
    //                     'c.id as course_id',
    //                     'ssa.student_semester_subject_application_id as application_id',
    //                     'ssa.status',
    //                 )
    //                 ->groupBy('university_program_id')
    //                 ->get();

    //                 // dd($data);

    //                 return DataTables::of($data)
    //                     ->addIndexColumn()
    //                     ->addColumn('start_date', function($row){
    //                         $btn = '';
                            
    //                         return $btn;
    //                     })
    //                     ->addColumn('end_date', function($row){
    //                         $btn = '';
                            
    //                         return $btn;
    //                     })

    //                     ->addColumn('status', function($row){
    //                         return $row->status;
    //                     })
                        
    //                     ->addColumn('action', function($row){
    //                         $btn = '';

    //                         if ($row->status == 'ap') {
    //                             $btn = '<a href="'.route('student.semester_subject_application.form', $row->program_student_id).'" class="btn btn-sm btn-label-primary">
    //                                         View
    //                                     </a>';
    //                         } else {
    //                             $btn = '<a href="'.route('student.semester_subject_application.form', $row->program_student_id).'" class="btn btn-sm btn-label-primary"> <i class="ti ti-arrow-right"></i></a>';
    //                         }

    //                         return $btn;
    //                     })

    //                     ->rawColumns(['action'])
            
    //                     ->make(true);
    //         }
    //         catch(Exception $e) {
	// 			return null;
	// 		}
    //     } else {
    //         if(!permissionCheck(['student_semester_subject_application_list','All Permission']))
    //         {
    //             return redirect()->back()->withErrors(trans('flash.NoPermission'));
    //         }
    //         return view(theme_student . '.semester_subject_application.index');   
    //     }
    // }

    // public function form(Request $request, $program_student_id)
    // {
    //     $user_id = Auth::user()->id;

    //     // Fetch elective courses with group info
    //     $data = DB::table('adm_tran_program_student as ps')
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
    //         ->Join('adm_mst_university_program_semester_elective_group_course as upsegc', function($join){
    //             $join->on('upsegc.university_program_course_semester_id', '=', 'upcs.university_program_course_semester_id');
    //         })
    //         ->Join('adm_mst_university_program_semester_elective_group as upseg', 'upseg.university_program_semester_elective_group_id', '=', 'upsegc.university_program_semester_elective_group_id')
    //         ->Join('alpha_numaric as an', 'an.id', '=', 'upseg.group_name')
    //         ->where('ps.is_active', 'y')
    //         ->where('ps.user_id', $user_id)
    //         ->where('ps.program_student_id', $program_student_id)
    //         ->where('c.is_elective_course', 'y')
    //         ->orderBy('ps.university_program_id', 'asc')
    //         ->orderBy('upseg.university_program_semester_elective_group_id')
    //         ->orderByRaw("CASE 
    //             WHEN ssa.status = 'r' THEN 1 
    //             WHEN ssa.status = 'a' THEN 2 
    //             WHEN ssa.status = 'ap' THEN 3 
    //             ELSE 4 
    //         END ASC")
    //         ->select(
    //             'ps.program_student_id',
    //             'ps.program_id',
    //             'ps.university_program_id',
    //             'ps.section_id',
    //             'ps.term_id',
    //             'upc.mst_courses_id',
    //             'amc.name as course_name',
    //             'amc.course_code as course_code',
    //             'p.name as program_name',
    //             'up.name as university_program_name',
    //             'cs.course_student_id',
    //             'amc.is_elective_course',
    //             'c.id as course_id',
    //             'amc.course_credits as credits',
    //             'ssa.student_semester_subject_application_id as application_id',
    //             'ssa.status',
    //             'upseg.university_program_semester_elective_group_id',
    //             'an.name as group_name',
    //             'upseg.number_of_selectrive_subject'
    //         )
    //         ->get();

    //         // dd($data);

    //     $core_program_student = $data
    //         ->groupBy('university_program_id')
    //         ->map(function ($courses) {
    //             $first = $courses->first();
    //             return [
    //                 "program_student_id" => $first->program_student_id,
    //                 "program_id" => $first->program_id,
    //                 "university_program_id" => $first->university_program_id,
    //                 "section_id" => $first->section_id,
    //                 "term_id" => $first->term_id,
    //                 "university_program_name" => $first->university_program_name,
    //                 "program_name" => $first->program_name,
    //                 "groups" => $courses->groupBy('university_program_semester_elective_group_id')
    //                     ->map(function($groupCourses, $groupId){
    //                         $first = $groupCourses->first();
    //                         $selectedCount = $groupCourses->where('application_id', '!=', null)->count();
                            
    //                         return [
    //                             "university_program_semester_elective_group_id" => $groupId,
    //                             "group_name" => $first->group_name,
    //                             "number_of_selectrive_subject" => $first->number_of_selectrive_subject ?? 0,
    //                             "courses" => $groupCourses->map(function($c){
    //                                 return [
    //                                     "mst_courses_id" => $c->mst_courses_id,
    //                                     "course_name" => $c->course_name,
    //                                     "course_code" => $c->course_code,
    //                                     "course_student_id" => $c->course_student_id,
    //                                     "is_elective_course" => $c->is_elective_course,
    //                                     "course_id" => $c->course_id,
    //                                     "credits" => $c->credits,
    //                                     "application_id" => $c->application_id,
    //                                     "status" => $c->status,
    //                                     "is_selected" => $c->application_id && in_array($c->status, ['a','ap']),
    //                                     "is_locked"   => $c->application_id && in_array($c->status, ['a','ap']),
    //                                 ];
    //                             })->values()
    //                         ];
    //                     })->values()
    //             ];
    //         })->values();

    //     $this->data['program_student_id'] = $program_student_id;
    //     $this->data['core_program_student'] = $core_program_student;

    //     // dd($this->data['core_program_student']);

    //     return view(theme_student . '.semester_subject_application.form', $this->data);
    // }

    public function form(Request $request)
    {
        if(!permissionCheck(['student_semester_subject_application_list','All Permission']))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $data = DB::table('adm_tran_program_student as ps')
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
            ->join('adm_mst_university_program_semester_elective_group_course as upsegc', function($join){
                $join->on('upsegc.university_program_course_semester_id', '=', 'upcs.university_program_course_semester_id');
            })
            ->join('adm_mst_university_program_semester_elective_group as upseg', 'upseg.university_program_semester_elective_group_id', '=', 'upsegc.university_program_semester_elective_group_id')
            ->join('alpha_numaric as an', 'an.id', '=', 'upseg.group_name')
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
                'amc.course_code as course_code',
                'p.name as program_name',
                'up.name as university_program_name',
                'cs.course_student_id',
                'amc.is_elective_course',
                'c.id as course_id',
                'amc.course_credits as credits',
                'ssa.student_semester_subject_application_id as application_id',
                'ssa.status',
                'upseg.university_program_semester_elective_group_id',
                'an.name as group_name',
                'upseg.number_of_selectrive_subject'
            )
            ->get();

        $core_program_student = $data
            ->groupBy('university_program_id')
            ->map(function ($courses) {
                $first = $courses->first();
                return [
                    "program_student_id" => $first->program_student_id,
                    "program_id" => $first->program_id,
                    "university_program_id" => $first->university_program_id,
                    "section_id" => $first->section_id,
                    "term_id" => $first->term_id,
                    "university_program_name" => $first->university_program_name,
                    "program_name" => $first->program_name,
                    "groups" => $courses->groupBy('university_program_semester_elective_group_id')
                        ->map(function($groupCourses, $groupId){
                            $first = $groupCourses->first();
                            $selectedCount = $groupCourses->where('application_id', '!=', null)->count();
                            $assignedCount = $groupCourses->whereNotNull('course_student_id')->count(); 
                            return [
                                "university_program_semester_elective_group_id" => $groupId,
                                "group_name" => $first->group_name,
                                "number_of_selectrive_subject" => $first->number_of_selectrive_subject ?? 0,
                                "preselected_count" => $assignedCount,
                                "courses" => $groupCourses->map(function($c){
                                    $status = $c->status;
                                    $statusLabel = null;

                                    if ($c->course_student_id) {
                                        $status = 'assigned';
                                    }
                                    return [
                                        "mst_courses_id" => $c->mst_courses_id,
                                        "course_name" => $c->course_name,
                                        "course_code" => $c->course_code,
                                        "course_student_id" => $c->course_student_id,
                                        "is_elective_course" => $c->is_elective_course,
                                        "course_id" => $c->course_id,
                                        "credits" => $c->credits,
                                        "application_id" => $c->application_id,
                                        "status" => $status,
                                        "is_selected" => $c->course_student_id ? true : ($c->application_id && in_array($c->status, ['a','ap'])),
                                        "is_locked"   => $c->course_student_id ? true : ($c->application_id && in_array($c->status, ['a','ap'])),
                                    ];
                                })->values()
                            ];
                        })->values()
                ];
            })->values();
            

        $this->data['core_program_student'] = $core_program_student;
        return view(theme_student . '.semester_subject_application.form', $this->data);     
    }

    public function apply_course(Request $request)
    {
        $user_id = Auth::user()->id;

        $request->validate([
            'course_ids' => 'required|array',
            'university_program_id' => 'required',
        ]);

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
                $existing = DB::table('adm_tran_student_semester_subject_application')
                    ->where('program_student_id', $programStudent->program_student_id)
                    ->where('course_id', $courseId)
                    ->where('user_id', $user_id)
                    ->where('university_program_id', $programStudent->university_program_id)
                    ->first();

                if ($existing) {
                    if ($existing->status === 'r') {
                        DB::table('adm_tran_student_semester_subject_application')
                            ->where('student_semester_subject_application_id', $existing->student_semester_subject_application_id)
                            ->update([
                                'status' => 'a',
                                'updated_by' => $user_id,
                            ]);
                    }
                } else {
                    DB::table('adm_tran_student_semester_subject_application')->insert([
                        'program_student_id'    => $programStudent->program_student_id,
                        'course_id'             => $courseId,
                        'user_id'               => $user_id,
                        'term_id'               => $programStudent->term_id,
                        'client_id'             => Auth::user()->client_id,
                        'university_program_id' => $programStudent->university_program_id,
                        'created_by'            => $user_id,
                    ]);
                }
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
