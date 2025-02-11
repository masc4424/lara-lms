@extends(theme_admin.'/layouts.master')
@section('title', 'Marksheet')
@section('body')

@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
      <h4 class="card-header">Marksheet</h4>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        <a href="{{route('grading-certificate.marksheet.new_marksheet')}}" class="btn btn-primary waves-effect waves-light"> <i class="ti ti-plus me-1"></i>Generate</a>          
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-4">
    <div class="col-md mt-3 mb-4 mb-md-2">
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url=""  data-allow-clear="true" data-placeholder="Select Term">
        <option value="">Select Term</option>
        @foreach($terms as $key=>$value)
        <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>       
</div>
<div class="row">
  <div class="col-md-12">
    <div class="col-md mt-0 mb-2 mb-md-2">
      <div id="accordion1" class="accordion-collapse collapse   show " data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="accordion">

            {{-- ///  Demo Section 1  //// !--}}
              <div class="accordion-item border card">
                <a href="{{ route('grading-certificate.marksheet.student_list_for_marksheet') }}" class="text-black">
                  <div class="accordion-header d-flex justify-content-md-between py-2 me-3 mt-1">
                    <div>
                      <span class="ms-3">B.Tech in Civil Engineering 2025-2029</span>
                      &bull;
                      <span class="ms-1">All Semesters</span>
                    </div>
                    <div>
                      <i class="ti ti-chevron-right ms-1 mb-1"></i>
                    </div>
                  </div>
                </a>
              </div>

            {{-- ///  Demo Section 2  //// !--}}
              <div class="accordion-item border card">
                <a href="" class="text-black">
                  <div class="accordion-header d-flex justify-content-md-between py-2 me-3 mt-1">
                    <div>
                      <span class="ms-3">B.Tech in Mechanical Engineering 2025-2029</span>
                      &bull;
                      <span class="ms-1">All Semesters</span>
                    </div>
                    <div>
                      <i class="ti ti-chevron-right ms-1 mb-1"></i>
                    </div>
                  </div>
                </a>
              </div>

            {{-- ///  Demo Section 3  //// !--}}
              <div class="accordion-item border card">
                <a href="" class="text-black">
                  <div class="accordion-header d-flex justify-content-md-between py-2 me-3 mt-1">
                    <div>
                      <span class="ms-3">MBA in Finance 2025-2026</span>
                      &bull;
                      <span class="ms-1">All Semesters</span>
                    </div>
                    <div>
                      <i class="ti ti-chevron-right ms-1 mb-1"></i>
                    </div>
                  </div>
                </a>
              </div>



          </div>
        </div>
      </div>
    </div>
  </div>       
</div>

{{-- ///  Else part  //// !--}}
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <div class="text-center">
      <h5>No marksheets generated yet!</h5>
        <img class="w-auto" src="{{ url('images/default/Marksheet_1.png') }}" alt="No Marksheet">
    </div>
    <a href="{{route('grading-certificate.marksheet.new_marksheet')}}" class="btn btn-primary waves-effect waves-light mt-4" title="Add Generate">
            <i class="ti ti-plus me-1"></i>Generate
        </a>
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
  <script src='{{asset(theme."assets/page/report_course_students.js?v=".time())}}'></script>
@endsection