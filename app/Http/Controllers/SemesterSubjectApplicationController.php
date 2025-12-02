<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\CommonModel;
use App\Models\StudentSemesterSubjectApplication;
use App\SectionModel;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;
use App\ProgramStudentModel;
use App\CourseStudentModel;

use App\Models\ActivityLog;

class SemesterSubjectApplicationController extends Controller
{
    public function index(Request $request)
    {
        if (!permissionCheck(['semester_subject_application_list', 'All Permission'])) {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        if ($request->ajax()) {
            try {
                $query = StudentSemesterSubjectApplication::from('adm_tran_student_semester_subject_application as ssa')
                    ->join('users as u', 'u.id', '=', 'ssa.user_id')
                    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ssa.university_program_id')
                    ->join('adm_trn_term as t', 't.term_id', '=', 'ssa.term_id')
                    ->join('adm_tran_program_student as ps', function ($join) {
                        $join->on('ps.user_id', '=', 'ssa.user_id')
                            ->on('ps.university_program_id', '=', 'ssa.university_program_id')
                            ->on('ps.term_id', '=', 'ssa.term_id');
                    })
                    ->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
                    ->join('courses as c', 'c.id', '=', 'ssa.course_id')
                    ->select(
                        'ssa.student_semester_subject_application_id',
                        'ssa.user_id',
                        'ssa.university_program_id',
                        'ssa.term_id',
                        'u.full_name as student_name',
                        'up.name as program_name',
                        'up.code as program_code',
                        't.term_name',
                        't.start_date',
                        't.end_date',
                        'ps.program_student_id',
                        'ps.program_id',
                        'p.name as semester_name',
                        DB::raw('GROUP_CONCAT(c.course_code ORDER BY c.course_code SEPARATOR ", ") as course_codes')
                    )
                    ->where('ssa.client_id', $client_id)
                    ->whereNotIn('ssa.status', ['r', 'ap'])
                    ->whereIn('up.academic_struct_id', $parentChildAccount);

                if ($request->student_name) {
                    $search = preg_replace('/\s+/', ' ', trim($request->student_name));
                    $query->whereRaw('REPLACE(REPLACE(CONCAT(u.full_name), "  ", " "), "  ", " ") LIKE ?',['%' . $search . '%']);
                }

                if ($request->code) {
                    $query->where('c.course_code', 'like', '%' . $request->code . '%');
                }

                if ($request->term_id) {
                    $query->where('t.term_id', $request->term_id);
                }

                if ($request->university_program_id) {
                    $query->where('up.university_program_id', $request->university_program_id);
                }

                if ($request->program_id) {
                    $query->where('p.program_id', $request->program_id);
                }

                $data = $query
                    ->groupBy(
                        'ssa.user_id',
                        'ssa.university_program_id',
                        'ssa.term_id',
                        'u.full_name',
                        'up.name',
                        't.term_name',
                        't.start_date',
                        't.end_date',
                        'ps.program_id',
                        'p.name'
                    )
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('program_name', function ($row) {
                        return $row->program_name . ' (' . $row->program_code . ')';
                    })
                    ->addColumn('term_name', function ($row) {
                        return $row->term_name . '<br><small>(' . date('d-m-Y', strtotime($row->start_date)) . ' to ' . date('d-m-Y', strtotime($row->end_date)) . ')</small>';
                    })
                    ->addColumn('course_codes', function ($row) {
                        return $row->course_codes;
                    })
                    ->addColumn('action', function ($row) {
                        if (permissionCheck(['semester_subject_application_view', 'All Permission'])) {
                        return '<a href="' . route('semester_subject_application.view_application', $row->user_id) . '" class="btn btn-primary btn-sm">View</a>';
                        }
                    })
                    ->rawColumns(['action', 'term_name', 'course_codes'])
                    ->make(true);

            } catch (Exception $e) {
                return null;
            }
        } else {
            $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
            $this->data['programs'] = ProgramModel::getClientProgram();
            $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
            return view(theme_admin . '.semester_subject_application.index', $this->data);
        }
    }

    public function view_application(Request $request, $user_id)
    {
        $client_id = Auth::user()->client_id;
        
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $core_program_student = ProgramStudentModel::from('adm_tran_program_student as ps')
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
                'up.code as university_program_code',
                'cs.course_student_id',
                'amc.is_elective_course',
                'amc.course_code as course_code',
                'c.id as course_id',
                'ssa.student_semester_subject_application_id as application_id',
                'ssa.status',
            )
            ->get()
            ->groupBy('university_program_id')
            ->map(function ($group) {
                $first = $group->first();

                $elective_courses = $group->filter(function ($course) {
                    return $course->is_elective_course === 'y' && !empty($course->application_id &&  $course->status == 'a');
                })->map(function ($course) {
                    return [
                        'mst_courses_id' => $course->mst_courses_id,
                        'course_name' => $course->course_name,
                        'course_code' => $course->course_code,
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
                    'university_program_code' => $first->university_program_code,
                    'elective_courses' => $elective_courses,
                ];
            })
            ->values();

            // dd($core_program_student);

        $this->data['core_program_student'] = $core_program_student;
        $sections = ProgramStudentModel::from('adm_tran_program_student as ps')
            ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
            ->join('adm_mst_section as s', 's.section_id', '=', 'ps.section_id')
            ->where('ps.is_active', 'y')
            ->where('ps.user_id', $user_id)
            ->select(
                'ps.university_program_id',
                'ps.section_id',
                DB::raw("CONCAT(up.name, ' : ', s.name) as display_name")
            )
            ->get();

        $this->data['sections'] = $sections;

        return view(theme_admin . '.semester_subject_application.view_application', $this->data);     
    }

    public function approve(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'section_id' => 'required'
            ]);

            DB::beginTransaction();
            try {
                $application = StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $id)->first();

                if (!$application) {
                    return response()->json(['error' => 'Application not found.']);
                }

                StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $id)
                    ->update([
                        'status' => 'ap',
                        'section_id' => $request->section_id
                    ]);

