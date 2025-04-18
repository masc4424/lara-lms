@extends(view_admin.'/layouts.master')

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
      <h4 class="mb-0">{{ $lesson_plan_details['course_details']['course_name'] }}</h4>
      <small>{{ $lesson_plan_details['course_details']['course_code'] }} &bull; Course Progress</small>
    </span>
  </div>
  <div class="mb-3">
    <label for="teacher_id">Teachers <span class="text-danger">*</span></label>
    <select id="teacher_id" name="teacher_id" class="form-select select2"
      data-allow-clear="true" data-placeholder="Select Teacher">
      <option value="">Teacher</option>
      @foreach($teachers as $teacher)
      <option value="{{$teacher->id}}" {{($teacher->id==$teacher_id) ? 'selected' : ''}}>
        {{$teacher->full_name}}</option>
      @endforeach
    </select>
  </div>
</div>

<div class="card" role="tabpanel">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Lesson Plan</th>
          <th>Routine</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($lesson_plan_details['details'] as $lesson)
          <tr>
            <td>{{ $lesson['lessonplan_name'] }}</td>
            <td>
              @if($lesson['routine_date'] !== '-' && $lesson['routine_time'] !== '-')
                {{ $lesson['routine_date'] }} at {{ $lesson['routine_time'] }}
              @else
                -
              @endif
            </td>
            <td>
              @php
                $status = strtolower($lesson['status']);
                $badgeClass = match($status) {
                  'completed' => 'bg-label-success',
                  'pending' => 'bg-label-warning',
                  'not mapped' => 'bg-label-danger',
                  default => 'bg-label-secondary'
                };
              @endphp
              <span class="badge {{ $badgeClass }}">{{ $lesson['status'] }}</span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3">No lesson plans found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>



@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3];
</script>
<script src='{{asset(theme."assets/page/report_teacher_activity.js?v=".time())}}'></script>
@endsection


