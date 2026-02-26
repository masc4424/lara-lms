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
            <div class="col-md-3 mb-2">
              <label for="term_id">{{__('adminstaticword.Term')}}<span class="text-danger">*</span></label>
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" style="width:100%">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
                @foreach($terms as $key=>$value)
                  <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <label for="department_id">{{__('adminstaticword.Department')}} <span class="text-danger">*</span></label>
              <select id="department_id" name="department_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Department')}}" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTermOrDepartment')}}" data-next-value="{{$university_program_id}}" style="width:100%">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Department')}}</option>
                @foreach($departments as $key=>$value)
                  <option value="{{$value->academic_struct_id}}">{{$value->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <label for="university_program_id">{{__('adminstaticword.Program')}} <span class="text-danger">*</span></label>
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}" style="width:100%">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <label for="program_id">{{__('adminstaticword.Semester')}} <span class="text-danger">*</span></label>
              <select id="program_id" name="program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}" data-next-id="course_id" data-next-url="{{ route('ajax.course_by_programterm_user') }}" data-next-value="{{$course_id}}" style="width:100%">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}</option>
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <label for="course_id">{{__('adminstaticword.Course')}} <span class="text-danger">*</span></label>
              <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}" style="width:100%">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}</option>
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

<div class="card mt-3" id = "dataTableCard" style="display: none;">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.curriculum_course')}}" data-page="{{__('adminstaticword.Course')}}">
      <table class="datatables-ajax table">
          <thead>
              <tr>
                  <th>Section</th>
                  <th>Student Count</th>
                  <th>Classes</th>
                  <th>Faculty</th>
                  <th>Attendance %</th>
                  <th>Completion %</th>
                  <th>Action</th>
              </tr>
          </thead>
      </table>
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
<script src='{{asset(theme."assets/page/curriculum_course.js?v=".time())}}'></script>
@endsection