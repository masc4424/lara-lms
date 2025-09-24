@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Examinations</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection
@section('title',  'Exam Enrollment')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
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
          <h4 class="card-header">Exam Enrollment</h4>
      </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    {{-- <form name="validation-form" id="validation-form" action="{{route('exam-enrollment.index')}}" method="get"> --}}
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                  <div class="row justify-content-center1">
                    <div class="col-md-4 mb-2">
                        <label for="term_id">Term <span class="text-danger">*</span></label>
                        <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="examination_schedule_id" data-next-url="{{route('ajax.getScheduleByTerm')}}" data-next-value="{{$examination_schedule_id}}" required>
                            @foreach($terms as $term)
                            <option value="{{$term->term_id}}" @if($term->term_id == $term_id) selected  @endif >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                      <label for="examination_schedule_id">Schedule <span class="text-danger">*</span></label>
                      <select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Schedule" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramBySchedule')}}" data-next-value="{{$university_program_id}}" required>
                          
                      </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label for="university_program_id">Program <span class="text-danger">*</span></label>
                        <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Program" required>
                            <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>

                        </select>
                    </div>
                    {{-- <div class="col-md-3 mb-2">
                        <label for="program_id">Term Category <span class="text-danger">*</span></label>
                        <select id="program_id" name="program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select" data-next-id="" data-next-url="" required data-next-value="">
                            <option value="">Semester</option>

                        </select>
                    </div> --}}
                    {{-- <div class="col-md-3 mb-2">
                        <label for="status">Status </label>
                        <select id="status" name="status" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="All">
                        <option value="">All</option>

                        </select>
                    </div> --}}
                  </div>
                  <div class="justify-content-center mt-3 text-center">
                      <a href="{{route('exam-enrollment.index')}}" class="btn btn-label-primary waves-effect">Reset</a>
                      <button type="submit" id="search" name="search" class="btn btn-primary waves-effect waves-light text-white m-1">Search</button>
                  </div>
              </div>
          </div>
        </div>
      </div>
    {{-- </form> --}}
    {{-- @if(isset($university_program_id)) --}}
      <div class="card mt-3" id = "dataTableCard" style="display: none;">
        <div class="card-datatable table-responsive" data-ajax-url="{{route('exam-enrollment.index')}}" data-page="Exam Enrollment">
            <table class="datatables-ajax table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
      </div>
    {{-- @endif  --}}
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/exam_enrollment.js?v=".RELEASE_VERSION)}}'></script>
@endsection