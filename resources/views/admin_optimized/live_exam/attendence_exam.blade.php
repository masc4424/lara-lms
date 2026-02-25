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
        <span>
            @if(!empty($conducted_on) && $conducted_on !== 'N/A')
                {{ \Carbon\Carbon::parse($conducted_on)->format('d-M-Y') }}
            @else
                N/A
            @endif
        </span>
        
      </div>
      <div class="col-md-2">
        <h6>Total Marks</h6>
        <span>
            {{ is_numeric($total_marks) ? number_format($total_marks, 0) : 'N/A' }}
        </span>
        
      </div>
      <div class="col-md-2">
        <h6>Total Questions</h6>
        <span>{{ $total_number_question }}</span>
        
      </div>
      <div class="col-md-2">
          <h6>Duration</h6>
          <span>
                @php
                    $totalMinutes = is_numeric($duration) ? (float)$duration : 0;
                    $hours = floor($totalMinutes / 60);
                    $minutes = floor($totalMinutes % 60);
                    $seconds = ($totalMinutes - floor($totalMinutes)) * 60;
                @endphp
              
                @if(is_numeric($duration))
                    @if($hours > 0){{ $hours }}h @endif
                    @if($minutes > 0){{ $minutes }}m @endif
                    @if($seconds > 0){{ number_format($seconds, 0) }}s @endif
                @else
                    N/A
                @endif
          </span>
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
                    <th>Evaluator</th>
                    <th>Answer Sheet Re-upload</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($running_exam_list as $key => $value)
                    <tr>
                        <td>
                            <div>
                                <span>{{ $value->{'Student Name'} }}</span><br>
                                <small class="text-muted">{{ $value->{'Student ID'} }}</small>
                            </div>
                        </td>
                        
                        <td>
                            <span class="badge {{ $lebale_color[$value->exam_status] ?? '' }}">
                                {{ $lable[$value->exam_status] ?? 'Unknown' }}
                            </span>
                        </td>
                        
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
                            @if($value->{'Upload Answer Sheet'} === 'Yes')
                                @if(!empty($value->updated_at))
                                    <div>
                                        <small class="fs-5">{{ date('h:i A', strtotime($value->updated_at)) }}</small><br>
                                        <small class="text-muted">{{ date('Y-m-d', strtotime($value->updated_at)) }}</small>
                                    </div>
                                @else
                                    <span class="badge bg-label-info">Time not available</span>
                                @endif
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
                            @if($value->{'Student Answer Sheet Upload'} == 'n' && 
                                $value->{'Student Answer Sheet Reupload'} == 'n' && 
                                $value->{'Upload Answer Sheet'} == 'Yes')
                                <span class="badge bg-label-success">Allowed</span>
                            @else
                                <span class="badge bg-label-danger">Not Allowed</span>
                            @endif
                        </td>
                        
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </button>
                                
                                <div class="dropdown-menu p-2">
                                    {{-- Mark Now Section --}}
                                    @if($value->is_active == 'n')
                                        @if($value->{'Student End Time'})
                                            <a class="dropdown-item" href="{{ route('examination.evaluation_marking', $value->assign_exam_student_id) }}">
                                                <i class="ti ti-edit me-2"></i>Mark Now
                                            </a>
                                        @else
                                            <a href="javascript:void(0);" class="dropdown-item text-muted disabled">
                                                <i class="ti ti-edit me-2"></i>Mark Now
                                            </a>
                                        @endif
                                    @elseif($value->is_active == 'p')
                                        <a class="dropdown-item" href="{{ route('examination.evaluation_marking', $value->assign_exam_student_id) }}">
                                            <i class="ti ti-edit me-2"></i>Mark Now
                                        </a>
                                    @endif

                                    <div class="dropdown-divider"></div>

                                    {{-- Escalate Toggle --}}
                                    <div class="dropdown-item-text">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="me-3">Escalate</span>
                                            <label class="switch switch-sm mb-0">
                                                <input type="checkbox"
                                                       class="switch-input escalate-toggle"
                                                       data-student-id="{{ $value->assign_exam_student_id }}"
                                                       data-student-name="{{ $value->{'Student Name'} }}"
                                                       {{ $value->is_excalate == 'y' ? 'checked' : '' }}>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>

                                    {{-- Photo Verification Toggle --}}
                                    <div class="dropdown-item-text">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="me-3">Photo Verification</span>
                                            <label class="switch switch-sm mb-0">
                                                <input type="checkbox"
                                                       class="switch-input change_photo_verification_status"
                                                       data-id="{{ $value->assign_exam_student_id }}"
                                                       data-action="{{ route('teacher.change_photo_verification_status') }}"
                                                       {{ $value->is_photo_verification_required == 'y' ? 'checked' : '' }}>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>

                                    {{-- Live Streaming Toggle --}}
                                    <div class="dropdown-item-text">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="me-3">Live Streaming</span>
                                            <label class="switch switch-sm mb-0">
                                                <input type="checkbox"
                                                       class="switch-input change_live_streaming_status"
                                                       data-id="{{ $value->assign_exam_student_id }}"
                                                       data-action="{{ route('teacher.change_live_streaming_status') }}"
                                                       {{ $value->is_live_streaming_required == 'y' ? 'checked' : '' }}>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>
                                            </label>
                                        </div>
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