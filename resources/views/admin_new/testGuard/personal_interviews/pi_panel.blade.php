@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('testGuard.exam_series.assessment',['rapa_sc_id' => 1, 'rapa_scdetails_id' => 1, 'exam_config_id' => 1, 'type' => 'rpa'])}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Panels</h5>
        <h6>PI (Personal Interview) - RPA, Online</h6>
      </div>
      <a href="{{ route('testGuard.personal_interview.addpanel', ['ra_scdtls_id' => $rapa_schedule_details_id]) }}" class="btn btn-primary waves-effect waves-light ms-auto" data-action="{{ route('testGuard.personal_interview.addpanel', ['ra_scdtls_id' => 39]) }}">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Add") }} {{ __("adminstaticword.panel") }}
      </a>
    </div>
    
  </div>
</div>

<div class="col-md">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active">
      <div class="accordion-header d-flex align-items-center justify-content-between p-3">
        <h5>{{ __("adminstaticword.panel") }} 2</h5>
        <div class="d-flex align-items-center gap-2 ms-auto">
          <a href="{{ route('testGuard.personal_interview.student') }}" class="btn btn-label-primary waves-effect">View Students (1000)</a>
          <a href="{{ route('testGuard.personal_interview.editpanel', ['rapa_schedule_details_id' => $rapa_schedule_details_id, 'examination_id' => 100]) }}">
            <i class="text-black ti ti-pencil ti-sm"></i>
          </a> 
          <form action="{{ route('testGuard.personal_interview.deletepanel', ['rapa_schedule_details_id' => 0, 'examination_id' => 101]) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" style="border: none; background: none; padding: 0; cursor: pointer;">
                <i class="text-black ti ti-trash ti-sm"></i>
            </button>
        </form>
        </div>
        <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
        </button>  
      </div>

      <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
        <div class="accordion-body">
          <label for="type">MEMBERS</label>
          <div class="d-flex col-md-3 border border-label-light mb-3 mt-1 rounded-3 border-3 w-px-200">
            <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
              <div class="avatar">
                <img src="{{ asset('images/instructor/Ellipse19.jpg') }}" alt="" class="rounded-circle">
              </div>
            </a>
            <p class="mt-3">Teacher Name 01</p>
          </div>

          <label for="type">SCHEDULES</label>
          <div class="row d-flex gap-3 px-3">
            <div class="col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 p-3 h-px-100">
              <p><b>24/03/2025</b></p>
              <p>9:00AM - 12:00PM</p>
            </div>
            <div class="col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 p-3 h-px-100">
              <p><b>24/03/2025</b></p>
              <p>9:00AM - 12:00PM</p>
            </div>
            <div class="col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 p-3 h-px-100">
              <p><b>24/03/2025</b></p>
              <p>9:00AM - 12:00PM</p>
            </div>
            <div class="col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 p-3 h-px-100">
              <p><b>24/03/2025</b></p>
              <p>9:00AM - 12:00PM</p>
            </div>
            <div class="col-md-3 border border-label-light mt-1 rounded-3 border-3 w-px-200 p-3 h-px-100">
              <p><b>24/03/2025</b></p>
              <p>9:00AM - 12:00PM</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/pi_panel.js?v=".time())}}'></script>
@endsection

