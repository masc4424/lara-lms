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
        <small class="card-text text-uppercase">Room Allocation</small>
        <ul class="list-unstyled mb-4 mt-3">
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Room name :</span> <span>{{$exam_summary->venue_name}}</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Roll Number :</span> <span>{{$exam_summary->first_registration_no}} - {{$exam_summary->last_registration_no}}</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <span class="fw-medium mx-2 text-heading">Total Students :</span> <span>{{$exam_summary->allocated_students}}</span>
          </li>
        </ul>
        <div class="d-flex gap-2 justify-content-center">
          <form class="form-delete text-center submit-no-disable" id="form_delete_{{ $exam_summary->exam_schedule_room_allocation_id }}" data-title="student allocation from {{ $exam_summary->venue_name }}" action="{{ route('exam_room.delete', $exam_summary->examination_schedule_details_id) }}" method="post">
            {{csrf_field()}}
            <input type="hidden" name="room_allocation_id" value="{{ $exam_summary->exam_schedule_room_allocation_id }}">
            <input type="hidden" name="venue_name" value="{{ $exam_summary->venue_name }}">
            <button class="btn btn-primary btn-sm" type="submit">Delete Room</button>
          </form>
          <a href="{{ route('exam_room.view', $exam_summary->examination_schedule_details_id) }}" class="btn btn-outline-primary btn-sm d-block text-center">Back to Allotment List</a>
        </div>
      </div>
    </div>
    <!--/ About User -->
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Room Allocation Details</h5>
        <form method="POST" class="submit-no-disable" id="validation-form-2" action="{{ route('exam_room.update', [$exam_summary->examination_schedule_details_id, $exam_summary->exam_schedule_room_allocation_id]) }}">
          @csrf
        <div class="row">
          <div class="col-md-4">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName">{{ __('adminstaticword.Room') }}  <span class="text-danger">*</span></label>
              <select id="venue_id" name="venue_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Room') }}" disabled>
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Room') }}</option>
                @foreach($venues as  $venue)
                <option value="{{$venue->venue_id}}" {{($venue->venue_id == $exam_summary->venue_id) ? 'selected' : ''}}>{{$venue->name}} </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName">From Roll No. <span class="text-danger">*</span></label>
              <input type="number" id="from_roll_number" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} From Roll No." name="from_roll_number" value="{{ $exam_summary->from_roll_number }}" disabled/>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName">Total Students <span class="text-danger">*</span></label>
              <input type="number" id="total_students" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Total Students" name="total_students" value="{{ $exam_summary->total_students }}" disabled/>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName">{{ __('adminstaticword.Examiner') }} <span class="text-danger"> (Maximum 5 examiners allowed)</span></label>
              <select id="examiner_id" name="examiner_id[]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examiner') }}" multiple>
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examiner') }}</option>
                @foreach($examiners as  $examiner)
                <option value="{{$examiner->id}}" {{ (($examiner->id == $exam_summary->examiner_1) || ($examiner->id == $exam_summary->examiner_2) || ($examiner->id == $exam_summary->examiner_3) || ($examiner->id == $exam_summary->examiner_4) || ($examiner->id == $exam_summary->examiner_5)) ? 'selected' : '' }}>{{$examiner->examiner_name}} </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="float-end">
          <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Update') }}</button>
        </div>
        </form>
      </div>
    </div>
    
    <div class="card mt-4">
      <div class="card-body">
        <h5 class="card-title">Student List</h5>
        <div class="card-datatable table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
                <th>{{ __('adminstaticword.roll_no') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach($allocatedStudents as $allocatedStudent)
              <tr>
                <td>{{$allocatedStudent->student_name}}</td>
                <td>{{$allocatedStudent->admit_card_number}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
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