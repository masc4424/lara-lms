@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __('adminstaticword.MentorshipDiary') }}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('mentors.index') }}">{{ __("adminstaticword.Mentors") }}</a>
</li>
@endsection
@section('title', 'Students')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
      <div class="d-flex mb-2">
        @if(permissionCheck(['mentors_list','All Permission']))
          <a href="{{route('mentors.index')}}" class="mt-1 me-1"><i class="fas fa-arrow-left"></i></a>
        @endif
        <h4 class="card-header">Mentor Name: {{$mentor_name}}</h4>
      </div>
      
      <div class="d-flex justify-content-md-between gap-2">
        @if(permissionCheck(['mentor_add_student','All Permission']))
          <a href="{{ route('mentors.student_add', $mentor_id) }}" class="btn btn-outline-primary waves-effect waves-light">
            <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Student") }}
          </a>
        @endif
        @if(permissionCheck(['under_development','All Permission']))
          <a href="{{ route('bulkimport.index')}}" class="btn btn-primary waves-effect waves-light">
            {{ __("adminstaticword.bulk_upload") }}
          </a>
        @endif
      </div>
    </div>
  </div>
</div>

@if($assign_student == 0)
  <div class="card d-flex align-items-center justify-content-center mb-2">
    <h5 class="text-center mb-2 mt-4">{{ __("adminstaticword.no_student") }}</h5>
    <div class="text-center mb-1 mt-2">      
      <img class="h-px-250" src="{{ asset('images/mentor/no_student.png') }}" alt="no_student">
    </div>
    @if(permissionCheck(['mentor_add_student','All Permission']))
      <a href="{{ route('mentors.student_add', $mentor_id) }}" class="btn btn-primary waves-effect waves-light mb-5">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Students") }}
      </a>
    @endif
  </div>
@else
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
              <div class="col-md-3 mb-4">
                <input type="text" name="identification_number" id="identification_number" value="" placeholder="Student ID" class="form-control">
              </div>
              <div class="col-md-3 mb-4">
                <input type="text" name="mobile_no" id="mobile_no" value="" placeholder="{{ __('adminstaticword.Mobile') }}" class="form-control" maxlength="10">
              </div>
              <div class="col-md-3 mb-4">
                <input type="text" name="email" id="email" value="" placeholder="{{ __('adminstaticword.Email') }}" class="form-control">
              </div>
              {{-- <div class="col-md-3 mb-4">
                <input type="text" name="full_name" id="full_name" value="" placeholder="Full Name" class="form-control">
              </div> --}}
              <div class="col-md-3 mb-2">
                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                  <option value="">Select Term</option>
                  @foreach($terms as $key=>$value)
                  <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                  @foreach($university_programs as $program)
                  <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}" style="width:100%">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}</option>
                </select>
              </div>
              {{-- <div class="col-md-3 mb-3">
                <select id="account" name="account" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.All') }} {{ __('adminstaticword.Account') }}" style="width:100%">
                  <option value="">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Account') }}</option>
                  @foreach($accounts as $account)
                  <option value="{{$account->academic_struct_id}}">{{$account->struct_name}}</option>
                  @endforeach
                </select>
              </div> --}}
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
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('mentors.students', $mentor_id)}}" data-page="{{__('adminstaticword.Student')}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Mentee') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Program') }}</th>
            <th>{{ __('adminstaticword.Semester') }}</th>
            <th>{{ __('adminstaticword.Session') }}</th>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
@endif
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/mentor_assign_student.js?v=".RELEASE_VERSION)}}'></script>
@endsection