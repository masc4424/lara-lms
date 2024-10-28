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
      <a href="{{route('testGuard.exam_series.assessment')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div class="w-100">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="mb-1">IBPS PO - Institute of Banking Personnel Selection Probationary Officer Exam</h5>
          <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
        </div>
        <div class="d-flex align-items-center gap-1">
          <p>Exam</p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p>Aptitude</p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p>20 Slots</p>
        </div>
      </div>
    </div>  --}}
  </div>
</div>

<div class="col-md mt-3">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active p-3">
      <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="{{route('testGuard.exam_series.assessment')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
        <div class="w-100">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-1">IBPS PO - Institute of Banking Personnel Selection Probationary Officer Exam</h5>
            <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
          </div>
          <div class="d-flex align-items-center gap-1">
            <p>Exam</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>Aptitude</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>20 Slots</p>
          </div>
        </div>
      </div>
      <p class="mb-0">12/05/2024</p>

      <div class="border mb-3 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
            <div class="d-flex align-items-center gap-1">
              <p class="text-black"><b>Slot 1 (1:00PM - 4:00PM)</b></p>
              <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
              <p class="text-black"><b>4 Moderators</b></p>
              <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
              <p class="text-black"><b>20 Slots</b></p>
            </div>
            <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
            </button>  
          </div>

          <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
            <div class="accordion-body">
              <div class="col-md mb-4 mt-3">
                <div class="accordion stick-top mt-xxl-n3 border rounded-3" id="accordionStyle">      
                  <div class="accordion-item card active">
                    <div class="accordion-header d-flex align-items-center justify-content-between px-3">
                      <div class="d-flex align-items-center gap-1">
                        <div class="avatar">
                          <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                        </div>
                        <p class="mt-3 text-primary">Abhay Kapoor</p>
                        <i class="text-light ti ti-point-filled ti-sm mb-3 mt-3"></i>
                        <p class="mt-3 text-primary">32 Students</p>
                      </div>
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
                      <div class="accordion-body">
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md mb-4 mt-3">
                <div class="accordion stick-top mt-xxl-n3 border rounded-3" id="accordionStyle">      
                  <div class="accordion-item card active">
                    <div class="accordion-header d-flex align-items-center justify-content-between px-3">
                      <div class="d-flex align-items-center gap-1">
                        <div class="avatar">
                          <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                        </div>
                        <p class="mt-3 text-primary">Abhay Kapoor</p>
                        <i class="text-light ti ti-point-filled ti-sm mb-3 mt-3"></i>
                        <p class="mt-3 text-primary">32 Students</p>
                      </div>
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
                      <div class="accordion-body">
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md mb-4 mt-3">
                <div class="accordion stick-top mt-xxl-n3 border rounded-3" id="accordionStyle">      
                  <div class="accordion-item card active">
                    <div class="accordion-header d-flex align-items-center justify-content-between px-3">
                      <div class="d-flex align-items-center gap-1">
                        <div class="avatar">
                          <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                        </div>
                        <p class="mt-3 text-primary">Abhay Kapoor</p>
                        <i class="text-light ti ti-point-filled ti-sm mb-3 mt-3"></i>
                        <p class="mt-3 text-primary">32 Students</p>
                      </div>
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
                      <div class="accordion-body">
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md mb-4 mt-3">
                <div class="accordion stick-top mt-xxl-n3 border rounded-3" id="accordionStyle">      
                  <div class="accordion-item card active">
                    <div class="accordion-header d-flex align-items-center justify-content-between px-3">
                      <div class="d-flex align-items-center gap-1">
                        <div class="avatar">
                          <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                        </div>
                        <p class="mt-3 text-primary">Abhay Kapoor</p>
                        <i class="text-light ti ti-point-filled ti-sm mb-3 mt-3"></i>
                        <p class="mt-3 text-primary">32 Students</p>
                      </div>
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
                      <div class="accordion-body">
                        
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
  </div>
</div>

@endsection

