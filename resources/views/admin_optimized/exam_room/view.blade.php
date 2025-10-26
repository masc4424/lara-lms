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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$title}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
      </div>
    </div>
  </div>
</div>
<div class="row">
  @foreach($allocatedRooms as $allocatedRoom)
  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn btn-label-success mb-2 waves-effect">{{ $allocatedRoom->allocated_students }} students allotted</span>
          <div class="d-flex justify-content-end gap-2">
            <form class="form-delete text-muted" id="form_delete_{{ $allocatedRoom->exam_schedule_room_allocation_id }}" data-title="student allocation from {{ $allocatedRoom->venue_name }}" action="{{ route('exam_room.delete', $allocatedRoom->examination_schedule_details_id) }}" method="post">
              {{csrf_field()}}
              <input type="hidden" name="room_allocation_id" value="{{ $allocatedRoom->exam_schedule_room_allocation_id }}">
              <input type="hidden" name="venue_name" value="{{ $allocatedRoom->venue_name }}">
              <button class="btn p-0 text-muted" type="submit"><i class="ti ti-trash"></i></button>
            </form>
            
          </div>
        </div>
        <h6 class="card-title">{{ $allocatedRoom->venue_name }}</h6>
        <a href="#" class="text-muted mb-1"> Roll Number : {{ $allocatedRoom->first_registration_no }}-{{ $allocatedRoom->last_registration_no }}</a>
        <div class="mt-3">      
          <a href="javascript:void(0);" class="btn btn-label-primary btn-sm w-100 waves-effect">View Students <i class="ti ti-chevron-right me-1"></i></a>
        </div>
      </div>      
    </div>
  </div>
  @endforeach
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