                // Insert into adm_tran_course_student
                CourseStudentModel::create([
                    'course_id' => $application->course_id,
                    'section_id' => $request->section_id,
                    'user_id' => $application->user_id,
                    'term_id' => $application->term_id,
                    'client_id' => Auth::user()->client_id,
                    'university_program_id' => $application->university_program_id,
                    'erp_id' => $application->erp_id,
                    'is_active' => $application->is_active,
                    'created_by' => Auth::user()->id
                ]);

                // Delete the record from application table
                StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $id)->delete();

                DB::commit();
                return response()->json([
                    'status' => 'true',
                    'success' => trans('flash.Successfully', ['module' => 'Application Approved']),
                    'redirect_url' => route('semester_subject_application.view_application',$application->user_id) //admin bug 1495, for single approval it should redirect to same page not to index page
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => 'Something went wrong. Please try again.']);
            }

        } else {
            $application = StudentSemesterSubjectApplication::findOrFail($id);
            $courseId = $application->course_id;
            $this->data['application'] = $application;

            return response()->json([
                'action' => route('semester_subject_application.application.approve', $id)
            ]);
        }
    }

    public function reject($id)
    {
        StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $id)->update(['status' => 'r']);
        return redirect()->route('semester_subject_application.index')->with('success', 'Application rejected.');
    }

    public function show(Request $request)
    {
        $formHtml = view(theme_admin.'.semester_subject_application.form')->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('semester_subject_application.show')]);
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'applications' => 'required|array',
            'applications.*.application_id' => 'required',
            'applications.*.section_id' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $approvedCount = 0;
            $errors = [];

            foreach ($request->applications as $applicationData) {
                $applicationId = $applicationData['application_id'];
                $sectionId = $applicationData['section_id'];

                $application = StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $applicationId)->first();

                // Update adm_tran_student_semester_subject_application
                StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $applicationId)
                    ->update([
                        'status' => 'ap',
                        'section_id' => $sectionId,
                    ]);

                // Insert into adm_tran_course_student
                CourseStudentModel::create([
                    'course_id' => $application->course_id,
                    'section_id' => $sectionId,
                    'user_id' => $application->user_id,
                    'term_id' => $application->term_id,
                    'client_id' => Auth::user()->client_id,
                    'university_program_id' => $application->university_program_id,
                    'erp_id' => $application->erp_id,
                    'is_active' => $application->is_active,
                    'created_by' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Delete the record from application table
                StudentSemesterSubjectApplication::where('student_semester_subject_application_id', $applicationId)->delete();

                $approvedCount++;
            }

            DB::commit();

            if ($approvedCount > 0) {
                $message = $approvedCount === 1 ? 'Successfully approved 1 application.' : "Successfully approved {$approvedCount} applications.";

                return response()->json([
                    'status' => 'true',
                    'success' => $message,
                    'approved_count' => $approvedCount,
                    'errors' => $errors,
                    'redirect_url' => route('semester_subject_application.index')
                ]);
            } else {
                return response()->json([
                    'status' => 'false',
                    'error' => 'No applications could be approved. ' . implode(', ', $errors)
                ]);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'status' => 'false',
                'error' => 'Something went wrong. Please try again.'
            ]);
        }
    }

    public function assignToCourse(Request $request)
    {
        $request->validate([
            'program_student_id' => 'required',
        ]);

        $program_student_id = $request->program_student_id;

        if ($request->ajax()) {
            try {
                DB::transaction(function () use ($program_student_id) {

                    DB::statement("
                        CREATE TEMPORARY TABLE IF NOT EXISTS temp_my_data (
                            program_student_id VARCHAR(255)
                        )
                    ");

                    $temp_store_data = [];
                    foreach ($program_student_id as $key => $value) {
                        $temp_store_data[] = ['program_student_id' => $value];
                    }

                    if (!empty($temp_store_data)) {
                        DB::table('temp_my_data')->insert($temp_store_data);
                    }

                    DB::statement("
                        INSERT INTO `adm_tran_course_student`(
                            `course_id`,
                            `section_id`,
                            `user_id`,
                            `term_id`,
                            `client_id`,
                            `university_program_id`,
                            `created_by`
                        )
                        SELECT 
                            sssa.`course_id`,
                            ps.`section_id`,
                            sssa.`user_id`,
                            sssa.`term_id`,
                            sssa.`client_id`,
                            sssa.`university_program_id`,
                            sssa.`client_id` as `created_by`
                        FROM `adm_tran_student_semester_subject_application` as sssa
                        join adm_tran_program_student as ps 
                            on ps.program_student_id = sssa.program_student_id
                        join adm_trn_course_user as cu 
                            on ps.section_id = cu.section_id 
                            and cu.course_id = sssa.course_id  
                            and (if(cu.university_program_id is not null, cu.university_program_id = sssa.university_program_id, 1=1))
                        join temp_my_data 
                            on temp_my_data.program_student_id = sssa.program_student_id
                        left join adm_tran_course_student as cs 
                            on cs.course_id = sssa.course_id 
                            and cs.section_id = cu.section_id 
                            and cs.user_id = sssa.user_id
                        where cs.course_id is null;

                        DELETE t1.* 
                        from adm_tran_student_semester_subject_application as t1 
                        JOIN temp_my_data  
                            on t1.program_student_id = temp_my_data.program_student_id;
                    ");
                });

                return response()->json([
                    'status' => 'success',
                    'message' => 'Assigned to course successfully'
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong: ' . $e->getMessage()
                ], 500);
            }
        } else {
            return view(theme_admin . '.semester_subject_application.index', $this->data);
        }
    }
}
