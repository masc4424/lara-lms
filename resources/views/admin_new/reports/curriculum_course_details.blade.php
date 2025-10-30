@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Report & Analytics</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
@endsection
@section('title', $title)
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
<div class="row">
  <div class = "col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ $title }}</h5>
      {{-- @if($route_export != null)
        <button type="button" 
            class="btn btn-label-primary waves-effect form-export" 
            data-action="{{ $route_export }}"
            data-title="Export {{ $title }} as XLS file">
          <i class="ti ti-file-export me-1"></i> Export {{ $title }}
        </button>    
      @endif --}}
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-4 mb-2">
              <label for="term_id">{{__('adminstaticword.Term')}}<span class="text-danger">*</span></label>
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                <option value="">Select Term</option>
                @foreach($term_list as $key=>$value)
                  <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-2">
              <label for="course_id">{{__('adminstaticword.Course')}}<span class="text-danger">*</span></label>
              <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Course" data-next-id="section_id" data-next-url={{route('ajax.courseSectionFormatted')}} data-next-value = {{$section_id}} style="width:100%">
                <option value="">Select Course</option>
              </select>
            </div>

            <div class="col-md-4 mb-2">
              <label for="section_id">{{__('adminstaticword.Section')}}<span class="text-danger">*</span></label>
              <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Section" style="width:100%">
                <option value="">Select Section</option>
              </select>
            </div>

          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-2" id = "dataTableCard" style="display: none;">
  <div class="col-xl-12"> 
    <div class="nav-align-top  mb-4">
      <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
        <li class="nav-item">
          <button
            type="button"
            class="nav-link {{$is_new == 'attendance' ? 'active' : ''}}"
            role="tab"
            data-bs-toggle="tab"
            data-bs-target="#nav-attendance-attendance"
            data-table="2"
            aria-controls="nav-attendance-attendance"
            aria-selected="{{$is_new == 'attendance' ? 'true' : 'false'}}">
            {{ __('adminstaticword.Attendance') }}
          </button>
        </li>
        <li class="nav-item">
          <button
            type="button"
            class="nav-link {{$is_new == 'gradebook' ? 'active' : ''}}"
            role="tab"
            data-bs-toggle="tab"
            data-bs-target="#nav-gradebook-attendance"
            data-table="1"
            aria-controls="nav-gradebook-attendance"
            aria-selected="{{$is_new == 'gradebook' ? 'true' : 'false'}}">
            {{ __('adminstaticword.Gradebook')}}
          </button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade {{$is_new == 'gradebook' ? 'show active' : ''}}" id="nav-gradebook-attendance" role="tabpanel">
          <div class="card-datatable table-responsive">
            <table class="datatables-ajax-1 table">
              <thead>
                <tr>
                  <th>Student Name</th>
                  <th>Total Marks</th>
                  <th>Grade</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      
        <div class="tab-pane fade {{$is_new == 'attendance' ? 'show active' : ''}}" id="nav-attendance-attendance" role="tabpanel">
          <div class="card-datatable table-responsive">
            <table class="datatables-ajax-2 table">
              <thead>
                <tr>
                  <th>Student Name</th>
                  <th>Classes Attended</th>
                  <th>Assessment</th>
                  <th>Attendance %</th>
                  <th>Course Completion %</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>  

@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/apex-charts/apexcharts.js")}}'></script>
@endsection
@section('scripts')
<script>
  var ajaxUrl = "{!! $dt_ajax_url_gradebook !!}",
      ajaxUrl2 = "{!! $dt_ajax_url_attendance !!}",
      is_new = "{!! $is_new !!}"
</script>
<script src='{{asset(theme."assets/page/curriculum_course_details.js?v=".time())}}'></script>
@endsection