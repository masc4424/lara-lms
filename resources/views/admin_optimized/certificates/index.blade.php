@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
@endsection
@section('title',  'Certificates')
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
<div class="col-xl-12 mb-2">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{ route('grading-certificate.certificates.index') }}" 
           class="nav-link {{ Request::segment(3) === 'index' ? 'active' : '' }}" 
           role="tab">
            Certificates
        </a>
      </li>
      <li class="nav-item">
          <a href="{{ route('grading-certificate.certificates.template') }}" 
            class="nav-link {{ Request::segment(3) === 'template' ? 'active' : '' }}" 
            role="tab">
              Templates
          </a>
      </li>
    
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li> 
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li> 
      <li class="nav-item">        
      </li>
      <li class="nav-item">       
      </li>  
    </ul>
  </div>
</div>
@if($certificate == 0)
<div class="card d-flex align-items-center justify-content-center mb-2">
    <h5 class="text-center mb-2 mt-4">
      No Certificates Generated Yet.
    </h5>
    <div class="text-center mb-1 mt-2">      
        <img class="w-75" src="{{ asset('images/default/certification_template.png') }}" alt="">
    </div>
    <p class="text-center mb-4 mt-1">
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>Generate Certificates
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
        </ul>
      </div>   
    </p>
</div>
@else
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-md-between mt-3">
      <h4 class="card-header">Certificates</h4>
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="ti ti-plus me-1"></i>Generate Certificates
        </button>
        <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
          <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
        </ul>
      </div> 
    </div>
  </div>
