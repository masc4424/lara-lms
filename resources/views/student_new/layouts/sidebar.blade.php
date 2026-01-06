<ul class="menu-inner py-1">
  <!-- Dashboards -->

  <li class="menu-item {{ Nav::isRoute('admin.index') }}">
    <a href="{{route('admin.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-dashboard"></i>
      <div data-i18n="{{ __('adminstaticword.Dashboard') }}">{{ __('adminstaticword.Dashboard') }}</div>
    </a>
  </li>
  
  @if(permissionCheck(['student_course_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('course', 2, 'active open') }}">
    <a href="{{route('student.course.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-book" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.Course') }}">{{ __('adminstaticword.Course') }}</div>
    </a>
  </li>
  @endif
  
  @if(permissionCheck(['student_certificate_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('certificate', 2, 'active open') }}">
    <a href="{{route('student.certificate.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-certificate" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.Certificate') }}">{{ __('adminstaticword.Certificate') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['apply_course_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment('apply_course', 2, 'active open') }}">
      <a href="{{route('student.apply_course.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-hand-finger" aria-hidden="true"></i>
        <div data-i18n="{{  __('adminstaticword.ApplyForCourse') }}">{{ __('adminstaticword.ApplyForCourse') }}</div>
      </a>
    </li>
  @endif

  

 @if(permissionCheck(['student_exam_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('myexams.show') }}">
    <a href="{{route('myexams.show')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Examination') }}">{{ __('adminstaticword.Examination') }}</div>
    </a>
  </li>
  @endif

@if(permissionCheck(['simple_online_exam','All Permission']))
  <li class="menu-item {{ Nav::isRoute('myexams.simple_online_exam') }}">
    <a href="{{route('myexams.simple_online_exam')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
      <div data-i18n="Online {{ __('adminstaticword.Examination') }}">Online {{ __('adminstaticword.Exam') }}</div>
    </a>
  </li>
@endif

  @if(permissionCheck(['student_assignment_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('assignments', 2, 'active open') }}">
    <a href="{{route('student.assignments')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-writing" aria-hidden="true"></i>
      <div data-i18n="{{__('adminstaticword.Assignments') }}">{{__('adminstaticword.Assignments') }}</div>
    </a>
  </li>
  @endif

  
  @if(permissionCheck(['marksheet_list','All Permission']))
    <li class="menu-item {{ Nav::hasSegment('marksheet', 2, 'active open') }}">
      <a href="{{route('student.marksheet')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-notes" aria-hidden="true"></i>
        <div data-i18n="{{__('adminstaticword.SemesterGradeCard') }}">{{__('adminstaticword.SemesterGradeCard') }}</div>
      </a>
    </li>
  @endif

  @if(permissionCheck(['student_exam_enrollment','student_semester_subject_application_list','student_backlog_exam_enrollment','student_review_exam_enrollment','All Permission']))
    <li class="menu-item {{ Nav::hasSegment(['exam-enrollment', 'semester_subject_application','backlog-exam-enrollment'], 2, 'active open') }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
        <div data-i18n="{{ __('adminstaticword.Enrollment') }}">{{ __('adminstaticword.Enrollment') }}</div>
      </a>
      <ul class="menu-sub">
        @if(permissionCheck(['student_semester_subject_application_list','All Permission']))
          <li class="menu-item {{ Nav::isRoute('student.semester_subject_application.form') }}">
            <a href="{{route('student.semester_subject_application.form')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.elective') }}">{{ __('adminstaticword.elective') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Selection') }}</div>
            </a>
          </li>
        @endif
        @if(permissionCheck(['student_exam_enrollment','All Permission']))
          <li class="menu-item {{ Nav::isRoute('student.exam-enrollment.index') }}">
            <a href="{{route('student.exam-enrollment.index')}}" class="menu-link">
              <div data-i18n="{{ __('adminstaticword.Examination_Enrollment') }}">{{ __('adminstaticword.Examination_Enrollment') }}</div>
            </a>
          </li>
        @endif
        @if(permissionCheck(['student_backlog_exam_enrollment','All Permission']))
          <li class="menu-item {{ Nav::isRoute('student.backlog-exam-enrollment.index') }}">
            <a href="{{route('student.backlog-exam-enrollment.index')}}" class="menu-link">
              <div data-i18n="Backlog {{ __('adminstaticword.Examination_Enrollment') }}">Backlog {{ __('adminstaticword.Examination_Enrollment') }}</div>
            </a>
          </li>
        @endif
        @if(permissionCheck(['student_review_exam_enrollment','All Permission']))
        <li class="menu-item {{ Nav::isRoute('student.review-exam-enrollment.index') }}">
            <a href="{{route('student.review-exam-enrollment.index')}}" class="menu-link">
            <i class="menu-icon tf-icons ti ti ti-clock" aria-hidden="true"></i>
            <div data-i18n="Review {{ __('adminstaticword.Examination_Enrollment') }}">Review {{ __('adminstaticword.Examination_Enrollment') }}</div>
          </a>
        </li>
        @endif
      </ul>
    </li>
  @endif

  @if(permissionCheck(['student_examination_routine','All Permission']))
  <li class="menu-item {{ Nav::isRoute('student.exam_routine.index') }}">
      <a href="{{route('student.exam_routine.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti ti-clock" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Routine') }}">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Routine') }}</div>
    </a>
  </li>
  @endif

  {{-- @if(permissionCheck(['student_examination_routine','All Permission'])) --}}
  <li class="menu-item {{ Nav::isRoute('student.timetable.index') }}">
    <a href="{{route('student.timetable.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar-stats" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.TimeTable') }}">{{ __('adminstaticword.TimeTable') }}</div>
    </a>
  </li>
  {{-- @endif --}}

  @if(permissionCheck(['student_routine_list','student_my_classes_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['routine', 'myclass'], 2, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
      <div data-i18n="{{ __('adminstaticword.Routine') }}">{{ __('adminstaticword.Routine') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_routine_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('student.routine.index') }}">
        <a href="{{route('student.routine.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Routine') }}">{{ __('adminstaticword.Calendar') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_my_classes_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute(['student.myclass.scheduled.index', 'student.myclass.completed.index', 'student.routine.completed_lesson_plan', 'student.routine.view_leaderboard', 'student.routine.pre_lesson_plan', 'student.routine.live_lesson_plan']) }}">
        <a href="{{route('student.myclass.scheduled.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.myclass') }}">{{ __('adminstaticword.myclass') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  @if(permissionCheck(['student_holiday_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('student.holiday.index') }}">
    <a href="{{route('student.holiday.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Holiday') }}">{{ __('adminstaticword.Holiday') }}</div>
    </a>
  </li>
  @endif

  @if(permissionCheck(['student_announcement_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('student.announcement.index') }}">
    <a href="{{route('student.announcement.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-speakerphone" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Announcement') }}">{{ __('adminstaticword.Announcement') }}</div>
    </a>
  </li>
  @endif

  <!-- User -->
  @if(permissionCheck(['student_exam_report_list','student_course_report_list','student_leaderboard_report_list','student_term_report_list','student_attendance_report_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['reports'], 2, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-chart-pie-3"></i>
      <div data-i18n="{{ __('adminstaticword.ReportsAndAnalytics') }}">{{ __('adminstaticword.ReportsAndAnalytics') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_exam_report_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('student.reports.exam') }}">
        <a href="{{route('student.reports.exam')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Examination') }}">Exam Performance</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_course_report_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('student.reports.course') }}">
        <a href="{{route('student.reports.course')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.CoursePerformance') }}">{{ __('adminstaticword.CoursePerformance') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_leaderboard_report_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('student.reports.exam_leaderboard') }}">
        <a href="{{route('student.reports.exam_leaderboard')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.ExamLeaderboard') }}">{{ __('adminstaticword.ExamLeaderboard') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_term_report_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('student.reports.term') }}">
        <a href="{{route('student.reports.term')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Term') }}">{{ __('adminstaticword.Term') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_attendance_report_list','All Permission']))
      <li class="menu-item {{ Nav::isRoute('student.reports.attendance') }}">
        <a href="{{route('student.reports.attendance')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Attendance') }}">{{ __('adminstaticword.Attendance') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  <!--Mentorship-->
  @if(permissionCheck(['student_mentorship_logs','All Permission']))
  <li class="menu-item {{ Nav::isRoute('student.mentorship.index') }}">
    <a href="{{route('student.mentorship.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-vocabulary" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.MentorshipLogs') }}">{{ __('adminstaticword.MentorshipLogs') }}</div>
    </a>
  </li>
  @endif
  
  <!-- Notification -->
  @if(permissionCheck(['student_notification_inbox_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment(['notification'], 2, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle gap-2">
      <i class="ti ti-mail-opened fs-4"></i>
      <div data-i18n="{{ __('adminstaticword.Notification') }}">{{ __('adminstaticword.Notification') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_notification_inbox_list','All Permission']))
      <li class="menu-item {{ Nav::hasSegment(['inbox'], 3) }}">
        <a href="{{route('student.notification.inbox')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Inbox') }}">{{ __('adminstaticword.Inbox') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  @if(permissionCheck(['student_program_admission_list','All Permission']))
  <li class="menu-item {{ Nav::isRoute('student.programadmission.index') || Nav::isRoute('student.programadmission.create') || Nav::isRoute('student.programadmission.edit') ? 'active' : '' }}">      
    <a href="{{route('student.programadmission.index')}}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-school" aria-hidden="true"></i>
        <div data-i18n="Admission for Program">Admission for Program</div>
      </a>
    </li>
  @endif

  @if(permissionCheck(['discussion_list','All Permission']))
  <li class="menu-item {{ Nav::hasSegment('forum', 2, 'active open') }}">
    <a href="{{route('student.discussion_forum.index')}}" class="menu-link">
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