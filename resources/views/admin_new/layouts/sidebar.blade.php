


<ul class="menu-inner py-1">
  <!-- Dashboards -->
  <li class="menu-item {{ Nav::isRoute('admin.index') }}">
    <a href="{{route('admin.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-dashboard"></i>
      <div data-i18n="{{ __('adminstaticword.Dashboard') }}">{{ __('adminstaticword.Dashboard') }}</div>
    </a>
  </li>
  @if(permissionCheck(['client.index','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('client', 1, 'active open') }}">
    <a href="{{route('client.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-sitemap"></i>
      <div data-i18n="{{ __('adminstaticword.Client') }}">{{ __('adminstaticword.Client') }}</div>
    </a>
  </li>
  @endif
  @if(permissionCheck(['access_module.index','access_module.view']))
  <li class="menu-item {{ Nav::hasSegment('access_module-index') }}">
    <a href="{{route('access_module.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-sitemap"></i>
      <div data-i18n="{{ __('adminstaticword.AccessModule') }}">{{ __('adminstaticword.AccessModule') }}</div>
    </a>
  </li>
  @endif
  @if(permissionCheck(['package.index','package.add','package.edit']))
  <li class="menu-item {{ Nav::hasSegment('package-index') }}">
    <a href="{{route('package.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-sitemap"></i>
      <div data-i18n="{{ __('adminstaticword.Package') }}">{{ __('adminstaticword.Package') }}</div>
    </a>
  </li>
  @endif
  <!-- Setup -->
  @if(permissionCheck(['step_of_lms_list','master_setup_examination','master_setup_question_difficulty','master_setup_question_categories','master_setup_gender','master_setup_section','master_setup_question_type','master_setup_holiday_type','master_setup_routine_categories','master_setup_course_categories','master_setup_degree_type','master_setup_result_formate_header','client_settings','venue_list','master_setup_partial_mark_rules','bulk_assign_grading_scheme', 'timetable_template_index', 'All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['setup','faq'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-settings"></i>
      <div data-i18n="{{ __('adminstaticword.Setup') }}">{{ __('adminstaticword.Setup') }}</div>
    </a>
    <ul class="menu-sub">

      <!-- Configuration Checklist -->
      @if(permissionCheck(['step_of_lms_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('configuration-checklist', 2, 'active open') }}">
        <a href="{{route('data_information.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-list-check"></i>
          <div data-i18n="{{ __('adminstaticword.data_information') }}">{{ __('adminstaticword.data_information') }}</div>
        </a>
      </li>
      @endif

      <!-- Master Setup -->
      @if(permissionCheck(['master_setup_examination','master_setup_question_difficulty','master_setup_question_categories','master_setup_gender','master_setup_section','master_setup_question_type','master_setup_holiday_type','master_setup_degree_type','master_setup_result_formate_header','master_setup_routine_categories','master_setup_course_categories','master_setup_partial_mark_rules','master_setup_file_format','bulk_assign_grading_scheme','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['master-setup','faq_create','faq_edit','master_setupfaq_details'], 2, 'active open') }}">
        <a href="{{route('master_setup.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-settings"></i>
          <div data-i18n="{{ __('adminstaticword.master_setup') }}">{{ __('adminstaticword.master_setup') }}</div>
        </a>
      </li>
      @endif

      <!-- Semester -->
      @if(permissionCheck(['semester_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('semester', 2, 'active open') }}">
        <a href="{{route('courseprogram.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-stack-2"></i>
          <div data-i18n="{{ __('adminstaticword.Semester') }}">{{ __('adminstaticword.Semester') }}</div>
        </a>
      </li>
      @endif
      
      <!-- Venue -->
      @if(permissionCheck(['venue_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('venue', 2, 'active open') }}">
        <a href="{{route('venue.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Venue') }}">{{ __('adminstaticword.Venue') }} </div>
        </a>
      </li>
      @endif

      <!-- Settings Variable -->
      @if(permissionCheck(['client.settings','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('client_settings', 2, 'active open') }}">
        <a href="{{route('client_settings.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-list-check"></i>
          <div data-i18n="{{ __('adminstaticword.Settings') }}">{{ __('adminstaticword.Settings') }} {{ __('adminstaticword.Variable') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['global.settings','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('global-settings', 2, 'active open') }}">
        <a href="{{route('global-settings.create')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-list-check"></i>
          <div data-i18n="{{ __('adminstaticword.Settings') }}">Global {{ __('adminstaticword.Settings') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['timetable_template_index','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('time-table-template', 2, 'active open') }}">
        <a href="{{route('time_table_template.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-list-check"></i>
          <div data-i18n="{{ __('adminstaticword.Settings') }}"> {{ __('adminstaticword.TimeTable') }} {{ __('adminstaticword.Template') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  <!-- Account Management -->
  @if(permissionCheck(['academic_structure_list','center_list','department_list','program_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['account-management'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-users"></i>
      <div data-i18n="{{ __('adminstaticword.Account') }}  {{ __('adminstaticword.Management') }}">{{ __('adminstaticword.Account') }}  {{ __('adminstaticword.Management') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['academic_structure_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('accounts', 2, 'active open') }}">
        <a href="{{route('academic_structure.group.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-click"></i>
          <div data-i18n="{{ __('adminstaticword.Accounts') }}">{{ __('adminstaticword.Accounts') }} </div>
        </a>
      </li>
      @endif
      <!-- School -->
      @if(permissionCheck(['center_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('centre', 2, 'active open') }}">
        <a href="{{route('school.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-click"></i>
          <div data-i18n="{{ __('adminstaticword.School') }}">{{ __('adminstaticword.School') }}</div>
        </a>
      </li>
      @endif

      <!-- Department -->
      @if(permissionCheck(['department_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('department', 2, 'active open') }}">
        <a href="{{route('department.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-click"></i>
          <div data-i18n="{{ __('adminstaticword.Department') }}">{{ __('adminstaticword.Department') }}</div>
        </a>
      </li>
      @endif

      

      <!-- Program -->
      @if(permissionCheck(['program_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('program', 2, 'active open') }}">
        <a href="{{route('universityprogram.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-click"></i>
          <div data-i18n="{{ __('adminstaticword.Program') }}">{{ __('adminstaticword.Program') }}</div>
        </a>
      </li>
      @endif

    </ul>
  </li>
  @endif
  <!--Batch -->

{{--
  @if(permissionCheck(['term_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['batch'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-calendar"></i>
      <div data-i18n="{{ __('adminstaticword.Batch') }}">{{ __('adminstaticword.Batch') }} </div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['term_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['terms','programbyterm'], 2, 'active open') }}">
        <a href="{{route('terms.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-stack-2"></i>
          <div data-i18n="{{ __('adminstaticword.Terms') }}">{{ __('adminstaticword.Terms') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

!--}}

      @if(permissionCheck(['term_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['terms'], 2, 'active open') }}">
        <a href="{{route('terms.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-stack-2"></i>
          <div data-i18n="{{ __('adminstaticword.Terms') }}">{{ __('adminstaticword.Terms') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['term_calendar','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['term-calendar'], 1, 'active open') }}">
          <a href="{{route('term-calender.index')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
            <div data-i18n="{{ __('adminstaticword.Term') }} {{ __('adminstaticword.calender') }}">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.calender') }}</div>
          </a>
        </li>
      @endif

     

  <!-- Users -->
  @if(permissionCheck(['staff_list','teacher_list','student_list','employee_list','cto_list','role_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['user-staff','user-teacher','user-student','role','user-pending-request','user-pending-sync-central', 'user-employee', 'user-cto'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-users"></i>
      <div data-i18n="{{ __('adminstaticword.Users') }}">{{ __('adminstaticword.Users') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['staff_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment('user-staff') }} {{ Nav::hasSegment('staff', 2, 'active open') }}">
          <a href="{{route('user.index')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Staff') }}">{{ __('adminstaticword.Staff') }}</div>
          </a>
        </li>
      @endif  
      @if(permissionCheck(['teacher_list','All Permission']))  
      <li class="menu-item {{ Nav::hasSegment('user-teacher') }} {{ Nav::hasSegment('teacher', 2, 'active open') }}">
        <a href="{{route('adminteacher.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Teacher') }}">{{ __('adminstaticword.Teacher') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['employee_list','All Permission'])) 
      <li class="menu-item {{ Nav::hasSegment('user-employee') }} {{ Nav::hasSegment('employee', 2, 'active open') }}">
        <a href="{{route('employee.index')}}" class="menu-link">
          <div data-i18n="Employee">Employee</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['cto_list','All Permission'])) 
      <li class="menu-item {{ Nav::hasSegment('user-cto') }} {{ Nav::hasSegment('my_cto', 2, 'active open') }}">
        <a href="{{route('cto.index')}}" class="menu-link">
          <div data-i18n="My CTO">Dean Academic</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment('user-student') }} {{ Nav::hasSegment('student', 2, 'active open') }}">
          <a href="{{route('student.index')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Student') }}">{{ __('adminstaticword.Student') }}</div>
          </a>
        </li>
      @endif

      <!-- Role & Permissions -->
      @if(permissionCheck(['role_list','All Permission']))
      <li class="menu-item {{ Nav::isResource('role') }}">
        <a href="{{route('role.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-click"></i>
          <div data-i18n="{{ __('adminstaticword.RolesAndPermissions') }}">{{ __('adminstaticword.RolesAndPermissions') }}</div>
        </a>
      </li>
      @endif  
    </ul>
  </li>
  @endif

  <!-- Curriculum -->
  @if(permissionCheck(['course_template_list','course_master_list','active_course_list','student_registration','application_course_list','student_enroll','course_enrollment_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['course-template','course-mgt','course-structure','course-mst','course_contain_exam_setup','student-registration','student-program-swapping','course-enrollment', 'semester_subject_application', 'curriculum-certificates'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-writing"></i>
      <div data-i18n="{{ __('adminstaticword.Curriculum') }}">{{ __('adminstaticword.Curriculum') }}</div>
    </a>
    <ul class="menu-sub">
      <!-- Course Template -->
      @if(permissionCheck(['course_template_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('course-template') }}">
        <a href="{{route('coursetemplate.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Plan') }} {{ __('adminstaticword.Template') }}">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Plan') }} {{ __('adminstaticword.Template') }}</div>
        </a>
      </li>
      @endif

      <!-- Course Master List -->
      @if(permissionCheck(['course_master_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['course-mst']) }}">
        <a href="{{route('course-mst.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Master') }}">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Master') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['semester_subject_application_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['semester_subject_application']) }}">
          <a href="{{route('semester_subject_application.index')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.semester_subject_application') }}">{{ __('adminstaticword.elective') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Selection') }}</div>
          </a>
        </li>
      @endif

      @if(permissionCheck(['student_registration','All Permission']))
 
      <li class="menu-item {{ Nav::hasSegment(['student-registration']) }}">
        <a href="{{route('student-registration.index')}}" class="menu-link">
          <div data-i18n=" {{ __('adminstaticword.student_registration') }} "> {{ __('adminstaticword.student_registration') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['student_program_swapping','All Permission']))
 
      <li class="menu-item {{ Nav::hasSegment(['student-program-swapping']) }}">
        <a href="{{route('student-program-swapping.index')}}" class="menu-link">
          <div data-i18n=" {{ __('adminstaticword.student_registration') }} "> {{ __('adminstaticword.student_program_change') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['course_enrollment_list','All Permission']))
 
      <li class="menu-item {{ Nav::hasSegment(['course-enrollment','All Permission']) }}" >
        <a href="{{route('terms.program_by_term')}}" class="menu-link">
          <div data-i18n=" {{ __('adminstaticword.course_enrolment') }} "> {{ __('adminstaticword.course_enrolment') }}</div>
        </a>
      </li>
      @endif

      <!-- Active Course List -->
      @if(permissionCheck(['active_course_list','All Permission']))
 
      <li class="menu-item {{ Nav::hasSegment(['course-mgt','course-structure','course_contain_exam_setup','All Permission']) }}">
        <a href="{{route('course.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Active') }} {{ __('adminstaticword.Course') }} "> {{ __('adminstaticword.Active') }} {{ __('adminstaticword.Course') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['application_course_list','All Permission']))
      <li class="menu-item">
        <a href="{{route('application_course.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-hand-finger" aria-hidden="true"></i>
          <div data-i18n="{{  __('adminstaticword.ApplyForCourse') }}">{{ __('adminstaticword.ApplicationCourseForStudent') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['certificate_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['curriculum-certificates']) }}">
          <a href="{{route('curriculum-certificate.certificates.index')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-stack-2"></i>
            <div data-i18n="{{ __('adminstaticword.certificates') }}">{{ __('adminstaticword.Certificate') }} {{ __('adminstaticword.Templates') }}</div>
          </a>
        </li>
      @endif

    </ul>
  </li>
  @endif

  <!-- Routine -->
  @if(permissionCheck(['omp.index','routine_schedule','routine','holiday_list','timetable_index','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['omp','routine','route_schedule','holiday','time-table'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
      <div data-i18n="{{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Management') }}">{{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Management') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['holiday_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment('holiday') }}">
          <a href="{{route('holiday.index')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-stack-2"></i>
            <div data-i18n="{{ __('adminstaticword.Holiday') }}">{{ __('adminstaticword.Holiday') }}</div>
          </a>
        </li>
      @endif
      @if(permissionCheck(['omp.index','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('omp') }}">
        <a href="{{route('omp.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-calendar"></i>
          <div data-i18n="{{ __('adminstaticword.O.M.P')}} {{ __('adminstaticword.Details')}}">{{ __('adminstaticword.O.M.P')}} {{ __('adminstaticword.Detail')}}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['routine_schedule','All Permission']))
      <li class="menu-item {{ Nav::isRoute(['routine.route_schedule', 'routine.create']) }}">
        <a href="{{route('routine.route_schedule')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-calendar"></i>
          <div data-i18n="{{ __('adminstaticword.Routine')}} {{ __('adminstaticword.Schedule')}}">{{ __('adminstaticword.Routine')}} {{ __('adminstaticword.Schedule')}}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['routine','All Permission']))
      <li class="menu-item {{ Nav::isRoute(['routine.index','routine.attandance']) }}">
        <a href="{{route('routine.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-calendar"></i>
          <div data-i18n="{{ __('adminstaticword.Calendar') }}">{{ __('adminstaticword.Calendar') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['timetable_index','All Permission']))
      <li class="menu-item {{ Nav::isRoute(['timetable.index','timetable.create']) }}">
        <a href="{{route('timetable.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-clock"></i>
          <div data-i18n="{{ __('adminstaticword.TimeTable') }}">{{ __('adminstaticword.TimeTable') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif


  @if(permissionCheck(['question.index','library','testGuard','exam_series_index','exam_template','exam_setup','under_development','live_exam','evaluate_result_parameter','live_exam_view','slot','proctoring_list','proctoring_action_value','proctoring_response_value','review_exam_enrollment','exam_schedule_allow_for_enrollment', 'backlog_exam_enrollment','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['question','library','exam_template','exam-schedule','exam_setup','venue','exam_venue','student_venue','venue_foil','generate_admit_card','admit_card_print','schedule-exam-setup','schedule-exam-marks','generate_admit_card','admit_card_print','attendance_sheet_print','schedule_details_wise_paper_list','schedule-exam-setup-attendance','upload_ans_sheet','manual_result_entry','schedule-result-template','result_process','student_marksheet_print','exam-routine','sheet-matrix','result-template','schedule-exam-paper-allotment','evaluation','proctoring_list','proctoring_action_value','proctoring_response_value','exam-enrollment','review-exam-enrollment','live-exam','slot', 'live-exam-view-admin', 'check-individual-paper-live','assign_hod', 'evaluate_result_parameter', 'foil_distribution', 'top_sheet','exam-schedule-allow-for-enrollment', 'review-exam-schedule','backlog-exam-enrollment'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
      <div data-i18n="{{ __('adminstaticword.Examinations') }}">{{ __('adminstaticword.Examinations') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['question.index','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('question') }}">
        <a href="{{route('question.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['library','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('library') }}">
        <a href="{{route('library')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Libraries') }}">{{ __('adminstaticword.Libraries') }}</div>
        </a>
      </li>
      @endif

     {{-- @if(permissionCheck(['exam_template','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('exam_template') }}">
        <a href="{{route('exam_template')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }}">{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }}</div>
        </a>
      </li>
      @endif --}}

      @if(permissionCheck(['testGuard', 'exam_series_index', 'All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['testGuard','exam_series']) }}">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div data-i18n="TestGUARD">TestGUARD</div>
          </a>
          <ul class="menu-sub">
            @if(permissionCheck(['testGuard', 'All Permission']))
              <li class="menu-item {{ Nav::hasSegment('testGuard') }}">
                <a href="{{route('testGuard')}}" class="menu-link">
                  <div data-i18n="TestGUARD Exam">TestGUARD Exam</div>
                </a>
              </li>
            @endif
            @if(permissionCheck(['exam_series_index', 'All Permission']))
              <li class="menu-item {{ Nav::hasSegment('exam_series') }}">
                <a href="{{route('testGuard.exam_series')}}" class="menu-link">
                  <div data-i18n="{{ __('adminstaticword.examseries') }}">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}</div>
                </a>
              </li>
            @endif
          </ul>
        </li>
      @endif

      @if(permissionCheck(['proctoring_list','proctoring_action_value','proctoring_response_value','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['proctoring_list','proctoring_action_value','proctoring_response_value'], 1, 'active open') }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Exam">{{ __('adminstaticword.Proctoring') }} {{ __('adminstaticword.Exam') }}</div>
        </a>
        <ul class="menu-sub">
          @if(permissionCheck(['proctoring_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('proctoring_list') }}">
            <a href="{{route('proctoring')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.list') }}">{{ __('adminstaticword.list') }}</div>
            </a>
          </li>
           @endif
           @if(permissionCheck(['proctoring_action_value','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('proctoring_action_value') }}">
            <a href="{{route('proctoring.proctoring_action_value')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Action') }} {{ __('adminstaticword.Value') }}">{{ __('adminstaticword.Action') }} {{ __('adminstaticword.Value') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['proctoring_response_value','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('proctoring_response_value') }}">
            <a href="{{route('proctoring.proctoring_response_value')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Response') }} {{ __('adminstaticword.Value') }}">{{ __('adminstaticword.Response') }} {{ __('adminstaticword.Value') }} </div>
            </a>
          </li>
          @endif
          
        </ul>
      </li>
      @endif

      {{-- <li class="menu-item {{ Nav::hasSegment('slot') }}">
        <a href="{{route('slot')}}" class="menu-link">
          <div data-i18n="{{__('adminstaticword.slot') }}">{{__('adminstaticword.slot') }}</div>
        </a>
      </li> --}}

      {{-- @if(permissionCheck(['exam_setup','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('exam_setup') }}">
        <a href="{{route('exam_setup')}}" class="menu-link">
          <div data-i18n="{{__('adminstaticword.Online') }} {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}">{{__('adminstaticword.Online') }}  {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}</div>
        </a>
      </li>
      @endif --}}

      @if(permissionCheck(['live_exam_view','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['live-exam-view-admin', 'check-individual-paper-live'], 1, 'active open') }}">
        <a href="{{route('examination.index.live.exam')}}" class="menu-link">
          <div data-i18n="Online Proctor">Online Proctor</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['slot', 'exam_setup','exam_template', 'All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['slot','exam_setup','exam_template'], 1, 'active open') }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Creation">Creation</div>
        </a>
      
        <ul class="menu-sub">
          @if(permissionCheck(['slot','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('slot') }}">
            <a href="{{route('slot')}}" class="menu-link">
              <div data-i18n="{{__('adminstaticword.slot') }}">{{__('adminstaticword.slot') }}</div>
            </a>
          </li>
          @endif

      {{-- @if(permissionCheck(['exam_setup','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('exam_setup') }}">
            <a href="{{route('exam_setup')}}" class="menu-link">
              <div data-i18n="{{__('adminstaticword.Online') }} {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}">{{__('adminstaticword.Online') }}  {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}</div>
            </a>
          </li>
          @endif --}}

          @if(permissionCheck(['exam_setup','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('exam_setup') }}">
            <a href="{{route('exam_setup')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}">{{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['exam_template','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('exam_template') }}">
            <a href="{{route('exam_template')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }}">{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }}</div>
            </a>
          </li>
          @endif
        </ul>
      </li>
      @endif

      @if(permissionCheck(['exam_schedule','student_venue_list','venue_foil','schedule_exam_centre','generate_admit_card','examination_routine','seat_matrix','print_admit_card','print_attendance_sheet','print_question_paper','exam_enrollment','evaluate_result_parameter','review_exam_enrollment','exam_schedule_allow_for_enrollment', 'backlog_exam_enrollment','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['exam-schedule','venue','exam_venue','student_venue','venue_foil','schedule-exam-setup','generate_admit_card','admit_card_print','attendance_sheet_print','schedule-exam-setup','schedule_details_wise_paper_list','student_marksheet_print','exam-routine','sheet-matrix','assign_hod','exam-enrollment','review-exam-enrollment','backlog-exam-enrollment','evaluate_result_parameter','exam-schedule-allow-for-enrollment','review-exam-schedule'], 1, 'active open') }}">        
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Exam">Pre-Examination</div>
        </a>
        <ul class="menu-sub">
          @if(permissionCheck(['evaluate_result_parameter','All Permission']))
            <li class="menu-item {{ Nav::hasSegment('evaluate_result_parameter') }}">
              <a href="{{route('evaluate_result_parameter')}}" class="menu-link">
                <div data-i18n="{{__('adminstaticword.evaluate_result_parameter') }}">{{ __('adminstaticword.evaluate_result_parameter') }}</div>
              </a>
            </li>
          @endif
          @if(permissionCheck(['exam_schedule','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['exam-schedule','review-exam-schedule']) }}">
            <a href="{{route('exam_schedule')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Schedule') }}">{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Schedule') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['exam_enrollment','review_exam_enrollment','exam_schedule_allow_for_enrollment', 'backlog_exam_enrollment', 'All Permission']))
            <li class="menu-item {{ Nav::hasSegment(['exam-enrollment','review-exam-enrollment','exam-schedule-allow-for-enrollment','backlog-exam-enrollment'], 1, 'active open') }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <div data-i18n="{{ __('adminstaticword.Exam') }} Enrollment">{{ __('adminstaticword.Exam') }} Enrollment</div>
              </a>
              <ul class="menu-sub">
                @php
                  $exam_enrolment_student_method = \App\ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('exam_enrolment_student_method');
                @endphp
                @if($exam_enrolment_student_method === 'paba')
                  @if(permissionCheck(['exam_schedule_allow_for_enrollment','All Permission']))
                  <li class="menu-item {{ Nav::hasSegment('exam-schedule-allow-for-enrollment') }}">
                    <a href="{{route('exam_schedule_allow_for_enrollment')}}" class="menu-link">
                      <div data-i18n="Allow for {{ __('adminstaticword.Exam') }} Enrollment">Allow for {{ __('adminstaticword.Exam') }} Enrollment</div>
                    </a>
                  </li>
                  @endif
                @endif
                @if(permissionCheck(['exam_enrollment','All Permission']))
                <li class="menu-item {{ Nav::hasSegment('exam-enrollment') }}">
                  <a href="{{route('exam-enrollment.index')}}" class="menu-link">
                    <div data-i18n="{{ __('adminstaticword.Exam') }} Enrollment">{{ __('adminstaticword.Exam') }} Enrollment</div>
                  </a>
                </li>
                @endif
                @if (permissionCheck(['backlog_exam_enrollment','All Permission']))
                <li class="menu-item {{ Nav::hasSegment('backlog-exam-enrollment') }}">
                  <a href="{{route('backlog-exam-enrollment.index')}}" class="menu-link">
                    <div data-i18n="Backlog {{ __('adminstaticword.Exam') }} Enrollment">Backlog {{ __('adminstaticword.Exam') }} Enrollment</div>
                  </a>
                </li>
                @endif
                @if(permissionCheck(['review_exam_enrollment','All Permission']))
                <li class="menu-item {{ Nav::hasSegment('review-exam-enrollment') }}">
                  <a href="{{route('review-exam-enrollment.index')}}" class="menu-link">
                    <div data-i18n="Review {{ __('adminstaticword.Exam') }} Enrollment">Review {{ __('adminstaticword.Exam') }} Enrollment</div>
                  </a>
                </li>
                @endif
              </ul>
            </li>
          @endif
          @php
            $minimise_exam = \App\ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->value('minimise_exam_implementation');
          @endphp
          @if($minimise_exam === 'y')
            @if(permissionCheck(['venue_list','All Permission']))
            <li class="menu-item {{ Nav::hasSegment('exam_venue') }}">
              <a href="{{route('exam_venue.index')}}" class="menu-link">
                <div data-i18n="{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Venue') }}">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Venue') }}</div>
              </a>
            </li>
            @endif
            @if(permissionCheck(['student_venue_list','All Permission']))
            <li class="menu-item {{ Nav::hasSegment('student_venue') }}">
              <a href="{{route('student_venue.index')}}" class="menu-link">
                <div data-i18n="{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Venue') }}">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Venue') }} </div>
              </a>
            </li>
            @endif
            @if(permissionCheck(['venue_foil','All Permission']))
            <li class="menu-item {{ Nav::hasSegment('venue_foil') }}">
              <a href="{{route('venue_foil.index')}}" class="menu-link">
                <div data-i18n="{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }}">{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }} </div>
              </a>
            </li>
            @endif
          @endif
          @if(permissionCheck(['schedule_exam_centre','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['schedule-exam-setup','assign_hod']) }}">
            <a href="{{route('schedule_exam_setup')}}" class="menu-link">
              <div data-i18n="Schedule {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}">Schedule {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['generate_admit_card','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('generate_admit_card') }}">
            <a href="{{route('generate_admit_card.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Generate') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}">{{ __('adminstaticword.Generate') }} {{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['examination_routine','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['exam-routine', 'exam-room']) }}">
            <a href="{{route('exam_routine.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Routine') }}">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Routine') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['seat_matrix','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('sheet-matrix') }}">
            <a href="{{route('sheet_matrix.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Sheet') }} {{ __('adminstaticword.Matrix') }}">{{ __('adminstaticword.Sheet') }} {{ __('adminstaticword.Matrix') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['print_admit_card','print_attendance_sheet','print_question_paper','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['admit_card_print','attendance_sheet_print','schedule_details_wise_paper_list'], 1, 'active open') }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <div data-i18n="Exam">Print</div>
            </a>
            <ul class="menu-sub">
              @if(permissionCheck(['print_admit_card','All Permission']))
              <li class="menu-item {{ Nav::hasSegment('admit_card_print') }}">
                <a href="{{route('admit_card_print.index')}}" class="menu-link">
                  <div data-i18n="{{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }} {{ __('adminstaticword.Print') }}">{{ __('adminstaticword.Admit') }} {{ __('adminstaticword.Card') }} {{ __('adminstaticword.Print') }}</div>
                </a>
              </li>
              @endif
              @if(permissionCheck(['print_attendance_sheet','All Permission']))
              <li class="menu-item {{ Nav::hasSegment('attendance_sheet_print') }}">
                <a href="{{route('attendance_sheet_print.index')}}" class="menu-link">
                  <div data-i18n="{{ __('adminstaticword.Attendance') }} Sheet {{ __('adminstaticword.Print') }}">{{ __('adminstaticword.Attendance') }} Sheet {{ __('adminstaticword.Print') }}</div>
                </a>
              </li>
              @endif
              @if(permissionCheck(['print_question_paper','All Permission']))
              <li class="menu-item {{ Nav::hasSegment('schedule_details_wise_paper_list') }}">
                <a href="{{route('question_paper_print.schedule_details_wise_paper_list')}}" class="menu-link">
                  <div data-i18n="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Print') }}">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Print') }}</div>
                </a>
              </li>
              @endif
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      <!-- Post Exam -->
      @if(permissionCheck(['attendance_sheet_entry','assign_evaluator','upload_answer_sheet','evaluation','result_entry','manual_result_entry','result_templates','schedule_result_template','result_process','print_marksheet','foil_distribution','top_sheet','All Permission']))
      <li class="menu-item  {{ Nav::hasSegment(['foil_distribution','top_sheet','schedule-exam-setup-attendance','schedule-exam-marks','present-student-list','student_marksheet_print','student_attendance_sheet_print','upload_ans_sheet','manual_result_entry','schedule-result-template','result_process','result-template','schedule-exam-paper-allotment','evaluation'], 1, 'active open')  }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Exam">Post-Examination</div>
        </a>
        <ul class="menu-sub">

          @if(permissionCheck(['top_sheet','All Permission']))
            <li class="menu-item {{ Nav::hasSegment(['top_sheet'],1) }}">
              <a href="{{route('top_sheet')}}" class="menu-link">
                <div data-i18n="{{ __('adminstaticword.TopSheet') }}">{{ __('adminstaticword.TopSheet') }} </div>
              </a>
            </li>
          @endif
          @if(permissionCheck(['foil_distribution','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['foil_distribution'],1) }}">
            <a href="{{route('foil_distribution')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.Distribution') }}">{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.Distribution') }}</div>
            </a>
          </li>
          @endif
          
          @if(permissionCheck(['attendance_sheet_entry','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['schedule-exam-setup-attendance'],1) }}">
            <a href=" {{route('schedule_exam_setup.exam_attendance')}} " class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Attandance') }} {{ __('adminstaticword.Attandance') }} {{ __('adminstaticword.Sheet') }}">{{ __('adminstaticword.Attandance') }} Sheet {{ __('adminstaticword.Entry') }} </div>
            </a>
          </li>
          @endif
          
          @if(permissionCheck(['upload_answer_sheet','All Permission']))
          <li class="menu-item {{ Nav::isRoute('schedule_exam_setup.upload_ans_sheet') }} {{ Nav::hasSegment(['exam-foil-list'],2)}} {{ Nav::hasSegment(['present-student'],2)}}">
            <a href="{{route('schedule_exam_setup.upload_ans_sheet')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Answer') }} {{ __('adminstaticword.Sheet') }}">{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Answer') }} Sheet</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['assign_evaluator','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['schedule-exam-paper-allotment'],1) }}">
            <a href=" {{route('schedule_exam_setup.exampaperallotment')}} " class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Evaluator') }}">
                {{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Evaluator') }}
              </div>
            </a>
          </li>
          @endif

          
          @if(permissionCheck(['evaluation','All Permission']))
          <li class="menu-item {{ Nav::isRoute('examination.evaluation') }} {{ Nav::isRoute('examination.evaluation_details') }}">
            <a href="{{route('examination.evaluation')}}" class="menu-link">
              <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
              <div data-i18n="{{ __('adminstaticword.Evaluation') }}">{{ __('adminstaticword.Evaluation') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['result_entry','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['exam-foil','present-student-list'], 2) }}" >
            <a href="{{route('schedule_exam_marks.examFoilList')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Result') }} {{__('adminstaticword.Entry') }}">{{ __('adminstaticword.Result') }} {{__('adminstaticword.Entry') }}</div>
            </a>
          </li>
          @endif
        {{--  @if(permissionCheck(['manual_result_entry','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['manual_result_entry'], 1) }}" >
            <a href="{{route('manual_result_entry.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Manual') }} {{__('adminstaticword.Result') }} {{__('adminstaticword.Entry') }}">{{ __('adminstaticword.Manual') }} {{__('adminstaticword.Result') }} {{__('adminstaticword.Entry') }}</div>
            </a>
          </li>
          @endif !--}}
          {{-- @if(permissionCheck(['result_templates','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['result-template'], 1) }}">
            <a href="{{route('result_template')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Result') }} {{__('adminstaticword.Templates') }}">{{ __('adminstaticword.Result') }} {{__('adminstaticword.Templates') }}</div>
            </a>
          </li>
          @endif --}}
          {{-- @if(permissionCheck(['schedule_result_template','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['schedule-result-template'], 1) }}">
            <a href="{{route('schedule_result_template.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Result') }} {{__('adminstaticword.Template') }}">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Result') }} {{__('adminstaticword.Template') }}</div>
            </a>
          </li>
          @endif --}}
          @if(permissionCheck(['result_process','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['result_process'], 1) }}">
            <a href="{{route('result_process')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Result') }} {{__('adminstaticword.Process') }}">{{ __('adminstaticword.Result') }} {{__('adminstaticword.Process') }}</div>
            </a>
          </li>
          @endif
          @if(permissionCheck(['print_marksheet','student_attendance_sheet_print','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['student_marksheet_print'], 1, 'active open') }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <div data-i18n="Exam">Print</div>
            </a>
            <ul class="menu-sub">
              @if(permissionCheck(['print_marksheet','All Permission']))
              <li class="menu-item {{ Nav::isRoute('student_marksheet_print.marksheet_print_view') }}" >
                <a href="{{route('student_marksheet_print.marksheet_print_view')}}" class="menu-link">
                  <div data-i18n="{{ __('adminstaticword.Marks') }}">{{ __('adminstaticword.Marks') }} </div>
                </a>
              </li>
              @endif
              
              {{-- @if(permissionCheck(['student_attendance_sheet_print','All Permission']))
              <li class="menu-item {{ Nav::isRoute('student_attendance_sheet_print.attendancesheet_print_view') }}" >
                <a href="{{route('student_attendance_sheet_print.attendancesheet_print_view')}}" class="menu-link">
                  <div data-i18n="{{ __('adminstaticword.Attandance') }}">{{ __('adminstaticword.Attendance Sheet') }} </div>
                </a>
              </li>
              @endif --}}
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      @if(permissionCheck(['live_exam','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('live-exam') }}">
        <a href="{{route('live_exam.today')}}" class="menu-link">
          <div data-i18n="Exam Details">Exam Details</div>
        </a>
      </li>
      @endif


     


    </ul>
  </li>
  @endif

    @if(permissionCheck(['mentors_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment(['mentorship-diary'], 1, 'active open') }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-vocabulary"></i>
        <div data-i18n="{{ __('adminstaticword.MentorshipDiary') }}">{{ __('adminstaticword.MentorshipDiary') }}</div>
      </a>
      <ul class="menu-sub">
        @if(permissionCheck(['mentors_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment('mentors', 2) }}">
            <a href="{{route('mentors.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Mentors') }}">{{ __('adminstaticword.Mentors') }}</div>
            </a>
          </li>
        @endif  
        @if(permissionCheck(['mentors_student_request','All Permission']))  
        <li class="menu-item {{ Nav::hasSegment('change-mentor-request', 2) }}">
          <a href="{{route('mentors.change_mentor_request')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.StudentRequest') }}">{{ __('adminstaticword.StudentRequest') }}</div>
          </a>
        </li>
        @endif
      </ul>
    </li>
  @endif

  <!-- Certificate and grading  -->
  @if(permissionCheck(['certificate_list','marking_scheme_list','gradebook_list','marksheet_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment(['grading-certificate'], 1, 'active open') }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
        <div data-i18n="{{ __('adminstaticword.Results') }}">{{ __('adminstaticword.Results') }} </div>
      </a>
      <ul class="menu-sub">
        @if(permissionCheck(['marking_scheme_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['marking-scheme'], 2) }}">
          <a href="{{route('grading-certificate.marking-scheme')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-stack-2"></i>
            <div data-i18n="Marking Scheme">Marking Scheme</div>
          </a>
        </li>
        @endif

        @if(permissionCheck(['gradebook_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['gradebook'], 2) }}">
            <a href="{{route('grading-certificate.gradebook.index')}}" class="menu-link">
              <i class="menu-icon tf-icons ti ti-stack-2"></i>
              <div data-i18n="{{ __('adminstaticword.gradebook') }}">{{ __('adminstaticword.gradebook') }}</div>
            </a>
          </li>
        @endif

        @if(permissionCheck(['result_publish','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['result_publish'], 2) }}">
            <a href="{{route('grading-certificate.result_publish.index')}}" class="menu-link">
              <i class="menu-icon tf-icons ti ti-stack-2"></i>
              <div data-i18n="{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Publish') }}">{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Publish') }}</div>
            </a>
          </li>
        @endif

        @if(permissionCheck(['marksheet_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['marksheet'], 2) }}">
            <a href="{{route('grading-certificate.marksheet.index')}}" class="menu-link">
              <i class="menu-icon tf-icons ti ti-stack-2"></i>
              <div data-i18n="Semester Grade Card">Semester Grade Card</div>
            </a>
          </li>
        @endif

        @if(permissionCheck(['certificate_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['certificates'], 2) }}">
            <a href="{{route('grading-certificate.certificates.index')}}" class="menu-link">
              <i class="menu-icon tf-icons ti ti-stack-2"></i>
              <div data-i18n="{{ __('adminstaticword.certificates') }}">{{ __('adminstaticword.certificates') }}</div>
            </a>
          </li>
        @endif
      </ul>
    </li>
    @endif

   @if(permissionCheck(['under_development','All Permission']))
      <li class="menu-item {{ Nav::isResource('/provisional_result_check') }}">
          <a href="{{route('reports.provisional_result_check')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
            <div data-i18n="Provisional Result Check">Provisional Result Check</div>
          </a>
      </li>
    @endif
    <!-- Announcement -->
  @if(permissionCheck(['announcement_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('announcement') }}">
    <a href="{{route('announcement.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-speakerphone"></i>
      <div data-i18n="{{ __('adminstaticword.Announcements') }}">{{ __('adminstaticword.Announcements') }}</div>
    </a>
  </li>
  @endif

  <!-- Report -->
  @if(permissionCheck(['report_dept_program','report_examinations','reports_student_activity_attandance','reports.teacher_activity_attandance','reports.teacher_activity_attandance','reports_course_student','reports_course_teachers', 'terms_details', 'reports.exam_export_list','reports.export_absent_list','reports.student_course_allocation','reports.student_list','meaning_of_permission','report_user_count','reports_institute_lead','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['report'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-chart-pie-3"></i>
      <div data-i18n="Reports & Analytics">Reports & Analytics</div>
    </a>
    <ul class="menu-sub">
     @if(permissionCheck(['report_user_count','All Permission']))
      <li class="menu-item {{ Nav::isRoute(['reports.user_count_report', 'reports.user_structure_count_report']) }}">
        <a href="{{route('reports.user_count_report')}}" class="menu-link">
          <div data-i18n="User Count">User Count</div>
        </a>
      </li>
      @endif 

      @if(permissionCheck(['report_dept_program','All Permission']))
      <li class="menu-item {{ Nav::isResource('report/dept_program') }}">
        <a href="{{route('reports.dept_program')}}" class="menu-link">
          <div data-i18n="Department Program Report">Department Program</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['report_examinations','All Permission']))

      <li class="menu-item {{ Nav::isResource('report/examinations') }}">
          <a href="{{route('reports.examinations')}}" class="menu-link">
            <div data-i18n="Examination Report">Examination Report</div>
          </a>
      </li>
      @endif

      @if(permissionCheck(['reports_student_activity_attandance','reports_student_activity_course_performance','All Permission']))

      <li class="menu-item {{ Nav::isResource('report/student-activity') }}">
          <a href="{{route('reports.student_activity_attandance')}}" class="menu-link">
            <div data-i18n="Student Activity">Student Activity</div>
          </a>
      </li>
      @endif

      @if(permissionCheck(['reports.semester_attendance','All Permission']))

      <li class="menu-item {{ Nav::isResource('report/semester_attendance') }}">
          <a href="{{route('reports.semester_attendance')}}" class="menu-link">
            <div data-i18n="Semester Attendance">Semester Attendance</div>
          </a>
      </li>
      @endif

      @if(permissionCheck(['reports.teacher_activity_attandance','All Permission']))

      <li class="menu-item {{ Nav::isResource('report/teacher-activity') }}">
          <a href="{{route('reports.teacher_activity_attandance')}}" class="menu-link">
            <div data-i18n="Teacher Activity">Teacher Activity</div>
          </a>
      </li>
      @endif

      @if(permissionCheck(['reports_course_student','All Permission']))

      <li class="menu-item {{ Nav::isRoute('reports.course_students') }} {{ Nav::isRoute('reports.course_student_lists') }}">
          <a href="{{route('reports.course_students')}}" class="menu-link">
            <div data-i18n="Course Students">Course Students</div>
          </a>
      </li>
      @endif

      @if(permissionCheck(['reports_course_teachers','All Permission']))

      <li class="menu-item {{ Nav::isRoute('reports.course_teachers') }}">
          <a href="{{route('reports.course_teachers')}}" class="menu-link">
            <div data-i18n="Course Teachers">Course Teachers</div>
          </a>
      </li>
      @endif
      @if(permissionCheck(['terms_details','All Permission'])) 
        <li class="menu-item {{ Nav::hasSegment(['terms_details'], 2, 'active open') }}">
          <a href="{{route('terms_details.index')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-stack-2"></i>
            <div data-i18n="{{ __('adminstaticword.Terms') }} {{ __('adminstaticword.details') }}">{{ __('adminstaticword.Terms') }} {{ __('adminstaticword.details') }}</div>
          </a>
        </li>
      @endif   

    
     {{-- @if(permissionCheck(['reports.exam_export_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('reports.exam_export_list') }}">
          <a href="{{route('reports.exam_export_list')}}" class="menu-link">
            <div data-i18n="SMS Data Exchange">SMS Data Exchange</div>
          </a>
      </li>
      @endif --}}

      @if(permissionCheck(['reports.export_absent_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('reports.export_absent_list') }}">
          <a href="{{route('reports.export_absent_list')}}" class="menu-link">
            <div data-i18n="SMS Data Exchange">SMS Absent Data Exchange</div>
          </a>
      </li>
      @endif

      @if(permissionCheck(['reports.student_list','All Permission']))  
        <li class="menu-item {{ Nav::isRoute('reports.student_list') }}">
            <a href="{{route('reports.student_list')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Student') }} {{ __('adminstaticword.list') }}">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.list') }}</div>
            </a>
        </li>
      @endif


    {{--  @if(permissionCheck(['reports.export_absent_list','All Permission']))  !--}}
      {{-- <li class="menu-item {{ Nav::isRoute('reports.export_absent_list') }}"> --}}

      @if(permissionCheck(['reports.student_course_allocation','All Permission']))  
        <li class="menu-item {{ Nav::isRoute('reports.student_course_allocation') }}">

            <a href="{{route('reports.student_course_allocation')}}" class="menu-link">
              <div data-i18n="Student Course Allocation">Student Course Allocation</div>
            </a>
        </li>
      @endif  
   
      @if(permissionCheck(['meaning_of_permission','All Permission']))

      <li class="menu-item {{ Nav::isResource('meaning_of_permission') }}">
          <a href="{{route('permission.meaning_of_permission')}}" class="menu-link">
            <div data-i18n="Meaning of Permission">Meaning of Permission</div>
          </a>
      </li>
      
      @endif
     
      @if(permissionCheck(['reports.certificate_logs','All Permission']))
        <li class="menu-item {{ Nav::isResource('certificate_logs') }}">
          <a href="{{route('reports.certificate_logs_index')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Certificate') }} {{ __('adminstaticword.Log') }}">{{ __('adminstaticword.Certificate') }} {{ __('adminstaticword.Log') }}</div>
          </a>
        </li>
      @endif
       @if(permissionCheck(['reports.course_completion','All Permission']))
        <li class="menu-item {{ Nav::isResource('report/course-completion') }}">
            <a href="{{route('reports.course_completion')}}" class="menu-link">
              <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
              <div data-i18n="Course Completion">{{__('adminstaticword.Course')}} {{__('adminstaticword.Completion')}}</div>
            </a>
        </li>
      @endif

      @if(permissionCheck(['reports_exam_upcoming','exam_running','exam_todays','reports_exam_upcoming','reports_exam_completed','reports_exam_list','reports_exam_list_attence','reports_exam_list_marks','All Permission']))
      <li class="menu-item {{ Nav::isResource('report/exam', NULL, 'active open') }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Exam">Exam</div>
        </a>
        <ul class="menu-sub">

          @if(permissionCheck(['exam_running','All Permission']))
          <li class="menu-item {{ Nav::isRoute('reports.exam.running') || (Nav::isRoute('reports.exam.attendence') && session('exam_section') == 'running') ? 'active' : '' }}">
            <a href="{{route('reports.exam.running')}}" class="menu-link">
              <div data-i18n="Running">Running</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['exam_todays','All Permission']))
          <li class="menu-item {{ Nav::isRoute('reports.exam.todays') || (Nav::isRoute('reports.exam.attendence') && session('exam_section') == 'todays') ? 'active' : '' }}">
            <a href="{{route('reports.exam.todays')}}" class="menu-link">
              <div data-i18n="Today's">Today's</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_upcoming','All Permission']))
          <li class="menu-item {{ Nav::isRoute('reports.exam.upcoming') }}">
            <a href="{{route('reports.exam.upcoming')}}" class="menu-link">
              <div data-i18n="Upcoming">Upcoming</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_completed','All Permission']))

          <li class="menu-item {{ Nav::isRoute('reports.exam.completed') || (Nav::isRoute('reports.exam.attendence') && session('exam_section') == 'completed') ? 'active' : '' }}">
            <a href="{{route('reports.exam.completed')}}" class="menu-link">
              <div data-i18n="Completed">Completed</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_list','All Permission']))

          <li class="menu-item {{ Nav::isRoute('reports.exam.list') || (Nav::isRoute('reports.exam.attendence') && session('exam_section') == 'summary') ? 'active' : '' }}">
            <a href="{{route('reports.exam.list')}}" class="menu-link">
              <div data-i18n="Examination Summary">Examination Summary</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_list_attence','All Permission']))

          <li class="menu-item {{ Nav::isRoute('reports.exam.list_attence') }}">
            <a href="{{route('reports.exam.list_attence')}}" class="menu-link">
              <div data-i18n="Attendance Log">Attendance Log</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_list_marks','All Permission']))

          <li class="menu-item {{ Nav::isRoute(['reports.exam.list_marks','reports.exam.marks_exam']) }}">
            <a href="{{route('reports.exam.list_marks')}}" class="menu-link">
              <div data-i18n="Student Marks">Student Marks</div>
            </a>
          </li>
          @endif



        </ul>
      </li>
      @endif
      @if(permissionCheck(['reports_institute_lead','All Permission']))
      <li class="menu-item {{ Nav::isRoute('institute-lead.index') }}">
          <a href="{{ route('institute-lead.index') }}" class="menu-link">
              <div data-i18n="Institute Lead">Institute Lead</div>
          </a>
      </li>
      @endif
    </ul>

    @if(permissionCheck(['reports.curriculum_program','reports.curriculum_course','reports.curriculum_semester','reports.curriculum_course_details','All Permission']))
      <ul class="menu-sub">
        <li class="menu-item {{ Nav::isResource('report/curriculum', NULL, 'active open') }}">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div data-i18n="Curriculum">Curriculum</div>
          </a>
          <ul class="menu-sub">

            @if(permissionCheck(['reports.curriculum_program','All Permission']))

            <li class="menu-item {{ Nav::isRoute(['reports.curriculum_program']) }}">
              <a href="{{route('reports.curriculum_program')}}" class="menu-link">
                <div data-i18n="Program">Program</div>
              </a>
            </li>
            @endif

            @if(permissionCheck(['reports.curriculum_semester','All Permission']))

            <li class="menu-item {{ Nav::isRoute(['reports.curriculum_semester']) }}">
              <a href="{{route('reports.curriculum_semester')}}" class="menu-link">
                <div data-i18n="Semester">Semester</div>
              </a>
            </li>
            @endif

            @if(permissionCheck(['reports.curriculum_course','All Permission']))

            <li class="menu-item {{ Nav::isRoute('reports.curriculum_course') }}">
              <a href="{{route('reports.curriculum_course')}}" class="menu-link">
                <div data-i18n="Course">Course</div>
              </a>
            </li>
            @endif

            @if(permissionCheck(['reports.curriculum_course_details','All Permission']))


            <li class="menu-item {{ Nav::isRoute(['reports.curriculum_course_details', 'reports.curriculum_student_progress']) }}">
              <a href="{{route('reports.curriculum_course_details')}}" class="menu-link">
                <div data-i18n="Course Details">Course Details</div>
              </a>
            </li>
            @endif

          </ul>
        </li>
      </ul>
    @endif

    @if(permissionCheck(['reports_course_todays','reports_course_student','eports_course_instractor','reports_course_attendance_list','All Permission']))
    <ul class="menu-sub">
      <li class="menu-item {{ Nav::isResource('report/course', NULL, 'active open') }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Course">Course</div>
        </a>
        <ul class="menu-sub">

          @if(permissionCheck(['reports_course_todays','All Permission']))

          <li class="menu-item {{ Nav::isRoute(['reports.attendance','reports.course.routine_attendance']) }}">
            <a href="{{route('reports.attendance')}}" class="menu-link">
              <div data-i18n="Today's Classes">Today's Classes</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_course_student','All Permission']))

          <li class="menu-item {{ Nav::isRoute(['reports.course.student','reports.course.student.list']) }}">
            <a href="{{route('reports.course.student')}}" class="menu-link">
              <div data-i18n="Enrolled Students">Enrolled Students</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['eports_course_instractor','All Permission']))

          <li class="menu-item {{ Nav::isRoute('reports.course.instractor') }}">
            <a href="{{route('reports.course.instractor')}}" class="menu-link">
              <div data-i18n="Assigned Teachers">Assigned Teachers</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_course_attendance_list','All Permission']))


          <li class="menu-item {{ Nav::isRoute('reports.course.attendance_list') }}">
            <a href="{{route('reports.course.attendance_list')}}" class="menu-link">
              <div data-i18n="Student Attendance">Student Attendance</div>
            </a>
          </li>
          @endif

          

        </ul>
      </li>
    </ul>
    @endif
  </li>
  @endif

  @if(permissionCheck(['bulkimport','All Permission']))
    <!-- Program -->
    <li class="menu-item {{ Nav::hasSegment('bulk-import') }}">
      <a href="{{route('bulkimport.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-copy"></i>
        <div data-i18n="{{ __('adminstaticword.BulkAction') }}">{{ __('adminstaticword.BulkAction') }}</div>
      </a>
    </li>

  @endif

<!-- Notification -->
  @if(permissionCheck(['notification','notification.inbox','notification.sent','notification.default','All Permission']))
    <li class="menu-item {{ Nav::hasSegment(['notification'], 1, 'active open') }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle gap-2">
        <i class="ti ti-mail-opened fs-4"></i>
        <div data-i18n="{{ __('adminstaticword.Notification') }}">{{ __('adminstaticword.Notification') }}</div>
      </a>
      <ul class="menu-sub">
        @if(permissionCheck(['notification.inbox','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['inbox'], 2) }}">
          <a href="{{route('notification.inbox')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Inbox') }}">{{ __('adminstaticword.Inbox') }}</div>
          </a>
        </li>
        @endif
        @if(permissionCheck(['notification.sent','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['sent'], 2) }}">
          <a href="{{route('notification.sent')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Sent') }}">{{ __('adminstaticword.Sent') }}</div>
          </a>
        </li>
        @endif
        @if(permissionCheck(['notification.default','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['default'], 2) }}">
          <a href="{{route('notification.default')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Default') }}">{{ __('adminstaticword.Default') }}</div>
          </a>
        </li>
        @endif
      </ul>
    </li>
  @endif
  
  @if(permissionCheck(['discussion_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('forum', 1, 'active open') }}">
    <a href="{{route('discussion_forum.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-messages" aria-hidden="true"></i>
      <div data-i18n="Discussion Forum">Discussion Forum</div>
    </a>
  </li>
  @endif
  
  @if(permissionCheck(['iplog_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment('iplog') }}">
      <a href="{{route('ip_logs.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-list" aria-hidden="true"></i>
        <div data-i18n="User Logs">User Logs</div>
      </a>
    </li>
  @endif
  @foreach($customLinkList as $key => $value)
  <li class="menu-item">
    <a href="{{$value->custom_link}}" class="menu-link"
      onmouseover="this.style.backgroundColor='{{ $value->set_color ?? '#7167E8' }}'; this.style.color='white'; this.querySelector('i').style.color='white';"
        onmouseout="this.style.backgroundColor=''; this.style.color=''; this.querySelector('i').style.color='';">
      <i class="menu-icon tf-icons ti ti-arrow-up-right" aria-hidden="true"></i>
      <div data-i18n="{{$value->display_text}}">{{$value->display_text}}</div>
    </a>
  </li>
  @endforeach

  <!-- sso login -->
  <!-- Code re-back from history after removed -->
  @if(permissionCheck(['app_list','app_log','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['development_mode', 'api-import'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle gap-2">
      <i class="menu-icon tf-icons ti ti-code"></i>
      <div data-i18n="Development Mode">Development Mode</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['app_list','All Permission']))
        <li class="menu-item {{ Nav::hasSegment(['development_mode'], 1) }}">
          <a href="{{ route('developmentAppList') }}" class="menu-link">
            <div data-i18n="App List">App List</div>
          </a>
        </li>
      @endif
      @if(permissionCheck(['app_log','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['api-import'], 1) }}">
        <a href="{{route('development_mode.api_import')}}" class="menu-link">
          <div data-i18n="App Log">App Log</div>
        </a>
      </li>    
      @endif    
    </ul>
  </li>
@endif

@if(permissionCheck(['lmssso','All Permission']))
  <li class="menu-item">
    <a href="{{ route('lmssso') }}" class="menu-link" target="_blank">
      <i class="menu-icon tf-icons ti ti-arrow-up-right"></i>
      <!-- <div data-i18n="UMS Login">{{$client_info->name}}</div> -->
      <div data-i18n="UMS Login">Portal</div>
    </a>
  </li>
  @endif
 
</ul>