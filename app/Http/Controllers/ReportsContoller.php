<?php

namespace App\Http\Controllers;

use App\Exports\CurriculumProgramReportExport;
use App\Exports\CurriculumSemesterReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use DataTables;
use Session;
use Validator;
use Carbon\Carbon;

use App\Course;
use App\RoutineModel;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\AcademicStructModel;
use App\ExaminationNameModel;
use App\AssignExamStudentModel;
use App\Terms;
use App\User;
use App\MstCourse;
use App\RoleModel;
use App\SectionModel;

use App\CommonModel;
use App\ProgramStudentModel;
use App\ExaminationModel;
use App\CourseUser;
use App\CourseStudentModel;

use App\Models\LessonPlan;
use App\Models\ActivityLog;
use App\AcademicStructureUserRoleModel;
use App\Models\StudentProfileModel;
use App\Models\MarksheetCourseStudent;
use App\Models\MarksheetHeader;
use App\Models\MarksheetStudent;
use App\ClientModel;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use App\Models\ActiveCourseStudentGrade;

use App\Exports\StateDashboardReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Helpers\ImageHelper;
use App\Exports\TodaysAttendanceReportExport;
use App\Exports\SemesterAttendanceReportExport;
use App\Exports\CourseCompletionReportExport;
use App\Models\StudentCertification;
use App\Models\CertificateParameters;
use App\Models\CertificateDetails;
use App\Models\CertificateHeader;

class ReportsContoller extends Controller
{
    public function examinations(Request $request)
    {

       
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['exam_type_id'] = isset($request->exam_type_id) ? $request->exam_type_id : NULL;
        $this->data['status'] = isset($request->status) ? $request->status : NULL;

        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['exam_types'] = ExaminationNameModel::where('is_active','y')->where('client_id',Auth::User()->client_id)->get(['examination_name_id','name']);

        /*Report data*/




        $costom_condition = '';

        if($request->input('program_id'))
        {
            $costom_condition .= ' AND p.program_id='.$request->input('program_id');

        }

        if($request->input('course_id'))
        {

            $costom_condition .= ' AND c1.id='.$request->input('course_id');

        }

        if($request->input('term_id'))
        {

            $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

        }


        if($request->input('schedule_type'))
        {

            $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

        }

        if($request->input('exam_template_type'))
        {

            $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

        }
        if($request->input('exam_type_id'))
        {

            $costom_condition .= " AND c.examination_name_id ='".$request->input('exam_type_id')."' ";

        }
        if($request->input('status')) {
            switch($request->input('status')) {
                case '1': // Running
                    $costom_condition .= " AND NOW() BETWEEN elps.start_time AND elps.end_time ";
                    break;
                case '2': // Upcoming
                    $costom_condition .= " AND now() <= elps.start_time ";
                    break;
                case '3': // Completed
                    $costom_condition .= " AND now() >= elps.end_time ";
                    break;
            }
        }



        $this->data['running_exam_list'] = DB::Select("

        SELECT t1.*
        ,COUNT(es.student_id) as total_student
        ,SUM(IF(es.start_time,1,0)) as attendent_student
        ,SUM(IF(es.end_at,1,0)) as submite_student
        ,SUM(IF(es.all_question_one_file_upload IS NOT NULL AND es.all_question_one_file_upload != '' AND es.all_question_one_file_upload != 0, 1, 0)) as files_uploaded
        FROM
        (   
            SELECT
            c.examination_id,
            en.name AS exam_type,
            elps.start_time,
            elps.end_time as end_at,
            case
                when NOW() BETWEEN elps.start_time AND elps.end_time then 'Running'
                when now() <= elps.start_time then 'Upcoming'
                when now() >= elps.end_time then 'Completed'
                else 'no'
            end as status,
            c.name,
            if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
            if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
            ec.duration,
            sum(cd.pass_marks) as pass_marks,
            sum(cd.total_marks) as total_marks,
            sum(cd.max_attempt_question) as max_attempt_question,
            sum(cd.total_number_question) as total_number_question 
            FROM
            adm_tran_examination AS c
            JOIN adm_mst_examination_name AS en ON en.examination_name_id = c.examination_name_id
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
            JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.examination_id = c.examination_id
            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
            WHERE c.exam_type = 'e' AND c.client_id = ".Auth::User()->client_id." ".$costom_condition." AND elps.start_time IS NOT NULL
            GROUP BY
            c.examination_id
        ) as t1

        LEFT JOIN (select aes.* from adm_tran_assign_exam_student as aes join users as u on u.id = aes.student_id and u.user_type='s') as es on es.examination_id = t1.examination_id
        GROUP by t1.examination_id

        ");


        // dd($this->data['running_exam_list']);




       
        /*End report data*/

        return view(view_admin.'.reports.examinations', $this->data);
    }

    public function dept_program(Request $request)
    {

        if ($request->ajax()) {
            try {
                //$programs = UniversityProgramModel::getClientProgram();

                $client_id = Auth::User()->client_id;
                $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
                $result = UniversityProgramModel::join('adm_tran_academic_struct as acs','acs.academic_struct_id','adm_mst_university_program.academic_struct_id')

                ->where('adm_mst_university_program.client_id',$client_id)->where('adm_mst_university_program.is_active','y');
                if(!empty($parentChildAccount))
                {
                $result = $result->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
                }

                if($request->academic_struct_id)
                {
                    $result = $result->where('adm_mst_university_program.academic_struct_id',$request->academic_struct_id);
                }

                if($request->university_program_id)
                {
                    $result = $result->where('adm_mst_university_program.university_program_id',$request->university_program_id);
                }


                $result = $result->select('adm_mst_university_program.*','acs.name as dept_name')->get();

                

                return DataTables::of($result)
                    ->addIndexColumn()
                    ->addColumn('name', function($row) {
                        //$department = AcademicStructModel::find($row->academic_struct_id);
                        return $row->dept_name ? $row->dept_name : 'N/A';
                    })
                    ->addColumn('program_name', function($row) {
                        return $row->name . ' (' . $row->code . ')';
                    })        
                    ->addColumn('action', function($row) {
                        $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';

                            $btn .= '<a href="' . route('reports.deptprogramstudent',$row->university_program_id) . '" class="dropdown-item" data-id="" data-action="" >Show Students</a>
                            <div class="dropdown-divider"></div>';

                            $btn .= '<a href="' . route('reports.deptprogramteacher',$row->university_program_id) . '" class="dropdown-item" data-id="" data-action="" >Show Teachers</a>';
                              
                        $btn.= '</div>
                        </div>';
                        return $btn;
                    })
                    ->rawColumns(['action', 'name', 'program_name','hod'])
                    ->make(true);
            } catch (Exception $e) {
                return null;
            }
        } else {


        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);


        
        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);



        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }

            
        $this->data['departments'] = $department->select(['name', 'code','academic_struct_id'])->get();

