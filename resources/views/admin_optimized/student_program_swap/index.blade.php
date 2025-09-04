@extends(theme_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))
@section('title',__('adminstaticword.student_program_change'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.student_program_change')}}</h5>
    </div>
  </div>
</div>
<form name="studentProgramSwap" id="validation-form" action="{{route('student-program-swapping.studentProgramChange')}}" method="post">
  @csrf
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
          Advance Search - (Onboard From)
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse show"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1 filter-wrapper">
            
            <div class="col-md-3 mb-3">
              <select id="from_term_id" name="from_term_id" data-id="term_id" class="form-select select2 filter_multi"  data-next-url="{{route('ajax.getUniversityProgramByTerm')}}" data-next-id="university_program_id" data-next-value="university_program_id" data-success-next-id="from_program_id" data-success-next-url="{{route('ajax.getProgramListByTerm')}}"  data-allow-clear="true" data-placeholder="Select Term" required>
                <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Term')}}</option>
                @foreach($terms as $term)
                <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                @endforeach
              </select>              
            </div>

            <div class="col-md-3 mb-3">
              <select id="university_program_id" name="university_program_id" class="form-select select2"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Program')}}" required>
                <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Program')}}</option>     
              </select>
            </div>

            <div class="col-3 mb-3">
              <select id="from_program_id" name="from_program_id" class="form-select select2"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Semester')}}" required>
                <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Semester')}}</option>     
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
  </div>
</div>


<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Email') }}</th>
          {{-- <th class="text-center">{{ __('adminstaticword.Action') }}</th> --}}
        </tr>
      </thead>
    </table>
  </div>
</div>

<div class="row filter-wrapper">
  <h2 class="accordion-header mt-4" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Onboard To Another Program
        </button>
      </h2>
  <div class="col-3 mt-3">      
    <select id="to_term_id" name="to_term_id" data-id="term_id" class="form-select select2 filter_multi"  data-next-url="{{route('ajax.getUniversityProgramByTerm')}}" data-next-id="to_university_program_id" data-next-value="to_university_program_id" data-success-next-id="to_program_id" data-success-next-url="{{route('ajax.getProgramListByTerm')}}"  data-allow-clear="true" data-placeholder="Select Term" required>
      <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Term')}}</option>
      @foreach($terms as $term)
      <option value="{{$term->term_id}}">{{$term->term_name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-3 mt-3">
    <select id="to_university_program_id" name="to_university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Program')}}" required>
      <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Program')}}</option>     
    </select>
  </div>

  <div class="col-3 mt-3">
    <select id="to_program_id" name="to_program_id" class="form-select select2"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Semester')}}" required>
      <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Semester')}}</option>     
    </select>
  </div>

  <div class="col-3 mt-3">
    <select id="to_section_id" name="to_section_id" class="form-select select2"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.select')}} {{__('adminstaticword.Section')}}">
      <option value="">{{__('adminstaticword.select')}} {{__('adminstaticword.Section')}}</option>

      @if(isset($sections) && !empty($sections))
        @foreach($sections as $val)
          <option value="{{$val->section_id}}">{{$val->name}}</option>
        @endforeach
      @endif

    </select>
  </div>

  <div class="d-flex justify-content-center">
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" id="publish-button" type="submit">
          Onboard to other Program
      </button>
  </div>


</div>
</form>



@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{__('adminstaticword.student')}}",
    ajaxUrl = "{{route('student-program-swapping.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}",
    temp_register_url = "{{route('student-registration.temp_student_registration')}}",
    ur_register_url = "{{route('student-program-swapping.studentProgramChange')}}"
    ; 
</script>
<script src='{{asset(theme."assets/page/student_program_swap.js?v=".RELEASE_VERSION)}}'></script>
@endsection