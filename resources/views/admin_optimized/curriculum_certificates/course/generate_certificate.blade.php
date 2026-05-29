@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('curriculum-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course</a>
</li>
@endsection
@section('title',  'Generate')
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
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-1 mb-3">
      <a href="{{ route('curriculum-certificate.certificates.index') }}"><i class="fas fa-arrow-left mt-2 text-muted"></i></a>
      <h4 class="card-header">
        Generate Course Certificates
      </h4>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    <form>
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              <span id="accordionHeaderText">Select the following to get the list of students</span>
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <input type="hidden" id="result_formate_header_id" value="{{ $result_formate_header_id ?? 0 }}">
              <div class="row justify-content-center1">
                <div class="col-md-4 mb-2">
                  <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" required>
                    @foreach($terms as $term)
                    <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-4 mb-2">
                  <select id="course_id" name="course_id" class="form-select filter_multi select2" data-next-id="section_id" data-next-url="{{route('ajax.getSectionListByCourse')}}" data-template-url="{{ route('curriculum-certificate.get-course-certificate-template') }}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} an active course" required>
                    <option value="">{{ __('adminstaticword.Select') }} an active course</option>
                  </select>
                </div>

                <div class="col-md-4 mb-2">
                  <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Section" required>
                    <option value="">Select Section</option>

                  </select>
                </div>
              </div>
              <div class="justify-content-center mt-3 text-center">
                <a href="" class="btn btn-label-primary waves-effect">Reset</a>
                <button id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
    <div class="list mt-0 d-none">
      <div class="row mb-3">
        <div class="col-12">    
          <div class="d-flex mt-3 align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
            <div class="d-flex gap-2">
              <div>
                <label for="">Template</label>
                <select id="template_id" name="template" class="form-select select2">
                  @foreach($templates as $template)
                    <option value="{{ $template->certificate_header_id }}">{{ $template->name }}</option>
                  @endforeach
                </select>
              </div> 
              {{-- @if(permissionCheck(['under_development','All Permission']))
                <button class="btn btn-label-primary h-100" style="margin-top: 21px;"><i class="ti ti-eye"></i></button>
              @endif --}}
            </div>
            <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="{{route('curriculum-certificate.certificates.course_certificate.generate_certificate')}}">
              Generate Certificates
            </a>
          </div>
        </div>
      </div>
      <div class="d-flex text-danger">
        <i class="ti ti-info-circle fs-6"> </i>
        <p class="px-1" style="font-size: 12px;">You cannot generate certificates for students whose grades are not available or are marked as F & Ab (Failed & absent).</p>
      </div>
      <div class="card">
        <div class="card-datatable table-responsive" data-ajax-url="{{route('curriculum-certificate.certificates.course_certificate')}}" data-page="{{__('adminstaticword.student')}}">
          <table class="datatables-ajax table">
            <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
                  <th>Score</th>
                  <th>Grade</th>
                </tr>
            </thead>
          </table>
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
@endsection
@section('scripts')
<script>
  var schemeDetailsRoute = "{{ route('curriculum-certificate.certificates.scheme-info', [':course_id']) }}";
  var schemeName = "{{ $scheme_name }}";
</script>
<script src='{{asset(theme."assets/page/course_certificate.js?v=".RELEASE_VERSION)}}'></script>
@endsection