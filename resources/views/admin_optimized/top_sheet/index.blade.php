@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span class="text-black">{{ __("adminstaticword.Post") }} {{ __("adminstaticword.Examination") }}</span>
</li>
@endsection
@section('title', __('adminstaticword.TopSheet'))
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
      <h4 class="card-header">{{ __("adminstaticword.TopSheet") }} {{ __("adminstaticword.details") }}</h4>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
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
          {{__('adminstaticword.Advance')}} {{__('adminstaticword.Search')}}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-4 mb-3">
              <select id="examination_schedule_id" class="form-select select2 filter_data" name="examination_schedule_id" data-next-id="mst_courses_id" data-next-value="mst_courses_id" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}" data-next-url="{{route('ajax.getCoursesByExamSchedule')}}" data-allow-clear="true">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}</option>
                @foreach($schedule_list as $schedule)
                  <option value="{{$schedule->examination_schedule_id}}">{{$schedule->schedule_title}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="mst_courses_id" class="form-select select2 filter_data" name="mst_courses_id" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}" data-allow-clear="true">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}</option>
                
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <input type="text" name="course_code" id="course_code" placeholder="{{__('adminstaticword.Course')}} {{__('adminstaticword.Code')}}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <select id="evaluation_status" class="form-select select2 filter_data" name="evaluation_status" data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}" data-allow-clear="true">
                <option value="">{{__('adminstaticword.Select')}} {{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Status') }}</option>
                <option value="a">{{__('adminstaticword.Received')}}</option>
                <option value="r">{{__('adminstaticword.Accept')}}</option>
                <option value="s">{{__('adminstaticword.Submission')}}</option>
                <option value="rb">{{__('adminstaticword.return')}}</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="scrutinizer_status" class="form-select select2 filter_data" name="scrutinizer_status" data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}" data-allow-clear="true">
                <option value="">{{__('adminstaticword.Select')}} {{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Status') }}</option>
                <option value="a">{{__('adminstaticword.Received')}}</option>
                <option value="r">{{__('adminstaticword.Accept')}}</option>
                <option value="s">{{__('adminstaticword.Submission')}}</option>
                <option value="rb">{{__('adminstaticword.return')}}</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="head_examiner_status" class="form-select select2 filter_data" name="head_examiner_status" data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}" data-allow-clear="true">
                <option value="">{{__('adminstaticword.Select')}} {{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Status') }}</option>
                <option value="a">{{__('adminstaticword.Received')}}</option>
                <option value="r">{{__('adminstaticword.Accept')}}</option>
                <option value="s">{{__('adminstaticword.Submission')}}</option>
                <option value="rb">{{__('adminstaticword.return')}}</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              {{__('adminstaticword.Reset')}}
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{__('adminstaticword.Search')}}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{route('top_sheet')}}" class="nav-link <?=$segment == "review" ? "" : "active" ?>" role="tab">
          Regular
        </a>
      </li>
      </li>
      <li class="nav-item">
        <a href="{{route('top_sheet.review')}}" class="nav-link <?=$segment == "review" ? "active" : "" ?>" role="tab">
          Review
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
    </ul>
  </div>
</div>
@if($segment != 'review')
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('top_sheet')}}" data-page="{{__('adminstaticword.TopSheet')}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            <th class="text-center">{{ __('adminstaticword.Download') }} {{ __('adminstaticword.Foil') }}</th>
            <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}</th>
            <th>{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}.</th>
            <th>{{ __('adminstaticword.No') }}. {{ __('adminstaticword.Of') }} {{ __('adminstaticword.Student') }}</th>
            <th>{{ __('adminstaticword.Status') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.Evaluation') }}</th>
            <th>{{ __('adminstaticword.Status') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.scrutiny') }}</th>
            <th>{{ __('adminstaticword.Status') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.hoe') }}</th>
            <th>{{ __('adminstaticword.Evaluator') }}</th>
            <th>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.scrutinizer') }}</th>
            <th>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.hoe') }}</th>
            <th>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
@endif
@if($segment == 'review')
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('top_sheet.review')}}" data-page="{{__('adminstaticword.TopSheet')}}">
      <table class="datatables-ajax-1 table">
        <thead>
          <tr>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            <th class="text-center">{{ __('adminstaticword.Download') }} {{ __('adminstaticword.Foil') }}</th>
            <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}</th>
            <th>{{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}.</th>
            <th>{{ __('adminstaticword.No') }}. {{ __('adminstaticword.Of') }} {{ __('adminstaticword.Student') }}</th>
            {{-- <th>{{ __('adminstaticword.Status') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.Evaluation') }}</th> --}}
            <th>{{ __('adminstaticword.Status') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.scrutiny') }}</th>
            <th>{{ __('adminstaticword.Status') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.hoe') }}</th>
            {{-- <th>{{ __('adminstaticword.Evaluator') }}</th>
            <th>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.Evaluation') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</th> --}}
            <th>{{ __('adminstaticword.scrutinizer') }}</th>
            <th>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.scrutiny') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.hoe') }}</th>
            <th>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.receipt') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.Submit') }} {{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.hoe') }} {{ __('adminstaticword.return') }} {{ __('adminstaticword.Date') }}</th>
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
<script src='{{asset(theme."assets/page/top_sheet.js?v=".RELEASE_VERSION)}}'></script>
@endsection