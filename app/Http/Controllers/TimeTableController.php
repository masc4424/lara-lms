<?php

namespace App\Http\Controllers;

use App\RoutineCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

use DataTables;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\OMPDetailsModel;
use App\Terms;
use App\RoutineModel;
use App\RoutineDayModel;
use App\OMPRoutineModel;
use App\ExaminationModel;
use App\City;
use App\Models\VenueModel;
use App\CommonModel;
use App\HolyDayCalendar;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;
use App\UniversityProgramModel;
use App\Models\RoutineHeaderSection;
use App\Models\RoutineHeaderGroup;
use App\RoutineTemplateHeaderModel;
use App\RoutineTemplateDetailsModel;
use App\RoutineMappingModel;
use App\AcademicStructModel;
use App\CourseUser;
use App\ClientSettingsValueModel;
use App\StudentAttendenceModel;

use App\AcademicStructureUserRoleModel;


class TimeTableController extends Controller
{
  
	public function index(Request $request)
	{
    $this->data['holidays'] = json_encode(HolyDayCalendar::getHolidaysForRoutine(Auth::User()->client_id));
    //$this->data['holidays'] = json_encode(['2025-01-01','2025-01-15']);
    $this->data['create_btn'] = '<div class="create-btn mt-8">Weekend - Sat, Sun <a href="javascript:void(0);">'. __('adminstaticword.Change').'</a></div>';
    $this->data['programs'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->get(['program_id','name']);
    $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    $this->data['courses'] = Course::getClientCourse();
    $firstCourse = $this->data['courses']->first();
    $this->data['selected_course_id'] = $firstCourse ? $firstCourse->id : null;

   
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    $this->data['departments'] = AcademicStructModel::where('client_id', Auth::user()->client_id)
      ->where('academic_type_id', 2)
      ->where('is_active', 'y')
      ->get(['academic_struct_id', 'name']);
    $firstTerm = $this->data['terms']->first();
    $this->data['selected_term_id'] = $firstTerm ? $firstTerm->term_id : null;


    $firstDepartment = $this->data['departments']->first();
    $this->data['selected_department_id'] = $firstDepartment ? $firstDepartment->academic_struct_id : null;
    //$this->data['sections'] = SectionModel::getClientSection();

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
    $this->data['selected_university_program_id'] = $firstUniversityProgram
        ? array_key_first($this->data['university_programs']->toArray())
        : null;


    $programsQuery = Course::join('adm_mst_university_program_course as upc', 'upc.mst_courses_id', 'courses.mst_courses_id')
        ->join('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', 'upc.university_program_course_id')
        ->join('adm_mst_program as p', 'p.program_id', 'upcs.program_id')
        ->where('courses.term_id', $term_id)
        ->where('p.is_active', 'y')
        ->orderBy('p.program_id', 'asc');

    $this->data['programs'] = $programsQuery->pluck('p.name', 'p.program_id');
    

    $firstProgram = $this->data['programs']->first();
    $this->data['selected_program_id'] = $firstProgram
        ? array_key_first($this->data['programs']->toArray())
        : null;


    $university_program_id = $this->data['selected_university_program_id'];

    $this->data['courses'] = Course::getCourseByTermOrUniversityProgram($university_program_id, $term_id);

    $firstCourse = collect($this->data['courses'])->first();
    if ($firstCourse) {
        if (is_array($this->data['courses'])) {
            $this->data['selected_course_id'] = array_key_first($this->data['courses']);
        } else {
            $this->data['selected_course_id'] = $firstCourse->id ?? null;
        }
    } else {
        $this->data['selected_course_id'] = null;
    }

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
        $firstSection = $course_sections->first();
        $this->data['selected_section_id'] = $firstSection
            ? array_key_first($course_sections->toArray())
            : null;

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
    $firstTeacher = $teachers->first();
    $this->data['selected_teacher_id'] = $firstTeacher ? array_key_first($teachers->toArray()) : null;
    // dd($this->data);
		return view(theme_admin.'.time_table.index', $this->data);
	}

    public function fetchTimeTable(Request $request) 
    {
        $ChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct); 
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct); 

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

