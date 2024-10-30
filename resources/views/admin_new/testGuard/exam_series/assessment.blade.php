@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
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
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">{{$rapa_schedule->name}}</h5>
        <h6>{{date('d/m/Y', strtotime($rapa_schedule->exam_start_date))}} till {{date('d/m/Y', strtotime($rapa_schedule->exam_end_date))}}</h6>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
    <h5 class="mb-1">Publish Dates</h5>
  </div>
  <div class="col-md-12 d-flex justify-content-between gap-3">
    <div class="card mb-3 col-md-6">
      <div class="card-body">
        <div class="d-flex align-items-center h-px-40">
          <h5 class="card-text">Portfolio</h5>
          <p class="mt-1" style="margin-left: 80px;">From</p>
          
          <a href="#" id="portfolio_sd" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title="Start {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id,'type' => 'portfolio', 'is_start' => 'yes'])}}" data-bs-toggle="modal" style="margin-left: 14px;"> 

            @if(isset($rapa_schedule->portfolia_up_date_on) && $rapa_schedule->portfolia_up_date_on != null) 
             {{ date('d-m-Y', strtotime($rapa_schedule->portfolia_up_date_on))}} 
            @else 
             <i class="ti ti-calendar me-1"></i> Start Date
             @endif
             
          </a>

         
          
          <p class="mt-1" style="margin-left: 14px;">till</p>
          <a href="#" id="portfolio_ed" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title="End {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id, 'type' => 'portfolio', 'is_start' => 'no'])}}" data-bs-toggle="modal"  style="margin-left: 14px;"> 

             @if(isset($rapa_schedule->portfolia_cl_date_on) && $rapa_schedule->portfolia_cl_date_on != null) 
             {{ date('d-m-Y', strtotime($rapa_schedule->portfolia_cl_date_on))}} 
            @else 
             <i class="ti ti-calendar me-1"></i> End Date
             @endif

            
          </a>

        </div>  
      </div>
    </div>
    <div class="card mb-3 col-md-6">
      <div class="card-body">
        <div class="d-flex align-items-center h-px-40">
          <h5 class="card-text">SOP</h5>
          
          <p class="mt-1" style="margin-left: 14px;">From</p>
          <a href="#" id="sos_sd" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title=" Start {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id, 'type' => 'sos', 'is_start' => 'yes'])}}" data-bs-toggle="modal" style="margin-left: 14px;"> 

             @if(isset($rapa_schedule->sop_up_date_on) && $rapa_schedule->sop_up_date_on != null) 
             {{ date('d-m-Y', strtotime($rapa_schedule->sop_up_date_on))}} 
            @else 
             <i class="ti ti-calendar me-1"></i> Start Date
             @endif
            
          </a>

         
          
          <p class="mt-1" style="margin-left: 14px;">till</p>
          <a href="#" id="sos_ed" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title="End {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id, 'type' => 'sos', 'is_start' => 'no'])}}" data-bs-toggle="modal"  style="margin-left: 14px;"> 
            @if(isset($rapa_schedule->sop_cl_date_on) && $rapa_schedule->sop_cl_date_on != null) 
             {{ date('d-m-Y', strtotime($rapa_schedule->sop_cl_date_on))}} 
            @else 
             <i class="ti ti-calendar me-1"></i> End Date
             @endif
          </a>

        </div>  
      </div>
    </div>
  </div>
</div>

<div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
  <h5 class="mb-1">{{__('adminstaticword.assessment')}}</h5>
</div>

