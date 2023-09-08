<ul class="menu-inner py-1">
  <!-- Dashboards -->
  <li class="menu-item {{ Nav::isRoute('admin.index') }} {{ Nav::isRoute('teacher.attandance') }}">
    <a href="{{route('admin.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-dashboard"></i>
      <div data-i18n="{{ __('adminstaticword.Dashboard') }}">{{ __('adminstaticword.Dashboard') }}</div>
    </a>
  </li>

  <li class="menu-item {{ Nav::isRoute('teacher.course.index') }}">
    <a href="{{route('teacher.course.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-book" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.Course') }}">{{ __('adminstaticword.Course') }}</div>
    </a>
  </li>

 




  <!-- User -->
  @if(Gate::check('question.index') || Gate::check('library') )
  <li class="menu-item {{ Nav::hasSegment(['question','exam_template','exam_setup'], 1, 'active open') }}">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
      <div data-i18n="{{ __('adminstaticword.Examinations') }}">{{ __('adminstaticword.Examinations') }}</div>
    </a>
    <ul class="menu-sub">

      <li class="menu-item {{ Nav::hasSegment('question') }}">
        <a href="{{route('teacher.question.index')}}" class="menu-link">
          <div data-i18n="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}</div>
        </a>
      </li>
  
      <li class="menu-item {{ Nav::isRoute('teacher.examination.index') }} {{ Nav::isRoute('teacher.examination.student_summary') }} {{ Nav::isRoute('teacher.assessment') }}">
        <a href="{{route('teacher.examination.index')}}" class="menu-link">
          <i class="menu-icon tf-icons ti ti-clipboard-check" aria-hidden="true"></i>
          <div data-i18n="{{ __('adminstaticword.Examination') }}">{{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }}</div>
        </a>
      </li>

    </ul>
  </li>
  @endif

  <li class="menu-item {{ Nav::isRoute('teacher.routine.index') }}">
    <a href="{{route('teacher.routine.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar-stats" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Routine') }}">{{ __('adminstaticword.Routine') }}</div>
    </a>
  </li>

  <li class="menu-item {{ Nav::isRoute('teacher.holiday.index') }}">
    <a href="{{route('teacher.holiday.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-calendar" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Holiday') }}">{{ __('adminstaticword.Holiday') }}</div>
    </a>
  </li>

  <li class="menu-item {{ Nav::isRoute('teacher.announcement.index') }}">
    <a href="{{route('teacher.announcement.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-speakerphone" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Announcement') }}">{{ __('adminstaticword.Announcement') }}</div>
    </a>
  </li>

  <li class="menu-item {{ Nav::isRoute('teacher.reports.index') }}">
    <a href="{{route('teacher.reports.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-chart-bar" aria-hidden="true"></i>
      <div data-i18n="{{ __('adminstaticword.Report') }}">{{ __('adminstaticword.Report') }}</div>
    </a>
  </li>

  
</ul>