        $result = DB::table('adm_tran_routine_mapping as rmap')
                ->select(
                    'r.date',
                    'rd.day_name',
                    'rtd.routine_tamplate_details_id',
                    'rtd.period_name',
                    'c.title',
                    'c.course_code'
                )
                ->join('adm_tran_routine_tamplate_details as rtd', 'rtd.routine_tamplate_header_id', '=', 'rmap.routine_tamplate_header_id')
                ->join('adm_mst_university_program_course as upc', 'upc.university_program_id', '=', 'rmap.university_program_id')
                ->join('courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
                ->join('adm_tran_routine_header as rh', function ($join) {
                    $join->on('rh.term_id', '=', 'rmap.term_id')
                        ->on('rh.program_id', '=', 'rmap.program_id')
                        ->on('rh.course_id', '=', 'c.id');
                })
                ->join('adm_tran_routine as r', 'r.routine_header_id', '=', 'rh.routine_header_id')
                ->join('adm_tran_routine_day as rd', function ($join) {
                    $join->on('rd.routine_header_id', '=', 'rh.routine_header_id')
                        ->whereRaw("rd.day_name = DATE_FORMAT(r.date, '%a')")
                        ->whereRaw('rd.start_time BETWEEN rtd.start_time AND rtd.end_time');
                })
                ->where('rmap.term_id', 1)
                ->where('rmap.university_program_id', 1)
                ->where('rmap.program_id', 1)
                ->where('rmap.client_id', 2)
                ->groupBy('r.date', 'rd.day_name', 'rtd.period_name')
                ->orderBy('rd.day_name')
                ->orderBy('rtd.period_name')
                ->get();

        $final = $result->groupBy('date')->map(function ($items, $date) {
          return [
            'date' => $date,
            'day'  => $items->first()->day_name,
            'periods' => $items->groupBy('routine_tamplate_details_id')->map(function ($periodRows, $periodId) {
              return [
                'period_id'   => $periodId,
                'period_name' => $periodRows->first()->period_name,
                'courses' => $periodRows->map(function ($row) {
                  return [
                    'course_name' => $row->title,
                    'course_code' => $row->course_code
                  ];
                })->values()
              ];
            })->values()
          ];
        })->values();

 
        return response()->json([ 
            'success' => true, 
            'data' => $final, 
            'period_schedule' => $periodSchedule 
        ]);
    }

  
    // public function create(Request $request)
    // {
    //     $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    //     $this->data['programs'] = ProgramModel::getClientProgram();
    //     $this->data['term_list'] = Terms::getClientTerms();
    //     $this->data['courses'] = Course::getClientCourse();
    //     $this->data['sections'] = SectionModel::getClientSection();
    //     $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    //     $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;
    //     $this->data['title'] = __('adminstaticword.New').' '.__('adminstaticword.TimeTable');
    //     $this->data['parent_title'] = __('adminstaticword.TimeTable');
    //     $this->data['route_list'] = route('timetable.index');
    //     $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    //     $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];
    //     $firstTerm = $this->data['terms']->first();
    //     $this->data['selected_term_id'] = $firstTerm ? $firstTerm->term_id : null;
    //     $this->data['templates'] = RoutineTemplateHeaderModel::join('adm_tran_routine_tamplate_details as td', 'td.routine_tamplate_header_id', '=', 'adm_tran_routine_tamplate_header.routine_tamplate_header_id')
    //                                 ->where('adm_tran_routine_tamplate_header.client_id', '=', Auth::user()->client_id)
    //                                 ->groupBy('adm_tran_routine_tamplate_header.routine_tamplate_header_id')
    //                                 ->get();
    //     $this->data['template_count'] = RoutineTemplateHeaderModel::where('client_id', '=', Auth::user()->client_id)->count();
    //     $this->data['venues'] = VenueModel::where('client_id',Auth::User()->client_id)->get();
        
    //     if($request->isMethod('post')){
            
    //         $data = [
    //             'term_id' => 'required',
    //             'program_id' => 'required',
    //             'university_program_id' => 'required',
    //             'course_id' => 'required',
    //             'allow_for_all_sections' => 'required',
    //             'section_id' => 'required_if:allow_for_all_sections,n',
    //             'instructor_id' => 'required',
    //             'class_mode' => 'required',
    //             'online_platform' => 'required_if:class_mode,on',
    //             'class_joining_link' => 'required_if:online_platform,3',
    //             'start_date' => 'required',
    //             'end_date' => 'required',
    //             'routine_tamplate_header_id' => 'required',
    //             'selected_periods_data' => 'required'
    //         ];
            
    //         $validator = Validator::make($request->all(), $data, []);
            
    //         $selectedPeriods = json_decode($request->input('selected_periods_data'), true);
    //         if (empty($selectedPeriods)) {
    //             $validator->after(function ($validator) {
    //                 $validator->errors()->add('selected_periods_data', 'Please select at least one time slot from the timetable template.');
    //             });
    //         }
            
    //         if ($request->input('class_mode') == 'on' && $request->input('online_platform') == '3' && !$request->input('class_joining_link')) {
    //             $validator->after(function ($validator) {
    //                 $validator->errors()->add('class_joining_link', 'Class joining link is required for custom online platform.');
    //             });
    //         }
            
    //         $omp_details_id = OMPDetailsModel::where('client_id',Auth::user()->client_id)
    //             ->where('is_active','y')
    //             ->where('omp_id',$request->online_platform)
    //             ->count();
            
    //         if(($request->input('class_mode') != 'off' && $request->input('online_platform') == '1') && ($omp_details_id == 0)) {
    //             $validator->after(function ($validator){
    //                 $validator->errors()->add('OMP', 'OMP details Missing');
    //             });
    //         }
            
    //         if($validator->fails()) {
    //             if($request->ajax()) {
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Validation failed',
    //                     'errors' => $validator->errors()
    //                 ], 422);
    //             }
    //             return back()->withErrors($validator)->withInput();
    //         }
            
    //         DB::beginTransaction();
    //         try {
    //             $existingMapping = RoutineMappingModel::where('term_id', $request->term_id)
    //                 ->where('program_id', $request->program_id)
    //                 ->where('university_program_id', $request->university_program_id)
    //                 ->where('client_id', Auth::user()->client_id)
    //                 ->where('is_active', 'y')
    //                 ->first();
                
