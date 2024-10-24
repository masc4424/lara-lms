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
        <h5 class="mb-1">IBPS PO - Institute of Banking Personnel Selection Probationary Officer Exam</h5>
        <h6>03/01/2025 till 09/01/2025</h6>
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
          
          <a href="#" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title="Start {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id,'type' => 'portfolio', 'is_start' => 'yes'])}}" data-bs-toggle="modal" style="margin-left: 14px;"> 
            <i class="ti ti-calendar me-1"></i> Start Date
          </a>

         
          
          <p class="mt-1" style="margin-left: 14px;">till</p>
          <a href="#" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title="End {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id, 'type' => 'portfolio', 'is_start' => 'no'])}}" data-bs-toggle="modal"  style="margin-left: 14px;"> 
            <i class="ti ti-calendar me-1"></i> End Date
          </a>

        </div>  
      </div>
    </div>
    <div class="card mb-3 col-md-6">
      <div class="card-body">
        <div class="d-flex align-items-center h-px-40">
          <h5 class="card-text">SOP</h5>
          
          <a href="#" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title=" Start {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id, 'type' => 'sos', 'is_start' => 'yes'])}}" data-bs-toggle="modal" style="margin-left: 14px;"> 
            <i class="ti ti-calendar me-1"></i> Start Date
          </a>

         
          
          <p class="mt-1" style="margin-left: 14px;">till</p>
          <a href="#" class="btn btn-primary waves-effect waves-light mb-2 form-open" data-title="End {{__('adminstaticword.Date')}}" data-action="{{route('testGuard.exam_series.protfolioSOPDateFrom',['sc_id' => $sc_id, 'type' => 'sos', 'is_start' => 'no'])}}" data-bs-toggle="modal"  style="margin-left: 14px;"> 
            <i class="ti ti-calendar me-1"></i> End Date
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
        aria-selected="true">
        RPA
      </button>
    </li>
    <li class="nav-item">
      <a
        href=""
        class="nav-link"
        role="tab"
        aria-controls="navs-top-profile"
        aria-selected="false">
        RA
      </a>
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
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

    <div>
      <div class="row">
        <div class="col-12">
					<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
            <h5>Remote Proctored Assessment</h5>
						<a href="#" class="btn btn-primary waves-effect waves-light" data-title="New {{__('adminstaticword.assessment')}}" data-bs-toggle="modal" data-bs-target="#typeModal"> 
              <i class="ti ti-plus me-1"></i> {{__('adminstaticword.assessment')}} 
            </a>					
					</div>
          
          <div class="card border mb-3">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <button class="btn btn-label-primary waves-effect waves-light mb-2">Exam</button>
                <button class="btn btn-label-primary waves-effect waves-light ms-2 mb-2">Centre-Proctored</button>
                <div class="dropdown ms-auto">
                  <i class="ti ti-dots" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"></i>

                  <!-- Dropdown Menu -->
                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <li><a class="dropdown-item" href="#">Edit</a></li>
                    <li><a class="dropdown-item" href="{{route('post_exam_reports')}}">View Report</a></li>
                    <li><a class="dropdown-item" href="#">Publish Result</a></li>
                  </ul>
                </div>
              </div>

              <h5>Aptitude</h5>

              <table class="datatables-ajax-e table display nowrap">
                <thead>
                  <tr>
                    <th>Students</th>
                    <th>Slots</th>
                    <th>Paper</th>
                    <th>Invigilator</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <td><a href="{{ route('testGuard.exam_series.student_list') }}" data-title=""> <i class="text-success ti ti-point-filled ti-sm"></i>10928</a></td>
                  <td><a href="{{ route('testGuard.exam_series.slots') }}" class="btn btn-secondary waves-effect waves-light" data-title="Add"> Add </a></td>
                  <td><a href="{{ route('testGuard.exam_series.paper') }}" class="btn btn-secondary waves-effect waves-light" data-title="Add"> Add </a></td>
                  <td><a href="{{ route('testGuard.exam_series.invigilator') }}" class="btn btn-secondary waves-effect waves-light" data-title="Add"> Add </a></td>
                  <td><button class="btn btn-label-success waves-effect waves-light" data-title="Add"> Generated </button></td>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card border mb-3">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <button class="btn btn-label-primary waves-effect waves-light mb-2">PI</button>
                <button class="btn btn-label-primary waves-effect waves-light ms-2 mb-2">Online</button>
                <div class="dropdown ms-auto">
                  <i class="ti ti-dots" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"></i>
                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li><a class="dropdown-item" href="#">Edit</a></li>
                    <li><a class="dropdown-item" href="{{route('personal_interview.post_exam_reports')}}">View Report</a></li>
                    <li><a class="dropdown-item" href="#">Publish Result</a></li>
                  </ul>
                </div>
              </div>
              <h5>PI (Personal Interview)</h5>
              <table class="datatables-ajax-e table display nowrap">
                <thead>
                  <tr>
                    <th>Students</th>
                    <th></th>
                    <th>Panels</th>
                    <th></th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <td><a href="{{ route('testGuard.personal_interview.assign_student') }}" class="btn btn-primary waves-effect waves-light"  data-title="Assign"> Assign</a></td>
                  <td></td>
                  <td><a href="{{ route('testGuard.personal_interview.panel') }}" class="btn btn-secondary waves-effect waves-light" data-title="Add"> Add </a></td>
                  <td></td>
                  <td><button class="btn btn-label-success waves-effect waves-light" data-title="Add"> Generated </button></td>
                </tbody>
              </table>
            </div>
          </div> 

          <div class="card border mb-3">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <button class="btn btn-label-primary waves-effect waves-light mb-2">GD</button>
                <button class="btn btn-label-primary waves-effect waves-light ms-2 mb-2">Online</button>
                <div class="dropdown ms-auto">
                  <i class="ti ti-dots" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"></i>

                  <!-- Dropdown Menu -->
                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <li><a class="dropdown-item" href="#">Edit</a></li>
                    <li><a class="dropdown-item" href="{{route('gd_reports')}}">View Report</a></li>
                    <li><a class="dropdown-item" href="#">Publish Result</a></li>
                  </ul>
                </div>
              </div>
              <h5>Half Yearly Examinations 2023</h5>
              <table class="datatables-ajax-e table display nowrap">
                <thead>
                  <tr>
                    <th>Students</th>
                    <th></th>
                    <th>Panels</th>
                    <th></th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <td><a href="{{ route('testGuard.gd.student_list') }}" class="btn btn-primary waves-effect waves-light" data-title=""> Assign</a></td>
                  <td></td>
                  <td><a href="{{ route('testGuard.gd.panel') }}" class="btn btn-secondary waves-effect waves-light" data-title="Add"> Add </a></td>
                  <td></td>
                  <td><button class="btn btn-label-success waves-effect waves-light" data-title="Add"> Generated </button></td>
                </tbody>
              </table>
            </div>
          </div> 
        </div>
    </div>

	</div>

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
<script src='{{asset(theme."assets/page/exam_series_assesment.js?v=".time())}}'></script>
@endsection
