@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.Attendance'))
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
      <h5 class="card-header">{{__('adminstaticword.Attendance')}}</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('student.reports.attendance')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}"  data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Term')}}">
        <option value="">{{__('adminstaticword.Term')}}</option>
        @foreach($terms as $key => $term)
          <option value="{{$term->term_id}}"
            @if($term->term_id == $term_id || (!isset($term_id) && $key == 0)) selected @endif>
            {{$term->term_name}}
          </option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Semester')}}">
        <option value="">{{__('adminstaticword.Programme')}}</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}" {{($program->program_id==$program_id) ? 'selected' : ''}}>{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
 
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>{{__('adminstaticword.ShowReport')}}
    </button>
  </div>
</form>
@if($program_id && $term_id && $sql_overall->total_class)
<div class="card">
  <div class="card-body pb-2">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      {{-- <div class="d-flex justify-content-between align-items-start">
        <div class="me-4">
          <h5 class="mb-0"> {{ $sql_overall->total_class ? round($sql_overall->prasent*100/$sql_overall->total_class) : 0}}% Overall </h5>
        </div>
        <div class="chart-progress" data-color="success" data-series="{{round($sql_overall->prasent*100/$sql_overall->total_class)}}"></div>
      </div> --}}
      <div class="d-flex justify-content-between align-items-start">
        @php
            $overall_per = $sql_overall->total_class ? round($sql_overall->prasent * 100 / $sql_overall->total_class) : 0;
            if ($overall_per == 0) {
                $progress_bar_class = '';
            } elseif ($overall_per >= 1 && $overall_per <= 25) {
                $progress_bar_class = 'danger';
            } elseif ($overall_per > 25 && $overall_per <= 75) {
                $progress_bar_class = 'warning';
            } elseif ($overall_per > 75 && $overall_per <= 100) {
                $progress_bar_class = 'success';
            } else {
                $progress_bar_class = '';
            }
        @endphp
        <div class="me-4">
            <h5 class="mb-0"> {{ $overall_per }}% Overall </h5>
        </div>
        <div class="chart-progress" data-color="{{ $progress_bar_class }}" data-series="{{ $overall_per }}"></div>
    </div>
    
    </div>
  </div>
</div>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>{{__('adminstaticword.Course')}}</th>
          <th>{{__('adminstaticword.Attendance')}}</th>
          <th>{{__('adminstaticword.Class')}} {{__('adminstaticword.Attended')}}</th>
          <th>{{__('adminstaticword.Required')}} {{__('adminstaticword.Attendance')}}</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>

        @foreach($result_list as $key=>$value)
        <tr>
          <td>
            <div class="d-flex justify-content-left align-items-center">
              <div class="d-flex flex-column">
                <span class="text-truncate fw-medium">{{$value->title}}</span>
                <small class="text-truncate text-muted">{{$value->course_code}}</small>
              </div>
            </div>
          </td>
          <td>
            {{-- <div class="d-flex align-items-center">
              <div class="progress w-100 me-3" style="height: 6px;">
                <div class="progress-bar" style="width: {{ $value->total_class ? $value->prasent*100/$value->total_class : 0}}%" aria-valuenow="{{ $value->total_class ? $value->prasent*100/$value->total_class : 0}}%" aria-valuemin="0" aria-valuemax="100"></div>
              </div><span>{{ $value->total_class ? round($value->prasent*100/$value->total_class) : 0}}%</span>
            </div> --}}
            <div class="d-flex align-items-center">
              @php
                  $per = $value->total_class ? round($value->prasent * 100 / $value->total_class) : 0;
                  if ($per == 0) {
                      $progress_bar_class = '';
                  } elseif ($per >= 1 && $per <= 25) {
                      $progress_bar_class = 'progress-bar bg-danger';
                  } elseif ($per > 25 && $per <= 75) {
                      $progress_bar_class = 'progress-bar bg-warning';
                  } elseif ($per > 75 && $per <= 100) {
                      $progress_bar_class = 'progress-bar bg-success';
                  } else {
                      $progress_bar_class = 'progress-bar';
                  }
              @endphp
              <div class="progress w-100 me-3" style="height: 6px;">
                  <div class="progress-bar {{ $progress_bar_class }}" style="width: {{ $per }}%" aria-valuenow="{{ $per }}" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <span>{{ $per }}%</span>
            </div>
          </td>
          <td>{{$value->prasent}}<sub>/{{$value->total_class}}</sub></td>
          <td>75%</td>
          <td>
            <!-- <a class="btn btn-outline-primary" href="{{ route('student.course.content', ['id' => $value->id]) }}"> -->
            <a class="btn btn-outline-primary" href="{{ route('student.myclass.completed.index') }}">
              View
            </a>
          </td>
        </tr>
        @endforeach
     
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">{{__('adminstaticword.attendancereport')}}</h5>
    <p class="card-text">{{__('adminstaticword.attendancereports')}}</p>
  </div>
</div>
@endif
@endsection

@section('scripts')
<script>
  var columns = [0,1,2,3];
</script>
<script src='{{asset(theme."assets/page/student/report_attendance.js?v=".time())}}'></script>
@endsection