    //             $mappingId = null;
    //             if ($existingMapping) {
    //                 $existingMapping->routine_tamplate_header_id = $request->routine_tamplate_header_id;
    //                 $existingMapping->updated_by = Auth::user()->id;
    //                 $existingMapping->updated_at = now();
    //                 $existingMapping->save();
    //                 $mappingId = $existingMapping->routine_mapping_id;
    //             } else {
    //                 $mappingData = [
    //                     'term_id' => $request->term_id,
    //                     'program_id' => $request->program_id,
    //                     'university_program_id' => $request->university_program_id,
    //                     'routine_tamplate_header_id' => $request->routine_tamplate_header_id,
    //                     'client_id' => Auth::user()->client_id,
    //                     'is_active' => 'y',
    //                     'created_by' => Auth::user()->id
    //                 ];
                    
    //                 $mappingId = RoutineMappingModel::insertGetId($mappingData);
    //             }
                
    //             if (!$mappingId) {
    //                 throw new \Exception('Failed to create/update routine mapping');
    //             }
                
    //             $template = RoutineTemplateHeaderModel::find($request->routine_tamplate_header_id);
    //             $periods = RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $request->routine_tamplate_header_id)
    //                 ->where('is_active', 'y')
    //                 ->orderBy('start_time', 'asc')
    //                 ->get();
                
    //             $periodLookup = [];
    //             foreach ($periods as $period) {
    //                 $periodLookup[$period->routine_tamplate_details_id] = [
    //                     'name' => $period->period_name,
    //                     'start_time' => $period->start_time,
    //                     'end_time' => $period->end_time,
    //                     'duration' => $period->duration
    //                 ];
    //             }
                
    //             $selectedPeriods = json_decode($request->input('selected_periods_data'), true);
                
    //             $successCount = 0;
    //             $failedCount = 0;
    //             $errors = [];
                
    //             $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date);
    //             $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date);
                
    //             $dayMap = [
    //                 'sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3, 
    //                 'thu' => 4, 'fri' => 5, 'sat' => 6
    //             ];
    //             $reverseDayMap = array_flip($dayMap);
                
    //             $sections = [];
    //             if ($request->allow_for_all_sections == 'y') {
    //                 $course_sections = CourseUser::from('adm_trn_course_user as cu')
    //                     ->select([
    //                         'up.university_program_id',
    //                         'cu.course_user_id',
    //                         'cu.section_id',
    //                         DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"),
    //                     ])
    //                     ->join('adm_mst_section as sec', 'cu.section_id', '=', 'sec.section_id')
    //                     ->leftJoin('users', 'users.id', '=', 'cu.user_id')
    //                     ->leftjoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
    //                     ->where('cu.client_id', Auth::user()->client_id)
    //                     ->where('cu.course_id', $request->course_id)
    //                     ->where(function($q) {
    //                         $q->where('users.status', 1)
    //                             ->orWhereNull('cu.user_id');
    //                     })
    //                     ->groupBy('cu.section_id', 'cu.university_program_id')
    //                     ->get();
                    
    //                 $sections = $course_sections->pluck('section_id')->all();
    //             } else {
    //                 $sections = $request->section_id;
    //             }
                
    //             $group_ids = $request->group_id ?: [];
                
    //             $omp_details_id = null;
    //             if ($request->input('class_mode') == 'on' && $request->input('online_platform') == '1') {
    //                 $omp_details = OMPDetailsModel::where('client_id', Auth::user()->client_id)
    //                     ->where('is_active', 'y')
    //                     ->where('omp_id', $request->online_platform)
    //                     ->first();
    //                 $omp_details_id = $omp_details ? $omp_details->omp_details_id : null;
    //             }
                
    //             $description = Course::find($request->course_id)->title ?? 'Timetable Class';
    //             // dd(123);
    //             foreach ($selectedPeriods as $selectedPeriod) {
    //                 $dayCode = $selectedPeriod['day_code'];
    //                 $periodId = $selectedPeriod['period_id'];
                    
    //                 if (!isset($periodLookup[$periodId])) {
    //                     $failedCount++;
    //                     continue;
    //                 }
                    
    //                 $periodInfo = $periodLookup[$periodId];
    //                 $dayNumber = $dayMap[$dayCode];
                    
    //                 $currentDate = $startDate->copy();
    //                 $datesForDay = [];
                    
    //                 while ($currentDate->lte($endDate)) {
    //                     if ($currentDate->dayOfWeek == $dayNumber) {
    //                         $datesForDay[] = $currentDate->copy();
    //                     }
    //                     $currentDate->addDay();
    //                 }
                    