</div>
<!-- <div class="row align-items-center mt-3">
  <div class="col-xl-4">
    <select id="term_id" data-id="term_id" name="term_id" 
            class="form-select filter_multi select2" 
            data-allow-clear="true" 
            data-placeholder="All {{ __('adminstaticword.Term') }}" 
            data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" 
            data-next-id="course_id">
      @foreach($terms as $term)
      <option value="{{$term->term_id}}">{{$term->term_name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-xl-4 offset-xl-4 text-end">
    <div class="input-group gap-3">
      <span class="mt-2">Search:</span>
      <input type="text" class="form-control" placeholder="Search certificates here" aria-label="Search certificates">
    </div>
  </div>
</div> -->
{{-- <div class="accordion mt-2" id="accordionExample">
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
    <button
      type="button"
      class="accordion-button collapsed"
      data-bs-toggle="collapse"
      data-bs-target="#accordionTwo"
      aria-expanded="true"
      aria-controls="accordionTwo">
      Advance Search
    </button>
    </h2>
    <div
    id="accordionTwo"
    class="accordion-collapse collapse"
    aria-labelledby="headingTwo"
    data-bs-parent="#accordionExample">
    <div class="accordion-body">
      <div class="row justify-content-center1">
        <div class="col-md-4 mb-2">
          <select id="term_id" name="term_id" class="form-select select2" data-next-id="course_id"  data-next-value="" data-allow-clear="true" data-placeholder="Term">
            <option value="">All Term</option>
            @foreach($terms as $term)
              <option value="{{$term->term_id}}">{{$term->term_name}}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 mb-2">
          <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control">
        </div>
        <div class="col-md-4">
          <select id="category" name="category" class="form-select select2" data-allow-clear="true" data-placeholder="Category">
            <option value="">All Category</option>
            <option value="on">Course</option>
            <option value="off">Program</option>
          </select>
        </div>
        <div class="col-md-4">
          <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
            <option value="">All Status</option>
            <option value="on">Published</option>
            <option value="off">Unpublished</option>
          </select>
        </div>
        <div class="col-md-4">
          <select id="result_formate_header_id" name="result_formate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Grade Point">
            <option value="">All Grade Point</option>
            @foreach($resultformateheaders as $rfhi)
              <option value="{{$rfhi->result_formate_header_id}}">{{$rfhi->name}}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="justify-content-center mt-3 text-center">
      <a href="" class="btn btn-label-primary waves-effect">
        Reset
      </a>
      <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
      </div>
    </div>
    </div>
  </div>
</div> --}}
@endif
<div class="row d-flex mt-3">
  @foreach ($programs as $program)
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="badge bg-label-info mb-2">Program</span>
              @if ($program->is_publish === 'y')
                <span class="badge bg-label-success mb-2">Published</span>
              {{-- @else
                <span class="badge bg-label-danger mb-2">Unpublished</span> --}}
              @endif 
            </div>
            <div class="dropdown">
              <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item change-status" 
                    href="javascript:void(0)" 
                    data-id="{{ $program->id }}" 
                    data-inverse-status="{{ $program->is_publish === 'y' ? 'n' : 'y' }}" 
                    data-action="{{ route('certificate.change_status') }}">
                      Publish
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate.view_students', ['university_program_id' => $program->id]) }}">
                      View
                  </a>
                </li>       
              </ul>

            </div>
          </div>
          <h6 class="card-title mb-1">{{ $program->name }}</h6>
          <span><i class="ti ti-file-certificate text-primary"></i> {{ $program->numberofstudents }}</span> 
          @if($program->is_publish === 'y')
            <a href="{{ route('grading-certificate.certificates.program_certificate.view_students', ['university_program_id' => $program->id]) }}" 
              class="btn btn-primary btn-sm w-100 mt-1">
              View Students <i class="ti ti-chevron-right"></i>
            </a>
          @else
            <a href="javascript:void(0);" class="btn btn-primary btn-sm w-100 change-status mt-1"
              data-id="{{ $program->id }}"
              data-action="{{ route('certificate.change_status') }}"
              data-inverse-status="y">
              Publish
            </a>
          @endif
        </div>
      </div>
    </div>
  @endforeach

  @foreach ($courses as $course)
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="badge bg-label-info mb-2">Course</span>
              @if ($course->is_publish === 'y')
                <span class="badge bg-label-success mb-2">Published</span>
              {{-- @else
                <span class="badge bg-label-danger mb-2">Unpublished</span> --}}
              @endif
            </div>
            <div class="dropdown">
              <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                @if ($course->is_publish === 'n')
                  <li>
                    {{-- <a class="dropdown-item change-status" 
                      href="javascript:void(0)" 
                      data-id="{{ $course->id }}" 
                      data-inverse-status="{{ $course->is_publish === 'y' ? 'n' : 'y' }}" 
                      data-action="{{ route('certificate.course.change_status') }}">
                        Publish
                    </a> --}}
                    <a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate.unpublish_view_students', ['course_id' => $course->id])}}">Publish</a>
                  </li>
                @endif
                <li>
                    <a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate.view_students', ['course_id' => $course->id]) }}">
                        View
                    </a>
                </li>
              </ul>
            </div>
          </div>
          <h6 class="card-title mb-1">{{ $course->title }}</h6>
          <span><i class="ti ti-file-certificate text-primary"></i> {{ $course->numberofstudents }}</span> 
          &bull;
          {{-- <a href="javascript:void(0);" class="side_modal_open" aria-controls="offcanvasEnd1" 
            data-action="{{ route('grading-certificate.certificates.scheme-details-info', ['result_formate_header_id' => $course->result_formate_header_id, 'course_id' => $course->id]) }}">
            {{ $course->result_formate_name }}<i class="ti ti-chevron-right text-primary"></i>
          </a> --}}

          @if($course->is_publish === 'y')
              <a href="{{ route('grading-certificate.certificates.course_certificate.view_students', ['course_id' => $course->id]) }}" 
                class="btn btn-primary btn-sm w-100 mt-1">
                View Students <i class="ti ti-chevron-right"></i>
              </a>
          @else
              <a href="javascript:void(0);" class="btn btn-primary btn-sm w-100 change-status mt-1"
                data-id="{{ $course->id }}"
                data-action="{{ route('certificate.course.change_status') }}"
                data-inverse-status="y">
                Publish
              </a>
          @endif

        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- <div class="row">
  <div class="col-md mb-4 mb-md-2">
    <form>
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="heading">
            <button
              type="button"
              class="accordion-button"
              data-bs-toggle="collapse"
              data-bs-target="#accordion"
              aria-expanded="true"
              aria-controls="accordion">
              <span id="accordionHeaderText">
                Program
              </span>
            </button>
          </h2>

          <div id="accordion" class="accordion-collapse collapse" aria-labelledby="heading" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="card-datatable table-responsive">
                <table class="datatables-basic border table display nowrap">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>          
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>B.Tech in Civil Engineering</td>
                      <td>Published</td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>       
</div>
<div class="row">
  <div class="col-md mb-4 mb-md-2">
    <form>
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="heading">
            <button
              type="button"
              class="accordion-button"
              data-bs-toggle="collapse"
              data-bs-target="#accordion"
              aria-expanded="true"
              aria-controls="accordion">
              <span id="accordionHeaderText">
                {{ __('adminstaticword.Course') }}
              </span>
            </button>
          </h2>

          <div id="accordion" class="accordion-collapse collapse" aria-labelledby="heading" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="card-datatable table-responsive">
                <table class="datatables-basic border table display nowrap">
                  <thead>
                    <tr>
                      <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
                      <th>{{ __('adminstaticword.Status') }}</th>          
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <td>Media & Communication</td>
                    <td>Unpublished</td>
                  </tbody>
                </table>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>       
</div> -->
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
    ajaxUrl = "<?=$segment == "template" ? route('grading-certificate.certificates.template') : route('grading-certificate.certificates.index') ?>"
  </script>
  <script src='{{asset(theme."assets/page/certificate.js?v=".RELEASE_VERSION)}}'></script>
@endsection
