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

  </div>
</div>

<div class="col-md mt-5">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active p-3">
      <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
        <div class="w-100">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-1">IBPS PO - Institute of Banking Personnel Selection Probationary Officer Exam</h5>
            <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
          </div>
          <div class="d-flex align-items-center gap-1">
            <p>PI</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>Group Discussions</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>20 Slots</p>
          </div>
        </div>
      </div> 
      <p class="mb-0">12/05/2024</p>

      <div class="border mb-3 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1 cursor-pointer" id="redirectButton">
          <div class="d-flex align-items-center gap-1">
            <p class="text-black"><b>Slot 1 (1:00PM - 1:45PM)</b></p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <button type="button" class="w-auto bg-white border-none text-primary mb-3" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
            4 Panel Members
            </button> 
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p class="text-black"><b>16 Students</b></p>
          </div>
          <i class="ti ti-chevron-right"></i>
        </div>

        <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
          <div class="accordion-body">
            <div class="row">
              <div class="d-flex col-md-3 border border-label-light mb-3 mt-1 rounded-3 border-3 w-px-200 mx-2">
                <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);">
                  <div class="avatar">
                    <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop">
                  </div>
                </a>
                <p class="mt-3 text-primary">Abhay Kapoor</p>
              </div>

              <div class="d-flex col-md-3 border border-label-light mb-3 mt-1 rounded-3 border-3 w-px-200">
                <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar">
                    <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                  </div>
                </a>
                <p class="mt-3 text-primary">Abhay Kapoor</p>
              </div>

              <div class="d-flex col-md-3 border border-label-light mb-3 mt-1 rounded-3 border-3 w-px-200 mx-2">
                <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar">
                    <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                  </div>
                </a>
                <p class="mt-3 text-primary">Abhay Kapoor</p>
              </div>

              <div class="d-flex col-md-3 border border-label-light mb-3 mt-1 rounded-3 border-3 w-px-200">
                <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar">
                    <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle">
                  </div>
                </a>
                <p class="mt-3 text-primary">Abhay Kapoor</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasBackdrop" aria-labelledby="offcanvasBackdropLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
  </div>
  <div class="offcanvas-body my-auto mx-0 flex-grow-0 mt-0">
    <a class="nav-link dropdown-toggle hide-arrow mx-2 mt-2 text-center">
      <img src="http://127.0.0.1:8000/lms_media/profile_img/1727927816.png" alt="" class="rounded-circle" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop">
    </a>
    <p class="mt-3 text-primary text-center"><b>Abhay Kapoor</b></p>
    <div class="accordion-header d-flex align-items-center justify-content-center px-3 py-1">
      <div class="d-flex align-items-center gap-1">
        <p>AM2025OE</p>
        <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
        <p>Male</p>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
  $('#redirectButton').on('click', function() {
    window.location.href = '{{ route('gd_reports.student_exam_report') }}';
  });

  $('button[data-bs-toggle="collapse"]').on('click', function(event) {
    event.stopPropagation();
  });
</script>


<script src='{{asset(theme."assets/page/gd_post_exam_reports.js?v=".time())}}'></script>
@endsection