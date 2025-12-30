@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('exam_schedule') }}" class="">Exam Schedule</a>
</li>
@endsection
@section('title', 'Review Exam Schedule')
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
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">
        <a href="{{route('exam_schedule') }}">
          <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
        </a>
        Review {{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}
      </h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        {{-- @if(permissionCheck(['exam_schedule_create','All Permission'])) --}}
        <a href="{{route('review_exam_schedule.create', $examination_schedule_id)}}" class="btn btn-primary waves-effect waves-light" 
          data-bs-toggle="popover"
          data-bs-placement="bottom"
          data-bs-content="Click here to add Review {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }} in this organization"
          data-action="" data-title="{{ __('adminstaticword.New') }} Review Exam {{ __('adminstaticword.Schedule') }}">
          <i class="ti ti-plus me-1"></i>Review {{ __("adminstaticword.Schedule") }}
        </a>
        {{-- @endif --}}
      </div>
    </div>
  </div>
</div>



<div class="row g-2 mb-2">
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
  <div class="accordion mt-2" id="accordionExample">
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
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}">
                @foreach($terms as $term)
                <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-2">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Program" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester">
                <option value="">Select {{ __('adminstaticword.Semester') }}</option>
              </select>
            </div>
            <div class="col-md-4 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Schedule Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-4 mb-4">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="All Status">
                <option value="">All Status</option>
                <option value="y">Active</option>
                <option value="n">Inactive</option>
                {{-- <option value="finalised">Exam Enrollment Finalised</option> --}}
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
  <div class="card-datatable table-responsive" data-ajax-url="{{route('review_exam_schedule', $examination_schedule_id)}}" data-page="{{__('adminstaticword.Schedule')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.On') }}</th>
          <th>{{ __('adminstaticword.Publish') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Term') }}</th>
          <th>{{ __('adminstaticword.Degree') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
{{-- <script>
  var examprocssautomate = "{{route('exam_schedule.process_automation')}}";
</script> --}}
<script src='{{asset(theme."assets/page/review_exam_schedule.js?v=".time())}}'></script>
@endsection