    //                 foreach ($datesForDay as $date) {
    //                     try {
    //                         // dd(123);
    //                         $saveData = [
    //                             'routine_type' => $request->class_mode,
    //                             'online_platform' => $request->online_platform,
    //                             'category_id' => null, 
    //                             'program_id' => $request->program_id,
    //                             'routine_categories' => 'Classes',
    //                             'term_id' => $request->term_id,
    //                             'course_id' => $request->course_id,
    //                             'user_id' => $request->instructor_id,
    //                             'class_joining_link' => $request->class_joining_link,
    //                             'is_repeat' => 'n', 
    //                             'start_date' => $date->format('Y-m-d'),
    //                             'end_date' => $date->format('Y-m-d'),
    //                             'duration' => $periodInfo['duration'],
    //                             'location' => $request->input('location'),
    //                             'description' => $description,
    //                             'omp_details_id' => $omp_details_id,
    //                             'client_id' => Auth::User()->client_id,
    //                             'created_by' => Auth::User()->id,
    //                             'created_at' => now(),
    //                             'updated_at' => now(),
    //                         ];
    //                         // dd($saveData);
                            
    //                         $routineInsertId = RoutineHeaderModel::insertGetId($saveData);
    //                         // dd($routineInsertId);
                            
    //                         if (!$routineInsertId) {
    //                             $failedCount++;
    //                             continue;
    //                         }
                            
    //                         $time = strtotime($periodInfo['start_time']);
    //                         $start_time = date("H:i:s", strtotime($periodInfo['start_time'] . ' +1 seconds'));
    //                         $end_time = date("H:i:s", strtotime('+' . $periodInfo['duration'] . ' minutes -1 seconds', $time));
                            
    //                         $routineDayData = [
    //                             'routine_header_id' => $routineInsertId,
    //                             'day_name' => $dayCode,
    //                             'start_time' => $start_time,
    //                             'duration' => $periodInfo['duration'],
    //                             'end_time' => $end_time,
    //                             'user_id' => $request->instructor_id,
    //                             'client_id' => Auth::User()->client_id,
    //                             'description' => $description,
    //                             'is_active' => 'y',
    //                             'created_by' => Auth::User()->id,
    //                             'created_at' => now(),
    //                         ];
                            
    //                         RoutineDayModel::create($routineDayData);
                            
    //                         $input_data = [];
    //                         foreach ($sections as $section_id) {
    //                             $sec_id = explode(',', $section_id);
    //                             $input_data[] = [
    //                                 'routine_header_id' => $routineInsertId,
    //                                 'section_id' => $sec_id[0],
    //                                 'university_program_id' => isset($sec_id[1]) && !empty($sec_id[1]) ? $sec_id[1] : null,
    //                                 'created_by' => Auth::User()->id
    //                             ];
    //                         }
                            
    //                         if (!empty($input_data)) {
    //                             RoutineHeaderSection::insert($input_data);
    //                         }
                            
    //                         $group_input_data = [];
    //                         foreach ($group_ids as $gp) {
    //                             $group_input_data[] = [
    //                                 'routine_header_id' => $routineInsertId,
    //                                 'group_id' => $gp,
    //                                 'created_by' => Auth::User()->id
    //                             ];
    //                         }
                            
    //                         if (!empty($group_input_data)) {
    //                             RoutineHeaderGroup::insert($group_input_data);
    //                         }
    //                         // dd(123);
    //                         $result = RoutineHeaderModel::conflictCheck($routineInsertId);
                            
    //                         if ($result[0]->is_confict > 0) {
    //                             DB::table('adm_tran_routine_header_section')
    //                                 ->where('routine_header_id', $routineInsertId)
    //                                 ->delete();
    //                             DB::table('adm_tran_routine_header')
    //                                 ->where('routine_header_id', $routineInsertId)
    //                                 ->delete();
                                
    //                             $failedCount++;
    //                             $getConflictDetails = RoutineHeaderModel::getConflictDetails($result[0]->routine_header_id);
                                
    //                             $errors[] = [
    //                                 'period' => $periodInfo['name'],
    //                                 'day' => $selectedPeriod['day_name'],
    //                                 'date' => $date->format('d-m-Y'),
    //                                 'time' => substr($periodInfo['start_time'], 0, 5) . ' - ' . substr($periodInfo['end_time'], 0, 5),
    //                                 'conflict_details' => $getConflictDetails
    //                             ];
    //                         } else {
    //                             $this->CreateRoutineByInsertId($routineInsertId);
    //                             $successCount++;
    //                             ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);
    //                             ActivityLog::create_activity_log('create', 'Routine Day', '-100');
    //                             ActivityLog::create_activity_log('create', 'Routine Header Section', '-100');
    //                         }
                            
    //                     } catch (\Exception $e) {
    //                         $failedCount++;
    //                         $errors[] = [
    //                             'period' => $periodInfo['name'],
    //                             'day' => $selectedPeriod['day_name'],
    //                             'date' => $date->format('d-m-Y'),
    //                             'error' => $e->getMessage()
    //                         ];
    //                     }
    //                 }
    //             }
                
    //             DB::commit();
                
    //             // Prepare response
    //             if ($successCount > 0) {
    //                 // dd(123);
    //                 $message = "Successfully created {$successCount} routine(s).";
                    
    //                 if ($failedCount > 0) {
    //                     $message .= " {$failedCount} routine(s) failed due to conflicts or errors.";
                        
