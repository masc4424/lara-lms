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
<!-- <form class="row g-2" id="validation-form" method="get" action="{{route('reports.teacher_activity_attandance')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Term">
        <option value="">Term</option>
        @foreach($terms as $term)
        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <div class="form-group">
      <select id="teacher_id" name="teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher">
        <option value="">Teacher</option>
        @foreach($teachers as $teacher)
        <option value="{{$teacher->id}}" {{($teacher->id==$teacher_id) ? 'selected' : ''}}>{{$teacher->full_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form> -->

  <ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
      <a
        href="{{route('reports.teacher_activity_course_progress')}}{{$qparam}}"
        class="nav-link"
        role="tab"
        data-bs-target="#navs-top-course"
        aria-controls="navs-top-course"
        aria-selected="true">
        Course Progress
      </a>
    </li>
    <li class="nav-item">
      <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#navs-top-home"
        aria-controls="navs-top-home"
        aria-selected="true">
        Attendance
      </button>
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
  <div class="nav-align-top nav-tabs-shadow mb-4 shadow-none">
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
                  action="{{route('reports.teacher_activity_attandance')}}" enctype="multipart/form-data">
                  
                    <div class="col-md-6 mb-3">
                      <select id="term_id" name="term_id" class="form-select select2"
                        data-allow-clear="true" data-placeholder="Select Term">
                        <option value="">Term</option>
                        @foreach($terms as $term)
                        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>
                          {{$term->term_name}}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-6 mb-3">
                      <select id="teacher_id" name="teacher_id" class="form-select select2"
                        data-allow-clear="true" data-placeholder="Select Teacher">
                        <option value="">Teacher</option>
                        @foreach($teachers as $teacher)
                        <option value="{{$teacher->id}}" {{($teacher->id==$teacher_id) ? 'selected' : ''}}>
                          {{$teacher->full_name}}</option>
                        @endforeach
                      </select>
                    </div>
              
                  <div class="justify-content-center mt-3 text-center">
                    <a href="{{route('reports.teacher_activity_attandance')}}" class="btn btn-label-primary waves-effect">
                      Reset
                    </a>
                    <button type="submit" name="search" id="search showReport" class="btn btn-primary waves-effect waves-light m-1">
                      {{ __('adminstaticword.Search') }}
                    </button>
                    <!-- <button class="btn btn-success waves-effect waves-light" type="submit" id="showReport">
                      <i class="ti ti-eye me-1"></i>Show Report
                    </button> -->
                  </div>
                </form> <!-- End Form -->
              </div>
            </div>
          </div>
        </div>
      </div>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
     

        @if(!empty($reports_result))
        <div class="card-datatable table-responsive">
          <table class="datatables-basic table">
            <thead>
              <tr>
                <th>Course</th>
                <th>Section</th>
                <th>Classes Taken</th>
                <th>Absent Frequency</th>
              </tr>
            </thead>
            <tbody>
              @foreach($reports_result as $key=>$value)
              <tr>
                <td>
                  <div class="d-flex justify-content-start align-items-center user-name">
                    <div class="d-flex flex-column">
                      <span class="emp_name text-truncate">{{$value->title}}</span>
                      <small class="emp_post text-truncate text-muted">{{$value->course_code}}</small>
                    </div>
                  </div>
                </td>
                <td><div class="d-flex justify-content-start align-items-center">{{$value->section_name}}</div></td>
                <td><div class="d-flex justify-content-start align-items-center">{{$value->total_get_class}}</div></td>
                <td><div class="d-flex justify-content-start align-items-center">{{$value->total_class - $value->total_get_class}}</div></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="mt-2 text-center">
          <div class="card-body py-5">
            <h5 class="card-title">No Teacher Activity Report lined up!</h5>
            <p class="card-text">Please select a Term & Teacher to view teacher's activity reports!</p>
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
<script src='{{asset(theme."assets/page/report_teacher_activity.js?v=".time())}}'></script>
@endsection

