@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.css")}}' />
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
      <h5 class="card-header">{{__('adminstaticword.Examination')}} {{__('adminstaticword.Room')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        
      </div>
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
              <select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2 filter_multi" data-next-id="university_program_id" data-next-url="{{ route('ajax.getUniversityProgramBySchedule') }}" data-allow-clear="true" data-placeholder="Select Schedule" style="width:100%">
                <option value="">Select Schedule</option>
                @foreach($schedules as $key=>$value)
                <option value="{{$value->examination_schedule_id}}">{{$value->schedule_title}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}" style="width:100%">                
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="mst_courses_id" data-next-url="{{ route('ajax.getMstCourseByProgram') }}" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}" style="width:100%">                
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="mst_courses_id" name="mst_courses_id" class="form-select select2"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Paper')}} {{__('adminstaticword.Name')}}">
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
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('exam_room.index')}}" data-page="{{__('adminstaticword.Examination')}} {{__('adminstaticword.Room')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Date') }}</th>        
          <th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Time') }}</th>
          <th>{{ __('adminstaticword.Students') }}</th>
          <th>{{ __('adminstaticword.Alloted') }} {{ __('adminstaticword.Room') }}</th>
          <th>{{ __('adminstaticword.Unallocated') }} {{ __('adminstaticword.Students') }}</th>
          <th>{{ __('adminstaticword.Unallocated') }} {{ __('adminstaticword.Examiner') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/exam_room.js?v=".RELEASE_VERSION)}}'></script>
@endsection