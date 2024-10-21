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
    {{-- <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{ route('post_exam_reports') }}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div class="w-100">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="mb-1">Aman Verma</h5>
          <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
        </div>
        <div class="d-flex align-items-center gap-1 mb-lg-n4">
          <p>Slot 1 (12/05/2024, 1:00PM - 4:00PM)</p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p>32 Students</p>
        </div>
      </div>
    </div> 
    <div class="d-flex justify-content-start align-items-center mb-3">
      <i class="ti ti-info-circle me-2"></i>
      <p class="mb-0">Incidents are the moments where a student can be suspicious for cheating.</p>
    </div> --}}
  </div>
</div>


<div class="col-md mt-3">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active p-3">
      <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="{{ route('post_exam_reports') }}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
        <div class="w-100">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-1">Aman Verma</h5>
            <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
          </div>
          <div class="d-flex align-items-center gap-1 mb-lg-n4">
            <p>Slot 1 (12/05/2024, 1:00PM - 4:00PM)</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>32 Students</p>
          </div>
        </div>
      </div> 
      <div class="d-flex justify-content-start align-items-center mb-3">
        <i class="ti ti-info-circle me-2"></i>
        <p class="mb-0">Incidents are the moments where a student can be suspicious for cheating.</p>
      </div>
      <div class="border mb-3 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
            <div class="d-flex align-items-center gap-1">
              <p>Aman Verma</p>
              <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
              <p class="text-primary">18 Incidents</p>
            </div>
            <a href="{{route('post_exam_reports.student_exam_report_files')}}" class="btn btn-primary btn-sm waves-effect waves-light ms-auto mb-1">View Attachment</a>
            <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
            </button>  
          </div>

          <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
            <div class="accordion-body">
              <hr class="mt-1">
              <div class="row">
                <div class="col-md-3 d-flex flex-column align-items-center mb-4">
                  <img src="{{ asset('images/default/another_face.png') }}" alt="face" class="img-fluid mb-2">
                  <p class="mb-2">Another Face</p>
                  <div class="d-flex align-items-center">
                      <h4 class="text-primary mb-0">8</h4>
                      <i class="ti ti-chevron-right text-primary"></i>
                  </div>
                </div>

                <div class="col-md-3 d-flex flex-column align-items-center mb-4">
                  <img src="{{ asset('images/default/external_device.png') }}" alt="device" class="img-fluid mb-2">
                  <p class="mb-2">External Device</p>
                  <div class="d-flex align-items-center">
                    <h4 class="text-primary mb-0">2</h4>
                    <i class="ti ti-chevron-right text-primary"></i>
                    </div>
                </div>

                <div class="col-md-3 d-flex flex-column align-items-center mb-4">
                  <img src="{{ asset('images/default/paste.png') }}" alt="paste" class="img-fluid mb-2">
                  <p class="mb-2">Ctrl + V</p>
                  <div class="d-flex align-items-center">
                    <h4 class="text-primary mb-0">4</h4>
                    <i class="ti ti-chevron-right text-primary"></i>
                  </div>
                </div>

                <div class="col-md-3 d-flex flex-column align-items-center mb-4">
                  <img src="{{ asset('images/default/external_voice.png') }}" alt="voice" class="img-fluid mb-2">
                  <p class="mb-2">External Voice</p>
                  <div class="d-flex align-items-center">
                    <h4 class="text-primary mb-0">4</h4>
                    <i class="ti ti-chevron-right text-primary"></i>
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

@endsection

