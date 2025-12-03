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
		return view(theme_admin.'.time_table.index', $this->data);
	}
    public function create(Request $request)
	{

      $this->data['weekdays'] = ['mon','tue','wed','thu','fri','sat','sun'];

      return view(theme_admin.'.time_table_template.create',$this->data);
    
		
	}
        
	 public function slotCreate()
	{
		return response()->view(theme_admin.'.time_table_template.slot_create');
	}

	


}

