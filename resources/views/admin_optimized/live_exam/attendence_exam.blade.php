@extends(theme_admin.'/layouts.master')
@section('title', 'Live Examinations')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Examinations')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body') 
<div class="card mb-2 shadow">
  <div class="card-body">
    <div class="row">
      <div class="col-md-2">
        <h6>Exam</h6>
        <span>{{ $exam_name }}</span>
        
      </div>
      <div class="col-md-2">
        <h6>Conducted On</h6>
        <span>{{ \Carbon\Carbon::parse($conducted_on)->format('d-M-Y') }}</span>
        
      </div>
      <div class="col-md-2">
        <h6>Total Marks</h6>
        <span>{{ number_format($total_marks, 0) }}</span>
        
      </div>
      <div class="col-md-2">
        <h6>Total Questions</h6>
        <span>{{ $total_number_question }}</span>
        
      </div>
      <div class="col-md-2">
        <h6>Duration</h6>
        <span>{{ number_format($duration , 0)}} mins</span>
        
      </div>
      <div class="col-md-2">
        <h6>Passing Marks</h6>
        <span>{{ $pass_marks }}</span>
        
      </div>
    </div>
  </div>
</div>
<div class="card">
<div class="card-datatable table-responsive">
<table class="datatables-basic table">
<thead class="bg-body bg-label-primary btn-gray">
<tr>
<th>Student Details</th>
<th>Status</th>
<th>Start Time</th>
<th>End Time</th>
<th>Upload Time</th>
<th>Invigilator</th>
<th>Answer Sheet Re-upload</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
        @foreach($running_exam_list as $key=>$value)
<tr>
<td>
<div>
<span>{{ $value->{'Student Name'} }}</span><br>
<small class="text-muted">{{ $value->{'Student ID'} }}</small>
</div>
</td>
<td><span class="badge  {{lebale_color[$value->exam_status]}}">{{lable[$value->exam_status]}}</span></td>
<td>
            @if($value->{'Student Start'})
<div>
<small class="fs-5">{{ date('h:i A', strtotime($value->{'Student Start'})) }}</small><br>
<small class="text-muted">{{ date('Y-m-d', strtotime($value->{'Student Start'})) }}</small>
</div>
            @else
<span>N/A</span>
            @endif
</td>
<td>
            @if($value->{'Student End Time'})
<div>
<small class="fs-5">{{ date('h:i A', strtotime($value->{'Student End Time'})) }}</small><br>
<small class="text-muted">{{ date('Y-m-d', strtotime($value->{'Student End Time'})) }}</small>
</div>
            @else
            <span>N/A</span>
            @endif
</td>
<td>
  @if($value->{'Upload Answer Sheet'} == 'Yes' && $value->{'Student End Time'})
      <div class="">
          <small class="fs-5">{{ date('h:i A', strtotime($value->{'Student End Time'})) }}</small><br>
          <small class="text-muted">{{ date('Y-m-d', strtotime($value->{'Student End Time'})) }}</small>
      </div>
  @elseif($value->{'Upload Answer Sheet'} == 'Yes')
      <span class="badge bg-label-success">Uploaded</span>
  @else
      <span class="badge bg-label-warning">Not Uploaded</span>
  @endif
</td>
<td>
<div>
{{ $value->{'Invigilator Name'} }}
</div>
</td>
<td>
  @if($value->{'Student Answer Sheet Upload'} == 'y' && $value->{'Student Answer Sheet Reupload'} == 'y')
      <span class="badge bg-label-success">Allowed</span>
  @else
      <span class="badge bg-label-danger">Not Allowed</span>
  @endif
</td>
<td>
  <div class="d-inline-block">
      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="text-primary ti ti-dots-vertical"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-end m-0 pe-4 w-25">
          @if($value->is_active == 'n')
              @if($value->{'Student End Time'})
                  <a class="dropdown-item ps-2" href="{{ route('examination.evaluation_marking', $value->assign_exam_student_id) }}">Mark Now</a>
              @else
                  <a href="javascript:void(0);" class="dropdown-item ps-2 text-muted disabled">Mark Now</a>
              @endif
          @elseif($value->is_active == 'p')
              <a class="dropdown-item ps-2" href="{{ route('examination.evaluation_marking', $value->assign_exam_student_id) }}">Mark Now</a>
          @endif

          <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <span class="me-2 {{ $value->is_exam_schedule_ended == 'y' ? 'text-muted' : '' }}">Escalate</span>
            <label class="switch mb-0">
              <input type="checkbox"
                     class="switch-input escalate-toggle"
                     data-student-id="{{ $value->assign_exam_student_id }}"
                     data-student-name="{{ $value->{'Student Name'} }}"
                     {{ $value->is_excalate == 'y' ? 'checked' : '' }}
                     {{ $value->is_exam_schedule_ended == 'y' ? 'disabled' : '' }}>
              <span class="switch-toggle-slider {{ $value->is_exam_schedule_ended == 'y' ? 'opacity-50' : '' }}">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
            </label>
          </div>

          <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <span class="me-2 {{ $value->is_exam_schedule_ended == 'y' ? 'text-muted' : '' }}">Photo Verification</span>
            <label class="switch mb-0">
              <input type="checkbox"
                     class="switch-input change_photo_verification_status"
                     data-id="{{ $value->assign_exam_student_id }}"
                     data-action="{{ route('teacher.change_photo_verification_status') }}"
                     {{ $value->is_photo_verification_required == 'y' ? 'checked' : '' }}
                     {{ $value->is_exam_schedule_ended == 'y' ? 'disabled' : '' }}>
              <span class="switch-toggle-slider {{ $value->is_exam_schedule_ended == 'y' ? 'opacity-50' : '' }}">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
            </label>
          </div>

          <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <span class="me-2 {{ $value->is_exam_schedule_ended == 'y' ? 'text-muted' : '' }}">Live Streaming</span>
            <label class="switch mb-0">
              <input type="checkbox"
                     class="switch-input change_live_streaming_status"
                     data-id="{{ $value->assign_exam_student_id }}"
                     data-action="{{ route('teacher.change_live_streaming_status') }}"
                     {{ $value->is_live_streaming_required == 'y' ? 'checked' : '' }}
                     {{ $value->is_exam_schedule_ended == 'y' ? 'disabled' : '' }}>
              <span class="switch-toggle-slider {{ $value->is_exam_schedule_ended == 'y' ? 'opacity-50' : '' }}">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
            </label>
          </div>
      </div>
  </div>
</td>

</tr>
        @endforeach 
</tbody>
</table>
</div>
</div>
 
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sortablejs/sortable.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var title = '{{$title}}';
  var columns = [0,1,2,3,4]; 
</script>
<script src='{{asset(theme."assets/page/live_exam.js?v=".time())}}'></script>
@endsection