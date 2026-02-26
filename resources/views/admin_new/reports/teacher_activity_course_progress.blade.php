@extends(view_admin.'/layouts.master')
@section('title', 'Teacher Activity')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Teacher Activity</h5>
    </div>
  </div>
</div>

<!-- <form class="row g-2" id="validation-form" method="get" action="#" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Term">
        <option value="">Term</option>
        <option value="1">Term 1</option>
        <option value="2">Term 2</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <div class="form-group">
      <select id="teacher_id" name="teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher">
        <option value="">Teacher</option>
        <option value="101">John Doe</option>
        <option value="102">Jane Smith</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i> Show Report
    </button>
  </div>
</form> -->
<ul class="nav nav-tabs mb-4" role="tablist">
  <li class="nav-item">
    <button
      type="button"
      class="nav-link active"
      role="tab"
      data-bs-toggle="tab"
      data-bs-target="#navs-top-course"
      aria-controls="navs-top-course"
      aria-selected="true">
      Course Progress
    </button>
  </li>
  <li class="nav-item">
    <a
      href="{{route('reports.teacher_activity_attandance')}}{{$qparam}}"
      class="nav-link"
      role="tab"
      data-bs-target="#navs-top-home"
      aria-controls="navs-top-home"
      aria-selected="true">
      Attendance
    </a>
  </li>
  <li class="nav-item">
    <a
      href="{{route('reports.teacher_activity_course_performance')}}{{$qparam}}"
      class="nav-link"
      role="tab"
      aria-controls="navs-top-profile"
      aria-selected="false">
      Course Performance
    </a>
  </li>
</ul>
<div class="nav-align-top nav-tabs-shadow shadow-none mb-4">
  <div class="row g-2 mb-3">
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
          </button>
        </h2>
        <div id="accordionTwo"
          class="accordion-collapse collapse"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <form class="row g-2" id="validation-form" method="get"
              action="{{route('reports.teacher_activity_course_progress')}}" enctype="multipart/form-data">
              
                <div class="col-md-3 mb-2">
                  <label for="term_id">Term <span class="text-danger">*</span></label>
                  <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}" data-next-value="{{$university_program_id}}" required>
                      @foreach($terms as $term)
                      <option value="{{$term->term_id}}" @if($term->term_id == $term_id) selected  @endif >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                      @endforeach
                  </select>
                </div>
                <div class="col-md-3 mb-2">
                  <label for="university_program_id">Program <span class="text-danger">*</span></label>
                  <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}" required data-next-value="{{$program_id}}">
                      <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>

                  </select>
                </div>
              
             
              <div class="col-md-3 mb-3">
                <label for="program_id">Semesters <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester" required>
                  <option value="">Select Semester</option>
                </select>
              </div>

              <div class="col-md-3 mb-3">
                <label for="teacher_id">Teachers <span class="text-danger">*</span></label>
                <select id="teacher_id" name="teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher">
                  <option value="">Select Teacher</option>
                  @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" 
                      @if(request()->get('teacher_id') == $teacher->id) selected @endif>
                      {{ $teacher->full_name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="justify-content-center mt-3 text-center">
                <a href="{{route('reports.teacher_activity_course_progress')}}" class="btn btn-label-primary waves-effect">
                  Reset
                </a>
                <button type="submit" name="search" id="search showReport" class="btn btn-primary waves-effect waves-light m-1">
                  {{ __('adminstaticword.Search') }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="navs-top-course" role="tabpanel">
      @if($user_id)
        <div class="card-datatable table-responsive">
          <table class="datatables-basic table">
            <thead>
              <tr>
                <th>Course</th>
                <th>Lesson Plans</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($lesson_plans_list['details'] as $plan)
                <tr>
                  <td>{{ $plan['course_name'] }}</td>
                  <td>{{ $plan['lesson_plans_count'] }}</td>
                  <td>
                    <a 
                      href="{{ $plan['lesson_plans_count'] > 0 ? route('reports.teacher_activity_lession_plan', [$user_id, $term_id, $plan['course_id']]) : 'javascript:void(0);' }}" 
                      class="btn btn-primary {{ $plan['lesson_plans_count'] == 0 ? 'disabled' : '' }}" 
                      data-bs-toggle="tooltip" 
                      data-bs-placement="top" 
                      title="{{ $plan['lesson_plans_count'] == 0 ? 'No lesson plans available' : 'View Lesson Plan' }}">
                      <small>Details</small>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="mt-2 text-center">
          <div class="card-body py-5">
            <h5 class="card-title">No Teacher Activity Report Available!</h5>
            <p class="card-text">Please select a Program, Semester & Teacher to view teacher's activity reports.</p>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3];
</script>
<script src='{{asset(theme."assets/page/report_teacher_activity_course_progress.js?v=".time())}}'></script>
@endsection

