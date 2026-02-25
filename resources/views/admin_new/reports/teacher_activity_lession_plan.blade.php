@extends(view_admin.'/layouts.master')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('title', 'Teacher Activity')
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

<div class="d-flex justify-content-between align-items-center mb-2">
  <div class="d-flex">
    <span>
      <a href='javascript:history.back();' class='me-2'>
        <i class='ti ti-arrow-left my-2 text-black'></i>
      </a>
    </span>
    <span>
      <h4 class="mb-0">{{ $lesson_plans_list['course_name'] }}</h4>
      <small>Course Progress</small>
    </span>
  </div>
  <div class="mb-3">
    <label for="teacher_id">Teachers <span class="text-danger">*</span></label>
    <select id="teacher_id" name="teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher">
      <option value="">Teacher</option>
      @foreach($teachers as $teacher)
        <option value="{{$teacher->id}}" {{ $teacher->id == $user_id ? 'selected' : '' }}>
          {{$teacher->full_name}}
        </option>
      @endforeach
    </select>
  </div>
</div>

<div id="lesson-plan-table">
  <div class="card" role="tabpanel">
    <div class="card-datatable table-responsive">
      <table class="datatables-basic table">
        <thead>
          <tr>
            <th>{{__('adminstaticword.LessonPlan')}}</th>
            <th>{{__('adminstaticword.Plannedon')}}</th>
            <th>{{__('adminstaticword.Completed')}} {{__('adminstaticword.ON')}}</th>
            <th>{{__('adminstaticword.Status')}}</th>
          </tr>
        </thead>
        
        <tbody>     
          @foreach($lesson_plans_list['details'] as $plan)
            <tr>
              <td>{{ $plan['lessonplan_name'] }}</td>
              <td>{{ $plan['planned_on'] }}</td>
              <td>{{ $plan['completed_on'] }}</td>
              <td><span class="btn {{ $plan['btn_class'] }}">{{ $plan['status'] }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3];
</script>
<script>
  const lessonPlanVars = {
    term_id: "{{ $term_id }}",
    course_id: "{{ $course_id }}",
    fetchUrl: "{{ route('ajax.teacher.lessonplan') }}"
  };
</script>
<script src='{{asset(theme."assets/page/report_teacher_activity.js?v=".time())}}'></script>
@endsection