            $this->data['programs'] = UniversityProgramModel::getClientProgram();
            return view(view_admin.'.reports.dept_program', $this->data);
        }
    }


    public function examination_attendance(Request $request)
    {
        $this->data['title'] = 'Media and Communication';
        return view(view_admin.'.reports.examination_attendance', $this->data);
    }

    public function examination_score(Request $request)
    {
        $this->data['title'] = 'Media and Communication';
        return view(view_admin.'.reports.examination_score', $this->data);
    }

    public function student_activity_attandance(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
        $this->data['academic_struct_id'] = isset($request->academic_struct_id) ? $request->academic_struct_id : NULL;
        $this->data['qparam'] = '';
        
        // AUTO-SELECT FIRST SECTION IF COURSE IS SELECTED BUT NO SECTION
        $autoSelectedSection = false;
        if ($request->course_id && !$request->section_id) {
            $query = DB::table('adm_tran_course_student')
                ->join('adm_mst_section', 'adm_tran_course_student.section_id', '=', 'adm_mst_section.section_id')
                ->where('adm_tran_course_student.course_id', $request->course_id);
            
            // ADDED: Filter by academic_struct_id if provided
            if ($request->academic_struct_id) {
                $query->where('adm_mst_section.academic_struct_id', $request->academic_struct_id);
            }
            
            $firstSection = $query->select('adm_mst_section.section_id', 'adm_mst_section.name')
                ->orderBy('adm_mst_section.section_id', 'asc')
                ->groupBy('adm_mst_section.section_id', 'adm_mst_section.name')
                ->first();
                
            if ($firstSection) {
                $this->data['section_id'] = $firstSection->section_id;
                $autoSelectedSection = true;
                $request->merge(['section_id' => $firstSection->section_id]);
            }
        }
        
        if(isset($request->term_id) && isset($request->program_id) && isset($request->course_id)) {
            $this->data['qparam'] = '?term_id='.$request->term_id.'&program_id='.$request->program_id.'&course_id='.$request->course_id;
            if(isset($request->section_id)) {
                $this->data['qparam'] .= '&section_id='.$request->section_id;
            }

            if(isset($request->academic_struct_id)) {
                $this->data['qparam'] .= '&academic_struct_id='.$request->academic_struct_id;
            }
        }
        $this->data['class_taken'] = 0;
        $this->data['low_attendance'] = 'N/A';
        $this->data['report_data'] = array();
        $this->data['auto_selected_section'] = $autoSelectedSection;
        
        // Get sections for the selected course to populate dropdown
        $this->data['sections'] = [];
        if($request->course_id) {
            $query = DB::table('adm_tran_course_student')
                ->join('adm_mst_section', 'adm_tran_course_student.section_id', '=', 'adm_mst_section.section_id')
                ->where('adm_tran_course_student.course_id', $request->course_id);
            
            // ADDED: Filter sections dropdown by academic_struct_id if provided
            if ($request->academic_struct_id) {
                $query->where('adm_mst_section.academic_struct_id', $request->academic_struct_id);
            }
            
            $this->data['sections'] = $query->select('adm_mst_section.section_id', 'adm_mst_section.name')
                ->orderBy('adm_mst_section.section_id', 'asc')
                ->distinct()
                ->get();
        }
        
        if($request->course_id && $request->term_id)
        {
            // Use the section_id (which may be auto-selected)
            $sectionId = $this->data['section_id'];
            
            $class_taken_query = "SELECT COUNT(DISTINCT(sa.routine_id)) as total_class_taken 
                                    FROM `adm_trn_student_attendence` sa
                                    INNER JOIN `adm_tran_routine` r ON r.routine_id = sa.routine_id
                                    LEFT JOIN `adm_tran_routine_header` AS trh ON trh.routine_header_id = r.routine_header_id
                                    LEFT JOIN `adm_tran_routine_header_section` AS trhs ON trhs.routine_header_id = trh.routine_header_id
                                    INNER JOIN users u ON u.id = sa.student_id and u.user_type = 's'
                                    WHERE r.course_id = ".$request->course_id;
            
            if($sectionId)
            {
                $class_taken_query .= " AND trhs.section_id = ".$sectionId;
            }
            
            if($request->academic_struct_id)
            {
                $class_taken_query .= " AND u.academic_struct_id = ".$request->academic_struct_id;
            }

            $class_taken = DB::select($class_taken_query);
            
            if(isset($class_taken[0])) {
                $total_class_taken = $class_taken[0]->total_class_taken;
                $this->data['class_taken'] = $class_taken[0]->total_class_taken;
                
                if($total_class_taken>0) {
                    $low_attendance_query = "SELECT count(*) as low_attendance FROM (
                        SELECT
                            sa.student_id,
                            u.academic_struct_id,
                            ROUND((SUM(IF(sa.attendence_type = '1', 1, 0))*100)/$total_class_taken) AS total
                        FROM
                            adm_trn_student_attendence sa
                        INNER JOIN adm_tran_routine r ON
                            r.routine_id = sa.routine_id
                        LEFT JOIN `adm_tran_routine_header` AS trh
                        ON
                            trh.routine_header_id = r.routine_header_id
                        LEFT JOIN `adm_tran_routine_header_section` AS trhs
                        ON
                            trhs.routine_header_id = trh.routine_header_id
                        INNER JOIN users u ON
                            u.id = sa.student_id and u.user_type = 's'
                        WHERE
                            r.course_id = ".$request->course_id;

                    if($sectionId)
                    {
                        $low_attendance_query .= " AND trhs.section_id = ".$sectionId;
                    }

                    if($request->academic_struct_id)
                    {
                        $low_attendance_query .= " AND u.academic_struct_id = ".$request->academic_struct_id;
                    }

                    $low_attendance_query .= " GROUP BY sa.student_id HAVING total < 75) as t1";

                    $low_attendance = DB::select($low_attendance_query);
                    if(isset($low_attendance[0])) {
                        $this->data['low_attendance'] = $low_attendance[0]->low_attendance;
                    }
                } 
            }
            

            $report_query = "SELECT 
                                cst.user_id as student_id,
                                CONCAT(u.fname, ' ', u.lname) AS student_name,
                                CONCAT(
                                    SUBSTRING(u.fname, 1, 1),
                                    SUBSTRING(u.lname, 1, 1)
                                ) AS student_short_name,
                                u.user_img AS student_image,
                                u.academic_struct_id,
                                u.identification_number,
                                s.name as section_name,
                                ps.roll_no,
                                COALESCE(COUNT(DISTINCT CASE WHEN sa.attendence_type = '1' THEN r.routine_id END), 0) AS attendance
                            FROM
                                adm_tran_course_student AS cst
                            INNER JOIN adm_mst_section s ON
                                s.section_id = cst.section_id
                            INNER JOIN users u ON
                                u.id = cst.user_id AND u.user_type = 's'
                            LEFT JOIN adm_tran_program_student ps ON
                                ps.user_id = cst.user_id
                            LEFT JOIN adm_trn_student_attendence sa ON
                                sa.student_id = cst.user_id
                            LEFT JOIN adm_tran_routine r ON
                                r.routine_id = sa.routine_id 
                            LEFT JOIN adm_tran_routine_header trh ON 
                                trh.routine_header_id = r.routine_header_id
                            LEFT JOIN adm_tran_routine_header_section trhs ON 
                                trhs.routine_header_id = trh.routine_header_id
                            WHERE cst.course_id = ".$request->course_id."
                            AND trh.course_id = ".$request->course_id;

            if($sectionId) {
                $report_query .= " AND trhs.section_id = ".$sectionId;
            }

            if($request->academic_struct_id) {
                $report_query .= " AND u.academic_struct_id = ".$request->academic_struct_id;
            }

            $report_query .= " GROUP BY cst.user_id, u.fname, u.lname, u.user_img, u.academic_struct_id, 
                                u.identification_number, s.name, ps.roll_no
                            ORDER BY ps.roll_no, u.fname";

            $this->data['report_data'] = DB::select($report_query);
        }
        
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        
        return view(view_admin.'.reports.student_activity_attandance', $this->data);
    }

    public function semester_attendance(Request $request)
    {

        if ($request->ajax()) {
            try {
                $client_id = Auth::User()->client_id;
                $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

                $custom_condition = '';
                if(!empty($parentChildAccount))
                {
                    $parentChildAccount = implode(',', $parentChildAccount);
                    $custom_condition .= ' AND up.academic_struct_id IN ('.$parentChildAccount.')';
                }

                if ($request->input('term_id')) {
                    $custom_condition .= ' AND c.term_id = ' . $request->input('term_id');
                }
                else
                {
                    $term_id = Terms::where('term_type','a')->where('is_active','y')->count() ? Terms::where('term_type','a')->where('is_active','y')->orderBy('term_id','DESC')->first()->term_id : 0;
                    $custom_condition .= ' AND c.term_id = ' . $term_id;
                }
                if ($request->input('university_program_id')) {
                    $custom_condition .= ' AND ps.university_program_id = ' . $request->input('university_program_id');
                }
                if ($request->input('program_id')) {
                    $custom_condition .= ' AND ps.program_id = ' . $request->input('program_id');
                }
            
                $result = DB::Select("
                    SELECT
                        u.full_name,
                        u.id,
                        u.identification_number,
                        u.user_img,
                        ps.program_id,
                        ps.university_program_id,
                        c.term_id,
                        COUNT(sa.student_attendence_id) as total_class,
                        COUNT(IF(sa.attendence_type = '0', 1, NULL)) AS total_absent,
                        COUNT(IF(sa.attendence_type = '1', 1, NULL)) AS total_present,
                        GROUP_CONCAT(DISTINCT c.title SEPARATOR ', ') AS course_name
                        
                    FROM
                        `adm_trn_student_attendence` as sa
                        JOIN adm_tran_routine as r on r.routine_id = sa.routine_id
                        JOIN users as u on u.id = sa.student_id
                        JOIN adm_tran_program_student as ps on ps.user_id = u.id
                        JOIN adm_mst_university_program as up on up.university_program_id = ps.university_program_id
                        JOIN courses as c on c.id = r.course_id
                        WHERE r.client_id = $client_id
                        ".$custom_condition."
                        GROUP BY u.id, c.term_id;
                ");
                

                return DataTables::of($result)
                    ->addIndexColumn()
                    ->addColumn('full_name', function ($row) {
                        $shortname = strtoupper(substr($row->full_name, 0, 1));
                        $image_path = default_user_profile_image($shortname, "rounded-circle");
              
                        // if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/' . $row->user_img)) {
                        //   $image_path = '<img src="' . ImageHelper::file_get_path('profile_img/' . $row->user_img) . '" alt="Avatar" class="rounded-circle">';
                        // } else {
                            $image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
                        //}
              
                        return '<div class="d-flex align-items-center gap-2">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-2">' . $image_path . '</div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <div class="fw-semibold text-decoration-none">'.$row->full_name.'</div>
                                        <small class="text-muted">'.$row->identification_number.'</small>
                                    </div>
                                </div>';
                    })
                    ->addColumn('course_name', function($row) {
                        $courses = $row->course_name ? explode(",", $row->course_name) : [];
                        return implode(',', $courses);                    
                    })
                   
                    ->addColumn('classes_attended', function($row) {
                        $taken = $row->total_present;
                        $total = $row->total_class;
                    
                        return $taken . '/' . $total;
                    })

                    // ->addColumn('attendance', function($row) {
                    //     $taken = $row->total_present;
                    //     $total = $row->total_class;
                    
                    //     $attendance_percentage = $total > 0 ? round(($taken / $total) * 100) : 0;
                    //     $color = $attendance_percentage > 75 ? 'success' : 'danger';
                    
                    //     return '<div class="chart-progress me-3" data-color="'.$color.'" data-series="'.$attendance_percentage.'" data-progress_variant="true"></div>';
                    // }) 
                    ->addColumn('attendance', function($row) {
                        $taken = $row->total_present;
                        $total = $row->total_class;
                    
                        if ($total > 0) {
                            $percentage = round(($taken / $total) * 100);
                        } else {
                            $percentage = 0;
                        }
                    
                    
                        return  $percentage .'%';
                    })                                        

                    ->rawColumns(['full_name', 'course_name', 'classes_attended','attendance'])
                    ->make(true);
            } catch (Exception $e) {
                return null;
            }
        } else {
            $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
            if(permissionCheck(['semester_attendance_export','All Permission'])){
                $this->data['route_export'] = route('reports.semester_attendance.export');
                } else{
                $this->data['route_export'] = null;
            }
            $this->data['title'] = "Semester Attendance";

            $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

            return view(view_admin.'.reports.semester_attendance', $this->data);
        }
    }

    public function semester_attendance_courses(Request $request, $user_id, $term_id) 
    {
        $user = User::find($user_id);
        $shortname = strtoupper(substr($user->full_name, 0, 1));         
        if (!empty($user->user_img) && ImageHelper::file_exists_check('profile_img/' . $user->user_img)) {
            $image_path = ImageHelper::file_get_path('profile_img/' . $user->user_img);
        } else {
            $image_path = default_user_profile_image($shortname, "rounded-circle");
        }

        $this->data['user'] = $user;
        $this->data['image_path'] = $image_path;
        $this->data['courses'] = DB::Select("SELECT
                u.full_name,
                u.identification_number,
                up.name as university_program_name,
                p.name as semester_name,
                c.title as course_name,
                c.course_code 
            FROM
                `adm_tran_program_student` AS ps
            JOIN users AS u
            ON
                u.id = ps.user_id
            JOIN adm_mst_university_program AS up
            ON
                up.university_program_id = ps.university_program_id
            JOIN adm_mst_program AS p
            ON
                p.program_id = ps.program_id
            JOIN adm_tran_course_student AS cs
            ON
                cs.term_id = ps.term_id AND ps.user_id = cs.user_id
            JOIN courses AS c
            ON
                c.id = cs.course_id
            JOIN adm_trn_student_attendence AS sa
            ON
                sa.student_id = ps.user_id
            JOIN adm_tran_routine as r
            ON 
                r.routine_id = sa.routine_id
            AND
                r.course_id = c.id
            WHERE
                ps.term_id = $term_id AND ps.user_id = $user_id AND
                ps.is_delete = 'n'
            GROUP BY c.id;")
            ;

        $returnHTML = view(view_admin.'.reports.semester_attendance_courses', $this->data)->render();

        return response()->json(['success' => true, 'html' => $returnHTML]);
    }

    public function student_struct_attendance_report(Request $request, $course_id = null, $student_id= null, $academic_struct_id=null, $term_id = null)
    {
        $course_id = $course_id;
        $student_id = $student_id;
        $id = (int)$student_id;
        // dd($id);
        $structureIds = CommonModel::parentChildAccountStructure($request->academic_struct_id);
        // dd($structureIds);
        $client_id = Auth::User()->client_id;
        $term_id = (int) $term_id;
        // dd($term_id);



        // Query 1: Student program courses with term and program information
        $result = User::from('users AS u')
                    ->join('adm_tran_program_student AS ps', 'ps.user_id', '=', 'u.id')
                    ->join('adm_trn_term AS t',function($join){
                        $join->on('t.term_id','=','ps.term_id')
                            ->where('t.is_active','y');
                    })
                    ->join('adm_mst_program AS p', 'p.program_id', '=', 'ps.program_id')
                    ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'ps.university_program_id')
                    ->leftjoin('adm_tran_course_student AS cs', function ($join) use ($id) {
                        $join->on('cs.term_id', '=', 'ps.term_id')
                            ->where('cs.user_id', '=', $id);
                    })
                    ->leftjoin('courses AS c', function ($join) {
                        $join->on('c.id', '=', 'cs.course_id')
                            ->on('c.program_id', '=', 'ps.program_id')
                            ->on('c.term_id', '=', 'ps.term_id');
                    })
                    ->select(
                        'ps.program_student_id',
                        'cs.course_student_id',
                        't.term_id',
                        'up.university_program_id',
                        'p.program_id',
                        't.term_name',
                        'up.name AS program_name',
                        'p.name AS semester_name',
                        'c.id',
                        'c.title'
                    )
                    ->where('u.id', '=', $id)
                    ->get();

        $this->data['result'] = array();
        foreach($result as $key=>$value)
        {
        $this->data['result'][$value->program_student_id][]=$value;
        }

        // Query 2: Program courses grouped by term and program
        $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
                        ->Join('adm_trn_term as term','term.term_id','=','courses.term_id')
                        ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                        ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')
                        ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
                        ->Join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')
                        ->join('adm_tran_program_student as ps',function($join){
                            $join->on('ps.user_id','atcs.user_id')
                            ->on('atcs.term_id','atcs.term_id')
                            ->on('program.university_program_id','ps.university_program_id')
                            ->on('ps.program_id','upcs.program_id');
                        })
                        ->select('courses.id as courses_id','courses.title as course','term.term_id','term.term_name as term','program.university_program_id','program.name as program')
                        ->where('atcs.user_id', '=' , $id)
                        ->where('atcs.client_id', '=' , Auth::User()->client_id)
                        ->where('term.is_active', 'y')
                        ->get();

        $data = $program_courses;
        $this->data['data'] = array();
        foreach($data as $key=>$value)
        {
        $this->data['data'][$value->term][$value->program][]=$value->course;
        }

        // Query 3: User details with related information
        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
            ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
            ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
            ->leftJoin('adm_trn_term as t',function($join){
            $join->on('t.term_id','=','ps.term_id')
                    ->where('t.is_active','y');
            })
            ->where('users.id',$id)
            ->where('ps.is_active','y')
            ->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
            ->first();
        $this->data['row'] = $user; 

        // Query 4: Account roles
        $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                ->pluck('cr.role_name');
        $this->data['roles'] = 'N/A';
        if($account_role) {
        $this->data['roles'] = implode(', ', $account_role->toArray());
        }

        // Query 5: Profile data from sync table
        $profileData = StudentProfileModel::join('users as u', function($join) {
        $join->on(
            DB::raw("u.identification_number COLLATE utf8mb4_general_ci"),
            '=',
            'adm_sync_student_profile_data.enrollment_no'
        );
        })
        ->where('u.id',$id)
        ->select('adm_sync_student_profile_data.*')
        ->first();
        $this->data['profileData'] = $profileData;

        // Query 6: Single student data performance
        $structureIdsStr = implode(',', $structureIds);
        $student_performance_data = DB::select("
            SELECT
                t1.id,
                t1.num_contain,
                t2.num_student,
                t2.asperformance_percentage AS total_asperformance_percentage,
                t2.asperformance_percentage * 100 /(
                    t1.num_contain * t2.num_student * 100
                ) AS course_performance,
                attendance_data.total_classes,
                attendance_data.classes_attended,
                attendance_data.attendance_percentage
            FROM
                (
                SELECT
                    c.id,
                    c.mst_courses_id,
                    cscs.section_id,
                    COUNT(
                        DISTINCT cscs.course_structure_content_session_id
                    ) AS num_contain
                FROM
                    `courses` AS c
                JOIN adm_mst_university_program_course AS upc
                ON
                    upc.mst_courses_id = c.mst_courses_id
                JOIN adm_mst_university_program AS up
                ON
                    up.university_program_id = upc.university_program_id AND up.academic_struct_id IN({$structureIdsStr})
                LEFT JOIN `adm_tran_course_structure` AS cs
                ON
                    cs.course_id = c.id
                LEFT JOIN adm_tran_course_structure_content_session AS cscs
                ON
                    cscs.course_structure_id = cs.course_structure_id
                WHERE
                    c.client_id = {$client_id} AND c.term_id = {$term_id}
                GROUP BY
                    c.id,
                    cscs.section_id
            ) AS t1
            LEFT JOIN(
                SELECT c.id,
                    c.mst_courses_id,
                    cs.section_id,
                    cs.group_id,
                    COUNT(DISTINCT(cs.course_student_id)) AS num_student,
                    cs.term_id,
                    cs.university_program_id,
                    SUM(cscs.performance_percentage) asperformance_percentage
                FROM
                    `courses` AS c
                JOIN adm_mst_university_program_course AS upc
                ON
                    upc.mst_courses_id = c.mst_courses_id
                JOIN adm_mst_university_program AS up
                ON
                    up.university_program_id = upc.university_program_id
                JOIN adm_tran_course_student AS cs
                ON
                    cs.course_id = c.id
                JOIN adm_trn_academic_structure_user_role AS asur
                ON
                    asur.user_id = cs.user_id
                AND
                    asur.academic_struct_id IN ({$academic_struct_id})
                JOIN roles AS r
                ON
                    r.id = asur.role_id AND r.student_specific = 'y'
                LEFT JOIN adm_tran_course_student_performance AS cscs
                ON
                    cscs.course_id = cs.course_id AND cscs.student_id = cs.user_id AND IF(
                        cscs.section_id,
                        cscs.section_id = cs.section_id,
                        1 = 1
                    )
                WHERE
                    c.client_id = {$client_id} AND c.term_id = {$term_id}
                    AND cs.user_id = {$id}
                GROUP BY
                    c.id
            ) AS t2
            ON
                t2.id = t1.id AND IF(
                    t1.section_id,
                    t1.section_id = t2.section_id,
                    1 = 1
                )
            LEFT JOIN (
                SELECT 
                    rh.course_id,
                    cs_att.user_id AS student_id,
                    cs_att.section_id,
                    COUNT(DISTINCT r.routine_id) AS total_classes,
                    COUNT(DISTINCT CASE WHEN sa.attendence_type = '1' THEN r.routine_id END) AS classes_attended,
                    ROUND(
                        (COUNT(DISTINCT CASE WHEN sa.attendence_type = '1' THEN r.routine_id END) * 100.0 / 
                        NULLIF(COUNT(DISTINCT r.routine_id), 0)),
                        2
                    ) AS attendance_percentage
                FROM adm_tran_course_student cs_att
                JOIN adm_tran_routine_header rh ON rh.course_id = cs_att.course_id
                JOIN adm_tran_routine_header_section rhs ON rh.routine_header_id = rhs.routine_header_id 
                    AND rhs.section_id = cs_att.section_id
                JOIN adm_tran_routine r ON r.routine_header_id = rh.routine_header_id
                INNER JOIN adm_trn_student_attendence sa ON r.routine_id = sa.routine_id 
                    AND sa.student_id = cs_att.user_id
                WHERE 
                    r.date <= CURRENT_DATE
                    AND r.is_active = 'y'
                    AND rh.is_active = 'y'
                    AND rhs.is_active = 'y'
                    AND cs_att.user_id = {$id}
                GROUP BY rh.course_id, cs_att.user_id, cs_att.section_id
            ) AS attendance_data ON attendance_data.course_id = t1.id AND attendance_data.student_id = {$id}
            WHERE t1.id = {$course_id}
            GROUP BY
                t1.id
        ");
        // dd($student_performance_data);

        $this->data['overall_completion_percentage'] = $student_performance_data[0]->course_performance ?? 0;
        $this->data['student_performance_data'] = $student_performance_data;
        $this->data['total_routine_classes'] = $student_performance_data[0]->total_classes ?? 0;
        // dd($this->data['total_routine_classes']);

        // Query 7: Get attendance list with detailed information
        $attendance_list = DB::select("
            SELECT 
                cs.user_id,
                u.full_name,
                u.email,
                c.title as course_name,
                s.name,
                r.routine_id,
                r.date,
                r.start_time as routine_start_time,
                CASE 
                    WHEN sa.attendence_type = '1' THEN TRUE
                    WHEN sa.attendence_type = '0' THEN FALSE
                    ELSE NULL
                END as attendance_status,
                sa.attendence_type,
                r.routine_id,
                sa.student_attendence_id
            FROM adm_tran_course_student as cs
            JOIN adm_mst_section as s ON cs.section_id = s.section_id
            JOIN courses as c ON c.id = cs.course_id
            JOIN users as u ON u.id = cs.user_id
            JOIN adm_tran_routine_header rh ON rh.course_id = cs.course_id
            JOIN adm_tran_routine_header_section rhs ON rh.routine_header_id = rhs.routine_header_id 
                AND rhs.section_id = cs.section_id
            JOIN adm_tran_routine r ON r.routine_header_id = rh.routine_header_id
            LEFT JOIN adm_trn_student_attendence sa ON r.routine_id = sa.routine_id 
                AND sa.student_id = cs.user_id
            WHERE 
                cs.course_id = ?
                AND s.academic_struct_id = ?
                AND cs.user_id = ?
                AND r.date <= CURRENT_DATE
                AND r.is_active = 'y'
                AND rh.is_active = 'y'
                AND rhs.is_active = 'y'
                AND s.is_active = 'y'
                AND sa.student_attendence_id IS NOT NULL
            ORDER BY r.date DESC, r.start_time DESC
        ", [$course_id, $academic_struct_id, $student_id]);

        $this->data['attendance_list'] = $attendance_list;
        // dd($this->data['attendance_list']);

        $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar_attendance', $this->data)->render();
        $this->data['course_id'] = $course_id;
        $this->data['student_id'] = $student_id;

        return view(view_admin.'.reports.student_struct_attendance_report', $this->data);
    }

    public function student_activity_course_performance(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
        $this->data['academic_struct_id'] = isset($request->academic_struct_id) ? $request->academic_struct_id : NULL;
        
        $this->data['qparam'] = '';
        if(isset($request->term_id) && isset($request->program_id) && isset($request->course_id)) {
            $this->data['qparam'] = '?term_id='.$request->term_id.'&program_id='.$request->program_id.'&course_id='.$request->course_id;
            if(isset($request->section_id)) {
                $this->data['qparam'] .= '&section_id='.$request->section_id;
            }
            if(isset($request->academic_struct_id)) {
                $this->data['qparam'] .= '&academic_struct_id='.$request->academic_struct_id;
            }
        }
        
        $this->data['class_taken'] = 0;
        $this->data['low_attendance'] = 'N/A';
        $this->data['report_data'] = array();
        $this->data['exam_data'] = array();
        $this->data['exams'] = array();
        $this->data['students_exam_performance'] = array();
        
        if($request->course_id && $request->term_id)
        {
            $class_taken_query = "SELECT COUNT(DISTINCT(sa.routine_id)) as total_class_taken 
                                    FROM `adm_trn_student_attendence` sa
                                    INNER JOIN `adm_tran_routine` r ON r.routine_id = sa.routine_id
                                    LEFT JOIN `adm_tran_routine_header` AS trh
                                    ON trh.routine_header_id = r.routine_header_id
                                    LEFT JOIN `adm_tran_routine_header_section` AS trhs
                                    ON trhs.routine_header_id = trh.routine_header_id
                                    WHERE r.course_id = ".$request->course_id;
                                    
            if($request->section_id) {
                $class_taken_query .= " AND trhs.section_id = ".$request->section_id;
            }

            $class_taken = DB::select($class_taken_query);
            
            if(isset($class_taken[0])) {
                $total_class_taken = $class_taken[0]->total_class_taken;
                $this->data['class_taken'] = $class_taken[0]->total_class_taken;
                
                if($total_class_taken > 0) {
                    $low_attendance_query = "SELECT COUNT(*) as low_attendance FROM (
                        SELECT
                            sa.student_id,
                            ROUND((SUM(IF(sa.attendence_type = '1', 1, 0))*100)/$total_class_taken) AS total
                        FROM
                            adm_trn_student_attendence sa
                        INNER JOIN adm_tran_routine r ON r.routine_id = sa.routine_id
                        INNER JOIN users u ON u.id = sa.student_id
                        LEFT JOIN `adm_tran_routine_header` AS trh
                        ON trh.routine_header_id = r.routine_header_id
                        LEFT JOIN `adm_tran_routine_header_section` AS trhs
                        ON trhs.routine_header_id = trh.routine_header_id
                        WHERE r.course_id = ".$request->course_id."
                        AND u.user_type = 's'";

                    // Add academic structure filter for low attendance
                    if($request->academic_struct_id) {
                        $structureIds = CommonModel::parentChildAccountStructure($request->academic_struct_id);
                        if(!empty($structureIds)) {
                            $structureIdsList = implode(',', $structureIds);
                            $low_attendance_query .= " AND u.academic_struct_id IN ($structureIdsList)";
                        }
                    }

                    if($request->section_id) {
                        $low_attendance_query .= " AND trhs.section_id = ".$request->section_id;
                    }

                    $low_attendance_query .= " GROUP BY sa.student_id HAVING total < 75) as t1";

                    $low_attendance = DB::select($low_attendance_query);
                    if(isset($low_attendance[0])) {
                        $this->data['low_attendance'] = $low_attendance[0]->low_attendance;
                    }
                } 
            }
            
            // Fetch exam performance data
            if($request->course_id && $request->academic_struct_id) {
                $exam_query = "SELECT  
                    e.name as exam_name,  
                    u.full_name,    
                    u.identification_number,    
                    u.email,  
                    cst.user_id,    
                    e.examination_id,    
                    ec.total_marks,    
                    SUM(COALESCE(rd.weightage,0)) as get_marks,    
                    ROUND(SUM(COALESCE(rd.weightage,0))/ec.total_marks * 100, 2) as percentage
                FROM    
                    `adm_tran_course_structure_content_session` AS cscs
                JOIN adm_tran_course_structure AS cs
                    ON cs.course_structure_id = cscs.course_structure_id
                JOIN adm_tran_course_content AS cc
                    ON cc.course_content_id = cscs.course_content_id AND cc.media_type_id IN(6,7)
                JOIN adm_tran_course_student AS cst
                    ON cst.course_id = cs.course_id
                JOIN adm_mst_section AS s
                    ON s.section_id = cst.section_id
                JOIN adm_tran_examination as e 
                    ON e.examination_id = cc.media_content
                JOIN adm_mst_examination_configuration as ec 
                    ON ec.examination_configuration_id = e.exam_configuration_id
                JOIN users as u 
                    ON u.id = cst.user_id
                LEFT JOIN adm_tran_assign_exam_student as aes 
                    ON aes.examination_id = e.examination_id AND aes.student_id = cst.user_id
                LEFT JOIN adm_tran_result_details as rd 
                    ON rd.assign_exam_student_id = aes.assign_exam_student_id AND e.examination_id = rd.examination_id
                WHERE    
                    cs.course_id = ".$request->course_id." 
                    AND s.academic_struct_id = ".$request->academic_struct_id;

                // Add section filter if section_id is provided
                if($request->section_id) {
                    $exam_query .= " AND s.section_id = ".$request->section_id;
                }

                $exam_query .= " GROUP BY cst.user_id, e.examination_id, e.name, u.full_name, u.identification_number, u.email, ec.total_marks    
                ORDER BY cst.user_id, e.examination_id";

                $exam_results = DB::select($exam_query);
                
                // Process the exam data
                $students = array();
                $exams = array();
                
                foreach($exam_results as $result) {
                    // Collect unique students
                    if(!isset($students[$result->user_id])) {
                        $students[$result->user_id] = [
                            'user_id' => $result->user_id,
                            'full_name' => $result->full_name,
                            'identification_number' => $result->identification_number,
                            'email' => $result->email,
                            'exams' => array()
                        ];
                    }
                    
                    // Collect unique exams
                    if(!in_array($result->exam_name, $exams)) {
                        $exams[] = $result->exam_name;
                    }
                    
                    // Add exam performance for this student
                    $students[$result->user_id]['exams'][$result->exam_name] = [
                        'examination_id' => $result->examination_id,
                        'get_marks' => $result->get_marks,
                        'total_marks' => $result->total_marks,
                        'percentage' => $result->percentage
                    ];
                }
                
                $this->data['exams'] = $exams;
                $this->data['students_exam_performance'] = $students;
                $this->data['exam_data'] = $exam_results;
            }
        }
        
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        return view(view_admin.'.reports.student_activity_course_performance', $this->data);
    }


    public function student_course_performance_report(Request $request, $student_id = null, $program_id = null, $term_id = null, $course_id = null)
    {


        $this->data['program_id'] = $program_id;
        $this->data['term_id'] = $term_id;
        $this->data['course_id'] = $course_id;

        $this->data['programs'] = ProgramModel::getStudentPrograms();
        $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);

        $this->data['student'] = null;
        $this->data['course'] = null;
        
        if($student_id) {
            $this->data['student'] = DB::table('users')->select('id', 'full_name', 'user_img')->where('id', $student_id)->first();
        }
        
        if($course_id) {
            $this->data['course'] = DB::table('courses')->select('id', 'title')->where('id', $course_id)->first();
        }

        $chartData = [];

        if( $program_id && $term_id && $course_id)
        {


            /*individual question*/

            $result = DB::select("
                select 
                t2.examination_id
                ,t2.max_weightage
                ,t3.won_weightage
                ,t3.name
                ,cou.id
                ,cou.term_id
                ,cou.program_id
                ,ec.total_marks
                ,if(ec.total_marks,t3.won_weightage*100/ec.total_marks,t3.won_weightage) as marks_percentage
                ,t3.correct_answer
                
                ,t3.in_correct_answer
                ,ecd.max_attempt_question - sum(ecd.max_attempt_question) as not_attem
                
                ,sum(ecd.max_attempt_question) as total_number_question

                FROM

                (
                    
                    SELECT 
                    t1.examination_id
                    ,t1.assign_exam_student_id
                    ,max(t1.weightage) as max_weightage    
                        FROM(
                            SELECT
                            rd.examination_id
                            ,rd.assign_exam_student_id
                            ,sum(rd.weightage) as weightage
                            FROM
                            `adm_tran_result_details` as rd
                            GROUP BY rd.examination_id,rd.assign_exam_student_id
                        ) as t1

                    GROUP by t1.examination_id


                ) as t2
                JOIN 
                (
                SELECT
                rd.examination_id
                ,e.name   
                ,e.exam_configuration_id    
                ,rd.assign_exam_student_id
                ,sum(rd.weightage) as won_weightage
                ,sum(if(rd.answer_status='c',1,0)) as correct_answer
                 ,sum(if(rd.answer_status='i',1,0)) as in_correct_answer
                     -- ,sum(if(rd.answer_status,0,1)) as not_attem
                    ,sum(if(rd.answer_status in('c','p','i'),1,0)) as not_attem_pre
                    
               
                FROM
                `adm_tran_result_details` as rd
                JOIN adm_tran_examination as e on e.examination_id =rd.examination_id 
                -- JOIN adm_mst_examination_configuration_details as ecd on e.exam_configuration_id = ecd.examination_configuration_id   
                WHERE rd.student_id = ".$student_id."   
                GROUP BY rd.examination_id,rd.assign_exam_student_id
                ) as t3 on t3.examination_id = t2.examination_id
                JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t3.exam_configuration_id and ec.exam_review_by_student = 'y'
                JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                JOIN (

                    select p3.examination_configuration_id,if(count(distinct new_course_id)>1,'1','0') as problem_status
                    from
                    (
                    SELECT p2.examination_configuration_id,if(p2.course_id is null,-1,p2.course_id) as new_course_id
                    FROM `adm_mst_examination_configuration_details` as p1 
                    join adm_mst_examination_configuration_details as p2 on p1.examination_configuration_id = p2.examination_configuration_id
                    WHERE p1.course_id =".$course_id."
                    group by p2.examination_configuration_details_id
                    ) as p3
                    group by p3.examination_configuration_id

                ) as chk on chk.examination_configuration_id=ecd.examination_configuration_id and problem_status = 0

                JOIN courses as cou on cou.id = ecd.course_id

                WHERE cou.id =".$course_id."
                and cou.term_id=".$term_id."
                and cou.program_id = ".$program_id."
                GROUP by t3.examination_id;



            ");

            //dd($result);

            if(count($result)>0)
            {

                $this->data['result'] = $result;

                $maxMark = 0;

                //dd($result);

                foreach($result as $key=>$value)
                {


                    $maxMark = $maxMark < $value->max_weightage ?  $value->max_weightage  : $maxMark;

                    $xLabels[] = $value->name;
                    $highestMarks[] = (float)$value->max_weightage;
                    $myMarks[] = (float)$value->won_weightage;
                }



                /*Overal result*/

                $result1= DB::select("


                    select 
                    sum(t4.correct_answer) as correct_answer
                    ,sum(t4.in_correct_answer) as in_correct_answer
                    ,sum(t4.not_attem) as not_attem
                    ,sum(t4.total_number_question) as total_number_question
                    FROM
                    (
                    select 
                    t2.examination_id
                    ,t2.student_id
                    ,t2.max_weightage
                    ,t3.won_weightage
                    ,t3.name
                    ,cou.id
                    ,cou.term_id
                    ,cou.program_id
                    ,if(ec.total_marks,t3.won_weightage*100/ec.total_marks,t3.won_weightage) as marks_percentage
                    ,t3.correct_answer
                    
                    ,t3.in_correct_answer
                    ,t3.not_attem
                    
                    ,sum(ecd.max_attempt_question) as total_number_question
                    FROM
                    (
                    SELECT 
                    t1.examination_id
                    ,t1.assign_exam_student_id
                    ,t1.student_id    
                        
                    ,max(t1.weightage) as max_weightage    
                    FROM(
                    SELECT
                    rd.examination_id
                    ,rd.assign_exam_student_id
                    ,sum(rd.weightage) as weightage
                    ,rd.student_id        
                    FROM
                    `adm_tran_result_details` as rd
                    GROUP BY rd.examination_id,rd.assign_exam_student_id
                    ) as t1

                    GROUP by t1.examination_id) as t2
                    JOIN 
                    (
                    SELECT
                    rd.examination_id
                    ,e.name   
                    ,e.exam_configuration_id    
                    ,rd.assign_exam_student_id
                    ,sum(rd.weightage) as won_weightage
                    ,sum(if(rd.answer_status='c',1,0)) as correct_answer
                     ,sum(if(rd.answer_status='i',1,0)) as in_correct_answer
                        ,sum(if(rd.answer_status,0,1)) as not_attem
                        
                   
                    FROM
                    `adm_tran_result_details` as rd
                    JOIN adm_tran_examination as e on e.examination_id =rd.examination_id    
                    WHERE rd.student_id = ".$student_id."   
                    GROUP BY rd.examination_id,rd.assign_exam_student_id
                    ) as t3 on t3.examination_id = t2.examination_id
                    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = t3.exam_configuration_id
                    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id


                    JOIN courses as cou on cou.id = ecd.course_id
                    WHERE cou.id =".$course_id."
                    and cou.term_id=".$term_id."
                    and cou.program_id = ".$program_id."
                    GROUP by t3.examination_id) as t4
                    GROUP by t4.student_id;

                ");

                $Correct =  $result1[0]->total_number_question != 0 ? round($result1[0]->correct_answer * 100/$result1[0]->total_number_question) :0;

                $in_Correct =  $result1[0]->total_number_question != 0 ? round($result1[0]->in_correct_answer * 100/$result1[0]->total_number_question) :0;
                $not_attem =  $result1[0]->total_number_question != 0 ? round($result1[0]->not_attem * 100/$result1[0]->total_number_question) :0;





                $chartData = array(
                    'lineChart' => array(

                        'maxMark' => $maxMark+10,
                        'xLabels' => $xLabels,
                        'highestMarks' => $highestMarks,
                        'myMarks' => $myMarks,
                     
                    ),
                    'analysisChart' => array(
                      'labels' => ['Correct '.$Correct.'%', 'Incorrect '.$in_Correct.'%', 'Not Attempted '.$not_attem.'%'],
                      'series' => [$Correct, $in_Correct, $not_attem],
                      'correctValue' => $Correct
                    ),
                    'accuracyChart' => array(
                      'series' => [$Correct],
                    ),
                    'percentileChart' => array(
                      'series' => [92],
                    )
                );

            } 

            else{
                $this->data['program_id'] =  NULL;
                $this->data['term_id'] = NULL;
                $this->data['course_id'] = NULL;
            }

        }

        // dd($chartData);
        $this->data['chartData'] = json_encode($chartData);
        return view(view_admin.'.reports.course_performance_struct_report', $this->data);
    }

    public function teacher_activity_attandance(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['teacher_id'] = isset($request->teacher_id) ? $request->teacher_id : NULL;
        $this->data['qparam'] = '';
        if(isset($request->term_id) && isset($request->teacher_id)) {
            $this->data['qparam'] = '?term_id='.$request->term_id.'&teacher_id='.$request->teacher_id;
        }
        $this->data['class_taken'] = 0;
        $this->data['low_attendance'] = 'N/A';
        $this->data['report_data'] = array();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);

        $this->data['reports_result'] = array();
        if($request->term_id && $request->teacher_id)
        {
            $sql = DB::select("


                select t1.*
                ,sum(if(t2.id,1,0)) as total_get_class
                FROM
                (
                SELECT
                r.routine_id
                ,COUNT(r.routine_id) as total_class
                ,c.title
                ,c.course_code
                ,c.id   
                ,r.date
                ,trhs.section_id 
                ,se.name as section_name
                FROM
                `adm_tran_routine` as r
                JOIN courses as c on c.id=r.course_id


                LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id



                JOIN adm_mst_section as se on se.section_id = trhs.section_id    
                WHERE
                NOW() >= r.`date` and c.term_id=".$request->term_id." and r.user_id=".$request->teacher_id."

                GROUP by c.id) as t1
                LEFT JOIN(
                SELECT

                c.id


                FROM
                `adm_tran_routine` as r
                JOIN courses as c on c.id=r.course_id


LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id



                JOIN adm_trn_student_attendence as sa on sa.routine_id = r.routine_id

                WHERE
                NOW() >= r.`date` and  c.term_id =".$request->term_id." and r.user_id =".$request->teacher_id."

                GROUP by c.id,r.date) as t2 on t1.id = t2.id
                GROUP by t1.id,t1.section_id;



                ");

            $this->data['reports_result'] = $sql;

        }

        return view(view_admin.'.reports.teacher_activity_attandance', $this->data);
    }

    public function teacher_activity_course_performance(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['teacher_id'] = isset($request->teacher_id) ? $request->teacher_id : NULL;
        $this->data['qparam'] = '';
        if(isset($request->term_id) && isset($request->teacher_id)) {
            $this->data['qparam'] = '?term_id='.$request->term_id.'&teacher_id='.$request->teacher_id;
        }
        $this->data['class_taken'] = 0;
        $this->data['low_attendance'] = 'N/A';
        $this->data['report_data'] = array();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);


        $this->data['reports_result'] = array();
        if($request->term_id && $request->teacher_id)
        {
            $sql = DB::select("


                SELECT
                cs.`course_id`,
                cs.`section_id`,
                cs.`term_id`,
                c.title,
                c.course_code,
                COUNT(cc.course_content_id) AS total_content,
                SUM(if(cscs.is_active = 'y',1,0)) as total_publish,
                SUM(if(cscs.is_active = 'n',1,0)) as total_unpublish,
                MAX(cscs.updated_at) AS last_updated
                FROM
                `adm_trn_course_user` AS cs
                JOIN courses AS c
                ON
                cs.course_id = c.id and cs.user_id=".$request->teacher_id."
                JOIN adm_tran_course_structure AS cstr
                ON
                cstr.course_id = c.id
                LEFT JOIN adm_tran_course_structure_content_session AS cscs
                ON
                cscs.course_structure_id = cstr.course_structure_id AND cscs.course_content_id IS NOT NULL
                LEFT JOIN adm_tran_course_content AS cc
                ON
                cc.course_content_id = cscs.course_content_id

                WHERE
                c.term_id = ".$request->term_id." and cs.user_id = ".$request->teacher_id."
                GROUP BY
                cs.course_id



                ");

            $this->data['reports_result'] = $sql;


    
        }


        return view(view_admin.'.reports.teacher_activity_course_performance', $this->data);
    }

    public function course_students(Request $request)
    {

   
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['report_data'] = array();
        if($request->term_id || $request->program_id) {
            $this->data['report_data'] = DB::select("
                SELECT
                    cs.course_id,
                    c.title as course_name,
                    c.course_code as course_code,
                    cs.section_id,
                    s.name as section_name,
                    COUNT(cs.user_id) AS total_students
                FROM
                    courses c
                LEFT JOIN adm_tran_course_student cs ON
                    c.id = cs.course_id
                INNER JOIN adm_mst_section s ON
                    s.section_id = cs.section_id
                WHERE
                    c.term_id = ".$request->term_id." AND c.program_id = ".$request->program_id."
                GROUP BY
                    c.id,
                    cs.course_id,
                    s.section_id,
                    cs.section_id;
        ");
        } 
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        return view(view_admin.'.reports.course_students', $this->data);
    }

    public function course_student_lists(Request $request, $course_id)
    {
        $this->data['course_id'] = $course_id;
        $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
        $this->data['course_sections'] = CourseUser::from('adm_trn_course_user as cu')
                                      ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                      ->join('users','users.id','cu.user_id')
                                      ->where('cu.client_id',Auth::user()->client_id)
                                      ->where('cu.course_id',$course_id)
                                      ->groupBy('cu.section_id')
                                      ->select(['cu.section_id','sec.name'])
                                      ->get();
        $report_query = "SELECT
            CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name,
            CONCAT(
                SUBSTRING(u.fname, 1, 1),
                SUBSTRING(u.lname, 1, 1)
            ) AS student_short_name,
            u.user_img AS student_image,
            ps.roll_no,
            u.email,
            u.mobile
        FROM
            adm_tran_course_student cs
        INNER JOIN users u ON
            u.id = cs.user_id and u.user_type = 's'
        INNER JOIN adm_tran_program_student ps ON
            ps.user_id = cs.user_id
        WHERE cs.course_id = ".$course_id;
        if($request->section_id) {
            $report_query .=  " AND cs.section_id = ".$request->section_id;
        }
        $this->data['report_data'] = DB::select($report_query);
        $this->data['course'] = Course::select('title', 'course_code')->where('id', $course_id)->first();
        return view(view_admin.'.reports.course_student_lists', $this->data);
    }

    public function course_teachers(Request $request)
    {
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['report_data'] = array();
        if($request->term_id || $request->program_id) {
            $this->data['report_data'] =  Course::where('courses.client_id', '=', Auth::User()->client_id)
                                                ->leftJoin('adm_trn_course_user as cu', 'cu.course_id', '=', 'courses.id')
                                                ->leftJoin('users as u', 'cu.user_id', '=', 'u.id')
                                                ->select([
                                                    'courses.id', 
                                                    'course_code', 
                                                    'title', 
                                                    'courses.is_active', 
                                                    DB::raw('GROUP_CONCAT(CONCAT(u.full_name, "|", IFNULL(u.user_img,"")) SEPARATOR ", ") as instructor_images')
                                                ])
                                                ->where('courses.term_id', $request->term_id)
                                                ->where('courses.program_id', $request->program_id)
                                                ->groupBy('cu.course_id')  // Group by course ID instead of user ID
                                                ->get();
        }
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
        return view(view_admin.'.reports.course_teachers', $this->data);
    }

    public function course_engagement_content(Request $request)
    {
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['department_id'] = isset($request->department_id) ? $request->department_id : NULL;
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['semester_id'] = isset($request->semester_id) ? $request->semester_id : NULL;
      $this->data['qparam'] = '';
      $this->data['qparam_name'] = [];
      $this->data['report_data'] = [];
      if((isset($request->term_id) && $request->term_id) && (isset($request->department_id) && $request->department_id)) {
        $this->data['qparam'] = '?term_id='.$request->term_id.'&department_id='.$request->department_id;
        $this->data['qparam_name'][0] = Terms::whereTermId($request->term_id)->first('term_name')->term_name;
        $this->data['qparam_name'][1] = AcademicStructModel::whereAcademicStructId($request->department_id)->first('name')->name;
        $this->data['qparam_name'][2] = 'All Programs';
        $this->data['qparam_name'][3] = 'All Semesters';
        if(isset($request->program_id) && $request->program_id) {
          $this->data['qparam'] .= '&program_id='.$request->program_id;
          $this->data['qparam_name'][2] = UniversityProgramModel::whereUniversityProgramId($request->program_id)->first('name')->name;
        }
        if(isset($request->semester_id) && $request->semester_id) {
          $this->data['qparam'] .= '&semester_id='.$request->semester_id;
          $this->data['qparam_name'][3] = ProgramModel::whereProgramId($request->semester_id)->first('name')->name;
        }
        $report_query = "SELECT t1.term_id,t1.id,t1.title
                          ,sum(if(t1.contain_type='e',1,0)) as total_exam
                          ,sum(if(t1.contain_type='q',1,0)) as total_quiz
                          ,sum(if(t1.contain_type='a',1,0)) as total_assessment
                          ,sum(if(t1.contain_type='p',1,0)) as total_poll
                          ,sum(if(t1.contain_type='c',1,0)) as total_content
                      FROM(
                        SELECT
                          t.term_id,c.id,c.title,cscs.course_structure_content_session_id,
                          case 
                          WHEN mt.code ='exam' THEN 'e'
                          WHEN mt.code ='quiz' THEN 'q'
                          WHEN mt.code ='assignment' then 'a'
                          WHEN mt.code ='poll' then 'p'
                          ELSE 'c'
                          end as contain_type
                        FROM
                          adm_trn_term AS t
                          JOIN  courses as c on c.term_id = t.term_id AND c.term_id = ".$request->term_id."
                          JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
                          JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.is_active = 'y'
                          JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id and upcs.is_active ='y'
                          JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id and up.is_active ='y'
                          JOIN adm_tran_academic_struct as ac on ac.academic_struct_id = up.academic_struct_id and ac.is_active ='y' AND up.academic_struct_id = ".$request->department_id."
                          JOIN adm_tran_course_structure as cs on cs.course_id = c.id
                          JOIN adm_tran_course_structure_content_session as cscs on cscs.course_structure_id = cs.course_structure_id AND cscs.is_active='y'
                          JOIN adm_tran_course_content as cc on cc.course_content_id = cscs.course_content_id
                          JOIN adm_mst_media_type as mt on mt.media_type_id = cc.media_type_id";
                          if($request->program_id) {
                            $report_query .=  " WHERE up.university_program_id = ".$request->program_id;
                            if($request->semester_id) {
                              $report_query .=  " AND c.program_id = ".$request->semester_id;
                            }
                          }
          $report_query .= " GROUP BY cscs.course_structure_content_session_id
                          ) as t1
                        GROUP BY t1.id";
        $this->data['report_data'] = DB::select($report_query);
      }
      $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
      $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);        
      $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);
      if(!empty($childAccount))
      {
        $department = $department->whereIn('academic_struct_id',$childAccount);
      }    
      $this->data['departments'] = $department->select(['name', 'code','academic_struct_id'])->get();
      return view(view_admin.'.reports.course_engagement_content', $this->data);
    }

    public function course_engagement_student_activity(Request $request)
    {
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['department_id'] = isset($request->department_id) ? $request->department_id : NULL;
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['semester_id'] = isset($request->semester_id) ? $request->semester_id : NULL;
      $this->data['duration'] = isset($request->duration) ? $request->duration : 'last_30_days';
      $this->data['qparam'] = '';
      $this->data['qparam_name'] = [];
      $this->data['report_data'] = [];
      if((isset($request->term_id) && $request->term_id) && (isset($request->department_id) && $request->department_id)) {
        $this->data['qparam'] = '?term_id='.$request->term_id.'&department_id='.$request->department_id;
        $this->data['qparam_name'][0] = Terms::whereTermId($request->term_id)->first('term_name')->term_name;
        $this->data['qparam_name'][1] = AcademicStructModel::whereAcademicStructId($request->department_id)->first('name')->name;
        $this->data['qparam_name'][2] = 'All Programs';
        $this->data['qparam_name'][3] = 'All Semesters';
        if(isset($request->program_id) && $request->program_id) {
          $this->data['qparam'] .= '&program_id='.$request->program_id;
          $this->data['qparam_name'][2] = UniversityProgramModel::whereUniversityProgramId($request->program_id)->first('name')->name;
        }
        if(isset($request->semester_id) && $request->semester_id) {
          $this->data['qparam'] .= '&semester_id='.$request->semester_id;
          $this->data['qparam_name'][3] = ProgramModel::whereProgramId($request->semester_id)->first('name')->name;
        }
        $this->data['qparam'] .= '&duration='.$this->data['duration'];
        $interval = 30;
        if($request->duration == 'last_15_days') {
          $interval = 15;
        } else if($request->duration == 'last_7_days') {
          $interval = 7;
        }
        $report_query = "SELECT t1.term_id,t1.id,t1.title,t1.number_student,count(DISTINCT csf.student_id) AS num_read_student
                          FROM
                            (
                              SELECT t.term_id,c.id,c.title,count(cst.course_student_id) as number_student 
                              FROM
                              adm_trn_term AS t
                              JOIN  courses as c on c.term_id = t.term_id AND c.term_id = ".$request->term_id."
                              JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
                              JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.is_active = 'y'
                              JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id and upcs.is_active ='y'
                              JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id and up.is_active ='y'
                              JOIN adm_tran_academic_struct as ac on ac.academic_struct_id = up.academic_struct_id and ac.is_active ='y' AND up.academic_struct_id = ".$request->department_id."
                              LEFT JOIN adm_tran_course_student as cst on cst.course_id = c.id and cst.is_active = 'y'";
                              if($request->program_id) {
                                $report_query .=  " WHERE up.university_program_id = ".$request->program_id;
                                if($request->semester_id) {
                                  $report_query .=  " AND c.program_id = ".$request->semester_id;
                                }
                              }
          $report_query .= " GROUP BY c.id
                            ) as t1 
                          LEFT JOIN adm_tran_course_student_performance as csf on csf.course_id = t1.id AND csf.is_active ='y' AND csf.created_at >= NOW() - INTERVAL ".$interval." DAY
                          GROUP by t1.id";
        $this->data['report_data'] = DB::select($report_query);
      }
      $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
      $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);        
      $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);
      if(!empty($childAccount))
      {
        $department = $department->whereIn('academic_struct_id',$childAccount);
      }    
      $this->data['departments'] = $department->select(['name', 'code','academic_struct_id'])->get();
      return view(view_admin.'.reports.course_engagement_student_activity', $this->data);
    }

    public function course_engagement_students(Request $request, $course_id)
    {
      $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
      $this->data['department_id'] = isset($request->department_id) ? $request->department_id : NULL;
      $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
      $this->data['semester_id'] = isset($request->semester_id) ? $request->semester_id : NULL;
      $this->data['duration'] = isset($request->duration) ? $request->duration : 'last_30_days';
      $this->data['qparam'] = '';
      $this->data['qparam_name'] = [];
      $this->data['report_data'] = [];
      if((isset($request->term_id) && $request->term_id) && (isset($request->department_id) && $request->department_id)) {
        $this->data['qparam'] = '?term_id='.$request->term_id.'&department_id='.$request->department_id;
        $this->data['qparam_name'][0] = Terms::whereTermId($request->term_id)->first('term_name')->term_name;
        $this->data['qparam_name'][1] = AcademicStructModel::whereAcademicStructId($request->department_id)->first('name')->name;
        $this->data['qparam_name'][2] = 'All Programs';
        $this->data['qparam_name'][3] = 'All Semesters';
        if(isset($request->program_id) && $request->program_id) {
          $this->data['qparam'] .= '&program_id='.$request->program_id;
          $this->data['qparam_name'][2] = UniversityProgramModel::whereUniversityProgramId($request->program_id)->first('name')->name;
        }
        if(isset($request->semester_id) && $request->semester_id) {
          $this->data['qparam'] .= '&semester_id='.$request->semester_id;
          $this->data['qparam_name'][3] = ProgramModel::whereProgramId($request->semester_id)->first('name')->name;
        }
        $this->data['qparam'] .= '&duration='.$this->data['duration'];
        $interval = 30;
        if($request->duration == 'last_15_days') {
          $interval = 15;
        } else if($request->duration == 'last_7_days') {
          $interval = 7;
        }
        $report_query = "SELECT t2.*,csf2.student_id,CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name,CONCAT(SUBSTRING(u.fname, 1, 1),SUBSTRING(u.lname, 1, 1)) AS student_short_name,u.user_img AS student_image,u.identification_number,u.email
                          FROM
                          (
                            SELECT t1.term_id,t1.id,t1.title,t1.number_student,count(DISTINCT csf.student_id) AS num_read_student
                              FROM
                              (
                                SELECT t.term_id,c.id,c.title,count(cst.course_student_id) as number_student 
                                  FROM
                                  adm_trn_term AS t
                                  JOIN  courses as c on c.term_id = t.term_id AND c.term_id = ".$request->term_id."
                                  JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
                                  JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.is_active = 'y'
                                  JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id and upcs.is_active ='y'
                                  JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id and up.is_active ='y'
                                  JOIN adm_tran_academic_struct as ac on ac.academic_struct_id = up.academic_struct_id and ac.is_active ='y' AND up.academic_struct_id = ".$request->department_id."
                                  LEFT JOIN adm_tran_course_student as cst on cst.course_id = c.id and cst.is_active = 'y'
                                  WHERE c.id = ".$course_id;
                                  if($request->program_id) {
                                    $report_query .=  " AND up.university_program_id = ".$request->program_id;
                                    if($request->semester_id) {
                                      $report_query .=  " AND c.program_id = ".$request->semester_id;
                                    }
                                  }
          $report_query .=  " GROUP BY c.id
                              ) as t1 
                            LEFT JOIN adm_tran_course_student_performance as csf on csf.course_id = t1.id AND csf.is_active ='y' AND csf.created_at >= NOW() - INTERVAL ".$interval." DAY
                            GROUP BY t1.id
                          ) as t2
                          LEFT JOIN adm_tran_course_student_performance as csf2 on csf2.course_id = t2.id AND csf2.is_active ='y' AND csf2.created_at >= NOW() - INTERVAL ".$interval." DAY
                          LEFT JOIN users u ON u.id = csf2.student_id and u.user_type = 's'
                          GROUP BY csf2.student_id";
      }
      $this->data['report_data'] = DB::select($report_query);
      $this->data['student_summary'] = '0/0';
      if(isset($this->data['report_data'][0]->number_student) && $this->data['report_data'][0]->num_read_student) {
        $this->data['student_summary'] = $this->data['report_data'][0]->num_read_student.'/'.$this->data['report_data'][0]->number_student;
      }
      //dd($this->data['report_data'][0]->number_student);
      $this->data['terms'] = Terms::getClientTerms(Auth::User()->user_type);
      $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);        
      $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);
      if(!empty($childAccount))
      {
        $department = $department->whereIn('academic_struct_id',$childAccount);
      }    
      $this->data['departments'] = $department->select(['name', 'code','academic_struct_id'])->get();
      return view(view_admin.'.reports.course_engagement_students', $this->data);
    }


  public function running_exam(Request $request)
  {
    $currentDateTime = Carbon::now('Asia/Kolkata');
    
    $this->data['title'] = 'Running Exam';

    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }

    $currentDateTimeFormatted = $currentDateTime->format('Y-m-d H:i:s');
    // dd($currentDateTimeFormatted);

    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            count_sub.start_time,
            count_sub.end_time AS end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            elps.start_time,
            elps.end_time,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN adm_tran_examination_lesson_plan_schedule AS elps ON
        (
        elps.examination_id = aes.examination_id OR
        elps.course_structure_content_session_id = aes.course_structure_content_session_id OR
        elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR
        elps.course_survey_header_id = aes.course_survey_header_id
        )
        WHERE
            c.client_id = ".Auth::User()->client_id." AND '".$currentDateTimeFormatted."' BETWEEN elps.start_time AND elps.end_time
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND  '".$currentDateTimeFormatted."' BETWEEN count_sub.start_time AND count_sub.end_time
        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();
    session(['exam_previous_url' => request()->fullUrl()]);
    session(['exam_section' => 'running']);

    //dd($this->data['course_list']);

    return view(view_admin.'.reports.running_exam', $this->data);
  }

  public function todays_exam(Request $request)
  {
    $this->data['title'] = "Today's Exam";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

    $currentDateTime = Carbon::now('Asia/Kolkata');
    $currentDate = $currentDateTime->format('Y-m-d');
    $currentDateTimeFormatted = $currentDateTime->format('Y-m-d H:i:s');

    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,

            CASE
            WHEN '".$currentDateTimeFormatted."' BETWEEN count_sub.start_time and count_sub.end_time THEN 
            'on_going'
             WHEN count_sub.end_time < '".$currentDateTimeFormatted."' THEN
            'com'
             ELSE
             'N_start_e'
             END AS status,



            count_sub.start_time,
            count_sub.end_time AS end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        
        JOIN (
            select
            c.examination_id,
            elps.start_time,
            elps.end_time,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN adm_tran_examination_lesson_plan_schedule AS elps ON
        (
        elps.examination_id = aes.examination_id OR
        elps.course_structure_content_session_id = aes.course_structure_content_session_id OR
        elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR
        elps.course_survey_header_id = aes.course_survey_header_id
        )
        WHERE
            c.client_id = ".Auth::User()->client_id." AND '".$currentDate."' BETWEEN  DATE_FORMAT(elps.start_time, '%Y-%m-%d') AND  DATE_FORMAT(elps.end_time, '%Y-%m-%d')
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id

        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND '".$currentDate."' BETWEEN  DATE_FORMAT(count_sub.start_time, '%Y-%m-%d') AND  DATE_FORMAT(count_sub.end_time, '%Y-%m-%d')

        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();
    session(['exam_previous_url' => request()->fullUrl()]);
    session(['exam_section' => 'todays']);

    //dd($this->data['term_list']);





    return view(view_admin.'.reports.todays_exam', $this->data);
  }

 


  public function upcoming_exam(Request $request)
  {
    $this->data['title'] = "Upcoming Exam";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

    // Set current datetime with Asia/Kolkata timezone
    $currentDateTime = Carbon::now('Asia/Kolkata');
    $currentDateTimeFormatted = $currentDateTime->format('Y-m-d H:i:s');


   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,

            CASE
            WHEN '".$currentDateTimeFormatted."' BETWEEN count_sub.start_time and count_sub.end_time THEN 
            'on_going'
             WHEN count_sub.end_time < '".$currentDateTimeFormatted."' THEN
            'com'
             ELSE
             'N_start_e'
             END AS status,

             
            count_sub.start_time,
            count_sub.end_time AS end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            elps.start_time,
            elps.end_time,
            COUNT(aes.student_id) AS espacted_student,
            COUNT(aes.start_time) AS attending_student,
            COUNT(aes.end_at) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN adm_tran_examination_lesson_plan_schedule AS elps ON
        (
        elps.examination_id = aes.examination_id OR
        elps.course_structure_content_session_id = aes.course_structure_content_session_id OR
        elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR
        elps.course_survey_header_id = aes.course_survey_header_id
        )
        WHERE
            c.client_id = ".Auth::User()->client_id." AND '".$currentDateTimeFormatted."' <= elps.start_time
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND '".$currentDateTimeFormatted."' <= count_sub.start_time

        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();


    //dd($this->data['term_list']);




    return view(view_admin.'.reports.upcoming_exam', $this->data);
  }





  public function completed_exam(Request $request)
  {

    $currentDateTime = Carbon::now('Asia/Kolkata');
    $currentDateTimeFormatted = $currentDateTime->format('Y-m-d H:i:s');

    $this->data['title'] = "Completed Exam";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;



   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }



    
    $this->data['running_exam_list'] = DB::Select("


            SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            count_sub.start_time,
            count_sub.end_time AS end_at,
            c.name,   
            count_sub.espacted_student,
            count_sub.attending_student,
            count_sub.complted_student
            
           
        FROM
            adm_tran_examination AS c
        JOIN  adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
        JOIN (
            select
            c.examination_id,
            elps.start_time,
            elps.end_time,
            COUNT(CASE WHEN u.user_type = 's' THEN aes.student_id END) AS espacted_student,
            COUNT(CASE WHEN u.user_type = 's' AND aes.start_time IS NOT NULL THEN aes.start_time END) AS attending_student,
            COUNT(CASE WHEN u.user_type = 's' AND aes.end_at IS NOT NULL THEN aes.end_at END) AS complted_student
            
            FROM
            adm_tran_examination AS c
        JOIN adm_tran_assign_exam_student AS aes
        ON
            aes.examination_id = c.examination_id
            JOIN users AS u ON u.id = aes.student_id
        JOIN adm_tran_examination_lesson_plan_schedule AS elps ON
        (
        elps.examination_id = aes.examination_id OR
        elps.course_structure_content_session_id = aes.course_structure_content_session_id OR
        elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR
        elps.course_survey_header_id = aes.course_survey_header_id
        )
        WHERE
            c.client_id = ".Auth::User()->client_id." AND '".$currentDateTimeFormatted."' >= elps.end_time
        GROUP BY
            c.examination_id
            
            
            ) as count_sub on count_sub.examination_id = c.examination_id
        WHERE
            c.client_id = ".Auth::User()->client_id." ".$costom_condition." 
            
            AND '".$currentDateTimeFormatted."' >= count_sub.end_time

        GROUP BY
            c.examination_id;




        ");

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();
    session(['exam_previous_url' => request()->fullUrl()]);
    session(['exam_section' => 'completed']);

    //dd($this->data['term_list']);








    return view(view_admin.'.reports.completed_exam', $this->data);
  }


  public function list_exam(Request $request)
  {

    $this->data['title'] = "Examination Summary";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }




        $this->data['running_exam_list'] = DB::Select("

         
        SELECT
            elps.examination_lesson_plan_schedule_id,
            t1.*,
            elps.start_time,
            elps.end_time AS end_at
        FROM
            (
            SELECT
        c.examination_id,
        IF(
            c.exam_type = 'e',
            'Examination',
            IF(
                c.exam_type = 'q',
                'Quizze',
                'Assessment'
            )
        ) AS exam_type,
    
        c.name,
        if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
         if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
         ec.duration,
         sum(cd.pass_marks) as pass_marks,
         sum(cd.total_marks) as total_marks,
         sum(cd.max_attempt_question) as max_attempt_question,
         sum(cd.total_number_question) as total_number_question 
    FROM
        adm_tran_examination AS c
        JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition."
    GROUP BY
        c.examination_id


        ) AS t1
        JOIN adm_tran_assign_exam_student AS aes
        ON
        aes.examination_id = t1.examination_id
        INNER JOIN adm_tran_examination_lesson_plan_schedule AS elps
        ON
        (
        elps.examination_id = aes.examination_id OR elps.course_structure_content_session_id = aes.course_structure_content_session_id OR elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR elps.course_survey_header_id = aes.course_survey_header_id
        )
        GROUP BY
        elps.examination_lesson_plan_schedule_id


          ");

  

    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();
    session(['exam_previous_url' => request()->fullUrl()]);
    session(['exam_section' => 'summary']);

    //dd($this->data['term_list']);   


    return view(view_admin.'.reports.list_exam', $this->data);
  }


  public function list_attence(Request $request)
  {


    $this->data['title'] = "Attendance Log";

    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;






    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND p.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c1.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

    }


    if($request->input('schedule_type'))
    {

        $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

    }

    if($request->input('exam_template_type'))
    {

        $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

    }

        $costom_condition .= " AND c.exam_type ='e' ";



        $this->data['running_exam_list'] = DB::Select("

     SELECT
            elps.examination_lesson_plan_schedule_id,
            t1.*,
            elps.start_time,
            elps.end_time AS end_at
        FROM
            (
            SELECT
        c.examination_id,
        IF(
            c.exam_type = 'e',
            'Examination',
            IF(
                c.exam_type = 'q',
                'Quizze',
                'Assessment'
            )
        ) AS exam_type,
        c.name,
        if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
         if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
         ec.duration,
         sum(cd.pass_marks) as pass_marks,
         sum(cd.total_marks) as total_marks,
         sum(cd.max_attempt_question) as max_attempt_question,
         sum(cd.total_number_question) as total_number_question 
    FROM
        adm_tran_examination AS c
        JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id


    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition."
    GROUP BY
        c.examination_id
        ) AS t1
        JOIN adm_tran_assign_exam_student AS aes
        ON
        aes.examination_id = t1.examination_id
        INNER JOIN adm_tran_examination_lesson_plan_schedule AS elps
        ON
        (
        elps.examination_id = aes.examination_id OR elps.course_structure_content_session_id = aes.course_structure_content_session_id OR elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR elps.course_survey_header_id = aes.course_survey_header_id
        )
        GROUP BY
        elps.examination_lesson_plan_schedule_id


          ");

        //dd($this->data['running_exam_list']);




        //dd($this->data['running_exam_list']);
        $this->data['program_list'] = ProgramModel::getClientProgram();
        $this->data['course_list'] = Course::getClientCourseByProgramTermUser();
        $this->data['term_list'] = Terms::getClientTerms();
        $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();


        //dd($this->data['term_list']);


        return view(view_admin.'.reports.list_attence', $this->data);


  }

  public function list_marks(Request $request)
  {
        
        $this->data['title'] = "Student Marks";
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;

        $costom_condition = '';

        if($request->input('program_id'))
        {
            $costom_condition .= ' AND p.program_id='.$request->input('program_id');

        }

        if($request->input('course_id'))
        {

            $costom_condition .= ' AND c1.id='.$request->input('course_id');

        }

        if($request->input('term_id'))
        {

            $costom_condition .= ' AND c1.term_id = '.$request->input('term_id');

        }


        if($request->input('schedule_type'))
        {

            $costom_condition .= " AND ec.schedule_type ='".$request->input('schedule_type')."' ";

        }

        if($request->input('exam_template_type'))
        {

            $costom_condition .= " AND ec.exam_template_type ='".$request->input('exam_template_type')."' ";

        }


        $this->data['running_exam_list'] = DB::Select("

           SELECT
            elps.examination_lesson_plan_schedule_id,
            t1.*,
            elps.start_time,
            elps.end_time AS end_at
        FROM
            (
            SELECT
        c.examination_id,
        IF(
            c.exam_type = 'e',
            'Examination',
            IF(
                c.exam_type = 'q',
                'Quizze',
                'Assessment'
            )
        ) AS exam_type,
    
        c.name,
        if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
         if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
         ec.duration,
         sum(cd.pass_marks) as pass_marks,
         sum(cd.total_marks) as total_marks,
         sum(cd.max_attempt_question) as max_attempt_question,
         sum(cd.total_number_question) as total_number_question 
    FROM
        adm_tran_examination AS c
        JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
        JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

        left JOIN courses as c1 on c1.id = cd.course_id
        LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



    WHERE
        c.client_id = ".Auth::User()->client_id." ".$costom_condition."
    GROUP BY
        c.examination_id


        ) AS t1
        JOIN adm_tran_assign_exam_student AS aes
        ON
        aes.examination_id = t1.examination_id
        INNER JOIN adm_tran_examination_lesson_plan_schedule AS elps
        ON
        (
        elps.examination_id = aes.examination_id OR elps.course_structure_content_session_id = aes.course_structure_content_session_id OR elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id OR elps.course_survey_header_id = aes.course_survey_header_id
        )
        GROUP BY
        elps.examination_lesson_plan_schedule_id


          ");

        //dd($this->data['running_exam_list']);


        $this->data['program_list'] = ProgramModel::getClientProgram();
        $this->data['course_list'] = Course::getClientCourse();
        $this->data['term_list'] = Terms::getClientTerms();
        $this->data['exam_type_name'] = ExaminationNameModel::getClientExaminationName();



        return view(view_admin.'.reports.list_marks', $this->data);
    
  }

//   public function attendence_exam(Request $request, $examination_id)
//   {
//     $this->data['title'] = "Student Attendance Log";
//     $this->data['examination_id'] = $examination_id;

//     $costom_condition = '';

//     if ($request->input('mobile')) {
//     $costom_condition .= " AND u.mobile LIKE '%" . $request->input('mobile') . "%'";
//     }

//     if ($request->input('name')) {
//     $costom_condition .= " AND u.full_name LIKE '%" . $request->input('name') . "%'";
//     }

//     if ($request->input('status')) {
//     $costom_condition .= " AND (
//         CASE
//             WHEN NOW() BETWEEN elps.start_time AND elps.end_time THEN 
//                 IF(es.start_time, IF(es.end_at, 'c', 'on_going'), 'na')
//             WHEN elps.end_time < NOW() THEN
//                 IF(es.start_time, IF(es.end_at, 'c', 'In_com'), 'a')
//             ELSE 'N_start'
//         END
//     ) = '" . $request->input('status') . "'";
//     }

//     $this->data['running_exam_list'] = DB::Select("
    
//     SELECT
//         s.system_generte_id,
//         es.start_time,
//         es.end_at,
//         CASE
//             WHEN NOW() BETWEEN elps.start_time AND elps.end_time THEN 
//                 IF(es.start_time, IF(es.end_at, 'c', 'on_going'), 'na')
//             WHEN elps.end_time < NOW() THEN
//                 IF(es.start_time, IF(es.end_at, 'c', 'In_com'), 'a')
//             ELSE 'N_start'
//         END AS exam_status,
//         u.*
//     FROM
//         adm_tran_assign_exam_student AS es
//     JOIN adm_tran_examination AS e 
//         ON e.examination_id = es.examination_id
//     INNER JOIN adm_tran_examination_lesson_plan_schedule AS elps 
//         ON (
//             elps.examination_id = es.examination_id 
//             OR elps.course_structure_content_session_id = es.course_structure_content_session_id 
//             OR elps.routine_lesson_plan_session_id = es.routine_lesson_plan_session_id
//             OR elps.course_survey_header_id = es.course_survey_header_id
//         )
//     JOIN users AS u 
//         ON es.student_id = u.id AND u.user_type = 's'
//     JOIN adm_student AS s 
//         ON u.id = s.user_id      
//     WHERE
//         es.examination_id = " . $examination_id . " " . $costom_condition
//     );

//     return view(view_admin . '.reports.attendence_exam', $this->data);
//   }

    public function attendence_exam(Request $request, $examination_id)
    {
        $this->data['title'] = "Student Attendance Log";
        $this->data['examination_id'] = $examination_id;

        $custom_condition = '';

        // Mobile filter
        if ($request->input('mobile')) {
            $mobile = $request->input('mobile');
            $custom_condition .= " AND u.mobile LIKE '%" . $mobile . "%'";
        }

        // Name filter
        if ($request->input('name')) {
            $name = $request->input('name');
            $custom_condition .= " AND u.full_name LIKE '%" . $name . "%'";
        }

        // Status filter
        if ($request->input('status')) {
            $status = $request->input('status');
            if ($status == 'a') {
                $custom_condition .= " AND aes.start_time IS NULL";
            } elseif ($status == 'c') {
                $custom_condition .= " AND aes.start_time IS NOT NULL";
            }
        }

        $this->data['running_exam_list'] = DB::select("
            SELECT DISTINCT
                e.name AS `Exam Name`,
                e.exam_type as exam_type,
                up.name AS program,
                p.name AS semester,
                u.full_name AS `Student Name`,
                u.email AS `Email`,
                u.identification_number AS `Student ID`,
                IF(aes.all_question_one_file_upload,'Yes','No') AS `Upload Answer Sheet`,
                IF(aes.start_time,'Present','Absent') AS `Attemp Exam`,
                aes.start_time AS `Student Start`,
                aes.end_at AS `Student End Time`,
                
                -- *** REFINED EVALUATOR MAPPING ***
                GROUP_CONCAT(DISTINCT 
                    CASE 
                        WHEN aets.assign_exam_student_id = aes.assign_exam_student_id 
                        THEN u_evaluator.full_name 
                    END 
                    SEPARATOR ', '
                ) AS `Evaluator Name`,
                GROUP_CONCAT(DISTINCT 
                    CASE 
                        WHEN aets.assign_exam_student_id = aes.assign_exam_student_id 
                        THEN u_evaluator.email 
                    END 
                    SEPARATOR ', '
                ) AS `Evaluator Email`,
                
                -- *** REFINED INVIGILATOR MAPPING ***
                GROUP_CONCAT(DISTINCT 
                    CASE 
                        WHEN esis.assign_exam_student_id = aes.assign_exam_student_id 
                        THEN invigilator.full_name 
                    END 
                    SEPARATOR ', '
                ) AS `Invigilator Name`,
                GROUP_CONCAT(DISTINCT 
                    CASE 
                        WHEN esis.assign_exam_student_id = aes.assign_exam_student_id 
                        THEN invigilator.email 
                    END 
                    SEPARATOR ', '
                ) AS `Invigilator Email`,
                
                e.duration AS `Duration`,
                elps.start_time AS `Exam Shedule From`,
                elps.end_time AS `Exam Shedule End At`,
                
                -- *** MARKS CALCULATION ***
                COALESCE(SUM(rd.weightage), 0) AS `Student Marks`,
                ec.total_marks AS `Total Marks`,
                CONCAT(COALESCE(SUM(rd.weightage), 0), '/', ec.total_marks) AS `Marks Display`
            FROM
                `adm_tran_assign_exam_student` AS aes
            JOIN adm_tran_examination AS e
                ON e.examination_id = aes.examination_id
            JOIN users AS u
                ON u.id = aes.student_id AND u.user_type = 's'
            JOIN adm_tran_program_student AS ps
                ON ps.user_id = aes.student_id AND ps.is_active = 'y'
            JOIN adm_mst_university_program AS up
                ON up.university_program_id = ps.university_program_id
            JOIN adm_mst_program AS p
                ON p.program_id = ps.program_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
                ON elps.examination_id = aes.examination_id
            
            -- *** EXAM CONFIGURATION FOR TOTAL MARKS ***
            LEFT JOIN adm_mst_examination_configuration AS ec
                ON ec.examination_configuration_id = e.exam_configuration_id
            
            -- *** RESULT DETAILS FOR STUDENT MARKS ***
            LEFT JOIN adm_tran_result_details AS rd
                ON rd.assign_exam_student_id = aes.assign_exam_student_id
            
            -- *** REFINED EVALUATOR JOINS ***
            LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
                ON aets.assign_exam_student_id = aes.assign_exam_student_id
                AND aets.examination_id = aes.examination_id
            LEFT JOIN adm_tran_assign_exam_teacher AS aet
                ON aet.assign_exam_teacher_id = aets.assign_exam_teacher__id
            LEFT JOIN users AS u_evaluator
                ON u_evaluator.id = aet.teacher_id
            
            -- *** REFINED INVIGILATOR JOINS ***
            LEFT JOIN adm_tran_exam_slot_invigilator_student AS esis
                ON esis.assign_exam_student_id = aes.assign_exam_student_id
            LEFT JOIN adm_tran_exam_slot_invigilator AS esi
                ON esi.exam_slot_invigilator_id = esis.exam_slot_invigilator_id
            LEFT JOIN users AS invigilator
                ON invigilator.id = esi.user_id
            
            WHERE
                aes.examination_id = ? " . $custom_condition . "
            GROUP BY
                aes.student_id, aes.examination_id, e.name, up.name, p.name, 
                u.full_name, u.email, u.identification_number, 
                aes.all_question_one_file_upload, aes.start_time, aes.end_at,
                e.duration, elps.start_time, elps.end_time, ec.total_marks
            ORDER BY
                u.full_name ASC
        ", [$examination_id]);

        $this->data['exam_type'] = !empty($this->data['running_exam_list']) ? $this->data['running_exam_list'][0]->exam_type : '';

        return view(view_admin . '.reports.attendence_exam', $this->data);
    }


  public function marks_exam(Request $request,$examination_id)
  {



    $this->data['examination_id'] = $examination_id;

    $this->data['title'] = "Student Marks of Examination";

    $costom_condition = '';

    if($request->input('mobile'))
    {
        $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

    }


    $is_result_process_is_complete = ExaminationModel::where('examination_id', $examination_id)->where('result_process_status', 'c')->count() ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';
    
    $this->data['running_exam_list'] = DB::Select("

                SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
    

            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,

            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id
        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN  ".$is_result_process_is_complete." AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id  and u.user_type = 's'   
        WHERE
            rd.examination_id = ".$examination_id." ".$costom_condition."
        GROUP BY
            rd.student_id


                ");

  
   


    return view(view_admin.'.reports.marks_exam', $this->data);
  }

  public function exam_report(Request $request,$examination_id,$student_id)
  {
    
    $this->data['student_id'] = AssignExamStudentModel::where('examination_id',$examination_id)->where('student_id',$student_id)->count() ? AssignExamStudentModel::where('examination_id',$examination_id)->where('student_id',$student_id)->first()->assign_exam_student_id : 0;
    $this->data['user_info'] = User::find($student_id);

    $this->data['exam_id'] = $examination_id;
    
    $is_result_process_is_complete = ExaminationModel::where('examination_id', $examination_id)->where('result_process_status', 'c')->count() ? 'adm_tran_student_examination_final' : 'adm_tran_student_examination';
    
      $chartData = array();
      /*Data*/
      if($examination_id)
      {
        $exam_info = DB::select("

              SELECT
            c.examination_id,
            IF(
                c.exam_type = 'e',
                'Examination',
                IF(
                    c.exam_type = 'q',
                    'Quizze',
                    'Assessment'
                )
            ) AS exam_type,
            elps.start_time,
            elps.end_time as end_at,
            c.name,
            if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
            if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
            ec.duration,
            sum(cd.pass_marks) as pass_marks,
            sum(cd.total_marks) as total_marks,
            sum(cd.max_attempt_question) as max_attempt_question,
            sum(cd.total_number_question) as total_number_question 
            FROM
            adm_tran_examination AS c
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
            JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id
            JOIN adm_tran_examination_lesson_plan_schedule as elps ON elps.examination_id = c.examination_id
            left JOIN courses as c1 on c1.id = cd.course_id
            LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



            WHERE
            c.examination_id = ".$examination_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                  
        );
      
        if(count($exam_info)){

          $this->data['exam_info'] = $exam_info[0];

         /*Rank List*/

         
          

         $this->data['Rank_list'] = DB::Select("
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
         
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id

        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN ".$is_result_process_is_complete." AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id   and u.user_type = 's' 
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1 

        ");

        if(count($this->data['Rank_list'])){

          $my_rank_sql = DB::Select("
          select t2.* from(
          select t1.*,
          ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
           from(



            SELECT
            u.id ,u.fname ,u.mname ,u.lname ,u.email ,
            ecd.group_name,
            ec.configuration_name,
            
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_marks,
            IF(
                ecd.question_marks,
                ecd.question_marks * ecd.max_attempt_question,
                SUM(COALESCE(eq.weightage))
            ) AS total_marks,
            SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
            SUM(
                IF(se.is_student_answered = 'n', 1, 0)
            ) AS not_attempted,
            ecd.max_attempt_question AS total_question,
            SUM(
                IF(se.is_student_answered = 'y', 1, 0)
            ) - SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_incorrect,
            ecd.pass_marks,
            rd.examination_configuration_details_id
            ,rd.examination_id

        FROM
            `adm_tran_result_details` AS rd
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_details_id = rd.examination_configuration_details_id
        JOIN adm_mst_examination_configuration ec ON
            ec.examination_configuration_id = ecd.examination_configuration_id
        JOIN adm_tran_examination_question AS eq
        ON
            eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
        JOIN ".$is_result_process_is_complete." AS se
        ON
            se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
        JOIN users as u on u.id=rd.student_id    and u.user_type = 's'
        WHERE
            rd.examination_id = ".$examination_id."
        GROUP BY
            rd.student_id

        ORDER BY get_marks DESC) as t1) as t2 where t2.id =".$student_id

                );

         $this->data['my_rank'] = $my_rank = $my_rank_sql[0];



        //dd($this->data['my_rank']); 
        /*Get persentage*/
        $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks / $my_rank->total_marks * 100) : 0; 

        $get_persentage = round($get_persentage,1);

        /*Get Accuracy*/
        $get_accuracy = ($my_rank->total_question - $my_rank->not_attempted) ? ($my_rank->get_correct * 100) / ($my_rank->total_question - $my_rank->not_attempted)  : 0; 

        $get_accuracy = round($get_accuracy,1);

        /*Correct Persentage*/
        $correct_persentage = round(($my_rank->get_correct*100/$my_rank->total_question),1);



        /*In correct Persentage*/
        $incorrect_persentage = round(($my_rank->get_incorrect*100/$my_rank->total_question),1);


        /*Not Attemp*/




        $not_atm_persentage = round(($my_rank->not_attempted*100/$my_rank->total_question),1);



        /*percentile cal*/
        $percentile_cal = round((((count($this->data['Rank_list'])-$my_rank->student_rank)+1)/count($this->data['Rank_list']))*100,2);
        //dd($percentile_cal);
          

        $chartData = array(
          'analysisChart' => array(
            'labels' => ['Correct '.$correct_persentage.'%', 'Incorrect '.$incorrect_persentage.'%', 'Not Attempted '.$not_atm_persentage.'%'],
            'series' => [$correct_persentage, $incorrect_persentage, $not_atm_persentage],
            'correctValue' => $correct_persentage
          ),
          'accuracyChart' => array(
            'series' => [$get_accuracy],
          ),

          

        
          'percentileChart' => array(
            'series' => [$percentile_cal],
          )
        );



        } 
        else
        {
          $this->data['exam_id'] = null;
        }


       /*My rank*/


        }
        else
        {
          $this->data['exam_id'] = NULL;
        }
      }
      $this->data['chartData'] = json_encode($chartData);
      return view(view_admin.'.reports.exam', $this->data);
  }

  public function student_deatils($examination_id,$student_id)
  {
    $this->data['title'] = "Student Examination Summary";






    $this->data['running_exam_list'] = DB::Select("SELECT c.examination_id  ,if(c.exam_type = 'e','Examination',IF(c.exam_type = 'q','Quizze','Assessment')) as exam_type ,c.start_time ,c.end_at ,c.name ,count(aes.student_id) as espacted_student ,count(aes.start_time) as attending_student ,count(aes.end_at) as complted_student FROM adm_tran_examination AS c JOIN adm_tran_assign_exam_student as aes on aes.examination_id = c.examination_id  WHERE c.client_id = ".Auth::User()->client_id." AND now() <= c.start_time group by c.examination_id;");

    //dd($this->data['running_exam_list']);



    return view(view_admin.'.reports.student_deatils', $this->data);
  }

  /*Course Report*/

    public function attendance(Request $request)
    {
        $this->data['title'] = "Today's Classes";
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['dt_ajax_url_on'] = route('reports.onlineAttendanceAjax');
        $this->data['dt_ajax_url_off'] = route('reports.offlineAttendanceAjax');
        $this->data['program_list'] = ProgramModel::getClientProgram();
        $this->data['course_list'] = Course::getClientCourse();
        $this->data['term_list'] = Terms::getClientTerms();
        if(permissionCheck(['todays_classes_export','All Permission'])){
            $this->data['route_export'] = route('reports.todays_classes.export');
        } else{
            $this->data['route_export'] = null;
        }
    
        $type = $request->query('type');

        if ($type === 'on') {
            $this->data['is_new'] = 'on';
        } else {
            $this->data['is_new'] = 'off';
        }
      
      return view(view_admin.'.reports.todays_course', $this->data);
    }

    public function onlineAttendanceAjax(Request $request)
    {
        $costom_condition = '';
    
        if($request->ajax()) {
            if($request->input('program_id'))
            {
                $costom_condition .= ' AND c.program_id='.$request->input('program_id');
            }
    
            if($request->input('course_id'))
            {
                $costom_condition .= ' AND c.id='.$request->input('course_id');
            }
    
            if($request->input('term_id'))
            {
                $costom_condition .= ' AND c.term_id = '.$request->input('term_id');
            }

            if ($request->input('date')) {
                $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
                $costom_condition .= " AND r.date = '" . $date . "'";
            } else {
                $costom_condition .= " AND r.date = CURDATE()";
            }
    
            $running_exam_list = DB::Select("SELECT 
                CONCAT(c.title, ' (', c.course_code, ')') AS course_name,
                GROUP_CONCAT(DISTINCT s.name , ' ') as section_name,
                GROUP_CONCAT(DISTINCT g.name , ' ') as group_name,
                r.routine_id,
                r.date,
                r.start_time,
                r.end_time,
                r.routine_type,
                r.user_id,
                COUNT(DISTINCT sa.student_attendence_id) AS number_student,
                COUNT(DISTINCT CASE 
                WHEN sa.attendence_type = '1' THEN sa.student_attendence_id 
                END) AS num_present_student,
                u.full_name as teacher_name,
                u.identification_number,
                u.email,
                rh.duration
                    
                FROM
                    `adm_tran_routine` AS r
                JOIN adm_tran_routine_header AS rh
                ON
                    rh.routine_header_id = r.routine_header_id
                JOIN users AS u
                ON
                    u.id = r.user_id
                JOIN courses AS c 
                ON 
                    c.id = r.course_id  
                LEFT JOIN adm_tran_routine_header_section AS rhs
                ON
                    rhs.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_section AS s
                ON
                    s.section_id = rhs.section_id
                LEFT JOIN adm_tran_routine_header_group AS rhg
                ON
                    rhg.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_groups AS g
                ON
                    g.group_id = rhg.group_id
                LEFT JOIN adm_trn_student_attendence AS sa
                ON
                    sa.routine_id = r.routine_id

                WHERE r.routine_type = 'on'
                    ".$costom_condition."
                AND r.client_id = " . Auth::user()->client_id . "
                AND rh.is_deleted = 'n'
                GROUP BY r.routine_id;
                ");
            
            if (permissionCheck(['admin_course_routine_attendance', 'All Permission'])) {
                $admin_course_routine_attendance = true;
            } else{
                $admin_course_routine_attendance = false;
            }

    
            return DataTables::of($running_exam_list)
                ->addIndexColumn()
                ->addColumn('course_name', function($row){
                    return $row->course_name;
                })
                ->addColumn('section', function($row){
                    return $row->section_name;
                })
                ->addColumn('group', function($row){
                    return $row->group_name;
                })
                ->addColumn('start_time', function($row) {
                    $startTime = !empty($row->start_time)
                        ? date('g:i A', strtotime($row->start_time))
                        : '-';
                    $duration = !empty($row->duration) ? $row->duration . ' mins' : '-';
                
                    return '
                        <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">' . $startTime . '</span>
                            <small class="emp_post text-truncate text-muted">' . $duration . '</small>
                        </div>
                    ';
                })                
                ->addColumn('teacher', function($row){
                    return $row->teacher_name;
                })
                ->addColumn('student_attendance', function($row){
                    $taken = $row->num_present_student;
                    $total = $row->number_student;
                
                    if ($total > 0) {
                        return '<b>' . $taken . '/' . $total . '</b>';
                    }
                    else {
                        return '<span class="badge bg-label-warning">Not Taken</span>';
                    }
                    return '-';
                })
                ->addColumn('action', function($row) use($admin_course_routine_attendance){
                    $btn = '';
                    if ($row->number_student == 0) {
                        $btn = '<button class="btn btn-sm btn-icon btn-label-secondary" disabled>
                                    <i class="text-primary ti ti-arrow-right"></i>
                                </button>';
                    } else {
                        if ($admin_course_routine_attendance) {
                            $btn = '<a href="' . route("reports.course.routine_attendance", ['routine_id' => $row->routine_id]) . '" 
                                        class="btn btn-sm btn-icon btn-label-primary">
                                        <i class="text-primary ti ti-arrow-right"></i>
                                    </a>';
                        }
                    }
                    return $btn;
                })
                ->rawColumns(['course_name','section','start_time','teacher','student_attendance','action'])
                ->make(true);
        }
    }
    
    public function offlineAttendanceAjax(Request $request)
    {
        $costom_condition = '';
    
        if($request->ajax()) {
            if($request->input('program_id'))
            {
                $costom_condition .= ' AND c.program_id='.$request->input('program_id');
            }
    
            if($request->input('course_id'))
            {
                $costom_condition .= ' AND c.id='.$request->input('course_id');
            }
    
            if($request->input('term_id'))
            {
                $costom_condition .= ' AND c.term_id = '.$request->input('term_id');
            }

            if ($request->input('date')) {
                $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
                $costom_condition .= " AND r.date = '" . $date . "'";
            } else {
                $costom_condition .= " AND r.date = CURDATE()";
            }
    
            $running_exam_list = DB::Select("SELECT 
                CONCAT(c.title, ' (', c.course_code, ')') AS course_name,
                GROUP_CONCAT(DISTINCT s.name , ' ') as section_name,
                GROUP_CONCAT(DISTINCT g.name , ' ') as group_name,
                r.routine_id,
                r.date,
                r.start_time,
                r.end_time,
                r.routine_type,
                r.user_id,
                COUNT(DISTINCT sa.student_attendence_id) AS number_student,
                COUNT(DISTINCT CASE 
                WHEN sa.attendence_type = '1' THEN sa.student_attendence_id 
                END) AS num_present_student,
                u.full_name as teacher_name,
                u.identification_number,
                u.email,
                rh.duration,
                rh.location,
                v.name as location_name

                FROM
                    `adm_tran_routine` AS r
                JOIN adm_tran_routine_header AS rh
                ON
                    rh.routine_header_id = r.routine_header_id
                JOIN users AS u
                ON
                    u.id = r.user_id
                JOIN courses AS c 
                ON 
                    c.id = r.course_id  
                JOIN adm_tran_venue AS v 
                ON 
                    v.venue_id = rh.location  
                LEFT JOIN adm_tran_routine_header_section AS rhs
                ON
                    rhs.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_section AS s
                ON
                    s.section_id = rhs.section_id
                LEFT JOIN adm_tran_routine_header_group AS rhg
                ON
                    rhg.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_groups AS g
                ON
                    g.group_id = rhg.group_id
                LEFT JOIN adm_trn_student_attendence AS sa
                ON
                    sa.routine_id = r.routine_id
                WHERE r.routine_type = 'off'
                    ".$costom_condition."
                AND r.client_id = " . Auth::user()->client_id . "
                AND rh.is_deleted = 'n'
                GROUP BY r.routine_id;
                ");
            if (permissionCheck(['admin_course_routine_attendance', 'All Permission'])) {
                $admin_course_routine_attendance = true;
            } else{
                $admin_course_routine_attendance = false;
            }

            return DataTables::of($running_exam_list)
                ->addIndexColumn()
                ->addColumn('course_name', function($row){
                    return $row->course_name;
                })
                ->addColumn('section', function($row){
                    return $row->section_name;
                })
                ->addColumn('group', function($row){
                    return $row->group_name;
                })
                ->addColumn('start_time', function($row) {
                    $startTime = !empty($row->start_time)
                        ? date('g:i A', strtotime($row->start_time))
                        : '-';
                    $duration = !empty($row->duration) ? $row->duration . ' mins' : '-';
                
                    return '
                        <div class="d-flex flex-column">
                            <span class="emp_name text-truncate">' . $startTime . '</span>
                            <small class="emp_post text-truncate text-muted">' . $duration . '</small>
                        </div>
                    ';
                })                
                ->addColumn('teacher', function($row){
                    return $row->teacher_name;
                })
                ->addColumn('location', function($row){
                    return $row->location_name;
                })
                ->addColumn('student_attendance', function($row){
                    $taken = $row->num_present_student;
                    $total = $row->number_student;
                
                    if ($total > 0) {
                        return '<b>' . $taken . '/' . $total . '</b>';
                    }
                    else {
                        return '<span class="badge bg-label-warning">Not Taken</span>';
                    }
                    return '-';
                })
                ->addColumn('action', function($row) use($admin_course_routine_attendance){
                    $btn = '';
                    if ($row->number_student == 0) {
                        $btn = '<button class="btn btn-sm btn-icon btn-label-secondary" disabled>
                                    <i class="text-primary ti ti-arrow-right"></i>
                                </button>';
                    } else {
                        if ($admin_course_routine_attendance) {
                            $btn = '<a href="' . route("reports.course.routine_attendance", ['routine_id' => $row->routine_id]) . '" 
                                        class="btn btn-sm btn-icon btn-label-primary">
                                        <i class="text-primary ti ti-arrow-right"></i>
                                    </a>';
                        }
                    }
                    return $btn;
                })
                ->rawColumns(['course_name','section','start_time','teacher','location','student_attendance','action'])
                ->make(true);
        }
    }

    public function todaysAttendanceReportExport(Request $request)
    {
        $request->merge([
            'columns' => ['course_name', 'section', 'group', 'duration', 'teacher', 'location', 'student_attendance']
        ]);   
        ob_end_clean();
        ob_start();
        $file_name="todays_classes_attendance_report_".time().".xls";
        return Excel::download(new TodaysAttendanceReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
    }

    public function semesterAttendanceReportExport(Request $request)
    {
        $request->merge([
            'columns' => ['student_name', 'courses', 'classes_attended', 'attendance']
        ]);   
        ob_end_clean();
        ob_start();
        $file_name="semester_attendance_report_".time().".xls";
        return Excel::download(new SemesterAttendanceReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
    }

  public function student_course(Request $request)
  {
    $this->data['title'] = "Enrolled Students";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
    $costom_condition = '';
    if($request->input('program_id'))
    {
      $costom_condition .= ' AND c.program_id='.$request->input('program_id');
    }

    if($request->input('course_id'))
    {
      $costom_condition .= ' AND c.mst_courses_id='.$request->input('course_id');
    }

    if($request->input('term_id'))
    {
      $costom_condition .= ' AND c.term_id = '.$request->input('term_id');
    }
    $this->data['running_exam_list'] = DB::Select("
      SELECT 
        c.id
        ,c.title
        ,c.course_code
        -- ,se.name as section
        ,p.name as program
        ,count(DISTINCT cs.user_id) as student
      FROM
        `courses` as c
      JOIN adm_tran_course_student as cs on cs.course_id = c.id 
      -- JOIN adm_mst_section as se on se.section_id = cs.section_id
      JOIN adm_mst_program as p on p.program_id = c.program_id
      WHERE
      c.client_id = ".Auth::User()->client_id." ".$costom_condition."
      GROUP by c.id,c.term_id,c.program_id;
    ");
    //dd($this->data['running_exam_list']);
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();
    return view(view_admin.'.reports.student_course', $this->data);
  }

  public function student_course_list(Request $request,$course_id)
  {

    $this->data['course_info'] = Course::find($course_id);
    $this->data['title'] = "Student List of ".$this->data['course_info'] ->title;
    $costom_condition = '';
    if($request->input('mobile'))
    {
      $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";
    }
    if($request->input('full_name'))
    {
      $costom_condition .= " AND u.full_name like '%".$request->input('full_name')."%'";
    }
    if($request->input('email'))
    {
      $costom_condition .= " AND u.email like '%".$request->input('email')."%'";
    }
    $this->data['running_exam_list'] = DB::Select("
      SELECT
        u.id,
        u.fname,
        u.mname,
        u.lname,
        u.email,
        u.mobile,
        u.full_name
      FROM
        `adm_tran_course_student` AS cs
      JOIN users AS u ON u.id = cs.user_id and u.user_type = 's'
      WHERE cs.course_id = ".$course_id." ".$costom_condition." 
      GROUP BY cs.user_id");
    return view(view_admin.'.reports.course_student_list', $this->data);
  }


  public function instractor_course(Request $request)
  {

    $this->data['title'] = "Assigned Teachers";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;


   $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND c.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c.mst_courses_id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

    }


    $this->data['running_exam_list'] = DB::Select("SELECT c.title ,c.course_code,se.name as section ,p.name as program ,count(cs.user_id) as teacher ,GROUP_CONCAT(CONCAT(u.fname,' ',u.lname)) as teacher_name FROM `courses` as c JOIN adm_trn_course_user as cs on cs.course_id = c.id JOIN adm_mst_section as se on se.section_id = cs.section_id JOIN adm_mst_program 
        as p on p.program_id = c.program_id JOIN users as u on u.id = cs.user_id WHERE c.client_id = ".Auth::User()->client_id." ".$costom_condition." GROUP by c.id,c.term_id,c.program_id,se.section_id;");

    //dd($this->data['running_exam_list']);


    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_admin.'.reports.instractor_course', $this->data);
  }


  public function attendence_course_list(Request $request)
  {

    $this->data['title'] = "Student Attendance";

    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;


    $costom_condition = '';

    if($request->input('program_id'))
    {
        $costom_condition .= ' AND c.program_id='.$request->input('program_id');

    }

    if($request->input('course_id'))
    {

        $costom_condition .= ' AND c.id='.$request->input('course_id');

    }

    if($request->input('term_id'))
    {

        $costom_condition .= ' AND c.term_id = '.$request->input('term_id');

    }


    //dd(Auth::User()->client_id);

    $this->data['running_exam_list'] = DB::Select("SELECT c.id ,
    se.section_id 
    ,c.title
    ,c.course_code
    ,se.name as section 
    ,p.name as program 
    ,count(DISTINCT sa.student_id) as number_student 
    FROM `adm_trn_student_attendence` as sa 
    JOIN adm_tran_routine as r on r.routine_id = sa.routine_id 
    JOIN courses as c on c.id = r.course_id -- and c.program_id = r.program_id 



    LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id
    



    JOIN adm_mst_section as se on se.section_id = trhs.section_id 
    JOIN adm_mst_program as p on p.program_id = c.program_id 
    WHERE sa.client_id = ".Auth::User()->client_id." " .$costom_condition. " GROUP BY c.id,c.program_id,se.section_id");

    //dd($this->data['running_exam_list']);


    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();

    return view(view_admin.'.reports.attendence_course_list', $this->data);
  }



  public function attendence_course(Request $request,$course_id)
  {

    $this->data['per_info'] =$per_info= Course::find($course_id);

    if(isset($per_info->title))
    {
       $this->data['title'] = "Day to Day Attendence of ".$per_info->title; 
    }
    else
    {
        $this->data['title'] = "";
    }
    




    $costom_condition = '';

    if($request->input('section_id'))
    {
        $costom_condition .= ' AND trhs.section_id='.$request->input('section_id');

    }

    if($request->input('date')) 
    {
        $costom_condition .= " AND DATE(r.date) = '". $request->input('date') ."'";
    }


        $this->data['running_exam_list'] = DB::Select("SELECT c.id 
        ,se.section_id 
        ,c.title 
        ,se.name as section 
        ,p.name as program 
        ,count(sa.student_id) as number_student 
        ,r.date 
        ,r.start_time 
        ,r.end_time
        ,r.routine_id 
        FROM adm_tran_routine as r 
        JOIN courses as c on c.id = r.course_id -- and c.program_id = r.program_id 


        LEFT JOIN `adm_tran_routine_header` AS trh
ON
    trh.routine_header_id = r.routine_header_id
LEFT JOIN `adm_tran_routine_header_section` AS trhs
ON
    trhs.routine_header_id = trh.routine_header_id  

LEFT JOIN `adm_trn_student_attendence` as sa  on r.routine_id = sa.routine_id      



        JOIN adm_mst_section as se on se.section_id = trhs.section_id 
        JOIN adm_mst_program as p on p.program_id = c.program_id 
        WHERE c.client_id = ".Auth::User()->client_id." ". $costom_condition." and c.id=".$course_id." GROUP BY c.id,c.program_id,se.section_id,r.routine_id;");

    
    $this->data['program_list'] = ProgramModel::getClientProgram();
    $this->data['course_list'] = Course::getClientCourse();
    $this->data['term_list'] = Terms::getClientTerms();  
    $this->data['section_list'] = SectionModel::getClientSection();
    $this->data['course_id'] = $course_id;

    return view(view_admin.'.reports.attendence_course', $this->data);
  }

  public function attendence_routine_course_back(Request $request,$routine_id, $section_id = null)
  {


    $this->data['per_info']=$per_info = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
    ->select('c.*','adm_tran_routine.date','routine_id')->find($routine_id);


    $this->data['title'] = $per_info->date." Attendence of ".$per_info->title;



        $costom_condition = '';

        if($request->input('mobile'))
        {
            $costom_condition .= " AND u.mobile like '%".$request->input('mobile')."%'";

        }



        $this->data['running_exam_list'] = DB::Select("SELECT u.id ,u.fname ,u.mname ,u.lname ,u.email ,if(sa.student_attendence_id,'Pasent','Absent') as attendence_satus FROM `adm_tran_routine` as r JOIN courses as c on c.id = r.course_id JOIN adm_tran_course_student as cs on cs.course_id = c.id JOIN users as u on u.id = cs.user_id and u.user_type = 's' LEFT join adm_trn_student_attendence as sa on sa.routine_id = r.routine_id and u.id = sa.student_id WHERE r.routine_id = ".$routine_id." ".$costom_condition);



    return view(view_admin.'.reports.attendence_course_log', $this->data);
  }


  public function attendence_routine_course(Request $request,$routine_id, $section_id = null)
  {


    $this->data['per_info']=$per_info = RoutineModel::join('courses as c','c.id','adm_tran_routine.course_id')
    ->select('c.*','adm_tran_routine.date','routine_id')->find($routine_id);


    // $this->data['title'] = $per_info->date." Attendence of ".$per_info->title;
    $this->data['title'] = $per_info->date . " Attendance of " . $per_info->title . " (" . $per_info->course_code . ")";




        $costom_condition = '';

        if($request->input('mobile'))
        {
            $costom_condition .= " AND u_s.mobile like '%".$request->input('mobile')."%'";

        }

        
        if ($request->filled('full_name')) {
            $full_name = trim($request->input('full_name'));
            // remove all spaces from both sides before comparing
            $costom_condition .= " AND REPLACE(LOWER(u_s.full_name), ' ', '') LIKE LOWER(REPLACE('%{$full_name}%', ' ', ''))";
        }

        if($request->input('email'))
        {
            $costom_condition .= " AND u_s.email like '%".$request->input('email')."%'";

        }

        if($section_id != null){
            //$costom_condition .= " AND cs.section_id like '%".$request->input('email')."%'";
            $costom_condition .= ' AND cs.section_id = '.$section_id;
        }

        $this->data['running_exam_list'] = DB::Select("
        SELECT 
            c.title AS course_name,
            s.name AS section_name,
            r.routine_id,
            r.date,
            r.start_time,
            r.end_time,
            r.routine_type,
            r.user_id,
            sa.student_attendence_id,
            CASE 
                WHEN sa.attendence_type = '1' THEN 'p'
                ELSE 'a'
            END AS attendence_status,
            u.full_name AS teacher_name,
            u.identification_number AS t_identification_number,
            u.email AS t_email,
            u_s.full_name AS student_name,
            u_s.identification_number AS s_identification_number,
            u_s.email AS s_email,
            u_s.mobile AS s_mobile,
            rh.duration,
            rh.location
        FROM adm_tran_routine AS r
        JOIN users AS u ON u.id = r.user_id
        JOIN adm_tran_routine_header AS rh ON rh.routine_header_id = r.routine_header_id
        JOIN courses AS c ON c.id = r.course_id
        JOIN adm_trn_student_attendence AS sa ON sa.routine_id = r.routine_id
        JOIN users AS u_s ON u_s.id = sa.student_id
        LEFT JOIN adm_tran_routine_header_section AS rhs ON rhs.routine_header_id = rh.routine_header_id
        LEFT JOIN adm_mst_section AS s ON s.section_id = rhs.section_id
        LEFT JOIN adm_tran_routine_header_group AS rhg ON rhg.routine_header_id = rh.routine_header_id
        LEFT JOIN adm_mst_groups AS g ON g.group_id = rhg.group_id
        WHERE 
            r.routine_id = $routine_id
            AND r.client_id = " . Auth::user()->client_id . "
            ".$costom_condition."
        GROUP BY sa.student_attendence_id;
    ");



    return view(view_admin.'.reports.attendence_course_log', $this->data);
  }




  public function running_exam_attendance()
  {
    $this->data['title'] = 'Running Exam Attendance';
    return view(view_admin.'.reports.running_exam', $this->data);
  }


    public function deptprogramstaff(Request $request)
    {
        if ($request->ajax()) {
            try {
                $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                ->join('roles as r',function($join){
                $join->on('r.id','mhr.role_id')
                ->where('is_teacher_spacific','!=','y')
                ->where('student_specific','!=','y');
                })
                ->join('adm_trn_academic_structure_user_role as asur',function($join){
                $join->on('asur.user_id','users.id')
                ->on('r.id','asur.role_id');
                })
                ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                ->where('users.is_deleted','n')
                ->where('users.client_id',Auth::User()->client_id)
                ->where('users.user_type','!=','c')
                ->where(function($con){
                $con->where('users.suppot_user_type','<>','c')
                ->orWhereNull('users.suppot_user_type');
                });

                $users =$users->orderBy('users.fname');
                $users =$users->groupBy('users.id')
                ->select('users.*')
                ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name");

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('full_name', function($row){
                        return '<a href="'.route('user.profile',$row->id).'">'.$row->full_name.'</a>';
                    })
                    ->addColumn('email', function($row){
                    return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
                    })
                    ->addColumn('role_name', function($row){
                    return $row->role_name;
                    })
                    ->addColumn('semester', function($row){
                        return 'Semester-I';
                    })
                    ->rawColumns(['full_name','email'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {
            $this->data['title'] = __('adminstaticword.Staff');
            $this->data['user_type'] = 'staff';
            $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
            $this->data['is_teacher'] = false;
            $this->data['route_list'] = route('reports.deptprogramstaff');
            $this->data['programs'] = ProgramModel::getClientProgram();

            return view(view_admin.'.reports.user_staff', $this->data);
        }
    }

    public function deptprogramteacher(Request $request,$id)
    {
        $this->data['terms'] = Terms::getUniversityProgramTerms($id);
        $leatest_term = count($this->data['terms']) ? $this->data['terms'][0]->term_id : NULL;

        $this->data['id'] = $id;
        if ($request->ajax()) {
            try {
                $users = CourseUser::from('adm_trn_course_user as cu')
                ->join('users as u', 'u.id', '=', 'cu.user_id')
                ->join('courses as c', 'c.id', '=', 'cu.course_id')
                ->join('adm_trn_term as t', function($join) {
                $join->on('t.term_id', '=', 'c.term_id')
                ->where('t.is_active', 'y');
                })
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'c.mst_courses_id')
                ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'mc.mst_courses_id')
                ->where('upc.university_program_id', $id)
                ->groupBy('u.id')
                ->select('u.*');

                if ($request->has('search') && $request->get('search')['value']) {
                    $searchValue = $request->get('search')['value'];
                    $users->where(function($query) use ($searchValue) {
                        $query->where('u.full_name', 'like', "%{$searchValue}%")
                            ->orWhere('u.email', 'like', "%{$searchValue}%");
                    });
                }
          
                if($request->mobile_no)
                {
                    $users =$users->where('u.mobile','like','%'.$request->mobile_no.'%');
                }
                
                if($request->email)
                {
                    $users =$users->where('u.email','like','%'.$request->email.'%');
                }

                if($request->program_id)
                {
                    $users = $users->where('ps.program_id',$request->program_id);
                }

                

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('full_name', function($row){
                        return '<a href="'.route('user.profile',$row->id).'">'.$row->full_name.'</a>';
                    })
                    ->addColumn('email', function($row){
                    return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
                    })
                 

                    ->addColumn('action', function($row){
                        $btn = '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="text-primary ti ti-dots-vertical"></i>
                                  </a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">
                                    <a href="' . route('errors.featurelaunchsoon') . '" class="dropdown-item change-status">Semester wise class</a>
                                  </div>
                                </div>';
                        return $btn;
                    })
                    

                    ->rawColumns(['full_name','email','action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {

            $this->data['title'] = __('adminstaticword.teacher');
            $this->data['user_type'] = 'teacher';
            //$this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
            $this->data['is_teacher'] = true;
            $this->data['route_list'] = route('reports.deptprogramteacher',$id);
            $this->data['programs'] = ProgramModel::getClientProgram();
           // $this->data['terms'] = Terms::getClientTerms();
            //dd($this->data['terms']);

            return view(view_admin.'.reports.user_teacher', $this->data);
        }
    }

    public function deptprogramstudent(Request $request,$id)
    {
        $this->data['id'] = $id;
        if ($request->ajax()) {
            try {
                $users = ProgramStudentModel::join('adm_trn_term as t',function($join){
                    $join->on('t.term_id','adm_tran_program_student.term_id')
                    ->where('t.is_active','y');
                })
                ->join('users',function($join){
                    $join->on('users.id','adm_tran_program_student.user_id')
                    ->where('users.status','1');
                }) 
                ->join('adm_mst_program as p','p.program_id','adm_tran_program_student.program_id')
                ->join('adm_tran_program_student as ps',function($join) {
                    $join->on('ps.user_id','users.id')
                         ->where('ps.is_active','y');
                  })
              ->where('users.is_deleted','n')
              ->where('adm_tran_program_student.client_id',Auth::User()->client_id)
              ->where('adm_tran_program_student.university_program_id',$id)
              ->where('adm_tran_program_student.is_active','y')
              ->select('users.*','p.name as program_name','adm_tran_program_student.program_student_id');

              if ($request->has('search') && $request->get('search')['value']) {
                    $searchValue = $request->get('search')['value'];
                    $users->where(function($query) use ($searchValue) {
                        $query->where('users.full_name', 'like', "%{$searchValue}%")
                            ->orWhere('users.email', 'like', "%{$searchValue}%")
                            ->orWhere('p.name', 'like', "%{$searchValue}%");
                    });
                }

                if($request->mobile_no)
                {
                    $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
                }

                if($request->email)
                {
                    $users =$users->where('users.email','like','%'.$request->email.'%');
                }

                if($request->program_id)
                {
                    $users = $users->where('ps.program_id',$request->program_id);
                }

                return DataTables::of($users)
                    ->addIndexColumn()
                    ->addColumn('full_name', function($row){
                        return '<a href="'.route('student.profile',$row->id).'">'.$row->full_name.'</a>';
                    })
                    ->addColumn('email', function($row){
                    return '<a href="'.route('student.profile',$row->id).'">'.$row->email.'</a>';
                    })
                   
                    ->addColumn('semester', function($row){
                        return $row->program_name;
                    })

                    ->addColumn('action', function($row){
                        $btn = '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="text-primary ti ti-dots-vertical"></i>
                                  </a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">
                                    <a href="' . route('student.course_details',$row->id) . '" class="dropdown-item">View course details</a>
                                  </div>
                                </div>';
                        return $btn;
                    })

                    ->rawColumns(['full_name','email','action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {

            $this->data['title'] = __('adminstaticword.Student');
            $this->data['user_type'] = 'student';
            $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
            $this->data['is_student'] = true;
            $this->data['is_teacher'] = false;
            $this->data['route_list'] = route('reports.deptprogramstudent',$id);
            $this->data['programs'] = ProgramModel::getClientProgram($id);


            return view(view_admin.'.reports.user_student', $this->data);
        }
    }

    public function teacher_activity_course_progress(Request $request)
    {
        $term_id = $request->term_id;
        $university_program_id = $request->university_program_id;
        $program_id = $request->program_id;
        $teacher_id = $request->teacher_id;

        $this->data['term_id'] = $term_id;
        $this->data['university_program_id'] = $university_program_id;
        $this->data['program_id'] = $program_id;
        $this->data['user_id'] = $teacher_id;

        $this->data['qparam'] = '';
        if ($term_id && $university_program_id && $program_id && $teacher_id) {
            $this->data['qparam'] = '?term_id=' . $term_id . '&university_program_id=' . $university_program_id . '&program_id=' . $program_id . '&teacher_id=' . $teacher_id;
        }

        $this->data['report_data'] = [];
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
        $this->data['programs'] = UniversityProgramModel::getClientProgram();
        $this->data['lesson_details'] = [];

        if ($term_id && $university_program_id && $program_id && $teacher_id) {
            // dd($term_id, $university_program_id, $program_id, $teacher_id);
            $this->data['lesson_plans_list'] = LessonPlan::course_progress($term_id, $university_program_id, $program_id, $teacher_id);
            // dd($this->data['lesson_plans_list']);
        }

        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();



        return view(view_admin . '.reports.teacher_activity_course_progress', $this->data);
    }


    public function teacher_activity_lession_plan(Request $request, $user_id, $term_id, $course_id)
    {
        // $university_program_id = $request->university_program_id;
        // $program_id = $request->program_id;
        // $teacher_id = $request->teacher_id;

        // $this->data['lesson_plan_details'] = LessonPlan::teacher_activity_lession_plan($university_program_id, $program_id, $teacher_id);
        $teachers = CourseStudentModel::from('adm_tran_course_student as acs')
                ->join('adm_trn_course_user as acu', function($join) {
                    $join->on('acs.course_id', '=', 'acu.course_id')
                         ->on('acs.section_id', '=', 'acu.section_id');
                })
                ->join('users as u', 'acu.user_id', '=', 'u.id')
                ->groupBy('u.id')
                //->where('acs.user_id', $userId)
                ->where('acs.course_id', $course_id)
                ->where('acu.client_id', Auth::user()->client_id)->get();
        $this->data['teachers'] = $teachers;

        $this->data['user_id'] = $user_id;
        $this->data['term_id'] = $term_id;
        $this->data['course_id'] = $course_id;


        if ($user_id && $term_id && $course_id) {

            // dd($user_id, $term_id, $course_id);
            $this->data['lesson_plans_list'] = LessonPlan::teacher_report_lesson_plan($user_id, $term_id, $course_id);

            // dd($this->data['lesson_plans_list']);
        }

        return view(view_admin . '.reports.teacher_activity_lession_plan', $this->data);
    }

    public function ajaxTeacherLessonPlan(Request $request)
    {
        $teacher_id = $request->teacher_id;
        $term_id = $request->term_id;
        $course_id = $request->course_id;

        if ($teacher_id && $term_id && $course_id) {
            $lessonPlans = LessonPlan::teacher_report_lesson_plan($teacher_id, $term_id, $course_id);

            return response()->json([
                'success' => true,
                'lesson_plans_list' => $lessonPlans,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid Data'
        ]);
    }

     // public function class_allotment_report(Request $request)
    // {
    //   $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    //   if ($request->ajax()) 
    //   {
    //     $teacher_id = $request->teacher_id;
    //     $report_data =  Course::where('courses.client_id', '=' , Auth::User()->client_id)
    //                           ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
    //                           ->Join('adm_trn_term as t','t.term_id','courses.term_id')
    //                           ->Join('adm_mst_program as p','p.program_id','courses.program_id')
    //                           ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
    //                           ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
    //                           ->join('users as u','cu.user_id','u.id')
    //                           ->where('cu.user_id', $teacher_id)

    //                         //   ->where('cu.user_id',Auth::User()->id)
    //                           // Apply condition if 'term' filter is provided
    //                           ->when($request->term_id, function($q) use ($request) {
    //                             $q->where('courses.term_id',$request->term_id);
    //                           })
    //                           // University Program Filter
    //                           ->when($request->university_program_id, function($q) use ($request) {
    //                             $q->where('upc.university_program_id', $request->university_program_id);
    //                           })                                
                            
    //                           // Course Filter
    //                           ->when($request->course_id, function($q) use ($request) {
    //                             $q->where('courses.id', $request->course_id);
    //                            })
                            
    //                            // Program (Semester) Filter
    //                            ->when($request->program_id, function($q) use ($request) {
    //                             $q->where('courses.program_id', $request->program_id);
    //                            })
                            
    //                           // Apply condition if 'Account' filter is provided
    //                           ->when($parentChildAccount, function($q) use ($parentChildAccount) {
    //                             $q->whereIn('courses.academic_struct_id',$parentChildAccount);
    //                           })
    //                           ->orderBy('p.name','asc')
    //                           ->selectRaw("
    //                             'Odd Term 2024' AS term,
    //                             'B.Tech (Electrical Engineering)' AS program,
    //                             p.name AS semester,
    //                             courses.title,
    //                             '3' AS weekly,
    //                             '5' AS monthly,
    //                             '9' AS term_wise
    //                           ");
    //     return DataTables::of($report_data)
    //                     ->addIndexColumn()
    //                     ->make(true);
    //   }
      
    //   $this->data['title'] = "Class Allotment";
    //   $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    //   $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
    //   $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
    //   $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    //   $this->data['programs'] = ProgramModel::getClientProgram();
    //   $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
    //   $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);

    //   return view(view_admin.'.reports.class_allotment', $this->data);
    // }

    public function class_allotment_report(Request $request)
    {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    
    if ($request->ajax()) {
        $teacher_id = $request->teacher_id;
        
        if (!$teacher_id) {
            return DataTables::of(collect([]))->make(true);
        }
        
        $report_data = Course::where('courses.client_id', '=', Auth::User()->client_id)
            ->Join('adm_trn_course_user as cu', 'cu.course_id', 'courses.id')
            ->Join('adm_trn_term as t', 't.term_id', 'courses.term_id')
            ->Join('adm_mst_program as p', 'p.program_id', 'courses.program_id')
            ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'courses.mst_courses_id')
            ->join('adm_mst_university_program as up', 'up.university_program_id', 'upc.university_program_id')
            ->join('users as u', 'cu.user_id', 'u.id')
            ->where('cu.user_id', $teacher_id)
            ->when($request->term_id, function ($q) use ($request) {
                $q->where('courses.term_id', $request->term_id);
            })
            ->when($request->university_program_id, function ($q) use ($request) {
                $q->where('upc.university_program_id', $request->university_program_id);
            })
            ->when($request->course_id, function ($q) use ($request) {
                $q->where('courses.id', $request->course_id);
            })
            ->when($request->semester_program_id, function ($q) use ($request) {
                $q->where('courses.program_id', $request->semester_program_id);
            })
            ->when($parentChildAccount, function ($q) use ($parentChildAccount) {
                $q->whereIn('courses.academic_struct_id', $parentChildAccount);
            })
            ->orderBy('p.name', 'asc')
            ->selectRaw("
                t.term_name AS term,
                up.name AS program,
                p.name AS semester,
                courses.title,
                courses.id AS course_id,
                t.term_id
            ")
            ->get();
        
        foreach ($report_data as $item) {
            $currentDate = Carbon::now();
            $weekStart = Carbon::now()->subDays(7);
            $monthStart = Carbon::now()->subDays(30);
            $termStart = null;
            $termEnd = null;
            
            $termDates = Terms::where('term_id', $item->term_id)->first();
            if ($termDates) {
                $termStart = Carbon::parse($termDates->start_date);
                $termEnd = Carbon::parse($termDates->end_date);
            }
            
            $weeklyClasses = RoutineModel::where('course_id', $item->course_id)
                ->where('user_id', $teacher_id)
                ->where('routine_categories', 'Classes')
                ->where('is_active', 'y')
                ->whereBetween('date', [$weekStart->format('Y-m-d'), $currentDate->format('Y-m-d')])
                ->count();
            
            $monthlyClasses = RoutineModel::where('course_id', $item->course_id)
                ->where('user_id', $teacher_id)
                ->where('routine_categories', 'Classes')
                ->where('is_active', 'y')
                ->whereBetween('date', [$monthStart->format('Y-m-d'), $currentDate->format('Y-m-d')])
                ->count();
            
            $termWiseClasses = 0;
            if ($termStart && $termEnd) {
                $termWiseClasses = RoutineModel::where('course_id', $item->course_id)
                    ->where('user_id', $teacher_id)
                    ->where('routine_categories', 'Classes')
                    ->where('is_active', 'y')
                    ->whereBetween('date', [$termStart->format('Y-m-d'), $termEnd->format('Y-m-d')])
                    ->count();
            }
            
            $item->weekly = $weeklyClasses;
            $item->monthly = $monthlyClasses;
            $item->term_wise = $termWiseClasses;
            
            unset($item->course_id);
            unset($item->term_id);
        }
        
        return DataTables::of($report_data)
            ->addIndexColumn()
            ->make(true);
    }
    
    $this->data['title'] = "Class Allotment";
    $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
    $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
    $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    $this->data['programs'] = ProgramModel::getClientProgram();
    $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
    $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    
    return view(view_admin.'.reports.class_allotment', $this->data);
    }


    // Start Report in Dashboard
    public function user_count_report(Request $request,$city_id=null,$state_id=null,$country_id=null)
    {
        if(!permissionCheck(['report_user_count','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        if($city_id==null && $state_id==null && $country_id==null)
        {
            $countryStruct = AcademicStructModel::where('client_id', Auth::user()->client_id)
                ->where('academic_type_id', 9)
                ->orderBy('name','asc')
                ->first();
            // dd($countryStruct);
            if ($countryStruct) {
                // dd("in if");
                $country_id = $countryStruct->academic_struct_id;
            } else {
                // dd("in else");
                $country_id = null;
            }
        }
     
        
        if($city_id)
        {
          if($state_id==null)
          {
            $state_id = AcademicStructModel::where('academic_struct_id',$city_id)->first()->parent_academic_struct_id;
          } 
          
          if($country_id==null)
          {
            $country_id =AcademicStructModel::where('academic_struct_id',$state_id)->first()->parent_academic_struct_id;

          }
        }

        if($state_id)
        {
           
          if($country_id==null)
          {
            $country_id =AcademicStructModel::where('academic_struct_id',$state_id)->first()->parent_academic_struct_id;

          }
          if($city_id==null)
          {
            $city_id = AcademicStructModel::where('parent_academic_struct_id',$state_id)->orderBy('name','asc')->first()->academic_struct_id;
          }
        }

        if($country_id)
        {
        
          if($state_id==null)
          {
            $state_id = AcademicStructModel::where('parent_academic_struct_id',$country_id)->orderBy('name','asc')->first()->academic_struct_id;
          }
          if($city_id==null)
          {
            $city_id = AcademicStructModel::where('parent_academic_struct_id',$state_id)->orderBy('name','asc')->first()->academic_struct_id;
          }
        }

        

       
        $this->data['report_count'] = User::getReportUserCount($city_id,$state_id,$country_id);

        //dd($this->data['report_count']['center_details']);
        
      

        $this->data['city_id_param'] = $city_id;


        $this->data['state_id_param'] = $state_id;
        $this->data['country_id_param'] = $country_id;

        $this->data['title'] = "User Count";    
        $this->data['terms'] = Terms::getActiveTermsWithActiveCourses();
        $this->data['certificate_issued'] = "1.2k" ;
        return view(view_admin.'.reports.user_count', $this->data);
        

        
    }

    public function user_structure_count_report(Request $request, $academic_struct_id = null)
    {
   
        if ($academic_struct_id) {
            // Get the specific institute/college data
            $struct = AcademicStructModel::find($academic_struct_id);

            if ($struct) {
                $this->data['title'] = $struct->name;

                // Call method from User model
                $institute_data = User::getInstituteUserCount($academic_struct_id);

                // Format the data to match your blade template expectations
                $this->data['report_count'] = [
                    'institute' => [
                        'info' => $struct,
                        'count' => $institute_data
                    ]
                ];

                $this->data['academic_struct_id'] = $academic_struct_id;
            }
        }

        return view(view_admin.'.reports.user_structure_count', $this->data);
    }

    public function student_engagement_by_structure(Request $request, $academic_struct_id = null)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        
        // Debug: Check if we have students in this structure
        $studentCount = User::where('user_type', 's')
                        ->where('client_id', Auth::User()->client_id)
                        ->where('academic_struct_id', $academic_struct_id)
                        ->count();
        
        // FIX: Use consistent date filtering - use whereDate for both queries
        $activityCount = ActivityLog::join('users as u', function($join) use ($academic_struct_id) {
            $join->on('u.id', '=', 'activity_log.created_by')
                ->where('u.user_type', 's')
                ->where('u.client_id', Auth::User()->client_id)
                ->where('u.academic_struct_id', $academic_struct_id);
        })
        ->where('activity_log.action_taken', 'site_visit')
        ->whereDate('activity_log.created_at', '>=', $start_date)
        ->whereDate('activity_log.created_at', '<=', $end_date)
        ->count();
        
        $categories = array();
        $series = array();
        
        // Create date range properly
        $current_date = Carbon::createFromFormat('Y-m-d', $start_date);
        $end_date_carbon = Carbon::createFromFormat('Y-m-d', $end_date);
        
        while($current_date->lte($end_date_carbon))
        {
            $date_string = $current_date->format('Y-m-d');
            $categories[] = $current_date->format('d/m');
            
            $count = ActivityLog::join('users as u', function($join) use ($academic_struct_id) {
                $join->on('u.id', '=', 'activity_log.created_by')
                    ->where('u.user_type', 's')
                    ->where('u.client_id', Auth::User()->client_id)
                    ->where('u.academic_struct_id', $academic_struct_id);
            })
            ->whereDate('activity_log.created_at', $date_string)
            ->where('activity_log.action_taken', 'site_visit')
            ->count();
            
            $series[] = $count;
            
            $current_date->addDay();
        }
        
        // Add debug for series sum
        $series_sum = array_sum($series);
        
        $this->data['lineChart'] = array(
            'series' => $series,
            'categories' => $categories,
            'total_count' => $activityCount,
            'series_sum' => $series_sum
        );
        
        return response()->json($this->data);
    }

    public function course_by_structure(Request $request, $academic_struct_id = null, $term_id = null)
    {
        try {
            // If term_id is not provided, get active term
            if (!$term_id) {
                $activeTerm = Terms::getActiveTerms();
                $term_id = $activeTerm ? $activeTerm->term_id : null;
            }
            $client_id = Auth::User()->client_id;
            
            // Get parent and child structure IDs from CommonModel
            $structureIds = CommonModel::parentChildAccountStructure($academic_struct_id);
            
            // Check course data for each structure ID (bottom to top)
            $courseDataCheck = [];
            
            if (!empty($structureIds)) {
                foreach ($structureIds as $key => $structId) {
                    
                    // ========================================
                    // 1. GET COURSE DETAILS WITH IMAGES - UPDATED WITH course_code
                    // ========================================
                    $coursesData = MstCourse::select(
                        'adm_mst_courses.mst_courses_id as mst_course_id',
                        'courses.id as courses_id',
                        'courses.title as course_title',
                        'courses.preview_image',
                        'courses.course_code' // ADDED THIS LINE
                    )
                    ->join('courses', 'adm_mst_courses.mst_courses_id', '=', 'courses.mst_courses_id')
                    ->where('adm_mst_courses.academic_struct_id', $structId)
                    ->where('adm_mst_courses.is_active', 'y')
                    ->when($term_id, function($query) use ($term_id) {
                        return $query->where('courses.term_id', $term_id);
                    })
                    ->get();

                    // Process images for each course
                    $coursesData = $coursesData->map(function ($course) {
                        $imageSrc = null;
                        $imageHtml = null;
                        
                        try {
                            if (!empty($course->preview_image)) {
                                if (ImageHelper::file_exists_check('course/'.$course->preview_image)) {
                                    $imageSrc = ImageHelper::file_get_path('course/'.$course->preview_image);
                                    $imageHtml = '<img src="' . $imageSrc . '" alt="Course" class="rounded-circle me-2" width="40" height="40">';
                                } else {
                                    $defaultImageUrl = asset('images/default/default_cover_image.png');
                                    $imageHtml = '<img src="' . $defaultImageUrl . '" alt="Course" class="rounded-circle me-2" width="40" height="40">';
                                }
                            } else {
                                $defaultImageUrl = asset('images/default/default_cover_image.png');
                                $imageHtml = '<img src="' . $defaultImageUrl . '" alt="Course" class="rounded-circle me-2" width="40" height="40">';
                            }
                        } catch (\Exception $imgException) {
                            \Log::warning("Image check failed for course {$course->courses_id}: " . $imgException->getMessage());
                            $defaultImageUrl = asset('images/default/default_cover_image.png');
                            $imageHtml = '<img src="' . $defaultImageUrl . '" alt="Course" class="rounded-circle me-2" width="40" height="40">';
                        }
                        
                        $course->image_src = $imageSrc;
                        $course->image_html = $imageHtml;
                        
                        return $course;
                    });

                    
                    // ========================================
                    // 2. GET STUDENT COUNT
                    // ========================================
                    $instituteUsers = User::getInstituteUserCount($academic_struct_id);
                    $studentCount = collect($instituteUsers)
                        ->where('role_name', 'Student')
                        ->first()
                        ->number_role_user ?? 0;

                    
                    // Add additional stats to each course
                    $coursesWithStats = $coursesData->map(function ($course) use ($academic_struct_id, $term_id, $client_id, $structId, $studentCount) {
                        
                        // ========================================
                        // 3. GET CLASSES TAKEN
                        // ========================================
                        $classesData = DB::table('adm_tran_routine as r')
                            ->join('adm_tran_routine_header as rh', 'r.routine_header_id', '=', 'rh.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs', 'rh.routine_header_id', '=', 'rhs.routine_header_id')
                            ->join('adm_mst_section as s', 'rhs.section_id', '=', 's.section_id')
                            ->join('courses as c', 'rh.course_id', '=', 'c.id')
                            ->join('adm_trn_student_attendence as sa', 'r.routine_id', '=', 'sa.routine_id')
                            ->where('s.academic_struct_id', $academic_struct_id)
                            ->where('rh.course_id', $course->courses_id)
                            ->when($term_id, function($query) use ($term_id) {
                                return $query->where('c.term_id', $term_id);
                            })
                            ->whereRaw('DATE(r.created_at) <= CURDATE()')
                            ->where('r.is_active', 'y')
                            ->where('rh.is_active', 'y')
                            ->where('rhs.is_active', 'y')
                            ->where('s.is_active', 'y')
                            ->where('c.is_active', 'y')
                            ->selectRaw("COUNT(DISTINCT CASE WHEN sa.attendence_type IN ('0', '1') THEN r.routine_id END) as total_classes_conducted")
                            ->first();

                        
                        // ========================================
                        // 4. GET ATTENDANCE PERCENTAGE
                        // ========================================
                        $attendanceData = DB::table('adm_tran_routine as r')
                            ->join('adm_tran_routine_header as rh', 'r.routine_header_id', '=', 'rh.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs', 'rh.routine_header_id', '=', 'rhs.routine_header_id')
                            ->join('adm_mst_section as s', 'rhs.section_id', '=', 's.section_id')
                            ->join('courses as c', 'rh.course_id', '=', 'c.id')
                            ->leftJoin('adm_trn_student_attendence as sa', 'r.routine_id', '=', 'sa.routine_id')
                            ->where('s.academic_struct_id', $academic_struct_id)
                            ->where('rh.course_id', $course->courses_id)
                            ->when($term_id, function($query) use ($term_id) {
                                return $query->where('c.term_id', $term_id);
                            })
                            ->whereRaw('DATE(r.created_at) <= CURDATE()')
                            ->where('r.is_active', 'y')
                            ->where('rh.is_active', 'y')
                            ->where('rhs.is_active', 'y')
                            ->where('s.is_active', 'y')
                            ->where('c.is_active', 'y')
                            ->selectRaw("
                                COUNT(CASE WHEN sa.attendence_type = '1' THEN sa.student_attendence_id END) as total_present_records,
                                COUNT(CASE WHEN sa.attendence_type IN ('0', '1') THEN sa.student_attendence_id END) as total_attendance_records,
                                ROUND(
                                    (COUNT(CASE WHEN sa.attendence_type = '1' THEN sa.student_attendence_id END) * 100.0) / 
                                    NULLIF(COUNT(CASE WHEN sa.attendence_type IN ('0', '1') THEN sa.student_attendence_id END), 0), 2
                                ) as average_attendance_percentage
                            ")
                            ->first();

                        
                        // ========================================
                        // 5. GET COURSE COMPLETION PERCENTAGE - FIXED
                        // ========================================
                        $currentStructId = $structId; // Store in local variable for use in subquery
                        
                        $coursePerformance = DB::table('courses as c')
                            ->select([
                                't1.id',
                                't1.num_contain',
                                't2.num_student',
                                't2.asperformance_percentage as total_asperformance_percentage',
                                DB::raw('t2.asperformance_percentage * 100 / (t1.num_contain * t2.num_student * 100) as course_performance')
                            ])
                            ->fromSub(function ($query) use ($client_id, $term_id, $currentStructId) {
                                $query->from('courses as c')
                                    ->select([
                                        'c.id',
                                        'c.mst_courses_id',
                                        'cscs.section_id',
                                        DB::raw('COUNT(DISTINCT cscs.course_structure_content_session_id) as num_contain')
                                    ])
                                    ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
                                    ->join('adm_mst_university_program as up', function ($join) use ($currentStructId) {
                                        $join->on('up.university_program_id', '=', 'upc.university_program_id')
                                            ->whereIn('up.academic_struct_id', [$currentStructId]);
                                    })
                                    ->leftJoin('adm_tran_course_structure as cs', 'cs.course_id', '=', 'c.id')
                                    ->leftJoin('adm_tran_course_structure_content_session as cscs', 'cscs.course_structure_id', '=', 'cs.course_structure_id')
                                    ->where('c.client_id', $client_id)
                                    ->where('c.term_id', $term_id)
                                    ->groupBy('c.id', 'cscs.section_id');
                            }, 't1')
                            ->leftJoinSub(function ($query) use ($client_id, $term_id, $academic_struct_id) {
                                $query->from('courses as c')
                                    ->select([
                                        'c.id',
                                        'c.mst_courses_id',
                                        'cs.section_id',
                                        'cs.group_id',
                                        DB::raw('COUNT(DISTINCT(cs.course_student_id)) as num_student'),
                                        'cs.term_id',
                                        'cs.university_program_id',
                                        DB::raw('SUM(cscs.performance_percentage) as asperformance_percentage')
                                    ])
                                    ->join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', '=', 'c.mst_courses_id')
                                    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
                                    ->join('adm_tran_course_student as cs', 'cs.course_id', '=', 'c.id')
                                    ->join('adm_trn_academic_structure_user_role as asur', function ($join) use ($academic_struct_id) {
                                        $join->on('asur.user_id', '=', 'cs.user_id')
                                            ->whereIn('asur.academic_struct_id', [$academic_struct_id]);
                                    })
                                    ->join('roles as r', function ($join) {
                                        $join->on('r.id', '=', 'asur.role_id')
                                            ->where('r.student_specific', 'y');
                                    })
                                    ->leftJoin('adm_tran_course_student_performance as cscs', function ($join) {
                                        $join->on('cscs.course_id', '=', 'cs.course_id')
                                            ->on('cscs.student_id', '=', 'cs.user_id')
                                            ->whereRaw('IF(cscs.section_id, cscs.section_id = cs.section_id, 1 = 1)');
                                    })
                                    ->where('c.client_id', $client_id)
                                    ->where('c.term_id', $term_id)
                                    ->groupBy('c.id');
                            }, 't2', function ($join) {
                                $join->on('t2.id', '=', 't1.id')
                                    ->whereRaw('IF(t1.section_id, t1.section_id = t2.section_id, 1 = 1)');
                            })
                            ->groupBy('t1.id')
                            ->get();

                        
                        // ========================================
                        // 6. GET QUIZ ASSIGNED COUNT
                        // ========================================
                        $quizCount = DB::table('adm_tran_course_structure as cs')
                            ->join('adm_tran_course_structure_content_session as cscs', 'cs.course_structure_id', '=', 'cscs.course_structure_id')
                            ->join('adm_tran_course_content as cc', 'cscs.course_content_id', '=', 'cc.course_content_id')
                            ->join('courses as c', 'c.id', '=', 'cs.course_id')
                            ->where('cs.course_id', $course->courses_id)
                            ->when($term_id, function($query) use ($term_id) {
                                return $query->where('c.term_id', $term_id);
                            })
                            ->where('cc.media_type_id', 6)
                            ->where('cs.is_active', 'y')
                            ->where('cs.is_deleted', 'n')
                            ->where('cscs.is_active', 'y')
                            ->where('cc.is_active', 'y')
                            ->count();

                        
                        // Return combined data - course_code will now be included
                        return array_merge($course->toArray(), [
                            'student_count' => $studentCount,
                            'classes_taken' => $classesData->total_classes_conducted ?? 0,
                            'attendance_percentage' => $attendanceData->average_attendance_percentage ?? 0,
                            'course_completion_percentage' => $coursePerformance->first()->course_performance ?? 0,
                            'quiz_assigned' => $quizCount,
                        ]);
                    });

                    // Get structure name for better readability
                    $structureName = DB::table('adm_tran_academic_struct')
                                    ->where('academic_struct_id', $structId)
                                    ->value('name');
                    
                    $courseDataCheck[] = [
                        'academic_struct_id' => $structId,
                        'structure_name' => $structureName,
                        'course_count' => $coursesData->count(),
                        'has_courses' => $coursesData->count() > 0,
                        'hierarchy_level' => $key,
                        'courses' => $coursesWithStats
                    ];
                    
                    // Log each check with course details including course_code
                    \Log::info("Structure ID {$structId} ({$structureName}) has {$coursesData->count()} courses");
                }
            }
            
            return response()->json([
                'status' => 'success',
                'message' => 'Structure course data check completed',
                'data' => [
                    'academic_struct_id' => $academic_struct_id,
                    'term_id' => $term_id,
                    'structure_ids' => $structureIds,
                    'course_data_check' => $courseDataCheck,
                    'request_data' => $request->all(),
                    'timestamp' => now()->toDateTimeString()
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in course_by_structure: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while retrieving structure data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function attendence_by_course_structure(Request $request, $academic_struct_id = null, $term_id = null)
    {
        try {
            
            if (!$term_id) {
                $activeTerm = Terms::getActiveTerms();
                $term_id = $activeTerm ? $activeTerm->term_id : null;
            }
            // Get limit from request, default to 7 (last 7 marked attendance records)
            $limit = $request->query('limit', 7);

            $structureIds = CommonModel::parentChildAccountStructure($academic_struct_id);
            $attendanceDataCheck = [];

            if (!empty($structureIds)) {
                foreach ($structureIds as $key => $structId) {
                    // Courses for attendance stats - FIXED: Filter by term_id from courses table
                    $coursesData = MstCourse::select(
                        'adm_mst_courses.mst_courses_id as mst_course_id',
                        'courses.id as courses_id',
                        'courses.title as course_title'
                    )
                    ->join('courses', 'adm_mst_courses.mst_courses_id', '=', 'courses.mst_courses_id')
                    ->where('adm_mst_courses.academic_struct_id', $structId)
                    ->where('adm_mst_courses.is_active', 'y')
                    ->where('courses.term_id', $term_id)    
                    ->get();

                    $courseAttendanceData = [];

                    // Terms for this structure (keeping same query as requested)
                    $terms = Terms::where('academic_struct_id', $structId)
                        ->where('is_active', 'y')
                        ->orderBy('start_date', 'asc')
                        ->get(['term_id', 'term_name', 'start_date', 'end_date', 'term_type']);

                    foreach ($coursesData as $course) {
                        // FIXED: Get last N DATES with marked attendance (same as your SQL query)
                        $distinctDates = DB::table('adm_tran_routine as r')
                            ->join('adm_tran_routine_header as rh', 'r.routine_header_id', '=', 'rh.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs', 'rh.routine_header_id', '=', 'rhs.routine_header_id')
                            ->join('adm_mst_section as s', 'rhs.section_id', '=', 's.section_id')
                            ->join('adm_trn_student_attendence as sa', 'r.routine_id', '=', 'sa.routine_id')
                            ->where('s.academic_struct_id', $academic_struct_id)
                            ->where('rh.course_id', $course->courses_id)
                            ->where('r.is_active', 'y')
                            ->where('rh.is_active', 'y')
                            ->where('sa.is_active', 'y')
                            ->whereDate('r.date', '<=', now())
                            ->select(DB::raw('DATE(r.date) as routine_date'))
                            ->groupBy(DB::raw('DATE(r.date)'))
                            ->orderBy(DB::raw('DATE(r.date)'), 'desc')
                            ->limit($limit)
                            ->get()
                            ->pluck('routine_date');

                        // FIXED: Get routine counts per date (matching your SQL query)
                        $routinesByDate = DB::table('adm_tran_routine as r')
                            ->join('adm_tran_routine_header as rh', 'r.routine_header_id', '=', 'rh.routine_header_id')
                            ->join('adm_tran_routine_header_section as rhs', 'rh.routine_header_id', '=', 'rhs.routine_header_id')
                            ->join('adm_mst_section as s', 'rhs.section_id', '=', 's.section_id')
                            ->join('adm_trn_student_attendence as sa', 'r.routine_id', '=', 'sa.routine_id')
                            ->where('s.academic_struct_id', $academic_struct_id)
                            ->where('rh.course_id', $course->courses_id)
                            ->where('r.is_active', 'y')
                            ->where('rh.is_active', 'y')
                            ->where('sa.is_active', 'y')
                            ->whereIn(DB::raw('DATE(r.date)'), $distinctDates)
                            ->select(
                                DB::raw('DATE(r.date) as routine_date'),
                                DB::raw('COUNT(DISTINCT r.routine_id) as total_routines')
                            )
                            ->groupBy(DB::raw('DATE(r.date)'))
                            ->orderBy('routine_date', 'desc')
                            ->get()
                            ->keyBy('routine_date');

                        // FIXED: Get ALL routines for those dates with their IDs
                        $routines = collect();
                        if ($distinctDates->count() > 0) {
                            $routines = DB::table('adm_tran_routine as r')
                                ->join('adm_tran_routine_header as rh', 'r.routine_header_id', '=', 'rh.routine_header_id')
                                ->join('adm_tran_routine_header_section as rhs', 'rh.routine_header_id', '=', 'rhs.routine_header_id')
                                ->join('adm_mst_section as s', 'rhs.section_id', '=', 's.section_id')
                                ->join('adm_trn_student_attendence as sa', 'r.routine_id', '=', 'sa.routine_id')
                                ->where('s.academic_struct_id', $academic_struct_id)
                                ->where('rh.course_id', $course->courses_id)
                                ->where('r.is_active', 'y')
                                ->where('rh.is_active', 'y')
                                ->where('sa.is_active', 'y')
                                ->whereIn(DB::raw('DATE(r.date)'), $distinctDates)
                                ->select('r.routine_id', 'r.date as routine_date')
                                ->groupBy('r.routine_id', 'r.date')
                                ->orderBy('r.date', 'desc')
                                ->get();
                        }

                        $courseAttendanceStats = [
                            'course_id' => $course->courses_id,
                            'mst_course_id' => $course->mst_course_id,
                            'course_title' => $course->course_title,
                            'total_classes' => 0,
                            'total_attendance_records' => 0,
                            'present_count' => 0,
                            'absent_count' => 0,
                            'attendance_percentage' => 0,
                            'students_enrolled' => 0,
                            'average_attendance_per_class' => 0,
                            'daily_attendance' => []
                        ];

                        if ($routines->count() > 0) {
                            $routineIds = $routines->pluck('routine_id')->toArray();
                            
                            // FIXED: Use the actual routine counts from the query
                            $totalClasses = $routinesByDate->sum('total_routines');
                            $courseAttendanceStats['total_classes'] = $totalClasses;

                            $students = DB::table('users')
                                ->where('academic_struct_id', $structId)
                                ->where('user_type', 's')
                                ->count();
                            $courseAttendanceStats['students_enrolled'] = $students;

                            $attendanceRecords = DB::table('adm_trn_student_attendence')
                                ->whereIn('routine_id', $routineIds)
                                ->where('is_active', 'y')
                                ->get();

                            $totalRecords = $attendanceRecords->count();
                            $presentCount = $attendanceRecords->where('attendence_type', '1')->count();
                            $absentCount = $attendanceRecords->where('attendence_type', '0')->count();

                            $courseAttendanceStats['total_attendance_records'] = $totalRecords;
                            $courseAttendanceStats['present_count'] = $presentCount;
                            $courseAttendanceStats['absent_count'] = $absentCount;

                            if ($totalRecords > 0) {
                                $courseAttendanceStats['attendance_percentage'] = round(($presentCount / $totalRecords) * 100, 2);
                            }

                            if ($totalClasses > 0) {
                                $courseAttendanceStats['average_attendance_per_class'] = round($totalRecords / $totalClasses, 2);
                            }

                            // FIXED: Get detailed attendance per date with correct routine counts
                            $dailyAttendance = DB::table('adm_trn_student_attendence as sa')
                                ->join('adm_tran_routine as r', 'sa.routine_id', '=', 'r.routine_id')
                                ->join('adm_tran_routine_header as rh', 'r.routine_header_id', '=', 'rh.routine_header_id')
                                ->whereIn('sa.routine_id', $routineIds)
                                ->where('sa.is_active', 'y')
                                ->select(
                                    DB::raw('DATE(r.date) as date'),
                                    DB::raw('COUNT(DISTINCT r.routine_id) as total_routines'),
                                    DB::raw('COUNT(*) as total_records'),
                                    DB::raw('SUM(CASE WHEN sa.attendence_type = "1" THEN 1 ELSE 0 END) as present'),
                                    DB::raw('SUM(CASE WHEN sa.attendence_type = "0" THEN 1 ELSE 0 END) as absent'),
                                    DB::raw('ROUND((SUM(CASE WHEN sa.attendence_type = "1" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage')
                                )
                                ->groupBy(DB::raw('DATE(r.date)'))
                                ->orderBy(DB::raw('DATE(r.date)'), 'desc')
                                ->get();

                            $courseAttendanceStats['daily_attendance'] = $dailyAttendance->map(function($item) {
                                return [
                                    'date' => $item->date,
                                    'day' => date('D', strtotime($item->date)),
                                    'total_routines' => $item->total_routines,
                                    'total_records' => $item->total_records,
                                    'present' => $item->present,
                                    'absent' => $item->absent,
                                    'percentage' => $item->percentage
                                ];
                            })->toArray();
                        }

                        $courseAttendanceData[] = $courseAttendanceStats;
                    }

                    // Prepare term-level hierarchy data (keeping same as requested)
                    $termsWithProgramsCourses = [];
                    foreach ($terms as $term) {
                        // Term category (from getProgramListByTerm)
                        $termCatagory = Course::join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                            ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
                            ->join('adm_mst_program as p','p.program_id','upcs.program_id')
                            ->where('courses.term_id', $term->term_id)
                            ->where('p.is_active','y')
                            ->pluck('p.name','p.program_id')->all();

                        // University programs for term (from getUniversityProgramByTerm)
                        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
                        $universityPrograms = UniversityProgramModel::join('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
                            ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id')
                            ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id')        
                            ->where('adm_mst_university_program.client_id', Auth::User()->client_id)
                            ->where('c.term_id', $term->term_id);

                        if(!empty($parentChildAccount)) {
                            $universityPrograms = $universityPrograms->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
                        }

                        $universityPrograms = $universityPrograms->groupBy('adm_mst_university_program.university_program_id')
                            ->pluck('adm_mst_university_program.name','adm_mst_university_program.university_program_id')->all();

                        // Courses for each program (getCourseByProgramTermUser logic)
                        $coursesByProgram = [];
                        foreach($universityPrograms as $programId => $programName) {
                            $courses = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
                                ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                                ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')
                                ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                                ->leftJoin('users as u','cs.user_id','u.id')
                                ->where('courses.term_id', $term->term_id)
                                ->where('upcs.program_id', $programId)
                                ->where('courses.client_id', Auth::User()->client_id)
                                ->where('courses.is_active', 'y');

                            if (!empty($parentChildAccount)) {
                                $courses = $courses->whereIn('up.academic_struct_id',$parentChildAccount);
                            }

                            if(Auth::User()->user_type == 't'){
                                $courses = $courses->where('cs.user_id', Auth::User()->id);
                            }

                            $coursesByProgram[$programId] = $courses->pluck('courses.title','courses.id')->all();
                        }

                        $termsWithProgramsCourses[] = [
                            'term_id' => $term->term_id,
                            'term_name' => $term->term_name,
                            'start_date' => $term->start_date,
                            'end_date' => $term->end_date,
                            'term_catagory' => $termCatagory,
                            'university_programs' => $universityPrograms,
                            'courses' => $coursesByProgram,
                            'base_academic_structure_id' => $academic_struct_id
                        ];
                    }

                    $totalPresent = array_sum(array_column($courseAttendanceData, 'present_count'));
                    $totalRecords = array_sum(array_column($courseAttendanceData, 'total_attendance_records'));
                    $overallPercentage = $totalRecords > 0 ? round(($totalPresent / $totalRecords) * 100, 2) : 0;

                    $structureName = DB::table('adm_tran_academic_struct')->where('academic_struct_id', $structId)->value('name');

                    $attendanceDataCheck[] = [
                        'academic_struct_id' => $structId,
                        'structure_name' => $structureName,
                        'hierarchy_level' => $key,
                        'total_courses' => count($courseAttendanceData),
                        'overall_attendance_percentage' => $overallPercentage,
                        'total_present' => $totalPresent,
                        'total_records' => $totalRecords,
                        'courses_attendance' => $courseAttendanceData,
                        'terms' => $termsWithProgramsCourses
                    ];
                }
            }

            // FIXED: Chart preparation - use routine counts instead of attendance record counts
            $chartDataMap = [];

            foreach ($attendanceDataCheck as $structData) {
                foreach ($structData['courses_attendance'] as $courseData) {
                    foreach ($courseData['daily_attendance'] as $dailyData) {
                        $date = $dailyData['date'];
                        
                        if (!isset($chartDataMap[$date])) {
                            $chartDataMap[$date] = [
                                'date' => $date,
                                'day' => $dailyData['day'],
                                'total_routines' => 0,
                                'total_present' => 0,
                                'total_absent' => 0,
                                'total_records' => 0
                            ];
                        }
                        
                        // Accumulate direct counts
                        $chartDataMap[$date]['total_routines'] += $dailyData['total_routines'];
                        $chartDataMap[$date]['total_present'] += $dailyData['present'];
                        $chartDataMap[$date]['total_absent'] += $dailyData['absent'];
                        $chartDataMap[$date]['total_records'] += $dailyData['total_records'];
                    }
                }
            }

            // Convert to array with direct counts
            $chartData = [];
            foreach ($chartDataMap as $date => $data) {
                $chartData[] = [
                    'date' => $date,
                    'day' => strtoupper($data['day']),
                    'total_routines' => $data['total_routines'],
                    'total_present' => $data['total_present'],
                    'total_absent' => $data['total_absent'],
                    'total_records' => $data['total_records'],
                    'percentage' => $data['total_records'] > 0 ? 
                        round(($data['total_present'] / $data['total_records']) * 100, 2) : 0
                ];
            }

            // Sort by date descending (most recent first) and limit to requested number
            usort($chartData, function($a, $b) {
                return strtotime($b['date']) - strtotime($a['date']);
            });
            
            $chartData = array_slice($chartData, 0, $limit);
            
            // Reverse to show chronological order in chart
            $chartData = array_reverse($chartData);

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance data retrieved successfully',
                'data' => [
                    'academic_structure_id' => $academic_struct_id,
                    'term_id' => $term_id, // ADDED: Include term_id in response
                    'structure_ids' => $structureIds,
                    'attendance_data' => $attendanceDataCheck,
                    'chart_data' => $chartData,
                    'summary' => [
                        'total_structures' => count($attendanceDataCheck),
                        'total_classes_shown' => count($chartData),
                        'overall_attendance_percentage' => count($attendanceDataCheck) > 0 ?
                            round(array_sum(array_column($attendanceDataCheck, 'overall_attendance_percentage')) / count($attendanceDataCheck), 2) : 0
                    ],
                    'request_data' => $request->all(),
                    'timestamp' => now()->toDateTimeString()
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in attendence_by_course_structure: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while retrieving attendance data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function teacher_activity_by_structure(Request $request, $academic_struct_id = null)
    {
        try {
            // Default to today if no date provided
            $date = $request->get('date') ?? date("Y-m-d");

            $teacherActivity = User::from('users as u')
                ->join('adm_tran_routine_header as rh', 'rh.user_id', 'u.id')
                ->join('adm_tran_routine as r', 'r.routine_header_id', 'rh.routine_header_id')
                ->where('u.user_type', 't')
                ->when($academic_struct_id, function($q) use ($academic_struct_id) {
                    return $q->where('u.academic_struct_id', $academic_struct_id);
                })
                ->when($date, function($q) use ($date) {
                    return $q->whereDate('r.date', $date);
                })
                ->select(
                    'u.id',
                    'u.academic_struct_id', 
                    'u.full_name as teacher_name', // Use alias to avoid conflicts
                    'u.fname',  // Add individual name parts as backup
                    'u.mname', 
                    'u.lname',
                    'u.user_img',
                    DB::raw('COUNT(r.routine_id) AS total_class')
                )
                ->groupBy('u.id', 'u.academic_struct_id', 'u.full_name', 'u.fname', 'u.mname', 'u.lname', 'u.user_img')
                ->get();

            // Process the data to ensure full_name is properly formatted
            $processedData = $teacherActivity->map(function($teacher) {
                // If full_name is empty or just whitespace, construct it from parts
                $fullName = trim($teacher->teacher_name ?? '');
                
                if (empty($fullName)) {
                    $nameParts = array_filter([
                        trim($teacher->fname ?? ''),
                        trim($teacher->mname ?? ''),
                        trim($teacher->lname ?? '')
                    ]);
                    $fullName = implode(' ', $nameParts);
                }
                
                // If still empty, use a default
                if (empty($fullName)) {
                    $fullName = 'Teacher ' . $teacher->id;
                }

                return [
                    'id' => $teacher->id,
                    'academic_struct_id' => $teacher->academic_struct_id,
                    'full_name' => $fullName,
                    'user_img' => $teacher->user_img,
                    'total_class' => $teacher->total_class
                ];
            });

            return response()->json([
                'status' => 'success',
                'date'   => $date,
                'data'   => $processedData
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function cityDetailsView(Request $request)
    {
        if($request->ajax()){
           try {
                    sleep(1);
                    $city_id = $request->city_id;
                    $city_data = User::getAllInstituteByCity($city_id);
                    return DataTables::of(collect($city_data))
                        ->addIndexColumn()
                        ->make(true);

                } catch (\Exception $e) {
                    return response()->json(['error' => $e->getMessage()], 500);
                } 
        }
    }

    public function cityTableTitleData(Request $request)
    {
            $city_id = $request->city_id;
            $city_details = User::getCityWithInstituteCount($city_id);
            $formHtml = $city_details->city_name . ' (' . $city_details->institute_count. ')';
            //return \Response::json(['data'=>$formHtml]);
            echo $formHtml;
    }

    public function stateReportExport(Request $request)
    {
        $file_name="state_report_".time().".csv";
        ob_end_clean();
        ob_start();
        return Excel::download(new StateDashboardReportExport($request), $file_name);
    }

    public function student_list(Request $request)
    {
      $results =  ProgramStudentModel::from('adm_tran_program_student as ps')
                    ->join('users as u', function ($join) {
                        $join->on('ps.user_id', '=', 'u.id')
                          ->where('u.is_deleted', '=', 'n')
                        //   ->where('u.verified', '=', 1)
                          ->where('u.status', '=', 1);
                    })
                    ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
                    ->join('adm_mst_section as sch', 'sch.section_id', '=', 'ps.section_id')
                    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
                    ->join('adm_mst_university_program_course_semester as upcs', function($join) {
                      $join->on('upcs.program_id', '=', 'ps.program_id');
                    })
                    ->join('adm_mst_university_program_course as upc', function($join) {
                      $join->on('upc.university_program_course_id', '=', 'upcs.university_program_course_id')
                        ->on('upc.university_program_id', '=', 'ps.university_program_id');
                    })
                    ->join('adm_mst_courses as mc','mc.mst_courses_id','upc.mst_courses_id')
                    ->join('courses as c','c.mst_courses_id','upc.mst_courses_id')
                    ->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
                    // ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'ps.section_id_2')
                    // ->leftJoin('adm_mst_section as str', 'str.section_id', '=', 'ps.section_id_3')
                    ->leftJoin('adm_tran_course_student as cs', function ($join) {
                        $join->on('cs.course_id', '=', 'c.id')
                             ->on('cs.user_id', '=', 'ps.user_id')
                             ->on('cs.university_program_id','ps.university_program_id')
                             ->on('cs.term_id','ps.term_id')
                          ->where('u.status', '=', '1');
                    })
                    ->leftJoin('adm_mst_section as csec', 'csec.section_id', '=', 'cs.section_id')
                    ->where('ps.is_active','y')
                    ->orderBy('ps.user_id','asc');

        // $results = DB::table('users as u')
        // ->join('adm_tran_program_student as ps', function ($join) {
        //     $join->on('ps.user_id', '=', 'u.id')
        //         ->where('ps.is_active', '=', 'y');
        // })
        // ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
        // ->join('adm_mst_section as sch', 'sch.section_id', '=', 'ps.section_id')
        // ->leftjoin('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
        // ->leftjoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
        // ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'ps.section_id_2')
        // ->leftJoin('adm_mst_section as str', 'str.section_id', '=', 'ps.section_id_3')

        // ->leftJoin('adm_mst_university_program_course_semester as upcs', function($join) {
        //     $join->on('upcs.program_id', '=', 'ps.program_id');
        // })
        // ->leftJoin('adm_mst_university_program_course as upc', function($join) {
        //     $join->on('upc.university_program_course_id', '=', 'upcs.university_program_course_id')
        //         ->on('upc.university_program_id', '=', 'ps.university_program_id');
        // })
        // ->leftJoin('adm_mst_courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')

        // ->where('u.status', '=', 1)
        // ->where('u.verified', '=', 1);

        if($request->identification_number)
        {
        $results = $results->where('u.identification_number',$request->identification_number);
        }
        if($request->full_name)
        {
        $searchTerm = preg_replace('/\s+/', ' ', trim($request->full_name));
        $results = $results->whereRaw('REPLACE(REPLACE(u.full_name, "  ", " "), "  ", " ") LIKE ?', ['%' . $searchTerm . '%']);
        }
        if($request->email)
        {
        $results = $results->where('u.email', $request->email);
        }
        if($request->term_id)
        {
        $results = $results->where('t.term_id', $request->term_id);
        }
        if($request->university_program_id)
        {
        $results = $results->where('up.university_program_id', $request->university_program_id);
        }
        if($request->program_id)
        {
        $results = $results->where('p.program_id', $request->program_id);
        }
        if($request->school_type)
        {
        $results = $results->where('sch.section_id', $request->school_type);
        }
        if($request->section)
        {
        $results = $results->where('sec.section_id', $request->section);
        }
        if($request->stream)
        {
        $results = $results->where('str.section_id', $request->stream);
        }

        $results = $results
        ->select(
            'u.id',
            'u.identification_number',
            'u.full_name',
            'u.email',
            'u.dob',
            'sch.name as school_type',
            //'sec.name as section',
            //'str.name as stream',
            DB::raw("CONCAT(up.name, ' (', up.code, ')') AS class"),
            't.term_name', 
            'p.name as sem_name',
            'c.id as course_id',
            DB::raw("CONCAT(mc.course_name, ' (', mc.course_code, ')') AS course_name"),
            'csec.name as section_name'
        )->get();

        $studentData = [];
        foreach ($results as $row) {
            $studentData[$row->id]['info'] = $row;
            $studentData[$row->id]['courses'][$row->course_name] = $row->section_name ?? '-';
        }

        // $studentData = $results->groupBy('id')->map(function ($row) {
        // $student = $row->first();
        // $student->courses = $row->pluck('course_name')->filter()->unique()->values();
        // return $student;
        // });

        $allCourses = $results->pluck('course_name')->filter()->unique()->values();

        $this->data['courses'] = $allCourses; 
        //dd($allCourses);

        $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

        $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
        if(!empty($parentChildAccount))
        {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
        }
        $section_list = $section_list->get();
        $this->data['sections'] = $section_list;
        $this->data['student_list'] = $studentData;

        // dd($this->data['student_list']);
        $this->data['search_request'] = $request;

        $term_id = $request->term_id;
        $university_program_id = $request->university_program_id;
        $program_id = $request->program_id;

        $this->data['term_id'] = $term_id;  
        $this->data['university_program_id'] = $university_program_id;
        $this->data['program_id'] = $program_id;

        $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
        $this->data['university_program'] = UniversityProgramModel::getClientProgram();
        $this->data['programs'] = ProgramModel::getClientProgram();

        $this->data['report_list'] = ($term_id && $university_program_id && $program_id) ? true : false;

        return view(view_admin.'.student_report.student_list_view',$this->data);
    }

    public function curriculum_program(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', $client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', $client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

        $this->data['term_id'] = $request->input('term_id');
        $this->data['department_id'] = $request->input('department_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        if(permissionCheck(['curriculum_program_export','All Permission'])){
            $this->data['route_export'] = route('reports.curriculum_program.export');
            } else{
            $this->data['route_export'] = null;
        }

        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');

        if ($request->ajax()) {
            if (!empty($term_id) && !empty($department_id)) {
                $custom_condition = '';
                if (!empty($parentChildAccount)) {
                    $parentChildAccount = implode(',', $parentChildAccount);
                    $custom_condition .= ' AND up.academic_struct_id IN (' . $parentChildAccount . ')';
                }
                if ($request->input('university_program_id')) {
                    $custom_condition .= ' AND up.university_program_id = ' . $request->input('university_program_id');
                }

                $data = DB::Select("
                    SELECT
                        COUNT(DISTINCT upcs.program_id) AS number_semester,
                        COUNT(DISTINCT upc.mst_courses_id) AS number_course,
                        CONCAT(up.name, ' (', up.code, ')') AS university_program,
                        up.university_program_id,
                        aw.name as level_of_study
                    FROM
                        `courses` AS c
                    JOIN adm_mst_university_program_course AS upc
                    ON
                        upc.mst_courses_id = c.mst_courses_id
                    JOIN adm_mst_university_program AS up
                    ON
                        up.university_program_id = upc.university_program_id
                    JOIN adm_mst_award as aw on aw.award_id =up.award_id    
                    JOIN adm_mst_university_program_course_semester AS upcs
                    ON
                        upcs.university_program_course_id = upc.university_program_course_id
                    JOIN adm_mst_program AS p
                    ON
                        p.program_id = up.duration
                    WHERE c.client_id = $client_id AND c.term_id = $term_id AND up.academic_struct_id = $department_id  " . $custom_condition ."
                    GROUP BY
                        up.university_program_id;    
                ");

                
                return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function($row){
                    $name = $row->university_program;
                    return $name;
                  })

                ->addColumn('level_of_study', function($row){
                    return $row->level_of_study;
                  })
                ->addColumn('semester_count', function ($row)  {
                    return $row->number_semester;
                })
                ->addColumn('no_of_courses', function ($row)  {
                    return $row->number_course;
                })
                // ->addColumn('completion', function ($row)  {
                //     return '76%';
                // })
                                    
                ->addColumn('actions', function ($row) use ($term_id, $department_id) {
                    $btn = '<a href="' . route('reports.curriculum_semester', [
                                'term_id' => $term_id,
                                'department_id' => $department_id,
                                'university_program_id' => $row->university_program_id
                            ]) . '" 
                                class="btn btn-sm btn-icon btn-label-primary">
                                <i class="text-primary ti ti-arrow-right"></i>
                            </a>';
                    return $btn;
                })                        
                ->rawColumns(['name', 'level_of_study', 'semester_count', 'no_of_courses', 'actions'])
                ->make(true);
            } 
        }

        $this->data['title'] = 'Program';
        $this->data['terms'] = Terms::getClientTerms();
        $this->data['departments'] = AcademicStructModel::where([
            //'academic_type_id' => 2,
            'client_id' => $client_id,
            'is_active' => 'y'
        ])->get();

        return view(view_admin . '.reports.curriculum_program', $this->data);
    }

    public function curriculumProgramReportExport(Request $request)
    {
        $request->merge([
            'columns' => ['program', 'level_of_study', 'semester_count', 'no_of_courses']
        ]);   
        ob_end_clean();
        ob_start();
        $file_name="curriculum_program_report_".time().".xls";
        return Excel::download(new CurriculumProgramReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
    }

    public function curriculum_semester(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

        $this->data['term_id'] = $request->input('term_id');
        $this->data['department_id'] = $request->input('department_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['program_id'] = $request->input('program_id');
        if(permissionCheck(['curriculum_semester_export','All Permission'])){
            $this->data['route_export'] = route('reports.curriculum_semester.export');
            } else{
            $this->data['route_export'] = null;
        }
                       
        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');
        $university_program_id = $request->input('university_program_id');
        $program_id = $request->input('program_id');
        
        if($request->ajax()) {   
            if (!empty($term_id) && !empty($department_id) && !empty($university_program_id)) {
                $custom_condition = '';
                if (!empty($parentChildAccount)) {
                    $parentChildAccount = implode(',', $parentChildAccount);
                    $custom_condition .= ' AND up.academic_struct_id IN (' . $parentChildAccount . ')';
                }
                if ($request->input('program_id')) {
                    $custom_condition .= ' AND up.university_program_id = ' . $request->input('university_program_id');
                }             
                $data = DB::Select("
                    SELECT
                        c.id,
                        p.name as semester_name,
                        c.title,
                        c.course_code,
                        up.name as university_program,
                        COUNT(DISTINCT cu.`section_id`,if(cu.`university_program_id`,cu.`university_program_id`,1)) as num_section
                        ,COUNT(DISTINCT cs.user_id) as num_user
                    FROM
                        `courses` AS c
                    JOIN adm_mst_university_program_course AS upc
                    ON
                        upc.mst_courses_id = c.mst_courses_id
                    JOIN adm_mst_university_program_course_semester AS upcs
                    ON
                        upcs.university_program_course_id = upc.university_program_course_id
                    JOIN adm_mst_program as p ON p.program_id=upcs.program_id    
                    JOIN adm_mst_university_program AS up
                    ON
                        up.university_program_id = upc.university_program_id
                    LEFT JOIN adm_trn_course_user as cu on cu.course_id = c.id    
                    left JOIN adm_tran_program_student as ps on ps.university_program_id= up.university_program_id
                    AND ps.term_id = c.term_id and upcs.program_id=ps.program_id and ps.is_active='y' AND ps.is_delete='n'
                    left JOIN adm_tran_course_student as cs on cs.course_id=c.id and cs.user_id = ps.user_id 
                    left JOIN users as u on u.id=cs.user_id and u.status=1 and u.is_deleted='n'
                    WHERE c.client_id = $client_id AND c.term_id = $term_id AND up.academic_struct_id = $department_id AND up.university_program_id = $university_program_id  " . $custom_condition ."
                    GROUP BY
                        up.university_program_id,upcs.program_id,c.id;
                ");
                     
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function($row){
                    $name = $row->semester_name;
                    return $name;
                  })

                ->addColumn('course', function($row){
                    return '<div class="d-flex justify-content-start align-items-center">
                    <div class="d-flex flex-column">
                      <span>'.$row->title.'</span>
                      <small class="emp_post text-truncate text-muted">'.$row->course_code.'</small>
                    </div>
                  </div>';                  })
                ->addColumn('section_count', function ($row)  {
                    return $row->num_section;
                })
                ->addColumn('no_of_students', function ($row)  {
                    return $row->num_user;
                })
                                    
                ->addColumn('actions', function ($row) {
                    $btn = '<a href="' . route('reports.curriculum_course') . '" 
                                        class="btn btn-sm btn-icon btn-label-primary">
                                        <i class="text-primary ti ti-arrow-right"></i>
                                    </a>';
                    return $btn;
                })                        
                
                ->rawColumns(['name', 'course', 'section_count', 'no_of_students', 'actions'])
                ->make(true);
            }
        }
            

        $this->data['title'] = 'Semester';
        $this->data['terms'] = Terms::getClientTerms();
        $this->data['departments'] = AcademicStructModel::where([
            // 'academic_type_id' => 2,
            'client_id' => Auth::user()->client_id, 
            'is_active' => 'y'])
            ->get();

        return view(view_admin . '.reports.curriculum_semester', $this->data);     
    }

    public function curriculumSemesterReportExport(Request $request)
    {
        $request->merge([
            'columns' => ['semester', 'course', 'section_count', 'no_of_students']
        ]);   
        ob_end_clean();
        ob_start();
        $file_name="curriculum_semester_report_".time().".xls";
        return Excel::download(new CurriculumSemesterReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
    }

    public function curriculum_course(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->orderBy('ordering_key', 'DESC')
            ->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;

        $this->data['term_id'] = $request->input('term_id');
        $this->data['department_id'] = $request->input('department_id');
        $this->data['university_program_id'] = $request->input('university_program_id');
        $this->data['program_id'] = $request->input('program_id');
        $this->data['course_id'] = $request->input('course_id');
        if(permissionCheck(['semester_attendance_export','All Permission'])){
            $this->data['route_export'] = route('reports.semester_attendance.export');
            } else{
            $this->data['route_export'] = null;
        }
                       
        $term_id = $request->input('term_id');
        $department_id = $request->input('department_id');
        $university_program_id = $request->input('university_program_id');
        $program_id = $request->input('program_id');
        $course_id = $request->input('course_id');
        
        if($request->ajax()) {                
            $data = ProgramModel::where('client_id', $client_id);
                     
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('section', function($row){
                    return 'Section A';
                })
                ->addColumn('student_count', function ($row)  {
                    return '45';
                })
                ->addColumn('classes', function ($row)  {
                    return '45';
                })
                ->addColumn('faculty', function ($row)  {
                    return 'Ravi';
                })
                ->addColumn('attendance', function ($row)  {
                    return '76';
                })
                ->addColumn('completion', function ($row)  {
                    return '76';
                })                  
                ->addColumn('actions', function ($row) {
                    $btn = '<a href="' . route('reports.curriculum_course_details') . '" 
                                class="btn btn-sm btn-icon btn-label-primary">
                                <i class="text-primary ti ti-arrow-right"></i>
                            </a>';
                    return $btn;
                })                        
                
                ->rawColumns(['section', 'student_count', 'classes', 'faculty', 'attendance', 'completion','actions'])
                ->make(true);
        }
            

        $this->data['title'] = 'Course';
        $this->data['terms'] = Terms::getClientTerms();
        $this->data['departments'] = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get();

        return view(view_admin . '.reports.curriculum_course', $this->data);     
    }

    public function curriculum_course_details(Request $request)
    {
        $this->data['title'] = "Course Detail Report";
        $this->data['term_id'] = isset($request->term_id) ? $request->term_id : NULL;
        $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
        $this->data['course_id'] = isset($request->course_id) ? $request->course_id : NULL;
        $this->data['section_id'] = isset($request->section_id) ? $request->section_id : NULL;
        $this->data['dt_ajax_url_attendance'] = route('reports.courseDetailsAttendanceAjax');
        $this->data['dt_ajax_url_gradebook'] = route('reports.courseDetailsGradebookAjax');
        $this->data['program_list'] = ProgramModel::getClientProgram();
        $this->data['course_list'] = Course::getClientCourse();
        $this->data['term_list'] = Terms::getClientTerms();
        // if(permissionCheck(['todays_classes_export','All Permission'])){
        //     $this->data['route_export'] = route('reports.todays_classes.export');
        // } else{
        //     $this->data['route_export'] = null;
        // }
    
        $type = $request->query('type');

        if ($type === 'gradebook') {
            $this->data['is_new'] = 'gradebook';
        } else {
            $this->data['is_new'] = 'attendance';
        }
      
      return view(view_admin.'.reports.curriculum_course_details', $this->data);
    }

    public function courseDetailsAttendanceAjax(Request $request)
    {
        $costom_condition = '';
    
        if($request->ajax()) {
            if($request->input('program_id'))
            {
                $costom_condition .= ' AND c.program_id='.$request->input('program_id');
            }
    
            if($request->input('course_id'))
            {
                $costom_condition .= ' AND c.id='.$request->input('course_id');
            }
    
            if($request->input('term_id'))
            {
                $costom_condition .= ' AND c.term_id = '.$request->input('term_id');
            }

            if ($request->input('date')) {
                $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
                $costom_condition .= " AND r.date = '" . $date . "'";
            } else {
                $costom_condition .= " AND r.date = CURDATE()";
            }
    
            $attendance_list = DB::Select("SELECT 
                c.title as course_name,
                GROUP_CONCAT(DISTINCT s.name , ' ') as section_name,
                GROUP_CONCAT(DISTINCT g.name , ' ') as group_name,
                r.routine_id,
                r.date,
                r.start_time,
                r.end_time,
                r.routine_type,
                r.user_id,
                COUNT(DISTINCT sa.student_attendence_id) AS number_student,
                COUNT(DISTINCT CASE 
                WHEN sa.attendence_type = '1' THEN sa.student_attendence_id 
                END) AS num_present_student,
                u.full_name as teacher_name,
                u.identification_number,
                u.email,
                rh.duration
                    
                FROM
                    `adm_tran_routine` AS r
                JOIN adm_tran_routine_header AS rh
                ON
                    rh.routine_header_id = r.routine_header_id
                JOIN users AS u
                ON
                    u.id = r.user_id
                JOIN courses AS c 
                ON 
                    c.id = r.course_id  
                LEFT JOIN adm_tran_routine_header_section AS rhs
                ON
                    rhs.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_section AS s
                ON
                    s.section_id = rhs.section_id
                LEFT JOIN adm_tran_routine_header_group AS rhg
                ON
                    rhg.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_groups AS g
                ON
                    g.group_id = rhg.group_id
                LEFT JOIN adm_trn_student_attendence AS sa
                ON
                    sa.routine_id = r.routine_id

                WHERE r.routine_type = 'off'
                    ".$costom_condition."
                AND r.client_id = " . Auth::user()->client_id . "
                AND rh.is_deleted = 'n'
                GROUP BY r.routine_id;
                ");
    
            return DataTables::of($attendance_list)
                ->addIndexColumn()
                ->addColumn('full_name', function ($row) {
                    // $shortname = strtoupper(substr($row->full_name, 0, 1));
                    $shortname = 'KS';
                    $image_path = default_user_profile_image($shortname, "rounded-circle");
                    $image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
          
                    return '<div class="d-flex align-items-center gap-2">
                                <div class="avatar-wrapper">
                                    <div class="avatar me-2">' . $image_path . '</div>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="fw-semibold text-decoration-none"><a href="' . route('reports.curriculum_student_progress') . '">Kabir Sahani</a></div>
                                    <small class="text-muted">KHD7S6</small>
                                </div>
                            </div>';
                })
                ->addColumn('class_attended', function($row){
                    return '12';
                })
                ->addColumn('assessment', function($row){
                    return '12';
                })
                ->addColumn('attendance', function($row) {
                    return '76';
                })                
                ->addColumn('teacher', function($row){
                    return $row->teacher_name;
                })
                ->addColumn('course_completion', function($row){
                    return '76';
                })
                ->rawColumns(['full_name','class_attended','assessment','attendance','teacher','course_completion'])
                ->make(true);
        }
    }
    
    public function courseDetailsGradebookAjax(Request $request)
    {
        $costom_condition = '';
    
        if($request->ajax()) {
            if($request->input('program_id'))
            {
                $costom_condition .= ' AND c.program_id='.$request->input('program_id');
            }
    
            if($request->input('course_id'))
            {
                $costom_condition .= ' AND c.id='.$request->input('course_id');
            }
    
            if($request->input('term_id'))
            {
                $costom_condition .= ' AND c.term_id = '.$request->input('term_id');
            }

            if ($request->input('date')) {
                $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');
                $costom_condition .= " AND r.date = '" . $date . "'";
            } else {
                $costom_condition .= " AND r.date = CURDATE()";
            }
    
            $attendance_list = DB::Select("SELECT 
                c.title as course_name,
                GROUP_CONCAT(DISTINCT s.name , ' ') as section_name,
                GROUP_CONCAT(DISTINCT g.name , ' ') as group_name,
                r.routine_id,
                r.date,
                r.start_time,
                r.end_time,
                r.routine_type,
                r.user_id,
                COUNT(DISTINCT sa.student_attendence_id) AS number_student,
                COUNT(DISTINCT CASE 
                WHEN sa.attendence_type = '1' THEN sa.student_attendence_id 
                END) AS num_present_student,
                u.full_name as teacher_name,
                u.identification_number,
                u.email,
                rh.duration
                    
                FROM
                    `adm_tran_routine` AS r
                JOIN adm_tran_routine_header AS rh
                ON
                    rh.routine_header_id = r.routine_header_id
                JOIN users AS u
                ON
                    u.id = r.user_id
                JOIN courses AS c 
                ON 
                    c.id = r.course_id  
                LEFT JOIN adm_tran_routine_header_section AS rhs
                ON
                    rhs.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_section AS s
                ON
                    s.section_id = rhs.section_id
                LEFT JOIN adm_tran_routine_header_group AS rhg
                ON
                    rhg.routine_header_id = rh.routine_header_id
                LEFT JOIN adm_mst_groups AS g
                ON
                    g.group_id = rhg.group_id
                LEFT JOIN adm_trn_student_attendence AS sa
                ON
                    sa.routine_id = r.routine_id

                WHERE r.routine_type = 'off'
                    ".$costom_condition."
                AND r.client_id = " . Auth::user()->client_id . "
                AND rh.is_deleted = 'n'
                GROUP BY r.routine_id;
                ");
    
            return DataTables::of($attendance_list)
                ->addIndexColumn()
                ->addColumn('full_name', function ($row) {
                    // $shortname = strtoupper(substr($row->full_name, 0, 1));
                    $shortname = 'KS';
                    $image_path = default_user_profile_image($shortname, "rounded-circle");
                    $image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
          
                    return '<div class="d-flex align-items-center gap-2">
                                <div class="avatar-wrapper">
                                    <div class="avatar me-2">' . $image_path . '</div>
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="fw-semibold text-decoration-none"><a href="' . route('reports.curriculum_student_progress') . '">Kabir Sahani</a></div>
                                    <small class="text-muted">KHD7S6</small>
                                </div>
                            </div>';
                })
                ->addColumn('total_marks', function($row){
                    return '99';
                })
                ->addColumn('grade', function($row){
                    return 'O';
                })
                ->rawColumns(['full_name','total_marks','grade'])
                ->make(true);
        }
    }

    public function curriculum_student_progress(Request $request)
    {
        return view(view_admin.'.reports.curriculum_student_progress');
    }

    public function provisionalResultCheck(Request $request)
    {   
        $client_id = Auth::User()->client_id;
        $exam_schedule_id = $request->input('examination_schedule_id');
        $university_program_id = $request->input('university_program_id');
        $term_category_id = $request->input('program_id'); 

        if ($request->ajax()) {
            try {
                $query = "
                    SELECT 
                        up.university_program_id,
                        CONCAT(up.name, ' (', up.code, ')') AS program_name,
                        p.name AS semester_name,
                        upcs.university_program_course_semester_id,
                        'Pending' AS checking_status
                    FROM adm_tran_course_student_grade AS csg
                    JOIN adm_mst_courses AS c 
                        ON c.mst_courses_id = csg.mst_course_id
                    JOIN adm_mst_university_program_course AS upc 
                        ON upc.mst_courses_id = c.mst_courses_id
                    JOIN adm_mst_university_program AS up 
                        ON up.university_program_id = upc.university_program_id
                    JOIN adm_mst_university_program_course_semester AS upcs 
                        ON upcs.university_program_course_id = upc.university_program_course_id
                    JOIN adm_mst_program AS p 
                        ON p.program_id = upcs.program_id
                    WHERE csg.client_id = $client_id
                    AND csg.is_active = 'y'
                    AND csg.process_status = 'p'
                ";

                // if (!empty($exam_schedule_id)) {
                //     $query .= " AND csg.term_id = $exam_schedule_id ";
                // }

                if (!empty($university_program_id)) {
                    $query .= " AND up.university_program_id = $university_program_id ";
                }

                if (!empty($term_category_id)) {
                    $query .= " AND p.program_id = $term_category_id ";
                }

                $query .= "
                    GROUP BY up.university_program_id, p.program_id, upcs.university_program_course_semester_id
                    ORDER BY up.name, p.name
                ";

                $result = DB::select($query);

                return DataTables::of($result)
                    ->addIndexColumn()
                    ->addColumn('program_name', fn($row) => $row->program_name)
                    ->addColumn('semester_name', fn($row) => $row->semester_name ?? '-')
                    ->addColumn('checking_status', fn($row) => '<span class="badge bg-label-warning">Pending</span>')
                    ->addColumn('action', function ($row) use ($exam_schedule_id) {
                        return '<a href="' . route('reports.provisional_result_check_course_details', [
                            'schedule_id' => $exam_schedule_id,
                            'upcs_id' => $row->university_program_course_semester_id
                        ]) . '" 
                        class="btn btn-sm btn-icon">
                            <i class="text-primary ti ti-eye"></i>
                        </a>';
                    })
                    ->rawColumns(['checking_status', 'action'])
                    ->make(true);

            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }

        } else {
            $exam_schedules = DB::table('adm_tran_examination_schedule')
                ->where('client_id', $client_id)
                ->where('is_active', 'y')
                ->orderBy('schedule_title', 'asc')
                ->get(['examination_schedule_id', 'schedule_title']);

            $this->data['exam_schedules'] = $exam_schedules;
            $this->data['title'] = "Provisional Result Check"; 

            return view(view_admin.'.reports.provisional_result_check', $this->data);
        }
    }
    public function studentCourseData(Request $request, $schedule_id, $upcs_id)
    {
        $client_id = Auth::User()->client_id;

        if ($request->ajax()) {
            try {
                $university_program_id = DB::table('adm_mst_university_program_course_semester AS upcs')
                    ->join('adm_mst_university_program_course AS upc', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                    ->where('upcs.university_program_course_semester_id', $upcs_id)
                    ->value('upc.university_program_id');

                $subjects = DB::table('adm_mst_university_program_course AS upc')
                    ->join('adm_mst_courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
                    ->where('upc.university_program_id', $university_program_id)
                    ->where('c.is_active', 'y')
                    ->select('c.mst_courses_id', 'c.name AS course_name', 'c.course_code')
                    ->orderBy('c.name')
                    ->get();

                $students = DB::table('adm_tran_course_student_grade AS csg')
                    ->join('users AS u', 'u.id', '=', 'csg.student_id')
                    ->leftJoin('adm_tran_schedule_admit_card AS ac', function ($join) use ($schedule_id, $client_id) {
                        $join->on('ac.registration_no', '=', 'u.identification_number')
                            ->where('ac.examination_schedule_id', '=', $schedule_id)
                            ->where('ac.client_id', '=', $client_id);
                    })
                    ->where('csg.client_id', $client_id)
                    ->where('csg.is_active', 'y')
                    ->groupBy('u.id', 'u.full_name', 'u.identification_number', 'ac.admit_card_no')
                    ->select('u.id AS student_id', 'u.full_name', 'u.identification_number', 'ac.admit_card_no')
                    ->orderBy('u.full_name')
                    ->get();

                $data = [];
                foreach ($students as $student) {
                    $row = [
                        'student' => '<div class="fw-semibold">' . e($student->full_name) . '</div>
                                    <small class="text-muted">' . e($student->admit_card_no ?? '-') . '</small>'
                    ];

                    $i = 1;
                    foreach ($subjects as $subj) {
                        $row['subject_' . $i] =
                            '<div class="fw-semibold">' . e($subj->course_name) . '</div>
                            <small class="text-muted">' . e($subj->course_code) . '</small>';
                        $i++;
                    }

                    $row['action'] = '<a href="javascript:void(0);" class="btn waves-effect waves-light form-open" 
                                        data-action="' . route('reports.marksheet-view', ['student_id' => $student->student_id]) . '" 
                                        data-title="' . __('adminstaticword.Provisional') . ' ' . __('adminstaticword.Grade') . ' ' . __('adminstaticword.Card') . '">
                                            <i class="ti ti-eye me-1 text-primary"></i>
                                        </a>';

                    $data[] = $row;
                }

                return DataTables::of($data)
                    ->rawColumns(array_merge(['student', 'action'], collect($subjects)->keys()->map(fn($i) => 'subject_'.($i+1))->toArray()))
                    ->make(true);

            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {
            $programInfo = DB::table('adm_mst_university_program_course_semester AS upcs')
                ->join('adm_mst_university_program_course AS upc', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'upc.university_program_id')
                ->join('adm_mst_program AS p', 'p.program_id', '=', 'upcs.program_id')
                ->where('upcs.university_program_course_semester_id', $upcs_id)
                ->select( DB::raw("CONCAT(up.name, ' (', up.code, ')') as university_program_name"), 'p.name AS program_name', 'upc.university_program_id')
                ->first();

            $subjects = collect();
            if ($programInfo) {
                $subjects = DB::table('adm_mst_university_program_course AS upc')
                    ->join('adm_mst_courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
                    ->where('upc.university_program_id', $programInfo->university_program_id)
                    ->where('c.is_active', 'y')
                    ->select('c.mst_courses_id', 'c.name AS course_name')
                    ->orderBy('c.name')
                    ->get();
            }

            $this->data = [
                'exam_schedule_id' => $schedule_id,
                'upcs_id' => $upcs_id,
                'university_program_name' => $programInfo->university_program_name ?? '-',
                'program_name' => $programInfo->program_name ?? '-',
                'subjects' => $subjects
            ];

            return view(view_admin.'.reports.provisional_result_check_course_details', $this->data);
        }
    }


	    public function studentMarkssheet(Request $request, $student_id)
	    {
            $student = MarksheetCourseStudent::where('student_id', $student_id)->first();

            $this->data['marksheets'] = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'mcs.mst_course_id')
                ->join('adm_tran_course_student_grade as csg', function($join) {
                $join->on('mcs.university_program_id', '=', 'csg.university_program_id')
                    ->on('mcs.program_id', '=', 'csg.program_id')
                    ->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
                                    ->on('mcs.student_id', '=', 'csg.student_id')
                                    ->where('csg.is_publish', 'y')
                                ->where('csg.process_status', 'f');
            })
                ->join('users as u', 'u.id', '=', 'csg.student_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'csg.term_id')
                ->where('mcs.student_id', $student_id)
                ->select(
                        't.term_name as name',
                        'u.identification_number as roll_no',
                        'u.full_name as user_name',
                        'mc.course_code as course_code',
                        'mc.name as course_name',
                        'mcs.course_credits as credit',
                        'mcs.grade_point as grade_point',
                        'mcs.name as grade',
                        't.term_name as exam_held_in'
                    )
                ->get();
            $this->data['marksheet'] = $this->data['marksheets']->first();
            $total_credits = $this->data['marksheets']->sum('credit');
            $sgp = $this->data['marksheets']->sum(function ($mark) {
                    return $mark->credit * $mark->grade_point;
            });
            $sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;

            $this->data['gradecardprint'] = [
                'total_credits' => $total_credits,
                'sgp' => number_format($sgp, 2),
                'sgpa' => number_format($sgpa, 2),
                'cgpa' => 'N/A'
            ];

            $this->data['semester'] = ProgramModel::where('program_id', $student->program_id)->first();
            $this->data['program'] = UniversityProgramModel::where('university_program_id', $student->university_program_id)->first();


            
			$formHtml = view(view_admin.'.reports.markssheet_view', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('reports.marksheet-view', ['student_id' => $student_id])]);
		}
	
    public function certificate_logs_index(Request $request)
    {
        if(!permissionCheck(['reports.certificate_logs','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $term_id = $request->input('term_id');
        $course_id = $request->input('course_id');
        $section_id = $request->input('section_id');

        $certificate_no = $request->input('certificate_no');
        $identification_number = $request->input('identification_number');
        $publish_date = $request->input('publish_date');
        $student_name = $request->input('student_name');
        $email = $request->input('email');

        if ($request->ajax()) 
        {
            if (empty($term_id) || empty($course_id) || empty($section_id)) {
                return DataTables::of(collect([]))->make(true);
            }

            // Split section_id if it has program info
            $sectionParts = explode(',', $section_id);
            $section_id = $sectionParts[0] ?? null;
            $university_program_id = $sectionParts[1] ?? null;

            $certificate = StudentCertification::join('adm_tran_course_student as cs', 'cs.course_student_id', 'adm_mst_ind_student_certification.course_student_id')
                ->join('courses as c', 'c.id', '=', 'cs.course_id')
                ->join('adm_trn_term as t', 't.term_id', '=', 'cs.term_id')
                ->join('users as u', 'cs.user_id', '=', 'u.id')
                ->where('adm_mst_ind_student_certification.is_publish', 'y')
                ->where('adm_mst_ind_student_certification.client_id', Auth::user()->client_id);

            if ($term_id) {
                $certificate->where('cs.term_id', $term_id);
            }

            if ($course_id) {
                $certificate->where('cs.course_id', $course_id);
            }

            if ($section_id) {
                $certificate->where('cs.section_id', $section_id);
            }

            if ($certificate_no) {
                $certificate->where('adm_mst_ind_student_certification.certificate_no', $certificate_no);
            }

            if ($identification_number) {
                $certificate->where('u.identification_number', $identification_number);
            }

            if ($publish_date) {
                $formattedDate = \Carbon\Carbon::createFromFormat('d-m-Y', $publish_date)->format('Y-m-d');
                $certificate->whereDate('adm_mst_ind_student_certification.publish_date', '=', $formattedDate);
            }

            if ($student_name) {
                $certificate->where('u.full_name', $student_name);
            }

            if ($email) {
                $certificate->where('u.email', $email);
            }

            if (!empty($university_program_id)) {
                $certificate->where('cs.university_program_id', $university_program_id);
            }

            // Fetch results
            $certificates = $certificate->select(
                'adm_mst_ind_student_certification.*',
                'cs.course_student_id',
                'u.full_name',
                'u.identification_number',
                'u.email',
                't.term_name',
                DB::raw("CONCAT(c.title, ' (', c.course_code, ')') as course_name")
            )->get();

            if(permissionCheck(['reports.certificate_log_view','All Permission'])){
                $certificate_log_view = true;
            } else{
                $certificate_log_view = false;
            }

            // Return to DataTables
            return DataTables::of($certificates)
                ->addIndexColumn()
                ->addColumn('full_name', function ($row) {
                    return '
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex flex-column">
                                <span class="fw-semibold text-decoration-none">' . e($row->full_name) . '</span>
                                <small class="text-muted">' . e($row->identification_number) . '</small>
                            </div>
                        </div>';
                })
                ->addColumn('publish_date', function ($row) {
                   return \Carbon\Carbon::parse($row->publish_date)->format('jS M Y');
                })
                ->addColumn('action', function($row) use($certificate_log_view) {
                    $url = route('reports.certificate_logs_view', [
                        'ind_student_certification_id' => $row->ind_student_certification_id
                    ]);
                if($certificate_log_view){
                    return '<a href="' . $url . '" class="btn btn-sm btn-icon btn-label-primary">
                                <i class="text-primary ti ti-arrow-right"></i>
                            </a>';
                }
                })
                ->rawColumns(['full_name', 'publish_date', 'action'])
                ->make(true);
        } 
        else 
        {
            $this->data['terms'] = Terms::getClientTerms();
            return view(view_admin . '.reports.certificate_log_index', $this->data);
        }
    }

    public function certificate_logs_view(Request $request, $ind_student_certification_id)
    {
        if(!permissionCheck(['reports.certificate_log_view','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $per_record_info = StudentCertification::where('ind_student_certification_id', $ind_student_certification_id)->first();
        $template_id = $per_record_info->certificate_header_id;
        $course_id = CourseStudentModel::where('course_student_id', $per_record_info->course_student_id)->value('course_id');

        $this->data['certificate'] = StudentCertification::from('adm_mst_ind_student_certification as isc')
        ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
        ->join('courses as c', 'c.id', '=', 'cs.course_id')
        ->join('adm_tran_marksheet_course_student as mcs', function($join) {
            $join->on('mcs.mst_course_id', '=', 'c.mst_courses_id')
                ->on('mcs.student_id', '=', 'cs.user_id');
        })
        ->join(
            DB::raw('(
                SELECT course_id, client_id, MIN(user_id) AS user_id
                FROM adm_trn_course_user
                WHERE is_active = "y"
                GROUP BY course_id, client_id
            ) as cu'),
            function($join) {
                $join->on('cu.course_id', '=', 'c.id')
                    ->on('cu.client_id', '=', 'mcs.client_id');
            }
        )
        ->join('users as u', 'u.id', '=', 'cu.user_id')
        ->join('users as student', 'student.id', '=', 'cs.user_id')
        ->where('mcs.marksheet_type', 'f')
        ->where('isc.is_publish', 'y')
        ->where('mcs.client_id', Auth::user()->client_id)
        ->select(
            'isc.ind_student_certification_id',
            'isc.course_student_id',
            'c.mst_courses_id as course_id',
            'c.title as course_name',
            'cs.section_id',
            'isc.publish_date',
            'mcs.marksheet_type',
            'mcs.student_id',
            'isc.certificate_no',
            'u.full_name as instructor_name',
            'student.full_name as student_name',
            'student.identification_number'
        )
        ->first();

        $certificate_parameters = CertificateParameters::from('adm_mst_certificate_parameter as cp')
            ->join('adm_mst_ind_student_certification as isc', DB::raw('1'), DB::raw('1'))
            ->join('adm_tran_course_student as cs', 'cs.course_student_id', '=', 'isc.course_student_id')
            ->join('users as u', 'u.id', '=', 'cs.user_id')
            ->select(
                'cp.certificate_parameter_id',
                'cp.name',
                'cp.type',
                DB::raw("CASE 
                            WHEN cp.name = 'STUDENT-NAME' THEN u.full_name
                            WHEN cp.name = 'ISSUE-DATE' THEN DATE_FORMAT(isc.publish_date, '%d-%m-%Y')
                            ELSE cp.default_value
                        END as default_value")
            )
            ->where('isc.ind_student_certification_id', $ind_student_certification_id)
            // ->where('cp.client_id', $client_id)
            ->where('cp.is_active', 'y')
            ->get();

            $certificate_detail = CertificateDetails::where('client_id', Auth::user()->client_id)->where('certificate_header_id', $template_id)->first();
            $original = $preview = $certificate_detail ? $certificate_detail->sty_1 : '';
            foreach ($certificate_parameters as $certificate_parameter) {
            $preview = str_replace($certificate_parameter->name, $certificate_parameter->default_value, $preview);
            }

            $this->data['template'] = CertificateHeader::where('client_id', Auth::user()->client_id)->where('certificate_header_id', $template_id)->first();
            $this->data['original'] = $original;
            $this->data['preview'] = $preview;
            $this->data['certificate_parameters'] = $certificate_parameters;

        return view(view_admin . '.reports.certificate_log_view', $this->data);
    }
  
    public function courseCompletion(Request $request) 
    {
        if(!permissionCheck(['reports.course_completion','All Permission'])){
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;

        if ($request->ajax()) {
            try {
                $term_id = $request->input('term_id');
                
                $query = "
                    SELECT t4.*, t5.issue_certificate, t6.num_student AS total_routine_student, 
                        t6.num_prasent_student,
                        IF(t6.num_student, t6.num_prasent_student * 100 / t6.num_student, 0) AS attendence_percentage,
                        t7.number_conduct_calss,
                        IF(t7.number_conduct_calss, IF(t7.number_conduct_calss < 40, t7.number_conduct_calss * 100 / 40, 100), 0) AS course_completation,
                        t8.total_students AS assignment_total_students,
                        t8.completed_students AS assignment_completed,
                        IF(t8.total_students, t8.completed_students * 100 / t8.total_students, 0) AS assignment_percentage,
                        t9.total_students AS quiz_total_students,
                        t9.completed_students AS quiz_completed,
                        IF(t9.total_students, t9.completed_students * 100 / t9.total_students, 0) AS quiz_percentage,
                        t10.total_students AS exam_total_students,
                        t10.completed_students AS exam_completed,
                        IF(t10.total_students, t10.completed_students * 100 / t10.total_students, 0) AS exam_percentage
                    FROM (
                        SELECT astr.academic_struct_id, cu.section_id, cu.course_id, cu.term_id,
                            astr.name AS institude_name, astr.code AS institude_code,
                            s.name AS section_name, COUNT(cs.user_id) AS section_student
                        FROM adm_trn_course_user AS cu
                        JOIN adm_mst_section AS s ON s.section_id = cu.section_id
                        JOIN adm_tran_academic_struct AS astr ON astr.academic_struct_id = s.academic_struct_id AND astr.academic_type_id = 1
                        LEFT JOIN adm_tran_course_student AS cs ON cs.course_id = cu.course_id AND cs.section_id = cu.section_id
                        WHERE cu.term_id = ?
                        GROUP BY cu.course_id, cu.section_id
                    ) AS t4
                    LEFT JOIN (
                        SELECT asur.academic_struct_id, cs.section_id, COUNT(DISTINCT cs.user_id) AS issue_certificate
                        FROM adm_mst_ind_student_certification
                        INNER JOIN adm_tran_course_student AS cs ON cs.course_student_id = adm_mst_ind_student_certification.course_student_id
                        INNER JOIN courses AS c ON c.id = cs.course_id
                        JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cs.user_id AND cs.course_id = c.id
                        WHERE c.term_id = ? AND is_publish = 'y'
                        GROUP BY asur.academic_struct_id, cs.section_id
                    ) AS t5 ON t5.academic_struct_id = t4.academic_struct_id AND t5.section_id = t4.section_id
                    LEFT JOIN (
                        SELECT asur.academic_struct_id, cs.section_id, 
                            COUNT(sa.student_attendence_id) AS num_student,
                            COUNT(IF(sa.attendence_type = '1', 1, NULL)) AS num_prasent_student
                        FROM adm_trn_student_attendence AS sa
                        INNER JOIN adm_tran_routine AS r ON r.routine_id = sa.routine_id
                        INNER JOIN courses AS c ON c.id = r.course_id
                        JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = sa.student_id
                        INNER JOIN adm_tran_course_student AS cs ON cs.course_id = c.id AND asur.user_id = cs.user_id
                        WHERE c.term_id = ? AND r.date <= CURDATE()
                        GROUP BY asur.academic_struct_id, cs.section_id
                    ) AS t6 ON t6.academic_struct_id = t4.academic_struct_id AND t6.section_id = t4.section_id
                    LEFT JOIN (
                        SELECT asur.academic_struct_id, cs.section_id, COUNT(DISTINCT r.routine_id) AS number_conduct_calss
                        FROM adm_trn_student_attendence AS sa
                        INNER JOIN adm_tran_routine AS r ON r.routine_id = sa.routine_id
                        INNER JOIN courses AS c ON c.id = r.course_id
                        JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = sa.student_id
                        INNER JOIN adm_tran_course_student AS cs ON cs.course_id = c.id AND asur.user_id = cs.user_id
                        WHERE c.term_id = ? AND r.date <= CURDATE()
                        GROUP BY asur.academic_struct_id, cs.section_id
                    ) AS t7 ON t7.academic_struct_id = t4.academic_struct_id AND t7.section_id = t4.section_id
                     LEFT JOIN (
                        SELECT asur.academic_struct_id,
                            cstud.section_id,
                            COUNT(DISTINCT cstud.user_id) AS total_students,
                            COUNT(DISTINCT CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL 
                                THEN cstud.user_id END) AS completed_students
                        FROM adm_tran_course_student AS cstud
                        INNER JOIN courses AS c ON c.id = cstud.course_id
                        JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cstud.user_id
                        LEFT JOIN adm_tran_course_structure AS cstr ON cstr.course_id = c.id
                        LEFT JOIN adm_tran_course_structure_content_session AS cscs ON cscs.course_structure_id = cstr.course_structure_id
                            AND cscs.term_id = c.term_id
                            AND (cscs.section_id = cstud.section_id OR cscs.section_id IS NULL)
                        LEFT JOIN adm_tran_course_content AS cc ON cc.course_content_id = cscs.course_content_id
                        LEFT JOIN adm_tran_examination AS e ON e.examination_id = CAST(cc.media_content AS UNSIGNED)
                            AND e.exam_type = 'a'
                        LEFT JOIN adm_tran_assign_exam_student AS aes ON aes.examination_id = e.examination_id 
                            AND aes.student_id = cstud.user_id
                        WHERE c.term_id = ?
                        GROUP BY asur.academic_struct_id, cstud.section_id
                    ) AS t8 ON t8.academic_struct_id = t4.academic_struct_id 
                        AND t8.section_id = t4.section_id
                    LEFT JOIN (
                        SELECT asur.academic_struct_id,
                            cstud.section_id,
                            COUNT(DISTINCT cstud.user_id) AS total_students,
                            COUNT(DISTINCT CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL 
                                THEN cstud.user_id END) AS completed_students
                        FROM adm_tran_course_student AS cstud
                        INNER JOIN courses AS c ON c.id = cstud.course_id
                        JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cstud.user_id
                        LEFT JOIN adm_tran_course_structure AS cstr ON cstr.course_id = c.id
                        LEFT JOIN adm_tran_course_structure_content_session AS cscs ON cscs.course_structure_id = cstr.course_structure_id
                            AND cscs.term_id = c.term_id
                            AND (cscs.section_id = cstud.section_id OR cscs.section_id IS NULL)
                        LEFT JOIN adm_tran_course_content AS cc ON cc.course_content_id = cscs.course_content_id
                        LEFT JOIN adm_tran_examination AS e ON e.examination_id = CAST(cc.media_content AS UNSIGNED)
                            AND e.exam_type = 'q'
                        LEFT JOIN adm_tran_assign_exam_student AS aes ON aes.examination_id = e.examination_id 
                            AND aes.student_id = cstud.user_id
                        WHERE c.term_id = ?
                        GROUP BY asur.academic_struct_id, cstud.section_id
                    ) AS t9 ON t9.academic_struct_id = t4.academic_struct_id 
                        AND t9.section_id = t4.section_id
                    LEFT JOIN (
                        SELECT asur.academic_struct_id,
                            cstud.section_id,
                            COUNT(DISTINCT cstud.user_id) AS total_students,
                            COUNT(DISTINCT CASE WHEN aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL 
                                THEN cstud.user_id END) AS completed_students
                        FROM adm_tran_course_student AS cstud
                        INNER JOIN courses AS c ON c.id = cstud.course_id
                        JOIN adm_trn_academic_structure_user_role AS asur ON asur.user_id = cstud.user_id
                        LEFT JOIN adm_tran_course_structure AS cstr ON cstr.course_id = c.id
                        LEFT JOIN adm_tran_course_structure_content_session AS cscs ON cscs.course_structure_id = cstr.course_structure_id
                            AND cscs.term_id = c.term_id
                            AND (cscs.section_id = cstud.section_id OR cscs.section_id IS NULL)
                        LEFT JOIN adm_tran_course_content AS cc ON cc.course_content_id = cscs.course_content_id
                        LEFT JOIN adm_tran_examination AS e ON e.examination_id = CAST(cc.media_content AS UNSIGNED)
                            AND e.exam_type = 'e'
                        LEFT JOIN adm_tran_assign_exam_student AS aes ON aes.examination_id = e.examination_id 
                            AND aes.student_id = cstud.user_id
                        WHERE c.term_id = ?
                        GROUP BY asur.academic_struct_id, cstud.section_id
                    ) AS t10 ON t10.academic_struct_id = t4.academic_struct_id 
                        AND t10.section_id = t4.section_id
                    WHERE 1=1
                ";
                
                $params = [$term_id, $term_id, $term_id, $term_id, $term_id, $term_id, $term_id];
                
                if ($request->rcity_id) {
                    $query .= " AND t4.academic_struct_id IN (
                        SELECT academic_struct_id 
                        FROM adm_tran_academic_struct 
                        WHERE parent_academic_struct_id = ?
                    )";
                    $params[] = $request->rcity_id;
                } elseif ($request->rstate_id) {
                    $query .= " AND t4.academic_struct_id IN (
                        SELECT child.academic_struct_id 
                        FROM adm_tran_academic_struct AS parent
                        JOIN adm_tran_academic_struct AS child ON child.parent_academic_struct_id = parent.academic_struct_id
                        WHERE parent.parent_academic_struct_id = ?
                    )";
                    $params[] = $request->rstate_id;
                } elseif ($request->rcountry_id) {
                    $query .= " AND t4.academic_struct_id IN (
                        SELECT level3.academic_struct_id 
                        FROM adm_tran_academic_struct AS level1
                        JOIN adm_tran_academic_struct AS level2 ON level2.parent_academic_struct_id = level1.academic_struct_id
                        JOIN adm_tran_academic_struct AS level3 ON level3.parent_academic_struct_id = level2.academic_struct_id
                        WHERE level1.parent_academic_struct_id = ?
                    )";
                    $params[] = $request->rcountry_id;
                }
                if ($request->institute_id) {
                    $query .= " AND t4.academic_struct_id = ?";
                    $params[] = $request->institute_id;
                }

                
                $dynamicData = DB::select($query, $params);

                $formattedData = collect($dynamicData)->map(function ($row) {
                    return [
                        'institute' => $row->institude_name,
                        'section' => $row->section_name,
                        'students' => $row->section_student ?? 0,
                        'completion' => intval($row->course_completation ?? 0),
                        'attendance' => intval($row->attendence_percentage ?? 0),
                        'certificate_issued' => $row->issue_certificate ?? 0,
                        'assignment' => intval($row->assignment_percentage ?? 0),
                        'quiz' => intval($row->quiz_percentage ?? 0),
                        'exam' => intval($row->exam_percentage ?? 0),
                    ];
                });


                return DataTables::of($formattedData)
                    ->addIndexColumn()
                    ->addColumn('institute', function ($row) {
                        return $row['institute'];
                    })
                    ->addColumn('section', function ($row) {
                        return $row['section'];
                    })
                    ->addColumn('students', function ($row) {
                        return $row['students'];
                    })
                    ->addColumn('completion', function ($row) {
                        return $row['completion'] . '%';
                    })
                    ->addColumn('attendance', function ($row) {
                        return $row['attendance'] . '%';
                    })
                    ->addColumn('certificate_issued', function ($row) {
                        return $row['certificate_issued'];
                    })
                    ->addColumn('assignment', function ($row) {
                        return $row['assignment'] . '%';
                    })
                    ->addColumn('quiz', function ($row) {
                        return $row['quiz'] . '%';
                    })
                    ->addColumn('exam', function ($row) {
                        return $row['exam'] . '%';
                    })
                    ->make(true);
                    
            } catch (Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        $this->data['title'] = "Course Completion";
        $this->data['cities'] = AllCity::getAll();
        $this->data['states'] = AllState::getAll();
        $this->data['countries'] = AllCountry::getAll();
        $this->data['institutes'] = DB::table('adm_tran_academic_struct')
            ->where('academic_type_id', 1) 
            ->get();

        $this->data['terms'] = Terms::getTermsWithActiveCourses($client_id);
        $this->data['academic_type_id'] = 9;
        if(permissionCheck(['course_completion_export','All Permission'])){
            $this->data['route_export'] = route('reports.course_completion.export');
        } else{
            $this->data['route_export'] = null;
        }
        
        return view(view_admin . '.reports.course_completion', $this->data);
    }

    public function courseCompletionReportExport(Request $request)
    {
        if(!permissionCheck(['course_completion_export','All Permission']))
        {
            return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $request->merge([
            'columns' => ['institute', 'section', 'students', 'completion', 'attendance', 'certificate_issued', 'assignment', 'quiz', 'exam']
        ]);
        
        ob_end_clean();
        ob_start();
        
        $file_name = "course_completion_report_" . time() . ".xls";
        
        return Excel::download(new CourseCompletionReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
    }


}