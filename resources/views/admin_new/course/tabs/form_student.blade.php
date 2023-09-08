@if(count($course_sections)>0)

  <div class="col-xl-12 mt-3">
    <div class="nav-align-top nav-tabs-shadow">
      <ul class="nav nav-tabs" role="tablist">
        @foreach($course_sections as $key => $course_user)
        <li class="nav-item" role="presentation">
          <a href="{{route('course.section_student',[$row->id, $course_user->section_id])}}" class="nav-link @if($active_section->section_id==$course_user->section_id) active @endif" role="tab">
            {{$course_user->name}} ({{(int)$course_user->total_student}})
          </a>
        </li>
        @endforeach
      </ul>
    </div>
  </div>

  @if(!empty($active_section->section_id))
  <div class="row">
    <div class="col-12">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
        <h5 class="card-header">{{__('adminstaticword.Assign')}} {{__('adminstaticword.Students')}}</h5>
      </div>
    </div>
  </div>
  <form id="validation-form" class="g-3" method="post" action="{{route('course.assign_students_by_section',[$row->id, $active_section->section_id])}}">
    {{ csrf_field() }}
    <div class="card">
      <div class="card-datatable table" data-action="{{route('course.section_student',[$row->id, $active_section->section_id])}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
              <th>{{ __('adminstaticword.Email') }}</th>
              <th>Unique id</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    <div class="col-12">
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
        Assign
      </button>
      <a href="{{route('course.section_student',[$row->id, $active_section->section_id])}}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
    </div>
  </form>
  @endif

@endif