    //                     if (!empty($errors)) {
    //                         $errorDetails = [];
    //                         foreach ($errors as $error) {
    //                             if (isset($error['conflict_details'])) {
    //                                 $conflict = $error['conflict_details'];
    //                                 $errorDetails[] = "Conflict for {$error['period']} on {$error['day']} ({$error['date']}) at {$error['time']}: " .
    //                                                 "Term: {$conflict->term_name}, Course: {$conflict->course_name}, " .
    //                                                 "Section: {$conflict->section_names}, Faculty: {$conflict->full_name}";
    //                             } else {
    //                                 $errorDetails[] = "Error for {$error['period']} on {$error['day']} ({$error['date']}): " . $error['error'];
    //                             }
    //                         }
                            
    //                         if ($request->ajax()) {
    //                             return response()->json([
    //                                 'success' => true,
    //                                 'message' => $message,
    //                                 'warnings' => $errorDetails,
    //                                 'success_count' => $successCount,
    //                                 'failed_count' => $failedCount,
    //                                 'redirect_url' => route('timetable.index')
    //                             ]);
    //                         }
    //                     }
    //                 }
                    
    //                 if ($request->ajax()) {
    //                     return response()->json([
    //                         'success' => true,
    //                         'message' => $message,
    //                         'success_count' => $successCount,
    //                         'failed_count' => $failedCount,
    //                         'redirect_url' => route('timetable.index')
    //                     ]);
    //                 }
                    
    //                 Session::flash('success', $message);
    //                 return redirect()->route('timetable.index');
                    
    //             } else {
    //                 // dd(123);
    //                 DB::rollback();
                    
    //                 $errorMessage = "Failed to create any routines.";
    //                 if (!empty($errors)) {
    //                     $errorDetails = [];
    //                     foreach ($errors as $error) {
    //                         if (isset($error['conflict_details'])) {
    //                             $conflict = $error['conflict_details'];
    //                             $errorDetails[] = "All selected time slots have conflicts: " .
    //                                             "Term: {$conflict->term_name}, Course: {$conflict->course_name}, " .
    //                                             "Section: {$conflict->section_names}, Faculty: {$conflict->full_name}";
    //                         }
    //                     }
    //                     $errorMessage .= " " . implode(' ', array_unique($errorDetails));
    //                 }
                    
    //                 if ($request->ajax()) {
    //                     return response()->json([
    //                         'success' => false,
    //                         'message' => $errorMessage
    //                     ], 200);
    //                 }
                    
    //                 $validator->after(function ($validator) use ($errorMessage) {
    //                     $validator->errors()->add('timetable', $errorMessage);
    //                 });
                    
    //                 return back()->withErrors($validator)->withInput();
    //             }
                
    //         } catch (\Exception $e) {
    //             DB::rollback();
                
    //             if ($request->ajax()) {
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Error creating timetable: ' . $e->getMessage()
    //                 ], 500);
    //             }
                
    //             return back()->withErrors(['timetable' => 'Error creating timetable: ' . $e->getMessage()])->withInput();
    //         }
    //     }
        
    //     return view(theme_admin.'.time_table.create',$this->data);
    // }

