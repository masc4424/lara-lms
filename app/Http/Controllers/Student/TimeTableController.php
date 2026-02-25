<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
Use Auth;
use DB;
use Validator;
use Session;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\OMPDetailsModel;
use App\Terms;
use App\RoutineDayModel;
use App\Models\VenueModel;
use App\CommonModel;
use App\HolyDayCalendar;
use App\Models\ActivityLog;
use App\UniversityProgramModel;
use App\Models\RoutineHeaderSection;
use App\Models\RoutineHeaderGroup;
use App\RoutineTemplateHeaderModel;
use App\RoutineTemplateDetailsModel;
use App\RoutineMappingModel;
use App\AcademicStructModel;
use App\CourseUser;
use App\AcademicStructureUserRoleModel;

class TimeTableController extends Controller
{
    public function index(Request $request) 
    { 
        if ($request->ajax() && $request->has('fetch_timetable')) { 
            try { 
                if (!$request->term_id || !$request->university_program_id || !$request->program_id) { 
                    return response()->json([ 
                        'success' => false, 
                        'message' => 'Please select Term, Program, and Semester' 
                    ]); 
                } 
                 
                $timetableData = $this->fetchTimeTableData($request); 
                 
                $weekDates = []; 
                if ($request->start_date && $request->end_date) { 
                    $currentDate = \Carbon\Carbon::parse($request->start_date); 
                    $endDateCarbon = \Carbon\Carbon::parse($request->end_date); 
                     
                    while ($currentDate->lte($endDateCarbon)) { 
                        $dayKey = strtolower($currentDate->format('D')); 
                        $weekDates[$dayKey] = $currentDate->format('Y-m-d'); 
                        $currentDate->addDay(); 
                    } 
                } 
                 
                return response()->json([ 
                    'success' => true, 
                    'data' => [ 
                        'timetable_data' => $timetableData['data'], 
                        'period_schedule' => $timetableData['period_schedule'], 
                        'week_dates' => $weekDates 
                    ] 
                ]); 
                 
            } catch (\Exception $e) { 
                return response()->json([ 
                    'success' => false, 
                    'message' => 'Error fetching timetable: ' . $e->getMessage() 
                ]); 
            } 
        } 
         
        $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id)); 
        $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>'; 
        $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get(['program_id','name']); 
        $this->data['teachers'] = User::getTeacher(Auth::User()->client_id); 
        $this->data['courses'] = Course::getClientCourse(); 
        $firstCourse = $this->data['courses']->first(); 
        $this->data['selected_course_id'] = $firstCourse ? $firstCourse->id : null; 
 
         $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
         
        $termsQuery = Terms::select('adm_trn_term.term_id', 'adm_trn_term.term_name', 'adm_trn_term.start_date', 'adm_trn_term.end_date') 
            ->join('courses','courses.term_id','adm_trn_term.term_id') 
            ->where('adm_trn_term.client_id', Auth::User()->client_id) 
            ->where('adm_trn_term.is_active','y'); 
         
        if(!empty($parentChildAccount)) {  
            $termsQuery->whereIn('adm_trn_term.academic_struct_id', $parentChildAccount); 
        } 
         
        $this->data['terms'] = $termsQuery 
            ->orderBy('adm_trn_term.term_id','DESC') 
            ->groupBy('courses.term_id') 
            ->get(); 
 
        $this->data['departments'] = AcademicStructModel::where('client_id', Auth::user()->client_id) 
            ->where('academic_type_id', 2) 
            ->where('is_active', 'y') 
            ->get(['academic_struct_id', 'name']); 
             
        $firstTerm = $this->data['terms']->first(); 
        $this->data['selected_term_id'] = $request->term_id ?? ($firstTerm ? $firstTerm->term_id : null); 
 
        $firstDepartment = $this->data['departments']->first(); 
        $this->data['selected_department_id'] = $firstDepartment ? $firstDepartment->academic_struct_id : null; 
 
        $this->data['sections'] = SectionModel::programSectionConCatData(); 
 
        $term_id = $this->data['selected_term_id']; 
        $universityProgramsQuery = UniversityProgramModel::join('adm_tran_academic_struct as as', 'as.academic_struct_id', 'adm_mst_university_program.academic_struct_id') 
            ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id') 
            ->join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id') 
            ->where('adm_mst_university_program.client_id', Auth::User()->client_id) 
            ->where('c.term_id', $term_id); 
 
        if (!empty($parentChildAccount)) { 
            $universityProgramsQuery->whereIn('adm_mst_university_program.academic_struct_id', $parentChildAccount); 
        } 
 
        $this->data['university_programs'] = $universityProgramsQuery 
            ->groupBy('adm_mst_university_program.university_program_id') 
            ->pluck('adm_mst_university_program.name', 'adm_mst_university_program.university_program_id'); 
 
        $firstUniversityProgram = $this->data['university_programs']->first(); 
        $this->data['selected_university_program_id'] = $request->university_program_id ?? ($firstUniversityProgram 
            ? array_key_first($this->data['university_programs']->toArray()) 
            : null); 
 
        $programsQuery = Course::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'courses.mst_courses_id') 
            ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id') 
            ->join('adm_mst_program as p', 'p.program_id', 'upcs.program_id') 
            ->where('courses.term_id', $term_id) 
            ->where('p.is_active', 'y') 
            ->orderBy('p.program_id', 'asc'); 
 
        $this->data['programs'] = $programsQuery->pluck('p.name', 'p.program_id'); 
         
        $firstProgram = $this->data['programs']->first(); 
        $this->data['selected_program_id'] = $request->program_id ?? ($firstProgram 
            ? array_key_first($this->data['programs']->toArray()) 
            : null); 
 
        $university_program_id = $this->data['selected_university_program_id']; 
 
        $this->data['courses'] = Course::getCourseByTermOrUniversityProgram($university_program_id, $term_id); 
 
        $this->data['selected_course_id'] = $request->course_id ?? null; 
 
        $course_id = $this->data['selected_course_id']; 
        $course_sections = CourseUser::from('adm_trn_course_user as cu') 
                ->select([ 
                    'up.university_program_id', 
                    'cu.course_user_id', 
                    'cu.section_id', 
                    DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"), 
                    DB::raw("CASE  
                        WHEN up.name IS NULL OR up.name = ''  
                        THEN sec.name  
                        ELSE CONCAT(up.name, ' : ', sec.name)  
                        END AS name"), 
                ]) 
                ->join('adm_mst_section as sec', function($join) use ($parentChildAccount) { 
                    $join->on('cu.section_id', '=', 'sec.section_id'); 
                    if (!empty($parentChildAccount)) { 
                        $join->where(function($con) use ($parentChildAccount) { 
                            $con->whereIn('sec.academic_struct_id', $parentChildAccount) 
                                ->orWhereNull('sec.academic_struct_id'); 
                        }); 
                    } 
                }) 
                ->leftJoin('users', 'users.id', '=', 'cu.user_id') 
                ->leftJoin('adm_mst_university_program as up', function($join) use ($parentChildAccount) { 
                    $join->on('up.university_program_id', '=', 'cu.university_program_id'); 
                    if (!empty($parentChildAccount)) { 
                        $join->whereIn('up.academic_struct_id', $parentChildAccount); 
                    } 
                }) 
                ->where('cu.client_id', Auth::user()->client_id) 
                ->where(function($con) { 
                    $con->WhereNotNull('cu.university_program_id') 
                        ->orWhereNull('cu.university_program_id'); 
                }) 
                ->where('cu.course_id', $course_id) 
                ->where(function($q) { 
                    $q->where('users.status', 1) 
                    ->orWhereNull('cu.user_id'); 
                }) 
                ->groupBy('cu.section_id', 'cu.university_program_id') 
                ->pluck('name', 'section_id'); 
 
        $this->data['sections'] = $course_sections; 
        $this->data['selected_section_id'] = $request->section_id ?? null; 
 
        $selectedDepartmentId = $this->data['selected_department_id']; 
 
        $teachers = AcademicStructureUserRoleModel::from('adm_trn_academic_structure_user_role as asur') 
            ->join('roles as r', 'r.id', '=', 'asur.role_id') 
            ->join('users as u', 'u.id', '=', 'asur.user_id') 
            ->where('asur.academic_struct_id', $selectedDepartmentId) 
            ->where('r.is_teacher_spacific', 'y') 
            ->where('asur.client_id', Auth::user()->client_id) 
            ->where('asur.status', 'y') 
            ->pluck('u.full_name', 'u.id');   
 
        $this->data['teachers'] = $teachers; 
        $this->data['selected_teacher_id'] = $request->teacher_id ?? null; 
         
        $startDate = $request->start_date; 
        $endDate = $request->end_date; 
         
        if (!$startDate || !$endDate) { 
            if ($firstTerm && $firstTerm->start_date && $firstTerm->end_date) { 
                $today = \Carbon\Carbon::today(); 
                $termStart = \Carbon\Carbon::parse($firstTerm->start_date); 
                $termEnd = \Carbon\Carbon::parse($firstTerm->end_date);   
                 
                if ($today->between($termStart, $termEnd)) { 
                    $startDate = $today->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d'); 
                    $endDate = $today->endOfWeek(\Carbon\Carbon::SUNDAY)->format('Y-m-d'); 
                } else { 
                    $weekStart = $termStart->startOfWeek(\Carbon\Carbon::MONDAY); 
                    $startDate = $weekStart->format('Y-m-d'); 
                    $endDate = $weekStart->copy()->endOfWeek(\Carbon\Carbon::SUNDAY)->format('Y-m-d'); 
                     
                    if (\Carbon\Carbon::parse($endDate)->greaterThan($termEnd)) { 
                        $endDate = $termEnd->format('Y-m-d'); 
                    } 
                } 
            }  
        } 
         
        $requestData = new Request([ 
            'term_id' => $this->data['selected_term_id'], 
            'university_program_id' => $this->data['selected_university_program_id'], 
            'program_id' => $this->data['selected_program_id'], 
            'course_id' => $this->data['selected_course_id'], 
            'section_id' => $this->data['selected_section_id'], 
            'teacher_id' => $this->data['selected_teacher_id'], 
            'start_date' => $startDate, 
            'end_date' => $endDate 
        ]); 
         
        $timetableData = $this->fetchTimeTableData($requestData); 
         
        $this->data['timetable_data'] = $timetableData['data']; 
        $this->data['period_schedule'] = $timetableData['period_schedule']; 
 
        $this->data['week_dates'] = []; 
        if ($startDate && $endDate) { 
            $currentDate = \Carbon\Carbon::parse($startDate); 
            $endDateCarbon = \Carbon\Carbon::parse($endDate); 
             
            while ($currentDate->lte($endDateCarbon)) { 
                $dayKey = strtolower($currentDate->format('D')); 
                $this->data['week_dates'][$dayKey] = $currentDate->format('Y-m-d'); 
                $currentDate->addDay(); 
            } 
        } 
         
        return view(view_student.'.time_table.index', $this->data); 
    } 

    private function fetchTimeTableData(Request $request) 
    { 
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct); 
        $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
        $periodSchedule = []; 
        if ($request->term_id && $request->program_id && $request->university_program_id) {  
            $routineMapping = DB::table('adm_tran_routine_mapping') 
                ->where('term_id', $request->term_id) 
                ->where('program_id', $request->program_id)   
                ->where('university_program_id', $request->university_program_id)  
                ->where('is_active', 'y')  
                ->where('client_id', Auth::User()->client_id)  
                ->first(); 

            if ($routineMapping && $routineMapping->routine_tamplate_header_id) {  
                $periodSchedule = DB::table('adm_tran_routine_tamplate_details') 
                    ->where('routine_tamplate_header_id', $routineMapping->routine_tamplate_header_id) 
                    ->where('is_active', 'y') 
                    ->where('client_id', Auth::User()->client_id) 
                    ->orderBy('start_time') 
                    ->get() 
                    ->map(function($period) { 
                        return [ 
                            'period_id' => $period->routine_tamplate_details_id, 
                            'period_name' => $period->period_name, 
                            'start_time' => $period->start_time, 
                            'end_time' => $period->end_time,  
                            'duration' => $period->duration, 
                            'display_time' => date('h:i A', strtotime($period->start_time)) . ' - ' . date('h:i A', strtotime($period->end_time)) 
                        ];  
                    })  
                    ->toArray();  
            }  
        } 
 
        $query = DB::table('adm_tran_routine_mapping as rmap') 
                ->select( 
                    'r.date', 
                    'rd.day_name', 
                    'rtd.routine_tamplate_details_id', 
                    'rtd.period_name', 
                    'rtd.start_time', 
                    'rtd.end_time', 
                    'c.title', 
                    'c.course_code', 
                    'rhs.section_id', 
                    DB::raw("CASE 
                    WHEN up.name IS NULL OR up.name = '' 
                    THEN s.name 
                    ELSE CONCAT(up.name, ' : ', s.name) 
                    END AS section_name"), 
                ) 
                ->join('adm_tran_routine_tamplate_details as rtd', 'rtd.routine_tamplate_header_id', '=', 'rmap.routine_tamplate_header_id') 
                ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'rmap.university_program_id') 
                ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
                    $join->on('up.university_program_id', '=', 'upc.university_program_id');
                    if(!empty($parentChildAccount))
                    {
                        $join->whereIn('up.academic_struct_id',$parentChildAccount);
                    } 
                })
                ->join('courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id') 
                ->join('adm_tran_routine_header as rh', function ($join) { 
                    $join->on('rh.term_id', '=', 'rmap.term_id') 
                        ->on('rh.program_id', '=', 'rmap.program_id') 
                        ->on('rh.course_id', '=', 'c.id'); 
                }) 
                ->leftjoin('adm_tran_routine_header_group as rhg','rhg.routine_header_id','rh.routine_header_id')
                ->join('adm_tran_routine_header_section as rhs', 'rhs.routine_header_id', '=', 'rh.routine_header_id') 
                ->join('adm_mst_section as s', 's.section_id', '=', 'rhs.section_id') 
                ->join('adm_tran_routine as r', 'r.routine_header_id', '=', 'rh.routine_header_id') 
                ->join('adm_tran_routine_day as rd', function ($join) { 
                    $join->on('rd.routine_header_id', '=', 'rh.routine_header_id') 
                        ->whereRaw("rd.day_name = DATE_FORMAT(r.date, '%a')") 
                        ->whereRaw('rd.start_time BETWEEN rtd.start_time AND rtd.end_time'); 
                }) 
                ->where('rmap.client_id', Auth::User()->client_id);
 
        if (!empty($parentChildAccount)) {
            $query->whereIn('s.academic_struct_id', $parentChildAccount);
        }

        if ($request->term_id) { 
            $query->where('rmap.term_id', $request->term_id); 
        } 
 
        if ($request->university_program_id) { 
            $query->where('rmap.university_program_id', $request->university_program_id); 
        } 
 
        if ($request->program_id) { 
            $query->where('rmap.program_id', $request->program_id); 
        } 
 
        if ($request->start_date) { 
            $query->where('r.date', '>=', $request->start_date); 
        } 
 
        if ($request->end_date) { 
            $query->where('r.date', '<=', $request->end_date); 
        } 
 
        if ($request->course_id) { 
            $query->where('c.id', $request->course_id); 
        } 
 
        if ($request->section_id) { 
            if (!empty($parentChildAccount)) {
                $query->where('rhs.section_id', $request->section_id)
                    ->whereIn('s.academic_struct_id', $parentChildAccount);
            } else {
                $query->where('rhs.section_id', $request->section_id);
            }
        } 
 
        if ($request->period_id) { 
            $query->where('rtd.routine_tamplate_details_id', $request->period_id); 
        } 

        $query = $query->join('adm_tran_course_student as cs', function ($join) {$join->on('cs.course_id', '=', 'r.course_id')
                            ->on('cs.section_id', '=', 'rhs.section_id')
                            ->where(function ($query) {
                                $query->on('cs.group_id', '=', 'rhg.group_id')
                                      ->orWhereNull('cs.group_id');
                            })

                            ->orWhereNull('cs.course_id');
                      });
        $query =  $query->where('r.client_id',Auth::User()->client_id);
        $query =  $query->where('cs.user_id',$userId);     
                      
 
        $result = $query->groupBy('r.date', 'rd.day_name', 'rtd.period_name', 'rtd.start_time', 'rtd.end_time', 'rhs.section_id') 
                        ->orderBy('r.date') 
                        ->orderBy('rtd.start_time') 
                        ->get(); 
 
        $final = $result->groupBy('day_name')->map(function ($items, $dayName) { 
            return [ 
                'day'  => $dayName, 
                'date' => $items->first()->date, 
                'periods' => $items->groupBy('routine_tamplate_details_id')->map(function ($periodRows, $periodId) { 
                    return [ 
                        'period_id'   => $periodId, 
                        'period_name' => $periodRows->first()->period_name, 
                        'start_time'  => $periodRows->first()->start_time,  
                        'end_time'    => $periodRows->first()->end_time, 
                        'courses' => $periodRows->map(function ($row) { 
                            return [ 
                                'course_name' => $row->title, 
                                'course_code' => $row->course_code, 
                                'section_id'  => $row->section_id, 
                                'section_name' => $row->section_name 
                            ]; 
                        })->values() 
                    ]; 
                })->values() 
            ]; 
        })->values(); 
 
        return [ 
            'data' => $final, 
            'period_schedule' => $periodSchedule 
        ]; 
    } 

}