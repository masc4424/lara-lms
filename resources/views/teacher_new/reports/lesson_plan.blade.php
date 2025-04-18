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
    <a
      href="{{route('teacher.reports.course_activity')}}"
      class="nav-link"
      role="tab"
      data-bs-target="#navs-top-home"
      aria-controls="navs-top-home"
      aria-selected="true">
      {{__('adminstaticword.Activity')}}
    </a>
  </li>
  <li class="nav-item">
    <button
      class="nav-link active"
      role="tab"
      data-bs-target="#navs-top-home"
      aria-controls="navs-top-home"
      aria-selected="true">
      {{__('adminstaticword.LessonPlan')}}
    </button>
  </li>
</ul>
<div class="nav-align-top nav-tabs-shadow shadow-none mb-4">
  <div class="tab-content">
    <div class="tab-pane fade show active" id="navs-top-course" role="tabpanel">
      <div class="mt-3">
        <div class="card-datatable table-responsive">
          <table class="datatables-basic table">
            <thead>
              <tr>
                <th>{{__('adminstaticword.LessonPlan')}}</th>
                <th>{{__('adminstaticword.Plannedon')}}</th>
                <th>{{__('adminstaticword.Completed')}} {{__('adminstaticword.ON')}}</th>
                <th>{{__('adminstaticword.Status')}}</th>
                <th>{{__('adminstaticword.Action')}}</th>
              </tr>
            </thead>
            <!-- <tbody>
              <tr>
                <td>Understanding of Physics and its potential</td>
                <td>12th Feb 2025 at 2:30PM</td>
                <td>-</td>
                <td><span class="badge bg-label-warning">Pending</span></td>
                <td>
                  <a href="{{ route('teacher.myclass.lessonplan_view', ['routine_id' => 1]) }}" class="btn btn-primary">
                    View
                  </a>
                </td>
              </tr>
              <tr>
                <td>Understanding of Physics and its potential</td>
                <td>-</td>
                <td>-</td>
                <td><span class="badge bg-label-danger">Not added</span></td>
                <td><button class="btn btn-secondary" disabled>View</button></td>
              </tr>
              <tr>
                <td>Understanding of Physics and its potential</td>
                <td>-</td>
                <td>-</td>
                <td><span class="badge bg-label-danger">Not added</span></td>
                <td><button class="btn btn-secondary" disabled>View</button></td>
              </tr>
              <tr>
                <td>Understanding of Physics and its potential</td>
                <td>12th Feb 2025 at 2:30PM</td>
                <td>12th Feb 2025 at 2:30PM</td>
                <td><span class="badge bg-label-success">Completed</span></td>
                <td>
                  <a href="{{ route('teacher.myclass.lessonplan_view', ['routine_id' => 2]) }}" class="btn btn-primary">
                    View
                  </a>
                </td>
              </tr>
            </tbody> -->

            <tbody>
              @forelse ($lesson_plans_list as $lesson)
                <tr>
                  <td>{{ $lesson->module_title }}</td>
                  <td>12th Feb 2025 at 2:30PM</td>
                  <td>12th Feb 2025 at 2:30PM</td>
                  <td><span class="badge bg-label-warning">Pending</span></td>
                  <td>
                    <a href="{{ route('teacher.myclass.lessonplan', ['routine_id' => '201']) }}" class="btn btn-primary">
                      View
                    </a>
                  </td>
                </tr>
              @empty
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1,2];
</script>
<script src='{{asset(theme."assets/page/teacher/report_lesson_plan.js?v=".time())}}'></script>
@endsection