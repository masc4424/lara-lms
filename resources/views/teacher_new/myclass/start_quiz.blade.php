<!-- <div class=" text-center">
  <div class="d-flex justify-content-center align-items-center mb-3">
    <span class="badge bg-label-danger px-3 py-1 me-2">1:29</span>
    <span>min left</span>
  </div>
  <div class="d-inline-flex align-items-center mb-3">
    <img src="{{ asset('images/default/user.png') }}" class="avatar rounded-circle img-fluid">
    <img src="{{ asset('images/default/user.png') }}" class="avatar rounded-circle img-fluid">
    <img src="{{ asset('images/default/user.png') }}" class="avatar rounded-circle img-fluid">
    <button class="btn btn-sm btn-outline-secondary ms-1 text-primary rounded-pill">+31 more</button>
  </div>
  <p>are currently attempting the quiz.</p>
  <span>
    <img src="{{ asset('images/default/Rectangle 28 (2).svg') }}" class="img-fluid me-1">&bull; &bull; &bull;
    <img src="{{ asset('images/default/Rectangle_ri.svg') }}" class="img-fluid">
  </span>
  <p>You can view the student responses once everyone has submitted the quiz.</p>
</div> -->

@extends(view_teacher.'/layouts.master')
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<!-- <div class="row">
  <div class="col-12">
    <div class="mb-3">
      <h5 class="card-header mb-2">Revision Quiz for Thermodynamics & Kinetic Energy</h5>
      <div class="d-flex align-items-center">
        <span class="badge bg-label-danger px-3 py-1 me-2">1:29</span>
        <span>min left</span>
      </div>
    </div>
  </div>
</div> -->

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('teacher.myclass.lesson_plan.startQuiz', [ 'examination_id' => $exam_id, 'routine_id' => $routine_id])}}" data-page="{{__('adminstaticword.Student')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.Student') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/start_quiz_result.js?v=".time())}}'></script>
@endsection