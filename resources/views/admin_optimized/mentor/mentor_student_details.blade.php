@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('mentors.index') }}">{{ __("adminstaticword.Mentor") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);">{{ __("adminstaticword.Student") }}</a>
</li>
@endsection
@section('title', $student->full_name)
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
      <h4 class="card-header">{{ $student->full_name }}</h4>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
        <div class="customer-avatar-section">
          <div class="d-flex align-items-center flex-column">
            @if(!empty($student_profile_data['user_img']))
              <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ $student_profile_data['user_img'] }}" alt="Avatar" class="d-block w-px-100 h-px-100 rounded-circle" height="110" width="110">
            @else
              <div class="d-flex align-items-center justify-content-center rounded bg-label-primary text-white w-px-100 h-px-100" style="font-size: 2.5rem;">
                {{ strtoupper($student_profile_data['short_name']) }}
              </div>
            @endif

            <div class="mt-3">
              <h4 class="mb-1 text-center">{{ $student_profile_data['full_name'] }}</h4>
              <div class="flex-wrap my-2">
                <div class="d-flex align-items-center gap-2 mb-">
                  <div class="align-items-center d-flex gap-2 justify-content-between">
                    <span class="btn btn-sm btn-label-primary waves-effect">
                      <i class="fs-5 mx-xl-n5 ti ti-stack-2"></i>
                    </span>
                    <div class="gap-0 d-flex flex-column user-profile-details">
                      <small>{{ $student_profile_data['department'] }}</small>
                      <small>{{ $student_profile_data['semester'] }}</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-3 px-2">
          <p>DOB: {{ $student_profile_data['dob'] }}</p>
          <p>Contact: {{ $student_profile_data['phone'] }}</p>
          <p>Email: {{ $student_profile_data['email'] }}</p>
        </div>
      </div>

      <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 p-4 border">
        <h5><i class="ti ti-list-details ms-n1 me-2"></i> {{__('adminstaticword.MentorshipSessionTimeline')}}</h5>
        <ul class="timeline timeline-align-start ms-1 mb-0">
          @foreach($mentorship_sessions as $index => $session)
            <li class="timeline-item timeline-item-transparent ps-4 {{ $loop->last ? 'border-transparent' : '' }}">
              <span class="timeline-point timeline-point-primary"></span>
              <div class="timeline-event">
                <div class="accordion" id="timelineAccordion{{ $index }}">
                  <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="heading{{ $index }}">
                      <button class="accordion-button collapsed py-2 d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}">
                        <span>{{ $session['title'] }}</span>
                        <small class="text-muted ms-auto me-2">{{ $session['date'] }}</small>
                      </button>
                    </h2>
                    <div id="collapse{{ $index }}" class="accordion-collapse collapse"
                      aria-labelledby="heading{{ $index }}" data-bs-parent="#timelineAccordion{{ $index }}">
                      <div class="accordion-body">
                        <p><strong>Session Agenda</strong><br>{{ $session['agenda'] }}</p>
                        <p><strong>Possible Solution</strong><br>{{ $session['solution'] }}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>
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
@endsection