<div class="nav-align-top nav-tabs-shadow mb-4">
  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
      <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#navs-top-home"
        aria-controls="navs-top-home"
        aria-selected="true"
        id="rpa-btn"
        data-action="{!! route('testGuard.exam_series.assessment', ['rapa_sc_id' => $sc_id, 'type' => "rpa"]) !!}">
        RPA
      </button>
    </li>
    <li class="nav-item">
      <button
        type="button"
        class="nav-link"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#navs-top-ra"
        aria-controls="navs-top-ra"
        aria-selected="true"
        id="ra-btn"
        data-action="{!! route('testGuard.exam_series.assessment', ['rapa_sc_id' => $sc_id, 'type' => "ra"]) !!}">
        RA
      </button>
    </li>
  </ul>
  
  <div class="tab-content">

    <!-- RPA -->
    <div  class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
      <div id="rpa-blnk" class="d-none">
        <div class="text-center mb-3">
          <div class="card-body">
            <div class="d-flex flex-column align-items-center justify-content-center vh-50">
              <h5 class="card-text">No RPA (Remote Proctoring Assessments) added yet !</h5>
              <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
            </div>
            
            <a href="#" class="btn btn-primary waves-effect waves-light form-open" data-title="New {{__('adminstaticword.assessment')}}"  data-action="{{route('testGuard.exam_series.assesmentModalFrom',['sc_id' => $sc_id, 'rapa_type' => 'rpa'])}}" data-bs-toggle="modal"> 
              <i class="ti ti-plus me-1"></i> {{__('adminstaticword.assessment')}} 
            </a>
          </div>
        </div>
      </div>

      <div id="rpa-tab" class="d-none">
        <div class="row">
          <div class="col-12">
            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
              <h5>Remote Proctored Assessment</h5>
              <a href="#" class="btn btn-primary waves-effect waves-light form-open" data-title="New {{__('adminstaticword.assessment')}}"  data-action="{{route('testGuard.exam_series.assesmentModalFrom',['sc_id' => $sc_id, 'rapa_type' => 'rpa'])}}" data-bs-toggle="modal"> 
              <i class="ti ti-plus me-1"></i> {{__('adminstaticword.assessment')}} 
            </a>				
            </div>
            
            <div id="rpa-data">
              
            </div>

            <div id="rpa-gd_data">
              
            </div>

            <div id="rpa-pi_data">
              
            </div>

          </div>
        </div>
      </div>
    </div>
    <!-- End RPA -->

    <!-- RA -->
    <div  class="tab-pane fade" id="navs-top-ra" role="tabpanel">
      <div id="ra-blnk" class="d-none">
        <div class="text-center mb-3">
          <div class="card-body">
            <div class="d-flex flex-column align-items-center justify-content-center vh-50">
              <h5 class="card-text">No RPA (Remote Proctoring Assessments) added yet !</h5>
              <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
            </div>
            
            <a href="#" class="btn btn-primary waves-effect waves-light form-open" data-title="New {{__('adminstaticword.assessment')}}"  data-action="{{route('testGuard.exam_series.assesmentModalFrom',['sc_id' => $sc_id, 'rapa_type' => 'ra'])}}" data-bs-toggle="modal"> 
              <i class="ti ti-plus me-1"></i> {{__('adminstaticword.assessment')}} 
            </a>
          </div>
        </div>
      </div>

      <div id="ra-tab" class="d-none">
        <div class="row">
          <div class="col-12">
            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
              <h5>Remote Assessment</h5>
              <a href="#" class="btn btn-primary waves-effect waves-light form-open" data-title="New {{__('adminstaticword.assessment')}}"  data-action="{{route('testGuard.exam_series.assesmentModalFrom',['sc_id' => $sc_id, 'rapa_type' => 'ra'])}}" data-bs-toggle="modal"> 
              <i class="ti ti-plus me-1"></i> {{__('adminstaticword.assessment')}} 
            </a>				
            </div>
            
            <div id="ra-data">
              
            </div>

          </div>
        </div>
      </div>

    </div>
    <!-- End RA -->


  </div>

  



</div>
<!-- modal -->
<div class="modal fade" id="typeModal" tabindex="-1" aria-labelledby="typeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header justify-content-center">
        <h5 class="modal-title" id="typeModalLabel">New {{__('adminstaticword.assessment')}}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <label for="type">Type</label>
            <select id="type" name="type" class="form-select select2 filter_multi" data-allow-clear="true">
              <option value="">Choose</option>
              <option value="exam">Exam</option>
              <option value="pi">PI (Personal Interview)</option>
              <option value="gd">GD (Group Discussion)</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="submit" class="btn btn-primary waves-effect waves-light" onclick="window.location=''">Next</button>
        <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
          Cancel
        </button>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script type="text/javascript">
  var route_assesment = '{!! $assesment_fetch_url !!}';

</script>

<script src='{{asset(theme."assets/page/exam_series_assesment.js?v=".time())}}'></script>
@endsection
