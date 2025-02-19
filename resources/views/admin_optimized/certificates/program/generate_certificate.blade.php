@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Program</a>
</li>
@endsection
@section('title', 'Generate')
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">
        <a href="{{ route('grading-certificate.certificates.index') }}"><i class="fas fa-arrow-left mt-2 text-muted"></i></a>
        Generate Program Certificates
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
              <div class="row justify-content-center1">
                <!-- <div class="col-md-6 mb-2">
                  <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" required>
                    <option value="">Select Term</option>
                    @foreach($terms as $term)
                      <option value="{{$term->term_id}}" >{{$term->term_name}}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6 mb-2"></div> -->
                <div class="col-md-6 mb-2">
                  <select id="centre_id" name="centre_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Centre" data-next-id="academic_struct_id" data-next-url="{{route('ajax.getDepartmentbycentre')}}" required>
                    <option value="">Select Centre</option>
                    @foreach($centres as $centre)
                      <option value="{{$centre->academic_struct_id}}">{{$centre->struct_name}}</option>
                    @endforeach                              
                  </select>
                </div>
                <div class="col-md-6 mb-2">  
                  <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Department" data-next-id="structId" data-next-url="{{ route('ajax.getUniversityprogramBydept') }}" required>
                    <option value="">Select Department</option>
                  </select>
                </div>
                <div class="col-md-6 mb-2">
                  <select id="structId" name="structId" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Program" data-next-id="program_id" data-next-url="{{route('ajax.getProgramByTermAndUniversityProgram')}}" required>
                    <option value="">Select Program</option>
                  </select>
                </div>
                <!-- <div class="col-md-6 mb-2 form-group select2-primary">
                  <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Semesters" required>
                    <option value="">Select Semester</option>
                  </select>
                </div> -->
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
                <select id="" name="template" class="form-select select2">
                  @foreach($templates as $template)
                    <option value="{{ $template->certificate_header_id }}">{{ $template->name }}</option>
                  @endforeach
                </select>
              </div>
              <button class="btn btn-label-primary h-100" style="margin-top: 21px;"><i class="ti ti-eye"></i></button>
            </div>
            <a href="javascript:void(0);" class="btn btn-primary form-open" data-action="{{route('grading-certificate.certificates.program_certificate.generate_program_certificate')}}">
              Generate Certificates
            </a>
          </div>
        </div>
      </div>
      <div class="d-flex text-danger">
        <i class="ti ti-info-circle fs-6"> </i>
        <p class="px-1" style="font-size: 13px;">You cannot generate certificates for students whose CGPA is under 3.</p>
      </div>
      <div class="card mt-3">
        <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.program_certificate')}}" data-page="{{__('adminstaticword.student')}}">
          <table class="datatables-ajax table">
            <thead>
              <tr>
                <th></th>
                <th>Student Name</th>
                <th>Credits Earned</th>
                <th>CGPA</th>
                <th>Score</th>
                <th>Action</th>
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
  <script src='{{asset(theme."assets/page/certificate_index.js?v=".RELEASE_VERSION)}}'></script>
  <script>
    var schemeDetailsRoute = "{{ route('grading-certificate.certificates.scheme-details-info') }}";
  </script>
@endsection