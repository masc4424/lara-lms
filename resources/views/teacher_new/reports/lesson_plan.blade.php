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
            <form class="row g-2" id="validation-form" method="get" action="{{route('teacher.reports.lesson_plan')}}" enctype="multipart/form-data">
              <div class="col-md-6 mb-3">
                <div class="form-group">
                  <select id="term_id" data-id="id" name="term_id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
                    <option value="">Term</option>
                    @foreach($terms as $term)
                    <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="form-group">
                  <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Course">
                    <option value="">Course</option>
                  </select>
                </div>
              </div>
              <div class="justify-content-center mt-3 text-center">
                <a href="{{route('teacher.reports.lesson_plan')}}" class="btn btn-label-primary waves-effect">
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
                  <th>{{__('adminstaticword.LessonPlan')}}</th>
                  <th>{{__('adminstaticword.Plannedon')}}</th>
                  <th>{{__('adminstaticword.Completed')}} {{__('adminstaticword.ON')}}</th>
                  <th>{{__('adminstaticword.Status')}}</th>
                  <th>{{__('adminstaticword.Action')}}</th>
                </tr>
              </thead>
              
              <tbody>     
                @foreach($lesson_plans_list['details'] as $plan)
                  <tr>
                    <td>{{ $plan['lessonplan_name'] }}</td>
                    <td>{{ $plan['planned_on'] }}</td>
                    <td>{{ $plan['completed_on'] }}</td>
                    <td><span class="btn {{ $plan['btn_class'] }}">{{ $plan['status'] }}</span></td>
                    <td>
                      @if(!empty($plan['routine_id']))
                        <a href="{{ route('teacher.myclass.lessonplan', ['routine_id' => $plan['routine_id']]) }}" class="btn btn-primary">
                          View
                        </a>
                      @else
                        <button class="btn btn-secondary" disabled>View</button>
                      @endif
                    </td>
                  </tr>
                @endforeach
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
<script src='{{asset(theme."assets/page/teacher/report_lesson_plan.js?v=".time())}}'></script>
@endsection