    public function create(Request $request)
{
    $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->get();
    $this->data['programs'] = ProgramModel::getClientProgram();
    $this->data['term_list'] = Terms::getClientTerms();
    $this->data['courses'] = Course::getClientCourse();
    $this->data['sections'] = SectionModel::getClientSection();
    $this->data['weekdays'] = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
    $this->data['lest_term_id'] = $lest_term_id = Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->count() ? Terms::where('client_id', Auth::user()->client_id)->where('is_active', 'y')->orderBy('ordering_key', 'DESC')->first()->term_id : -1;
    $this->data['title'] = __('adminstaticword.New') . ' ' . __('adminstaticword.TimeTable');
    $this->data['parent_title'] = __('adminstaticword.TimeTable');
    $this->data['route_list'] = route('timetable.index');
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
    $this->data['weekdays'] = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
    $firstTerm = $this->data['terms']->first();
    $this->data['selected_term_id'] = $firstTerm ? $firstTerm->term_id : null;
    $this->data['templates'] = RoutineTemplateHeaderModel::join('adm_tran_routine_tamplate_details as td', 'td.routine_tamplate_header_id', '=', 'adm_tran_routine_tamplate_header.routine_tamplate_header_id')
        ->where('adm_tran_routine_tamplate_header.client_id', '=', Auth::user()->client_id)
        ->groupBy('adm_tran_routine_tamplate_header.routine_tamplate_header_id')
        ->get();
    $this->data['template_count'] = RoutineTemplateHeaderModel::where('client_id', '=', Auth::user()->client_id)->count();
    $this->data['venues'] = VenueModel::where('client_id', Auth::User()->client_id)->get();

    if ($request->isMethod('post')) {

        $data = [
            'term_id' => 'required',
            'program_id' => 'required',
            'university_program_id' => 'required',
            'course_id' => 'required',
            'allow_for_all_sections' => 'required',
            'section_id' => 'required_if:allow_for_all_sections,n',
            'instructor_id' => 'required',
            'class_mode' => 'required',
            'online_platform' => 'required_if:class_mode,on',
            'class_joining_link' => 'required_if:online_platform,3',
            'start_date' => 'required',
            'end_date' => 'required',
            'routine_tamplate_header_id' => 'required',
            'selected_periods_data' => 'required'
        ];

        $validator = Validator::make($request->all(), $data, []);

        $selectedPeriods = json_decode($request->input('selected_periods_data'), true);
        if (empty($selectedPeriods)) {
            $validator->after(function ($validator) {
                $validator->errors()->add('selected_periods_data', 'Please select at least one time slot from the timetable template.');
            });
        }

        if ($request->input('class_mode') == 'on' && $request->input('online_platform') == '3' && !$request->input('class_joining_link')) {
            $validator->after(function ($validator) {
                $validator->errors()->add('class_joining_link', 'Class joining link is required for custom online platform.');
            });
        }

        $omp_details_id = OMPDetailsModel::where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->where('omp_id', $request->online_platform)
            ->count();

        if (($request->input('class_mode') != 'off' && $request->input('online_platform') == '1') && ($omp_details_id == 0)) {
            $validator->after(function ($validator) {
                $validator->errors()->add('OMP', 'OMP details Missing');
            });
        }

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Create or update routine mapping
            $existingMapping = RoutineMappingModel::where('term_id', $request->term_id)
                ->where('program_id', $request->program_id)
                ->where('university_program_id', $request->university_program_id)
                ->where('client_id', Auth::user()->client_id)
                ->where('is_active', 'y')
                ->first();

            $mappingId = null;
            if ($existingMapping) {
                $existingMapping->routine_tamplate_header_id = $request->routine_tamplate_header_id;
                $existingMapping->updated_by = Auth::user()->id;
                $existingMapping->updated_at = now();
                $existingMapping->save();
                $mappingId = $existingMapping->routine_mapping_id;
            } else {
                $mappingData = [
                    'term_id' => $request->term_id,
                    'program_id' => $request->program_id,
                    'university_program_id' => $request->university_program_id,
                    'routine_tamplate_header_id' => $request->routine_tamplate_header_id,
                    'client_id' => Auth::user()->client_id,
                    'is_active' => 'y',
                    'created_by' => Auth::user()->id
                ];

                $mappingId = RoutineMappingModel::insertGetId($mappingData);
            }

            if (!$mappingId) {
                throw new \Exception('Failed to create/update routine mapping');
            }

            // Get template details
            $template = RoutineTemplateHeaderModel::find($request->routine_tamplate_header_id);
            $periods = RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $request->routine_tamplate_header_id)
                ->where('is_active', 'y')
                ->orderBy('start_time', 'asc')
                ->get();

            $periodLookup = [];
            foreach ($periods as $period) {
                $periodLookup[$period->routine_tamplate_details_id] = [
                    'name' => $period->period_name,
                    'start_time' => $period->start_time,
                    'end_time' => $period->end_time,
                    'duration' => $period->duration
                ];
            }

            $selectedPeriods = json_decode($request->input('selected_periods_data'), true);

            if (empty($selectedPeriods)) {
                throw new \Exception('No time slots selected');
            }

            $successCount = 0;
            $failedCount = 0;
            $errors = [];

            // Parse dates
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date);
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date);

            // Get sections
            $sections = [];
            if ($request->allow_for_all_sections == 'y') {
                $course_sections = CourseUser::from('adm_trn_course_user as cu')
                    ->select([
                        'up.university_program_id',
                        'cu.course_user_id',
                        'cu.section_id',
                        DB::raw("CONCAT(sec.section_id, ',', COALESCE(up.university_program_id, ',')) AS section_id"),
                    ])
                    ->join('adm_mst_section as sec', 'cu.section_id', '=', 'sec.section_id')
                    ->leftJoin('users', 'users.id', '=', 'cu.user_id')
                    ->leftjoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
                    ->where('cu.client_id', Auth::user()->client_id)
                    ->where('cu.course_id', $request->course_id)
                    ->where(function ($q) {
                        $q->where('users.status', 1)
                            ->orWhereNull('cu.user_id');
                    })
                    ->groupBy('cu.section_id', 'cu.university_program_id')
                    ->get();

                $sections = $course_sections->pluck('section_id')->all();
            } else {
                $sections = $request->section_id;
            }

            $group_ids = $request->group_id ?: [];

            // Get OMP details
            $omp_details_id = null;
            if ($request->input('class_mode') == 'on' && $request->input('online_platform') == '1') {
                $omp_details = OMPDetailsModel::where('client_id', Auth::user()->client_id)
                    ->where('is_active', 'y')
                    ->where('omp_id', $request->online_platform)
                    ->first();
                $omp_details_id = $omp_details ? $omp_details->omp_details_id : null;
            }

            $description = Course::find($request->course_id)->title ?? 'Timetable Class';

            // ================ CREATE SINGLE ROUTINE HEADER ================
            $saveData = [
                'routine_type' => $request->class_mode,
                'online_platform' => $request->online_platform,
                'category_id' => null,
                'program_id' => $request->program_id,
                'routine_categories' => 'Classes',
                'term_id' => $request->term_id,
                'course_id' => $request->course_id,
                'user_id' => $request->instructor_id,
                'class_joining_link' => $request->class_joining_link,
                'is_repeat' => 'y', // Recurring schedule
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'duration' => null, // Duration handled at day level
                'location' => $request->input('location'),
                'description' => $description,
                'omp_details_id' => $omp_details_id,
                'client_id' => Auth::User()->client_id,
                'created_by' => Auth::User()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $routineInsertId = RoutineHeaderModel::insertGetId($saveData);

            if (!$routineInsertId) {
                throw new \Exception('Failed to create routine header');
            }
            // ================ END SINGLE ROUTINE HEADER ================

            // Create day entries for all selected periods
            foreach ($selectedPeriods as $selectedPeriod) {
                $dayCode = $selectedPeriod['day_code'];
                $periodId = $selectedPeriod['period_id'];

                if (!isset($periodLookup[$periodId])) {
                    $failedCount++;
                    $errors[] = [
                        'period_id' => $periodId,
                        'day' => $selectedPeriod['day_name'],
                        'error' => 'Period not found'
                    ];
                    continue;
                }

                $periodInfo = $periodLookup[$periodId];

                $time = strtotime($periodInfo['start_time']);
                $start_time = date("H:i:s", strtotime($periodInfo['start_time'] . ' +1 seconds'));
                $end_time = date("H:i:s", strtotime('+' . $periodInfo['duration'] . ' minutes -1 seconds', $time));

                $routineDayData = [
                    'routine_header_id' => $routineInsertId,
                    'day_name' => $dayCode,
                    'start_time' => $start_time,
                    'duration' => $periodInfo['duration'],
                    'end_time' => $end_time,
                    'user_id' => $request->instructor_id,
                    'client_id' => Auth::User()->client_id,
                    'description' => $description,
                    'is_active' => 'y',
                    'created_by' => Auth::User()->id,
                    'created_at' => now(),
                ];

                try {
                    RoutineDayModel::create($routineDayData);
                    $successCount++;
                } catch (\Exception $e) {
                    $failedCount++;
                    $errors[] = [
                        'period' => $periodInfo['name'],
                        'day' => $selectedPeriod['day_name'],
                        'error' => $e->getMessage()
                    ];
                }
            }

            // If no day entries were created successfully, rollback
            if ($successCount === 0) {
                throw new \Exception('Failed to create any day schedules');
            }

            // Add section mappings (once for the single routine header)
            $input_data = [];
            foreach ($sections as $section_id) {
                $sec_id = explode(',', $section_id);
                $input_data[] = [
                    'routine_header_id' => $routineInsertId,
                    'section_id' => $sec_id[0],
                    'university_program_id' => isset($sec_id[1]) && !empty($sec_id[1]) ? $sec_id[1] : null,
                    'created_by' => Auth::User()->id,
                    'created_at' => now(),
                ];
            }

            if (!empty($input_data)) {
                RoutineHeaderSection::insert($input_data);
            }

            $group_input_data = [];
            foreach ($group_ids as $gp) {
                $group_input_data[] = [
                    'routine_header_id' => $routineInsertId,
                    'group_id' => $gp,
                    'created_by' => Auth::User()->id,
                    'created_at' => now(),
                ];
            }

            if (!empty($group_input_data)) {
                RoutineHeaderGroup::insert($group_input_data);
            }

            // Check for conflicts for the entire timetable
            $result = RoutineHeaderModel::conflictCheck($routineInsertId);

            if ($result && count($result) > 0 && $result[0]->is_confict > 0) {
                DB::rollback();

                $getConflictDetails = RoutineHeaderModel::getConflictDetails($result[0]->routine_header_id);
                $conflictMessage = "Time table creation failed due to conflicts: ";

                if ($getConflictDetails) {
                    $conflictMessage .= "Term: {$getConflictDetails->term_name}, Course: {$getConflictDetails->course_name}, " .
                        "Section: {$getConflictDetails->section_names}, Faculty: {$getConflictDetails->full_name}";
                } else {
                    $conflictMessage .= "Conflict detected but details not available.";
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $conflictMessage
                    ], 200);
                }

                $validator->after(function ($validator) use ($conflictMessage) {
                    $validator->errors()->add('timetable', $conflictMessage);
                });

                return back()->withErrors($validator)->withInput();
            }

            $this->CreateRoutineByInsertId($routineInsertId);

            DB::commit();

            ActivityLog::create_activity_log('create', 'Routine Header', $routineInsertId);
            ActivityLog::create_activity_log('create', 'Routine Day', '-100');
            ActivityLog::create_activity_log('create', 'Routine Header Section', '-100');

            $message = "Successfully created timetable with {$successCount} schedule(s).";

            if ($failedCount > 0) {
                $message .= " {$failedCount} schedule(s) failed to create.";

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'warnings' => $errors,
                        'success_count' => $successCount,
                        'failed_count' => $failedCount,
                        'redirect_url' => route('timetable.index')
                    ]);
                }

                Session::flash('warning', $message);
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => $message,
                        'success_count' => $successCount,
                        'redirect_url' => route('timetable.index')
                    ]);
                }

                Session::flash('success', $message);
            }

            return redirect()->route('timetable.index');
        } catch (\Exception $e) {
            DB::rollback();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating timetable: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['timetable' => 'Error creating timetable: ' . $e->getMessage()])->withInput();
        }
    }

    return view(theme_admin . '.time_table.create', $this->data);
}

    public function CreateRoutineByInsertId($routineInsertId)
    {

    
            
        /* Insert Routine data */
        DB::statement("
        INSERT INTO adm_tran_routine(
            routine_header_id
            ,routine_type
            ,online_platform
            ,routine_categories
            ,program_id
            ,course_id
            ,category_id
            
            ,user_id
            ,class_joining_link
            ,location
            ,description
            ,client_id
            ,date
            ,start_time
            ,end_time
            ,created_by
            )

            SELECT
            t1.routine_header_id,
            t1.routine_type,
            t1.online_platform,
            t1.routine_categories,
            t1.program_id,
            t1.course_id,
            t1.category_id,
            t1.user_id,
            t1.class_joining_link,
            t1.location,
            t1.description,
            t1.client_id,
            DATE_ADD(
            t1.start_date,
            INTERVAL(t2.id -1) DAY
            ) AS dt,
            DATE_ADD(
            rd.start_time,
            INTERVAL 1 MINUTE
            ) AS start_time,
            rd.end_time,
            t1.created_by
            FROM
            adm_tran_routine_header AS t1
            JOIN adm_incr AS t2
            ON
            t2.id <= DATEDIFF(t1.end_date, t1.start_date) + 1
            JOIN adm_tran_routine_day AS rd
            ON
            rd.routine_header_id = t1.routine_header_id AND LOWER(
            DATE_FORMAT(
                DATE_ADD(
                    t1.start_date,
                    INTERVAL(t2.id -1) DAY
                ),
                '%a'
            )
            ) = LOWER(rd.day_name)
            WHERE
            t1.routine_header_id = $routineInsertId
            ORDER BY
            `dt` ASC;"
        );

        return true;
            
    }
  
  public function checkExistingMapping(Request $request)
  {
    try {
        $termId = $request->input('term_id');
        $programId = $request->input('program_id');
        $universityProgramId = $request->input('university_program_id');
        
        if (!$termId || !$programId || !$universityProgramId) {
            return response()->json([
                'success' => false,
                'message' => 'Missing required parameters'
            ]);
        }
        
        $existingMapping = RoutineMappingModel::where('term_id', $termId)
            ->where('program_id', $programId)
            ->where('university_program_id', $universityProgramId)
            ->where('client_id', Auth::user()->client_id)
            ->where('is_active', 'y')
            ->first();
        
        if ($existingMapping) {
            $template = RoutineTemplateHeaderModel::find($existingMapping->routine_tamplate_header_id);
            
            return response()->json([
                'success' => true,
                'exists' => true,
                'mapping' => [
                    'id' => $existingMapping->routine_mapping_id,
                    'template_id' => $existingMapping->routine_tamplate_header_id,
                    'template_name' => $template ? $template->name : 'Unknown Template'
                ],
                'message' => 'A timetable mapping already exists for these selections.'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'exists' => false,
            'message' => 'No existing timetable mapping found.'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error checking existing mapping: ' . $e->getMessage()
        ]);
    }
  }

  public function getTemplateDetails(Request $request)
  {
    try {
        $templateId = $request->input('template_id');
        
        if (!$templateId) {
            return response()->json([
                'success' => false,
                'message' => 'Template ID is required'
            ]);
        }
        
        // Get template header with days
        $template = RoutineTemplateHeaderModel::find($templateId);
        
        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'Template not found'
            ]);
        }
        
        // Get template periods sorted by start_time
        $periods = RoutineTemplateDetailsModel::where('routine_tamplate_header_id', $templateId)
            ->where('is_active', 'y')
            ->orderBy('start_time', 'asc')
            ->get(['routine_tamplate_details_id', 'period_name', 'start_time', 'end_time', 'duration']);
        
        // Get active days from template
        $activeDays = [];
        $dayColumns = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
        $dayNames = [
            'sun' => 'Sunday',
            'mon' => 'Monday', 
            'tue' => 'Tuesday',
            'wed' => 'Wednesday',
            'thu' => 'Thursday',
            'fri' => 'Friday',
            'sat' => 'Saturday'
        ];
        
        foreach ($dayColumns as $day) {
            if ($template->$day === 'y') {
                $activeDays[$day] = $dayNames[$day];
            }
        }
        
        // Format periods data
        $formattedPeriods = $periods->map(function($period) {
            return [
                'id' => $period->routine_tamplate_details_id,
                'name' => $period->period_name,
                'start_time' => substr($period->start_time, 0, 5), // HH:MM
                'end_time' => substr($period->end_time, 0, 5), // HH:MM
                'duration' => $period->duration
            ];
        });
        
        return response()->json([
            'success' => true,
            'template' => [
                'id' => $template->routine_tamplate_header_id,
                'name' => $template->name
            ],
            'periods' => $formattedPeriods,
            'activeDays' => $activeDays,
            'totalPeriods' => $periods->count(),
            'totalActiveDays' => count($activeDays)
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading template: ' . $e->getMessage()
        ]);
    }
  }


        
	 public function slotCreate()
	{
		return response()->view(theme_admin.'.time_table_template.slot_create');
	}

	


}

