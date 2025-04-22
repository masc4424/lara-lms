@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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

<style type="text/css">
  .text-truncate
  {
    vertical-align: top;
  }
  .remov_buttom_line {
      border-bottom: 1px;
  }
  .readonly-prog {
      background-color: #f6f6f6;
  }
  .readonly-prog:focus, .readonly-prog:focus {
      background-color: #f6f6f6 !important;
  }
  </style>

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

<div class="row">
  <!-- User-detail Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <!--/ User Sidebar -->

  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills" role="tablist">
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_profile')}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @if(isset($row->user_type) && $row->user_type=='s')
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="javascript:void(0);" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-stack-2 ti-xs me-1"></i>
              {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Details') }}
            </a>
          </li>
           @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_security')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          @if(isset($row->user_type) && $row->user_type=='s')
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link active" 
              href="{{route('user.student_academic_details')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons me-1"></i>
              {{ __('adminstaticword.Academic') }} {{ __('adminstaticword.Details') }}
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.switchRoleAccount')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti-xs me-1 ti ti-exchange"></i>
              {{ __('adminstaticword.account_switch') }}
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="accordion" id="academicDetailsAccordion">

    <div class="accordion" id="personalInfoAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingPersonalInfo">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePersonalInfo" aria-expanded="true" aria-controls="collapsePersonalInfo">
                Personal Information
            </button>
            </h2>
            <div id="collapsePersonalInfo" class="accordion-collapse collapse show" aria-labelledby="headingPersonalInfo" data-bs-parent="#personalInfoAccordion">
            <div class="accordion-body">

                <!-- Basic Identity -->
                <h6 class="ms-4 mb-3">Basic Identity</h6>
                <div class="row mb-3">
                <div class="col-md-4">
                    <div class="text-secondary">NAME</div>
                    <div class="fw-bold">Priyanka Chakraborty</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">DATE OF BIRTH</div>
                    <div class="fw-bold">25th of June, 1999</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">GENDER</div>
                    <div class="fw-bold">Male</div>
                </div>
                </div>

                <div class="row mb-3">
                <div class="col-md-4">
                    <div class="text-secondary">NATIONALITY</div>
                    <div class="fw-bold">Indian</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">RELIGION</div>
                    <div class="fw-bold">Hindu</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">BLOOD GROUP</div>
                    <div class="fw-bold">B+</div>
                </div>
                </div>

                <div class="row mb-3">
                <div class="col-md-4">
                    <div class="text-secondary">AADHAR CARD</div>
                    <div class="fw-bold">0000 0000 0000</div>
                </div>
                </div>

                <hr>

                <!-- Caste & Reservation -->
                <h6 class="fw-bold mb-3">Caste & Reservation</h6>
                <div class="row mb-3">
                <div class="col-md-4">
                    <div class="text-secondary">CASTE</div>
                    <div class="fw-bold">General</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">PWD</div>
                    <div class="fw-bold">Yes (Disability name here)</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">LATERAL ENTRY</div>
                    <div class="fw-bold">No</div>
                </div>
                </div>

            </div>
            </div>
        </div>
    </div>



</div>

  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/student_program_details.js?v=".time())}}'></script>
@endsection