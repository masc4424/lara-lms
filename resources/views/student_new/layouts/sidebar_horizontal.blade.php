@php
  $currentUrl = request()->url();
  $currentRoute = Route::currentRouteName();
  
  // Helper function to check if route is active
  $isActiveRoute = function($routes) use ($currentRoute) {
    $routes = is_array($routes) ? $routes : [$routes];
    return in_array($currentRoute, $routes) ? 'active' : '';
  };
  
  $isActiveSegment = function($segments) use ($currentUrl) {
    $segments = is_array($segments) ? $segments : [$segments];
    foreach($segments as $segment) {
      if(str_contains($currentUrl, '/'.$segment)) return 'active';
    }
    return '';
  };
@endphp

<ul class="menu-inner py-1">

  {{-- Dashboard --}}
  <li class="menu-item {{ $isActiveRoute('admin.index') }}">
    <a href="{{route('admin.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-dashboard"></i>
      <div>{{ __('adminstaticword.Dashboard') }}</div>
    </a>
  </li>

  {{-- Course --}}
  @if(permissionCheck(['student_course_list','All Permission']))
  <li class="menu-item {{ $isActiveSegment('course') }}">
    <a href="{{route('student.course.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-book" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.Course') }}</div>
    </a>
  </li>
  @endif

  {{-- Certificate --}}
  @if(permissionCheck(['student_certificate_list','All Permission']))
  <li class="menu-item {{ $isActiveSegment('certificate') }}">
    <a href="{{route('student.certificate.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-certificate" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.Certificate') }}</div>
    </a>
  </li>
  @endif

  {{-- Apply for Course --}}
  @if(permissionCheck(['apply_course_list','All Permission']))
  <li class="menu-item {{ $isActiveSegment('apply_course') }}">
    <a href="{{route('student.apply_course.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-hand-finger" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.ApplyForCourse') }}</div>
    </a>
  </li>
  @endif

  {{-- Examination --}}
  @if(permissionCheck(['student_exam_list','All Permission']))
  <li class="menu-item {{ $isActiveRoute('myexams.show') }}">
    <a href="{{route('myexams.show')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.Examination') }}</div>
    </a>
  </li>
  @endif

  {{-- Online Exam --}}
  @if(permissionCheck(['simple_online_exam','All Permission']))
  <li class="menu-item {{ $isActiveRoute('myexams.simple_online_exam') }}">
    <a href="{{route('myexams.simple_online_exam')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
      <div>Online {{ __('adminstaticword.Exam') }}</div>
    </a>
  </li>
  @endif

  {{-- Assignments --}}
  @if(permissionCheck(['student_assignment_list','All Permission']))
  <li class="menu-item {{ $isActiveSegment('assignments') }}">
    <a href="{{route('student.assignments')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-writing" aria-hidden="true"></i>
      <div>{{__('adminstaticword.Assignments') }}</div>
    </a>
  </li>
  @endif

  {{-- Marksheet --}}
  @if(permissionCheck(['marksheet_list','All Permission']))
  <li class="menu-item {{ $isActiveSegment('marksheet') }}">
    <a href="{{route('student.marksheet')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-notes" aria-hidden="true"></i>
      <div>{{__('adminstaticword.SemesterGradeCard') }}</div>
    </a>
  </li>
  @endif

  {{-- Enrollment (dropdown) --}}
  @if(permissionCheck(['student_exam_enrollment','student_semester_subject_application_list','student_backlog_exam_enrollment','student_review_exam_enrollment','All Permission']))
  @php
    $enrollmentActive = $isActiveSegment(['exam-enrollment','semester_subject_application','backlog-exam-enrollment','review-exam-enrollment']);
  @endphp
  <li class="menu-item {{ $enrollmentActive }} {{ $enrollmentActive ? 'open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
      <div>{{ __('adminstaticword.Enrollment') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_semester_subject_application_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.semester_subject_application.form') }}">
        <a href="{{route('student.semester_subject_application.form')}}" class="menu-link">
          <div>{{ __('adminstaticword.elective') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.Selection') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_exam_enrollment','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.exam-enrollment.index') }}">
        <a href="{{route('student.exam-enrollment.index')}}" class="menu-link">
          <div>{{ __('adminstaticword.Examination_Enrollment') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_backlog_exam_enrollment','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.backlog-exam-enrollment.index') }}">
        <a href="{{route('student.backlog-exam-enrollment.index')}}" class="menu-link">
          <div>Backlog {{ __('adminstaticword.Examination_Enrollment') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_review_exam_enrollment','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.review-exam-enrollment.index') }}">
        <a href="{{route('student.review-exam-enrollment.index')}}" class="menu-link">
          <div>Review {{ __('adminstaticword.Examination_Enrollment') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  {{-- Exam Routine --}}
  @if(permissionCheck(['student_examination_routine','All Permission']))
  <li class="menu-item {{ $isActiveRoute('student.exam_routine.index') }}">
    <a href="{{route('student.exam_routine.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-clock" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Routine') }}</div>
    </a>
  </li>
  @endif

  {{-- Timetable --}}
  @if(permissionCheck(['student_timetable','All Permission']))
  <li class="menu-item {{ $isActiveRoute('student.timetable.index') }}">
    <a href="{{route('student.timetable.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar-stats" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.TimeTable') }}</div>
    </a>
  </li>
  @endif

  {{-- Routine (dropdown) --}}
  @if(permissionCheck(['student_routine_list','student_my_classes_list','All Permission']))
  @php
    $routineActive = $isActiveSegment(['routine','myclass']);
  @endphp
  <li class="menu-item {{ $routineActive }} {{ $routineActive ? 'open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-calendar-stats"></i>
      <div>{{ __('adminstaticword.Routine') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_routine_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.routine.index') }}">
        <a href="{{route('student.routine.index')}}" class="menu-link">
          <div>{{ __('adminstaticword.Calendar') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_my_classes_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute(['student.myclass.scheduled.index','student.myclass.completed.index','student.routine.completed_lesson_plan','student.routine.view_leaderboard','student.routine.pre_lesson_plan','student.routine.live_lesson_plan']) }}">
        <a href="{{route('student.myclass.scheduled.index')}}" class="menu-link">
          <div>{{ __('adminstaticword.myclass') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  {{-- Holiday --}}
  @if(permissionCheck(['student_holiday_list','All Permission']))
  <li class="menu-item {{ $isActiveRoute('student.holiday.index') }}">
    <a href="{{route('student.holiday.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.Holiday') }}</div>
    </a>
  </li>
  @endif

  {{-- Announcement --}}
  @if(permissionCheck(['student_announcement_list','All Permission']))
  <li class="menu-item {{ $isActiveRoute('student.announcement.index') }}">
    <a href="{{route('student.announcement.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-speakerphone" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.Announcement') }}</div>
    </a>
  </li>
  @endif

  {{-- Reports (dropdown) --}}
  @if(permissionCheck(['student_exam_report_list','student_course_report_list','student_leaderboard_report_list','student_term_report_list','student_attendance_report_list','All Permission']))
  @php
    $reportsActive = $isActiveSegment('reports');
  @endphp
  <li class="menu-item {{ $reportsActive }} {{ $reportsActive ? 'open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-chart-pie-3"></i>
      <div>{{ __('adminstaticword.ReportsAndAnalytics') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_exam_report_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.reports.exam') }}">
        <a href="{{route('student.reports.exam')}}" class="menu-link">
          <div>Exam Performance</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_course_report_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.reports.course') }}">
        <a href="{{route('student.reports.course')}}" class="menu-link">
          <div>{{ __('adminstaticword.CoursePerformance') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_leaderboard_report_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.reports.exam_leaderboard') }}">
        <a href="{{route('student.reports.exam_leaderboard')}}" class="menu-link">
          <div>{{ __('adminstaticword.ExamLeaderboard') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_term_report_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.reports.term') }}">
        <a href="{{route('student.reports.term')}}" class="menu-link">
          <div>{{ __('adminstaticword.Term') }}</div>
        </a>
      </li>
      @endif
      @if(permissionCheck(['student_attendance_report_list','All Permission']))
      <li class="menu-item {{ $isActiveRoute('student.reports.attendance') }}">
        <a href="{{route('student.reports.attendance')}}" class="menu-link">
          <div>{{ __('adminstaticword.Attendance') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  {{-- Mentorship --}}
  @if(permissionCheck(['student_mentorship_logs','All Permission']))
  <li class="menu-item {{ $isActiveRoute('student.mentorship.index') }}">
    <a href="{{route('student.mentorship.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-vocabulary" aria-hidden="true"></i>
      <div>{{ __('adminstaticword.MentorshipLogs') }}</div>
    </a>
  </li>
  @endif

  {{-- Notification (dropdown) --}}
  @if(permissionCheck(['student_notification_inbox_list','All Permission']))
  @php
    $notifActive = $isActiveSegment('notification');
  @endphp
  <li class="menu-item {{ $notifActive }} {{ $notifActive ? 'open' : '' }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle gap-2">
      <i class="ti ti-mail-opened fs-4"></i>
      <div>{{ __('adminstaticword.Notification') }}</div>
    </a>
    <ul class="menu-sub">
      @if(permissionCheck(['student_notification_inbox_list','All Permission']))
      <li class="menu-item {{ $isActiveSegment('inbox') }}">
        <a href="{{route('student.notification.inbox')}}" class="menu-link">
          <div>{{ __('adminstaticword.Inbox') }}</div>
        </a>
      </li>
      @endif
    </ul>
  </li>
  @endif

  {{-- Program Admission --}}
  @if(permissionCheck(['student_program_admission_list','All Permission']))
  <li class="menu-item {{ $isActiveRoute(['student.programadmission.index','student.programadmission.create','student.programadmission.edit']) }}">
    <a href="{{route('student.programadmission.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-school" aria-hidden="true"></i>
      <div>Admission for Program</div>
    </a>
  </li>
  @endif

  {{-- Discussion Forum --}}
  @if(permissionCheck(['discussion_list','All Permission']))
  <li class="menu-item {{ $isActiveSegment('forum') }}">
    <a href="{{route('student.discussion_forum.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-messages" aria-hidden="true"></i>
      <div>Discussion Forum</div>
    </a>
  </li>
  @endif

  {{-- Custom Links --}}
  @foreach($customLinkList as $key => $value)
  <li class="menu-item">
    <a href="{{$value->custom_link}}" class="menu-link"
      onmouseover="this.style.backgroundColor='{{ $value->set_color ?? '#7167E8' }}'; this.style.color='white'; this.querySelector('i').style.color='white';"
      onmouseout="this.style.backgroundColor=''; this.style.color=''; this.querySelector('i').style.color='';">
      <i class="menu-icon tf-icons ti ti-arrow-up-right" aria-hidden="true"></i>
      <div>{{$value->display_text}}</div>
    </a>
  </li>
  @endforeach

</ul>