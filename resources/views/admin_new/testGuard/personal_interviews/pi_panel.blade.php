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
      <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Panel</h5>
        <h6>PI(Personal Interview), Online</h6>
      </div>
      <a href="#" class="btn btn-primary waves-effect waves-light me-1 ms-auto"><i class="ti ti-plus"></i>Add Panel</a>
    </div>
  </div>
</div>

<div class="accordion mt-2" id="accordionExample">
  <div class="card accordion-item">
    {{-- <h2 class="accordion-header d-flex align-items-sm-start align-items-center justify-content-between" id="headingOne"> --}}

    <h2 class="accordion-header d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4" id="headingOne">
      <button
        type="button"
        class="accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#accordionOne"
        aria-expanded="false"
        aria-controls="accordionOne">
        <!-- Your Panel Header -->
        <h5>Panel 1</h5>
        <div class=" align-items-sm-end">
          <a href="#" class="btn btn-label-primary waves-effect waves-light btn-sm me-1">View Students (1000)</a>
          <a href="#" class="btn-sm"><i class="text-dark ti ti-pencil"></i></a>
          <a href="#" class="btn-sm"><i class="text-dark ti ti-trash"></i></a>
        </div>
      </button>
      
    </h2>

    <div
      id="accordionOne"
      class="accordion-collapse collapse"
      aria-labelledby="headingOne"
      data-bs-parent="#accordionExample">
      <div class="accordion-body">
        {{-- <form id="validation-form" method="post" action="{{ route('testGuard.create') }}"> --}}
          {{-- {{csrf_field()}} --}}
          <div id="wizard-validation" class="">
            <div class="">
              <div class="row">
                <div class="col-md-12 col-xs-12">
                  <div class="mb-3">
                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="name">MEMBERS </label>
                      </div>
                      <div class="row">
                        <div class="col-sm-3">
                          <div class="card">
                            <div class="card-header d-flex align-items-center">
                              <img src="{{ asset('images/instructor/Ellipse20.jpg') }}" alt="Teacher Image" class="rounded-circle me-2" width="30" height="30">
                              <p class="card-text">Teacher Name 01</p>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="card">
                            <div class="card-header d-flex align-items-center">
                              <img src="{{ asset('images/instructor/Ellipse19.jpg') }}" alt="Teacher Image" class="rounded-circle me-2" width="30" height="30">
                              <p class="card-text mb-0">Teacher Name 02</p>
                            </div>
                          </div>
                        </div> 
                      </div>
                    </div>
                  </div>

                  <div class="">
                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="name">SCHEDULES </label>
                      </div>
                      <div class="row">
                        <div class="col-sm-2">
                          <div class="card">
                            <div class="card-header ">
                              <h5 class="card-title">24/03/2025</h5>
                              <p class="card-text mb-0">9:00AM - 12:00PM</p>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-2">
                          <div class="card">
                            <div class="card-header ">
                              <h5 class="card-title">24/03/2025</h5>
                              <p class="card-text mb-0">9:00AM - 12:00PM</p>
                            </div>
                          </div>
                        </div> 
                        <div class="col-sm-2">
                          <div class="card">
                            <div class="card-header ">
                              <h5 class="card-title">24/03/2025</h5>
                              <p class="card-text mb-0">9:00AM - 12:00PM</p>
                            </div>
                          </div>
                        </div> 
                        <div class="col-sm-2">
                          <div class="card">
                            <div class="card-header ">
                              <h5 class="card-title">24/03/2025</h5>
                              <p class="card-text mb-0">9:00AM - 12:00PM</p>
                            </div>
                          </div>
                        </div> 
                        <div class="col-sm-2">
                          <div class="card">
                            <div class="card-header ">
                              <h5 class="card-title">24/03/2025</h5>
                              <p class="card-text mb-0">9:00AM - 12:00PM</p>
                            </div>
                          </div>
                        </div> 
                        <div class="col-sm-2">
                          <div class="card">
                            <div class="card-header ">
                              <h5 class="card-title">24/03/2025</h5>
                              <p class="card-text mb-0">9:00AM - 12:00PM</p>
                            </div>
                          </div>
                        </div> 
                        
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        {{-- </form> --}}
      </div>
    </div>
  </div>
</div>

<div class="accordion mt-2" id="accordionExample">
  <div class="card accordion-item">
    <h2 class="accordion-header d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4" id="headingOne">
      <button
        type="button"
        class="accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#accordionOne"
        aria-expanded="false"
        aria-controls="accordionOne">
        <!-- Your Panel Header -->
        <h5>Panel 2</h5>
        <div class="ms-auto align-items-right">
          <a href="#" class="btn btn-label-primary waves-effect waves-light btn-sm me-1">Cancel</a>
          <a href="#" class="btn btn-primary waves-effect waves-light btn-sm">Save</a>
          <a href="#" class="btn-sm"><i class="text-dark ti ti-trash"></i></a>
        </div>
      </button>
      
    </h2>

    <div
      id="accordionOne"
      class="accordion-collapse collapse"
      aria-labelledby="headingOne"
      data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <!-- Your original form starts here -->
        {{-- <form id="validation-form" method="post" action="{{ route('testGuard.create') }}"> --}}
          {{-- {{csrf_field()}} --}}
          <div id="wizard-validation" class="">
            <div class="">
              <div class="row">
                <div class="col-md-12 col-xs-12">
                  <div class="">
                    <div class="col-md-12">
                      <div class="form-group mb-3">
                        <label class="form-label" for="name">Members <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="" class="form-control" placeholder="Choose">
                      </div>
                    </div>
                  </div>

                  <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
                    <h5>Schedules</h5>
                    <div class="ms-auto">
                      <a href="#" class="btn btn-primary waves-effect waves-light btn-sm"><i class="ti ti-plus"></i> Schedule</a>
                    </div>
                  </div>

                  <div class="mb-2">
                    <i class="ti ti-info-circle"></i> Your 20 mins interview slots for each student will automatically be created once you add and save your schedules.
                  </div>

                  <div class="card-body card border">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="date">Date</label>
                          <input type="date" name="date" value="" class="form-control" placeholder="DD/MM/YYYY">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="start_time">Start Time</label>
                          <input type="time" name="start_time" value="" class="form-control" placeholder="00:00">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="end_time">End Time</label>
                          <input type="time" name="end_time" value="" class="form-control" placeholder="00:00">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        {{-- </form> --}}
        <!-- Your original form ends here -->
      </div>
    </div>
  </div>
</div>




@endsection
{{-- @section('scripts')

<script src='{{asset(theme."assets/page/testguard_exam_configuration.js?v=".time())}}'></script>
@endsection   --}}
