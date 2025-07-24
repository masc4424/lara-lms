@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.CourseActivity'))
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
      <h5 class="card-header">{{__('adminstaticword.Course')}} {{__('adminstaticword.Activity')}}</h5>
    </div>
  </div>
</div>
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
      {{__('adminstaticword.Activity')}}
    </button>
  </li>
  <li class="nav-item">
    <a
      href="{{route('teacher.reports.lesson_plan')}}"
      class="nav-link"
      role="tab"
      data-bs-target="#navs-top-home"
      aria-controls="navs-top-home"
      aria-selected="true">
      {{__('adminstaticword.LessonPlan')}}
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
            <form class="row g-2" id="validation-form" method="get" action="{{route('teacher.reports.course_activity')}}" enctype="multipart/form-data">
              <div class="col-md-4 mb-3">
                <div class="form-group">
                  <select id="term_id" data-id="id" name="term_id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
                    <option value="">Term</option>
                    @foreach($terms as $term)
                    <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="form-group">
                  <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="{{$section_id}}" data-allow-clear="true" data-placeholder="Course">
                    <option value="">Course</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="form-group">
                  <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Section">
                    <option value="">Section</option>
                  </select>
                </div>
              </div>
              <div class="justify-content-center mt-3 text-center">
                <a href="{{route('reports.teacher_activity_course_performance')}}" class="btn btn-label-primary waves-effect">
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
      @if($course_id)
        <div class="mt-3">
          <div class="card-datatable table-responsive">
            <table class="datatables-basic table">
              <thead>
                <tr>
                  <th>Student</th>
                  <th>Last Activity</th>
                  <th>Course Frequency</th>
                </tr>
              </thead>
              <tbody>
                @foreach($report_data as $r_data)
                <tr>
                  <td>
                {{--    <div class="d-flex justify-content-start align-items-center user-name">  !--}}
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="avatar-wrapper">
                        <div class="avatar me-2">
                          @if(!empty($r_data->student_image))
                          <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$r_data->student_image)}}" alt="Avatar" class="rounded-circle">
                          @else
                          {!! default_user_profile_image($r_data->student_short_name,'avatar-initial rounded-circle bg-label-success') !!}
                        {{--  <span class="avatar-initial rounded-circle bg-label-success">{{strtoupper($r_data->student_short_name)}}</span>  !--}}
                          @endif
                        </div>
                      </div>
                      <div class="d-flex flex-column"><span class="emp_name text-truncate">{{$r_data->student_name}}</span><small class="emp_post text-truncate text-muted">{{$r_data->roll_no}}</small></div>
                    </div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center {{$r_data->last_activity ? '' : 'text-danger'}}">{{$r_data->last_activity ? Carbon\Carbon::parse($r_data->last_activity)->diffForHumans() : 'The student has not opened the course'}}</div></td>
                  <td><div class="d-flex justify-content-start align-items-center">{{$r_data->performance_count}}</div></td>
                </tr>
                @endforeach
                <!-- <tr>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center">5 min ago</div></td>
                  <td><div class="d-flex justify-content-start align-items-center">33</div></td>
                </tr>
                <tr>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center">Just now</div></td>
                  <td><div class="d-flex justify-content-start align-items-center">09</div></td>
                </tr>
                <tr>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center text-danger">The student has not opened the course</div></td>
                  <td><div class="d-flex justify-content-start align-items-center">09</div></td>
                </tr> -->
              </tbody>
            </table>
          </div>
        </div>
      @else
        <div class="mt-2 text-center">
          <div class="card-body py-5">
            <h5 class="card-title">No Course Activity report lined up!</h5>
            <p class="card-text">Please select a Term, Course & Section to view your course reports !</p>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1,2];
</script>
<script src='{{asset(theme."assets/page/teacher/report_course_activity.js?v=".time())}}'></script>
@endsection

