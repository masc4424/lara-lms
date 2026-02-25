@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.css")}}' />
@endsection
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
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-xl-4 col-lg-5 col-md-5">
    <!-- About User -->
    <div class="card mb-4">
      <div class="card-body">
        <small class="card-text text-uppercase">Exam Summary</small>
        <ul class="list-unstyled mb-4 mt-3">
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Exam name :</span> <span>{{$exam_summary->schedule_title}}</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Paper Name :</span> <span>{{$exam_summary->course_name}}</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Exam Date :</span> <span>{{($exam_summary->exam_date) ? $exam_summary->exam_date : 'Not Scheduled'}}</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Exam Time :</span> <span>{{($exam_summary->exam_time) ? $exam_summary->exam_time : 'Not Scheduled'}}</span>
          </li>
        </ul>
        <div class="d-flex gap-2 justify-content-center">
          <a href="{{ route('exam_room.index') }}" class="btn btn-outline-primary btn-sm d-block text-center">Back to List</a>
        </div>
      </div>
    </div>
    <!--/ About User -->
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7">
    <div class="row">
      @foreach($allocatedRooms as $allocatedRoom)
      <div class="col-md-6 col-sm-12 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn btn-label-success mb-2 waves-effect">{{ $allocatedRoom->allocated_students }} student(s) allotted</span>
              <div class="d-flex justify-content-end gap-2">
                <form class="form-delete text-muted submit-no-disable" id="form_delete_{{ $allocatedRoom->exam_schedule_room_allocation_id }}" data-title="student allocation from {{ $allocatedRoom->venue_name }}" action="{{ route('exam_room.delete', $allocatedRoom->examination_schedule_details_id) }}" method="post">
                  {{csrf_field()}}
                  <input type="hidden" name="room_allocation_id" value="{{ $allocatedRoom->exam_schedule_room_allocation_id }}">
                  <input type="hidden" name="venue_name" value="{{ $allocatedRoom->venue_name }}">
                  <button class="btn p-0 text-muted" type="submit"><i class="ti ti-trash"></i></button>
                </form>
                
              </div>
            </div>
            <h6 class="card-title">{{ $allocatedRoom->venue_name }}</h6>
            <div class="mb-1"><a href="#" class="text-muted mb-1"> Roll Number : {{ $allocatedRoom->first_admit_card_number}}-{{ $allocatedRoom->last_admit_card_number }}</a></div>
            <div><a href="#" class="text-muted mb-1"> Total Examiner : {{ $allocatedRoom->total_examiners }}</a></div>
            <div class="mt-3">      
              <a href="{{ route('exam_room.view_individual', [$allocatedRoom->examination_schedule_details_id, $allocatedRoom->exam_schedule_room_allocation_id]) }}" class="btn btn-label-primary btn-sm w-100 waves-effect">View Details <i class="ti ti-chevron-right me-1"></i></a>
            </div>
          </div>      
        </div>
      </div>
      @endforeach
    </div>
    
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/exam_room.js?v=".RELEASE_VERSION)}}'></script>
@endsection