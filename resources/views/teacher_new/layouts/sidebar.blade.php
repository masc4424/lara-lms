<ul class="menu-inner py-1">
  <!-- Dashboards -->
  <li class="menu-item {{ Nav::isRoute('admin.index') }} {{ Nav::isRoute('teacher.attandance') }}">
    <a href="{{route('admin.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-dashboard"></i>
      <div data-i18n="{{ __('adminstaticword.Dashboard') }}">{{ __('adminstaticword.Dashboard') }}</div>
    </a>
  </li>

  @if(permissionCheck(['teacher_course_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute(['teacher.course.index','teacher.course.content','teacher.course.projects','teacher.course.projects.create','teacher.course.project_submissions', 'teacher.course.student', 'teacher.course.student_progress', 'teacher.course.copo', 'teacher.course.quizzes', 'teacher.course.assignment', 'teacher.course.announcement', 'teacher.course.evaluation_marking', 'teacher.gradebook.index', 'teacher.course.page', 'teacher.settings_course_import_export', 'teacher.course.lesson_plan', 'teacher.course_contain_exam_setup.create', 'teacher.course_contain_exam_setup.createAssignment', 'teacher.course_contain_exam_setup.edit', 'teacher.course_contain_exam_setup.assignQuestionSelection']) }}">
    <a href="{{route('teacher.course.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-book" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.Course') }}">{{ __('adminstaticword.Course') }}</div>
    </a>
  </li>
  @endif
  
  @if(permissionCheck(['teacher_custom_marks_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute(['teacher.custom-marks.index','teacher.custom-marks.assessment', 'teacher.custom-marks.assesment_student', 'teacher.custom-marks.rubric_assessment_student', 'teacher.custom-marks.after_submit_fetch_data', 'teacher.custom-marks.assesment_student_view']) }}">
    <a href="{{route('teacher.custom-marks.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-list-numbers" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.custommarks') }}">{{ __('adminstaticword.custommarks') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['lesson_plan_list','All Permission'])) 
  <li class="menu-item {{ Nav::hasSegment(['lesson-plan'], 2, 'active open') }}">
    <a href="{{route('teacher.lesson_plan.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-subtask" aria-hidden="true"></i>
        <div data-i18n="Lession Plan">Lesson Plan</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['teacher_myclass_list','All Permission'])) 
  <li class="menu-item {{ Nav::isRoute(['teacher.myclass.scheduled.index', 'teacher.myclass.completed.index', 'teacher.myclass.scheduled.attendance', 'teacher.myclass.lessonplan', 'teacher.lesson_plan.add_lesson', 'teacher.routine.completed_lesson_plan', 'teacher.myclass.lessonplan_live', 'teacher.routine.post_quiz_review', 'teacher.myclass.lesson_plan.startQuiz', 'teacher.routine.view_results', 'teacher.myclass.completed.assignment_result'], 0, 'active') }}">
    <a href="{{route('teacher.myclass.scheduled.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-video" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.myclass') }}">{{ __('adminstaticword.myclass') }}</div>
    </a>
  </li>
  @endif

  {{-- @if(permissionCheck(['teacher_myclass_list','All Permission']))  --}}
  <li class="menu-item {{ Nav::isRoute(['teacher.timetable.index'], 0, 'active') }}">
    <a href="{{route('teacher.timetable.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar-stats" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.TimeTable') }}">{{ __('adminstaticword.TimeTable') }}</div>
    </a>
  </li>
  {{-- @endif --}}

  @if(permissionCheck(['question.index','teacher_exam_management','teacher_exam_evaluation','All Permission']))
  <!-- User -->
  <li class="menu-item {{ Nav::hasSegment(['question','exam_template','examination','exam_setup'], 2, 'active open') }}  {{ Nav::isResource('check-individual-paper/e') ? 'active open' : '' }}  {{ Nav::isResource('check-bulk-papers/e') ? 'active open' : '' }} {{ Nav::isRoute('teacher.examination.index.live.exam') ? 'active open' : '' }} {{ Nav::isRoute('teacher.examination.student_summary.live' ? 'active open' : '') }} {{ Nav::isRoute('teacher.assessment' ? 'active open' : '') }}  {{ Nav::hasSegment('check-individual-paper-live', 2, 'active open') }}  {{ Nav::isResource('check-bulk-papers-live/e' ? 'active open' : '') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
      <div data-i18n="{{ __('adminstaticword.Examinations') }}">{{ __('adminstaticword.Examinations') }}</div>
    </a>
    <ul class="menu-sub">
    @if(permissionCheck(['question.index','All Permission']))
      <li class="menu-item {{ Nav::hasSegment('question') }}">
        <a href="{{route('teacher.question.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}</div>
        </a>
      </li>
    @endif

    {{-- @if(permissionCheck(['exam_management','All Permission'])) --}}
    @if(permissionCheck(['teacher_exam_management','All Permission']))
      <li class="menu-item {{ Nav::isRoute('teacher.examination.index') }} {{ Nav::isRoute('teacher.examination.student_summary') }} {{ Nav::isRoute('teacher.assessment') }}  {{ Nav::isResource('check-individual-paper/e') }} {{ Nav::isResource('check-bulk-papers/e') }}">
        <a href="{{route('teacher.examination.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
          <div data-i18n="Online Examination">Online Examination</div>
        </a>
      </li>
    @endif
    @if(permissionCheck(['live_exam','All Permission'])) 
      <li class="menu-item {{ Nav::isRoute('teacher.examination.index.live.exam') }} {{ Nav::isRoute('teacher.examination.student_summary.live') }} {{ Nav::isRoute('teacher.assessment') }}  {{ Nav::isResource('check-individual-paper-live/e') }} {{ Nav::isResource('check-bulk-papers-live/e') }}">
        <a href="{{route('teacher.examination.index.live.exam')}}" class="menu-link">
          <div data-i18n="Live exam">Online Proctor</div>
        </a>
      </li>
    @endif 
    @if(permissionCheck(['teacher_exam_evaluation','All Permission']))
      <li class="menu-item {{ Nav::isRoute('teacher.examination.evaluation') }} {{ Nav::isRoute('teacher.examination.evaluation_details') }}">
        <a href="{{route('teacher.examination.evaluation')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
          <div data-i18n="{{ __('adminstaticword.Evaluation') }}">{{ __('adminstaticword.Evaluation') }}</div>
        </a>
      </li>
    @endif
    </ul>
  </li>
  @endif

  @if(permissionCheck(['marksheet_list','All Permission']))
    <li class="menu-item {{ Nav::isRoute(['teacher.grading-certificate.marksheet.index']) }}">
      <a href="{{route('teacher.grading-certificate.marksheet.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-notes"></i>
        <div data-i18n="Semester Grade Card">Semester Grade Card</div>
      </a>
    </li>
  @endif

  @if(permissionCheck(['teacher_assignments_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('assignments', 2, 'active open') }} {{ Nav::isResource('check-individual-paper/a') }}  {{ Nav::isResource('check-bulk-papers/a') }}">
    <a href="{{route('teacher.assignments')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-writing" aria-hidden="true"></i>
      <div data-i18n="{{__('adminstaticword.Assignments') }}">{{__('adminstaticword.Assignments') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['routine','All Permission']))
  <li class="menu-item {{ Nav::isRoute('teacher.routine.index') }}">
    <a href="{{route('teacher.routine.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar-stats" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Routine') }}">{{ __('adminstaticword.Calendar') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['holiday_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('teacher.holiday.index') }}">
    <a href="{{route('teacher.holiday.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Holiday') }}">{{ __('adminstaticword.Holiday') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['teacher_program_admission_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('teacher.programadmission.index') || Nav::isRoute('teacher.programadmission.create') || Nav::isRoute('teacher.programadmission.edit') ? 'active' : '' }}">
    <a href="{{ route('teacher.programadmission.index') }}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-school" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.programadmission') }}">{{ __('adminstaticword.programadmission') }}</div>
    </a>
  </li>
  @endif



  @if(permissionCheck(['announcement_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('teacher.announcement.index') }}">
    <a href="{{route('teacher.announcement.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-speakerphone" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Announcement') }}">{{ __('adminstaticword.Announcement') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['teacher_reports_course_activity','teacher_reports_attendance','teacher_reports_class_allotment','teacher_reports_question_analysis','teacher_reports_course_todays','teacher_reports_course_student','teacher_reports_course_instructor','reports_exam_list_attence','reports_exam_list_marks','teacher_reports_examination','All Permission']))
  <!-- Report -->
  <li class="menu-item {{ Nav::isResource('teacher/report', null, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-chart-pie-3"></i>
      <div data-i18n="Reports & Analytics">Reports & Analytics</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['teacher_reports_course_activity','All Permission']))
      <li class="menu-item {{ Nav::isRoute(['teacher.reports.course_activity', 'teacher.reports.lesson_plan']) }}">
        <a href="{{route('teacher.reports.course_activity')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.CourseActivity') }}">{{ __('adminstaticword.CourseActivity') }}</div>
        </a>
      </li>
      @endif
      {{--
      <li class="menu-item {{ Nav::isRoute('teacher.reports.course_progress') }}">
        <a href="{{route('teacher.reports.course_progress')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.CourseProgress') }}">{{ __('adminstaticword.CourseProgress') }}</div>
        </a>
      </li> --}}

      @if(permissionCheck(['teacher_reports_examination','All Permission']))
        <li class="menu-item {{ Nav::isRoute('teacher.reports.examination') }}">
          <a href="{{route('teacher.reports.examination')}}" class="menu-link">
            <div data-i18n="{{ __('adminstaticword.Examination') }}">{{ __('adminstaticword.Examination') }}</div>
          </a>
        </li>
      @endif
      {{-- <li class="menu-item {{ Nav::isRoute('teacher.reports.term') }}">
        <a href="{{route('teacher.reports.term')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Term') }}">{{ __('adminstaticword.Term') }}</div>
        </a>
      </li>

      !--}}

      @if(permissionCheck(['teacher_reports_attendance','All Permission']))
      <li class="menu-item {{ Nav::isRoute('teacher.reports.attendance') }}">
        <a href="{{route('teacher.reports.attendance')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Attendance') }}">{{ __('adminstaticword.Attendance') }}</div>
        </a>
      </li>
      @endif

      @if(permissionCheck(['teacher_reports_class_allotment','All Permission']))
      <li class="menu-item {{ Nav::isRoute('teacher.reports.class_allotment') }}">
        <a href="{{route('teacher.reports.class_allotment')}}" class="menu-link">
          <div data-i18n="Class Allotment">Class Allotment</div>
        </a>
      </li>
      @endif
      {{--
      @if(permissionCheck(['reports_exam_upcoming','exam_running','exam_todays','reports_exam_upcoming','reports_exam_completed','reports_exam_list','reports_exam_list_attence','reports_exam_list_marks','All Permission']))
      <li class="menu-item {{ Nav::isResource('report/exam', NULL, 'active open') }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <div data-i18n="Exam">Exam</div>
        </a>
        <ul class="menu-sub">
          @if(permissionCheck(['exam_running','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.running') }}">
            <a href="{{route('teacher.reports.exam.running')}}" class="menu-link">
              <div data-i18n="Running">Running</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['exam_todays','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.todays') }}">
            <a href="{{route('teacher.reports.exam.todays')}}" class="menu-link">
              <div data-i18n="Today's">Today's</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_upcoming','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.upcoming') }}">
            <a href="{{route('teacher.reports.exam.upcoming')}}" class="menu-link">
              <div data-i18n="Upcoming">Upcoming</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_completed','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.completed') }}">
            <a href="{{route('teacher.reports.exam.completed')}}" class="menu-link">
              <div data-i18n="Completed">Completed</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_list','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.list') }}">
            <a href="{{route('teacher.reports.exam.list')}}" class="menu-link">
              <div data-i18n="Examination Summary">Examination Summary</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_list_attence','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.list_attence') }}">
            <a href="{{route('teacher.reports.exam.list_attence')}}" class="menu-link">
              <div data-i18n="Attendance Log">Attendance Log</div>
            </a>
          </li>
          @endif

          @if(permissionCheck(['reports_exam_list_marks','All Permission']))
          <li class="menu-item {{ Nav::isRoute('teacher.reports.exam.list_marks') }}">
            <a href="{{route('teacher.reports.exam.list_marks')}}" class="menu-link">
              <div data-i18n="Student Marks">Student Marks</div>
            </a>
          </li>
          @endif


        </ul>
      </li>
      @endif
      !--}}
      @if(permissionCheck(['teacher_reports_question_analysis','All Permission']))
      <li class="menu-item {{ Nav::isRoute('teacher.reports.qa.index') }}">
        <a href="{{route('teacher.reports.qa.index')}}" class="menu-link">
          <div data-i18n="Question Analysis">Question Analysis</div>
        </a>
      </li>
      @endif
    </ul>
    <ul class="menu-sub">
      @if(permissionCheck(['teacher_reports_course_todays','teacher_reports_course_student','teacher_reports_course_instructor','reports_exam_list_attence','reports_exam_list_marks','All Permission']))
        <li class="menu-item {{ Nav::isResource('report/course', NULL, 'active open') }}">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div data-i18n="Course">Course</div>
          </a>
          <ul class="menu-sub">
            @if(permissionCheck(['teacher_reports_course_todays','All Permission']))
            <li class="menu-item {{ Nav::isRoute(['teacher.reports.course.todays','teacher.reports.course.routine_attendance']) }}">
              <a href="{{route('teacher.reports.course.todays')}}" class="menu-link">
                <div data-i18n="Today's Classes">Today's Classes</div>
              </a>
            </li>
            @endif

            @if(permissionCheck(['teacher_reports_course_student','All Permission']))
            <li class="menu-item {{ Nav::isRoute(['teacher.reports.course.student', 'teacher.reports.course.student.list']) }}">
              <a href="{{route('teacher.reports.course.student')}}" class="menu-link">
                <div data-i18n="Enrolled Students">Enrolled Students</div>
              </a>
            </li>
            @endif

            @if(permissionCheck(['teacher_reports_course_instructor','All Permission']))
            <li class="menu-item {{ Nav::isRoute('teacher.reports.course.instractor') }}">
              <a href="{{route('teacher.reports.course.instractor')}}" class="menu-link">
                <div data-i18n="Co-Teachers">Co-Teachers</div>
              </a>
            </li>
            @endif
            {{-- 

            <li class="menu-item {{ Nav::isRoute('teacher.reports.course.attendance_list') }}">
              <a href="{{route('teacher.reports.course.attendance_list')}}" class="menu-link">
                <div data-i18n="Student Attendance">Student Attendance</div>
              </a>
            </li>
            !--}}

            

          </ul>
        </li>
      @endif
    </ul>
  </li>
  @endif

  @if(permissionCheck(['teacher_mentorship_session_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment(['mentorship-diary'], 2, 'active open') }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-vocabulary"></i>
        <div data-i18n="{{ __('adminstaticword.MentorshipDiary') }}">{{ __('adminstaticword.MentorshipDiary') }}</div>
      </a>
      <ul class="menu-sub">
        @if(permissionCheck(['teacher_mentorship_session_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['mentorship-session'], 3) }}">
            <a href="{{route(name: 'teacher.mentorship_session.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Mentorship') }} {{ __('adminstaticword.Session') }}">{{ __('adminstaticword.Mentorship') }} {{ __('adminstaticword.Session') }}</div>
            </a>
          </li>
        @endif  
        {{-- @if(permissionCheck(['under_development','All Permission']))  
          <li class="menu-item {{ Nav::hasSegment(['mentorship-report'], 3) }}">
            <a href="{{route('teacher.mentorship_report.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Mentorship') }} {{ __('adminstaticword.report') }}">{{ __('adminstaticword.Mentorship') }} {{ __('adminstaticword.Report') }}</div>
            </a>
          </li>
        @endif
        @if(permissionCheck(['under_development','All Permission']))  
          <li class="menu-item {{ Nav::hasSegment(['parent-teacher-meeting'], 3) }}">
            <a href="{{route('teacher.mentorship.parent_teacher_meeting')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Parent') }} {{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Meeting') }}">{{ __('adminstaticword.Parent') }} {{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Meeting') }}</div>
            </a>
          </li>
        @endif --}}
      </ul>
    </li>
  @endif
  
  <!-- Notification -->
  @if(permissionCheck(['teacher_notification_create_button','teacher_notification_default','teacher_notification_inbox_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment(['notification'], 2, 'active open') }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle gap-2">
        <i class="ti ti-mail-opened fs-4"></i>
        <div data-i18n="{{ __('adminstaticword.Notification') }}">{{ __('adminstaticword.Notification') }}</div>
      </a>
      <ul class="menu-sub">
        @if(permissionCheck(['teacher_notification_inbox_list','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['inbox'], 3) }}">
            <a href="{{route('teacher.notification.inbox')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Inbox') }}">{{ __('adminstaticword.Inbox') }}</div>
            </a>
          </li>
        @endif
        @if(permissionCheck(['teacher_notification_create_button','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['sent'], 3) }}">
            <a href="{{route('teacher.notification.sent')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Sent') }}">{{ __('adminstaticword.Sent') }}</div>
            </a>
          </li>
        @endif
        @if(permissionCheck(['teacher_notification_default','All Permission']))
          <li class="menu-item {{ Nav::hasSegment(['default'], 3) }}">
            <a href="{{route('teacher.notification.default')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Default') }}">{{ __('adminstaticword.Default') }}</div>
            </a>
          </li>
        @endif
      </ul>
    </li>
  @endif

    <!-- Program -->
    @if(permissionCheck(['teacher_bulk_import_list','All Permission']))
    <li class="menu-item {{ Nav::isRoute('teacher.bulkimport.showimportfiles') }}">
      <a href="{{route('teacher.bulkimport.showimportfiles','question')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-copy"></i>
        <div data-i18n="Bulk Upload Details">Bulk Upload Details</div>
      </a>
    </li>
    @endif

    @if(permissionCheck(['discussion_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment('forum', 2, 'active open') }}">
      <a href="{{route('teacher.discussion_forum.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-messages" aria-hidden="true"></i>
        <div data-i18n="Discussion Forum">Discussion Forum</div>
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
 


</ul>