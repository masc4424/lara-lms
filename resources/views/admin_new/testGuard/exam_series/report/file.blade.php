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
      <a href="{{ route('post_exam_reports.student_exam_report') }}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div class="w-100">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="mb-1">Aman Verma</h5>
          <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
        </div>
        <div class="d-flex align-items-center gap-1 mb-lg-n4">
          <p>18 Incidents</p>
          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
          <p>Moderated by Abhay Verma</p>
        </div>
      </div>
    </div> --}}
  </div>
</div>


<div class="col-md mt-3">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active p-3">
      <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="{{ route('post_exam_reports.student_exam_report') }}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
        <div class="w-100">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-1">Aman Verma</h5>
            <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
          </div>
          <div class="d-flex align-items-center gap-1 mb-lg-n4">
            <p>18 Incidents</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>Moderated by Abhay Verma</p>
          </div>
        </div>
      </div>
      <div class="border mb-2 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
          <div class="d-flex align-items-center gap-1">
            <img src="{{ asset('images/default/another_face.png') }}" alt="face" class="img-fluid mb-2">
            <p>Another Face</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p class="text-primary">8 Incidents</p>
          </div>
        </div>

        <div class="row">
          <div class="col-md px-4">
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
          </div>
        </div> 
      </div>

      <div class="border mb-2 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
          <div class="d-flex align-items-center gap-1">
          <img src="{{ asset('images/default/external_device.png') }}" alt="device" class="img-fluid mb-2">
            <p>External Device</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p class="text-primary">2 Incidents</p>
          </div>
        </div>

        <div class="row">
          <div class="col-md px-4">
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
          </div>
        </div> 
      </div>

      <div class="border mb-2 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
          <div class="d-flex align-items-center gap-1">
            <img src="{{ asset('images/default/paste.png') }}" alt="paste" class="img-fluid mb-2">
            <p>Ctrl + V</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p class="text-primary">12 Incidents</p>
          </div>
        </div>

        <div class="row">
          <div class="col-md px-4">
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
          </div>
        </div> 
      </div>

      <div class="border mb-3 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
          <div class="d-flex align-items-center gap-1">
            <img src="{{ asset('images/default/external_voice.png') }}" alt="voice" class="img-fluid mb-2">
            <p>External Voice</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p class="text-primary">7 Incidents</p>
          </div>
        </div>

        <div class="row">
          <div class="col-md px-4">
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
            <p class="btn btn-label-danger btn-sm">10:19 s</p>
            <p class="btn btn-label-danger btn-sm">9:26 s</p>
          </div>
        </div> 
      </div>
    </div>
  </div>
</div>

@endsection

