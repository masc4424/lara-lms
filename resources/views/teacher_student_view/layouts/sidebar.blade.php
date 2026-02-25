<ul class="menu-inner py-1">
  <!-- Dashboards -->

  <li class="menu-item {{ Nav::isRoute('admin.index') }}">
    <a href="{{route('admin.index')}}" class="menu-link">
      <i class="menu-icon tf-icons ti ti-dashboard"></i>
      <div data-i18n="{{ __('adminstaticword.Dashboard') }}">{{ __('adminstaticword.My') }} {{ __('adminstaticword.Profile') }}</div>
    </a>
  </li>
  

  <li class="menu-item {{ Nav::isRoute('teacher_student_view.course.index') }} disabled">
    {{--<a href="{{route('teacher_student_view.course.index')}}" class="menu-link disabled">!--}}
    <a href="#" class="menu-link disabled">
      <i class="menu-icon tf-icons ti ti-book" aria-hidden="true"></i>
      <div data-i18n="{{  __('adminstaticword.Course') }}">{{ __('adminstaticword.Course') }}</div>
    </a>
  </li>

</ul>